<?php

namespace App\Services;

use App\Models\User;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Support\Facades\DB;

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

        return $subscription->fresh(['plan']);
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
        } else {
            // Subscription will end at period end
            $stripeSubscription = $this->stripeService->retrieveSubscription($subscription->stripe_subscription_id);
            $subscription->update([
                'ends_at' => \Carbon\Carbon::createFromTimestamp($stripeSubscription->current_period_end),
            ]);
        }

        return $subscription->fresh();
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
        ]);

        return $subscription->fresh();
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
            \Log::error('Failed to sync subscription status', [
                'subscription_id' => $subscription->id,
                'error' => $e->getMessage(),
            ]);

            return $subscription;
        }
    }
}


