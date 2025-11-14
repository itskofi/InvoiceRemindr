<?php

namespace App\Services;

use App\Models\User;
use App\Models\Plan;
use App\Models\Subscription;
use App\Mail\SubscriptionActivated;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SubscriptionService
{
    public function __construct(
        protected StripeService $stripeService
    ) {
    }

    /**
     * Create subscription for user
     */
    public function createSubscription(User $user, Plan $plan, string $paymentMethodId): Subscription
    {
        return DB::transaction(function () use ($user, $plan, $paymentMethodId) {
            $result = $this->stripeService->createSubscription($user, $plan, $paymentMethodId);

            $subscription = Subscription::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'stripe_subscription_id' => $result['subscription_id'],
                'stripe_customer_id' => $user->stripe_customer_id,
                'status' => 'incomplete',
            ]);

            $user->update([
                'subscription_id' => $subscription->id,
            ]);

            return $subscription->fresh(['plan']);
        });
    }

    /**
     * Update subscription plan
     */
    public function updateSubscription(Subscription $subscription, Plan $plan): Subscription
    {
        if (!$subscription->stripe_subscription_id) {
            throw new \Exception('Subscription does not have a Stripe subscription ID');
        }

        $this->stripeService->updateSubscription($subscription->stripe_subscription_id, $plan);

        $subscription->update([
            'plan_id' => $plan->id,
        ]);

        $subscription = $subscription->fresh(['plan']);

        // Send plan change confirmation email
        try {
            $user = $subscription->user;
            if ($user) {
                Mail::to($user->email)->send(new SubscriptionActivated($user, $subscription));
                
                Log::info('Plan change confirmation email sent', [
                    'user_id' => $user->id,
                    'subscription_id' => $subscription->id,
                    'new_plan' => $subscription->plan->name,
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to send plan change confirmation email', [
                'user_id' => $subscription->user_id,
                'subscription_id' => $subscription->id,
                'error' => $e->getMessage(),
            ]);
        }

        return $subscription;
    }

    /**
     * Cancel subscription
     */
    public function cancelSubscription(Subscription $subscription, bool $immediately = false): Subscription
    {
        if (!$subscription->stripe_subscription_id) {
            throw new \Exception('Subscription does not have a Stripe subscription ID');
        }

        $this->stripeService->cancelSubscription($subscription->stripe_subscription_id, $immediately);

        if ($immediately) {
            $subscription->update([
                'status' => 'canceled',
                'ends_at' => now(),
            ]);
            
            // Clear user's subscription reference immediately
            $subscription->user->update(['subscription_id' => null]);
        } else {
            // Subscription will end at period end
            $stripeSubscription = $this->stripeService->retrieveSubscription($subscription->stripe_subscription_id);
            
            // Check if current_period_end exists and is not null
            if ($stripeSubscription->current_period_end) {
                $subscription->update([
                    'ends_at' => \Carbon\Carbon::createFromTimestamp($stripeSubscription->current_period_end),
                ]);
            } else {
                // Fallback to 30 days from now if period end is not available
                $subscription->update([
                    'ends_at' => now()->addDays(30),
                ]);
            }
        }

        return $subscription->fresh(['plan', 'user']);
    }

    /**
     * Resume cancelled subscription
     */
    public function resumeSubscription(Subscription $subscription): Subscription
    {
        if (!$subscription->stripe_subscription_id) {
            throw new \Exception('Subscription does not have a Stripe subscription ID');
        }

        $this->stripeService->resumeSubscription($subscription->stripe_subscription_id);

        $subscription->update([
            'ends_at' => null,
            'status' => 'active',
        ]);
        
        // Ensure user has subscription reference
        if ($subscription->user->subscription_id !== $subscription->id) {
            $subscription->user->update(['subscription_id' => $subscription->id]);
        }

        return $subscription->fresh(['plan', 'user']);
    }

    /**
     * Sync subscription status from Stripe
     */
    public function syncSubscriptionStatus(Subscription $subscription): Subscription
    {
        if (!$subscription->stripe_subscription_id) {
            return $subscription;
        }

        try {
            $stripeSubscription = $this->stripeService->retrieveSubscription($subscription->stripe_subscription_id);

            $subscription->update([
                'status' => $stripeSubscription->status,
                'trial_ends_at' => $stripeSubscription->trial_end 
                    ? \Carbon\Carbon::createFromTimestamp($stripeSubscription->trial_end) 
                    : null,
                'ends_at' => $stripeSubscription->cancel_at 
                    ? \Carbon\Carbon::createFromTimestamp($stripeSubscription->cancel_at)
                    : ($stripeSubscription->cancel_at_period_end && $stripeSubscription->current_period_end
                        ? \Carbon\Carbon::createFromTimestamp($stripeSubscription->current_period_end)
                        : null),
            ]);

            return $subscription->fresh();
        } catch (\Exception $e) {
            Log::error('Failed to sync subscription status', [
                'subscription_id' => $subscription->id,
                'error' => $e->getMessage(),
            ]);

            return $subscription;
        }
    }
}


