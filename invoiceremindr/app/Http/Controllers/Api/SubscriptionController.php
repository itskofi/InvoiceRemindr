<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Subscription;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class SubscriptionController extends Controller
{
    public function __construct(
        protected SubscriptionService $subscriptionService
    ) {
    }

    /**
     * Get all available plans
     */
    public function plans(): JsonResponse
    {
        $plans = Plan::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('amount')
            ->get();

        return response()->json([
            'data' => $plans,
        ]);
    }

    /**
     * Get current user's subscription
     */
    public function current(Request $request): JsonResponse
    {
        $user = $request->user();
        
        // Reload user with subscription relationship to ensure fresh data
        $user->load(['subscription.plan']);

        if (!$user->subscription) {
            return response()->json([
                'subscription' => null,
                'plan' => null,
                'invoice_limit' => $user->invoiceLimit(),
                'remaining_slots' => $user->remainingInvoiceSlots(),
            ]);
        }

        $subscription = $user->subscription;
        
        // Load current_period_end from Stripe subscription if available
        try {
            if ($subscription->stripe_subscription_id) {
                $stripeService = app(\App\Services\StripeService::class);
                $stripeSubscription = $stripeService->retrieveSubscription($subscription->stripe_subscription_id);
                
                if ($stripeSubscription && isset($stripeSubscription->current_period_end)) {
                    $subscription->current_period_end = \Carbon\Carbon::createFromTimestamp($stripeSubscription->current_period_end);
                }
            }
        } catch (\Exception $e) {
            // If Stripe fetch fails, continue without current_period_end
            Log::warning('Failed to fetch Stripe subscription details', [
                'subscription_id' => $subscription->id,
                'error' => $e->getMessage()
            ]);
        }

        return response()->json([
            'subscription' => $subscription,
            'plan' => $subscription->plan,
            'invoice_limit' => $user->invoiceLimit(),
            'remaining_slots' => $user->remainingInvoiceSlots(),
            'is_active' => $user->hasActiveSubscription(),
            'on_trial' => $user->onTrial(),
        ]);
    }

    /**
     * Create new subscription
     */
    public function create(Request $request): JsonResponse
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'payment_method_id' => 'required|string',
        ]);

        $user = $request->user();
        $plan = Plan::findOrFail($request->plan_id);

        // Check if user already has an active subscription
        if ($user->hasActiveSubscription()) {
            return response()->json([
                'message' => 'You already have an active subscription.',
            ], 400);
        }

        try {
            $subscription = $this->subscriptionService->createSubscription(
                $user,
                $plan,
                $request->payment_method_id
            );

            // Get the client secret if needed for confirmation
            $stripeService = app(\App\Services\StripeService::class);
            
            // Retrieve subscription with expanded payment_intent
            $stripe = new \Stripe\StripeClient(config('stripe.secret_key'));
            $stripeSubscription = $stripe->subscriptions->retrieve(
                $subscription->stripe_subscription_id,
                ['expand' => ['latest_invoice.payment_intent']]
            );
            
            $clientSecret = null;

            if ($stripeSubscription->status === 'incomplete') {
                $latestInvoice = $stripeSubscription->latest_invoice;
                if ($latestInvoice && isset($latestInvoice->payment_intent)) {
                    $paymentIntent = $latestInvoice->payment_intent;
                    
                    // Check if payment_intent is an object or string
                    if (is_object($paymentIntent) && isset($paymentIntent->client_secret)) {
                        $clientSecret = $paymentIntent->client_secret;
                    } elseif (is_string($paymentIntent)) {
                        // Retrieve the payment intent if it's just an ID
                        $paymentIntentObj = $stripe->paymentIntents->retrieve($paymentIntent);
                        $clientSecret = $paymentIntentObj->client_secret;
                    }
                }
            }

            return response()->json([
                'subscription' => $subscription->load('plan'),
                'client_secret' => $clientSecret,
                'requires_action' => $stripeSubscription->status === 'incomplete',
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create subscription.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update subscription plan
     */
    public function update(Request $request): JsonResponse
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id',
        ]);

        $user = $request->user();

        if (!$user->subscription) {
            return response()->json([
                'message' => 'No active subscription found.',
            ], 404);
        }

        $plan = Plan::findOrFail($request->plan_id);

        try {
            $subscription = $this->subscriptionService->updateSubscription(
                $user->subscription,
                $plan
            );
            
            // Reload user to get fresh subscription data
            $user->refresh();
            $user->load(['subscription.plan']);

            return response()->json([
                'subscription' => $subscription->load('plan'),
                'plan' => $subscription->plan,
                'invoice_limit' => $user->invoiceLimit(),
                'remaining_slots' => $user->remainingInvoiceSlots(),
                'message' => 'Subscription updated successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update subscription.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Cancel subscription
     */
    public function cancel(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user->subscription) {
            return response()->json([
                'message' => 'No active subscription found.',
            ], 404);
        }

        $immediately = $request->boolean('immediately', false);

        try {
            $subscription = $this->subscriptionService->cancelSubscription(
                $user->subscription,
                $immediately
            );
            
            // Reload user to get fresh subscription data
            $user->refresh();
            $user->load(['subscription.plan']);

            return response()->json([
                'subscription' => $subscription->load('plan'),
                'plan' => $subscription->plan,
                'invoice_limit' => $user->invoiceLimit(),
                'remaining_slots' => $user->remainingInvoiceSlots(),
                'message' => $immediately 
                    ? 'Subscription cancelled immediately.' 
                    : 'Subscription will be cancelled at the end of the billing period.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to cancel subscription.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Resume cancelled subscription
     */
    public function resume(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user->subscription) {
            return response()->json([
                'message' => 'No active subscription found.',
            ], 404);
        }

        try {
            $subscription = $this->subscriptionService->resumeSubscription(
                $user->subscription
            );
            
            // Reload user to get fresh subscription data
            $user->refresh();
            $user->load(['subscription.plan']);

            return response()->json([
                'subscription' => $subscription->load('plan'),
                'plan' => $subscription->plan,
                'invoice_limit' => $user->invoiceLimit(),
                'remaining_slots' => $user->remainingInvoiceSlots(),
                'message' => 'Subscription resumed successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to resume subscription.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}


