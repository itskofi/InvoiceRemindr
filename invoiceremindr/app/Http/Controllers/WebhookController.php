<?php

namespace App\Http\Controllers;

use App\Mail\SubscriptionActivated;
use App\Models\Subscription;
use App\Models\User;
use App\Services\PaymentService;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Stripe\Webhook;
use Stripe\Exception\SignatureVerificationException;

class WebhookController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService,
        protected SubscriptionService $subscriptionService
    ) {
    }

    /**
     * Handle Stripe webhook events
     */
    public function handleStripeWebhook(Request $request): Response
    {
        $payload = $request->getContent();
        $signature = $request->header('Stripe-Signature');
        $secret = config('stripe.webhook.secret');

        if (!$secret) {
            Log::error('Stripe webhook secret not configured');
            return response('Webhook secret not configured', 500);
        }

        try {
            $event = Webhook::constructEvent(
                $payload,
                $signature,
                $secret
            );
        } catch (SignatureVerificationException $e) {
            Log::error('Invalid webhook signature', ['error' => $e->getMessage()]);
            return response('Invalid signature', 400);
        }

        // Handle the event
        try {
            switch ($event->type) {
                case 'customer.subscription.created':
                case 'customer.subscription.updated':
                    $this->handleSubscriptionUpdated($event->data->object);
                    break;

                case 'customer.subscription.deleted':
                    $this->handleSubscriptionDeleted($event->data->object);
                    break;

                case 'invoice.payment_succeeded':
                    $this->handleInvoicePaymentSucceeded($event->data->object);
                    break;

                case 'invoice.payment_failed':
                    $this->handleInvoicePaymentFailed($event->data->object);
                    break;

                case 'customer.subscription.trial_will_end':
                    $this->handleTrialWillEnd($event->data->object);
                    break;

                case 'payment_method.attached':
                    $this->handlePaymentMethodAttached($event->data->object);
                    break;

                default:
                    Log::info('Unhandled webhook event type', ['type' => $event->type]);
            }

            return response('OK', 200);
        } catch (\Exception $e) {
            Log::error('Error processing webhook', [
                'type' => $event->type,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response('Error processing webhook', 500);
        }
    }

    /**
     * Handle subscription created/updated
     */
    protected function handleSubscriptionUpdated($subscription): void
    {
        $localSubscription = Subscription::where('stripe_subscription_id', $subscription->id)->first();

        if (!$localSubscription) {
            Log::warning('Subscription not found for webhook', ['stripe_id' => $subscription->id]);
            return;
        }

        $localSubscription->update([
            'status' => $subscription->status,
            'trial_ends_at' => $subscription->trial_end 
                ? \Carbon\Carbon::createFromTimestamp($subscription->trial_end) 
                : null,
            'ends_at' => $subscription->cancel_at 
                ? \Carbon\Carbon::createFromTimestamp($subscription->cancel_at)
                : ($subscription->cancel_at_period_end && $subscription->current_period_end
                    ? \Carbon\Carbon::createFromTimestamp($subscription->current_period_end)
                    : null),
        ]);

        // Update user's subscription_id if this is the active subscription
        if ($localSubscription->user && $localSubscription->isActive()) {
            $localSubscription->user->update([
                'subscription_id' => $localSubscription->id,
            ]);
        }
    }

    /**
     * Handle subscription deleted
     */
    protected function handleSubscriptionDeleted($subscription): void
    {
        $localSubscription = Subscription::where('stripe_subscription_id', $subscription->id)->first();

        if (!$localSubscription) {
            return;
        }

        $localSubscription->update([
            'status' => 'canceled',
            'ends_at' => now(),
        ]);

        // Clear user's subscription reference
        if ($localSubscription->user) {
            $localSubscription->user->update([
                'subscription_id' => null,
                'subscription_ends_at' => now(),
            ]);
        }
    }

    /**
     * Handle successful invoice payment
     */
    protected function handleInvoicePaymentSucceeded($invoice): void
    {
        $subscription = Subscription::where('stripe_subscription_id', $invoice->subscription)->first();

        if (!$subscription) {
            return;
        }

        $user = $subscription->user;

        if (!$user) {
            return;
        }

        // Record payment
        $this->paymentService->recordPayment([
            'user_id' => $user->id,
            'subscription_id' => $subscription->id,
            'invoice_id' => $invoice->id,
            'payment_intent_id' => $invoice->payment_intent,
            'amount' => $invoice->amount_paid / 100,
            'currency' => strtolower($invoice->currency),
            'metadata' => [
                'invoice_number' => $invoice->number,
            ],
        ]);

        // Update subscription status if needed and send activation email
        if ($subscription->status === 'incomplete') {
            $subscription->update(['status' => 'active']);
            
            // Send subscription activation email
            try {
                $subscription->load('plan');
                Mail::to($user->email)->send(new SubscriptionActivated($user, $subscription));
                
                Log::info('Subscription activation email sent', [
                    'user_id' => $user->id,
                    'subscription_id' => $subscription->id,
                    'plan' => $subscription->plan->name,
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to send subscription activation email', [
                    'user_id' => $user->id,
                    'subscription_id' => $subscription->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    /**
     * Handle failed invoice payment
     */
    protected function handleInvoicePaymentFailed($invoice): void
    {
        $subscription = Subscription::where('stripe_subscription_id', $invoice->subscription)->first();

        if (!$subscription) {
            return;
        }

        $user = $subscription->user;

        if (!$user) {
            return;
        }

        // Record failed payment
        $this->paymentService->recordFailedPayment([
            'user_id' => $user->id,
            'subscription_id' => $subscription->id,
            'invoice_id' => $invoice->id,
            'payment_intent_id' => $invoice->payment_intent,
            'amount' => $invoice->amount_due / 100,
            'currency' => strtolower($invoice->currency),
            'metadata' => [
                'invoice_number' => $invoice->number,
                'failure_reason' => $invoice->last_payment_error->message ?? 'Unknown',
            ],
        ]);

        // Update subscription status if needed
        if ($subscription->status === 'active') {
            $subscription->update(['status' => 'past_due']);
        }
    }

    /**
     * Handle trial will end soon
     */
    protected function handleTrialWillEnd($subscription): void
    {
        // Can send notification email here
        Log::info('Trial ending soon', ['subscription_id' => $subscription->id]);
    }

    /**
     * Handle payment method attached
     */
    protected function handlePaymentMethodAttached($paymentMethod): void
    {
        // Payment method attached event
        Log::info('Payment method attached', ['payment_method_id' => $paymentMethod->id]);
    }
}


