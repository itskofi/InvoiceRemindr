<?php

namespace App\Services;

use App\Models\User;
use App\Models\Plan;
use Stripe\StripeClient;
use Stripe\Exception\ApiErrorException;

class StripeService
{
    protected ?StripeClient $stripe = null;

    protected function getStripe(): StripeClient
    {
        if ($this->stripe === null) {
            $secretKey = config('stripe.secret_key');
            if (!$secretKey) {
                throw new \Exception('Stripe secret key is not configured.');
            }
            $this->stripe = new StripeClient($secretKey);
        }

        return $this->stripe;
    }

    /**
     * Create or retrieve Stripe customer
     */
    public function getOrCreateCustomer(User $user): string
    {
        if ($user->stripe_customer_id) {
            return $user->stripe_customer_id;
        }

        $customer = $this->getStripe()->customers->create([
            'email' => $user->email,
            'name' => $user->name,
            'metadata' => [
                'user_id' => $user->id,
            ],
        ]);

        $user->update(['stripe_customer_id' => $customer->id]);

        return $customer->id;
    }

    /**
     * Create subscription
     */
    public function createSubscription(User $user, Plan $plan, string $paymentMethodId): array
    {
        $customerId = $this->getOrCreateCustomer($user);

        // Attach payment method to customer
        $this->getStripe()->paymentMethods->attach($paymentMethodId, [
            'customer' => $customerId,
        ]);

        // Set as default payment method
        $this->getStripe()->customers->update($customerId, [
            'invoice_settings' => [
                'default_payment_method' => $paymentMethodId,
            ],
        ]);

        // Create subscription
        $subscription = $this->getStripe()->subscriptions->create([
            'customer' => $customerId,
            'items' => [
                [
                    'price' => $plan->stripe_price_id,
                ],
            ],
            'payment_behavior' => 'default_incomplete',
            'payment_settings' => [
                'save_default_payment_method' => 'on_subscription',
            ],
            'expand' => ['latest_invoice.payment_intent'],
        ]);

        // Get client secret - check if payment_intent is an object or string
        $clientSecret = null;
        if (isset($subscription->latest_invoice->payment_intent)) {
            $paymentIntent = $subscription->latest_invoice->payment_intent;
            // If it's an object, get the client_secret property
            if (is_object($paymentIntent) && isset($paymentIntent->client_secret)) {
                $clientSecret = $paymentIntent->client_secret;
            }
            // If it's a string (payment intent ID), we need to retrieve it
            elseif (is_string($paymentIntent)) {
                $paymentIntentObj = $this->getStripe()->paymentIntents->retrieve($paymentIntent);
                $clientSecret = $paymentIntentObj->client_secret;
            }
        }

        return [
            'subscription_id' => $subscription->id,
            'client_secret' => $clientSecret,
        ];
    }

    /**
     * Update subscription plan
     */
    public function updateSubscription(string $subscriptionId, Plan $plan): void
    {
        $subscription = $this->getStripe()->subscriptions->retrieve($subscriptionId);

        $this->getStripe()->subscriptions->update($subscriptionId, [
            'items' => [
                [
                    'id' => $subscription->items->data[0]->id,
                    'price' => $plan->stripe_price_id,
                ],
            ],
            'proration_behavior' => 'create_prorations',
        ]);
    }

    /**
     * Cancel subscription
     */
    public function cancelSubscription(string $subscriptionId, bool $immediately = false): void
    {
        if ($immediately) {
            $this->getStripe()->subscriptions->cancel($subscriptionId);
        } else {
            $this->getStripe()->subscriptions->update($subscriptionId, [
                'cancel_at_period_end' => true,
            ]);
        }
    }

    /**
     * Resume cancelled subscription
     */
    public function resumeSubscription(string $subscriptionId): void
    {
        $this->getStripe()->subscriptions->update($subscriptionId, [
            'cancel_at_period_end' => false,
        ]);
    }

    /**
     * Retrieve subscription from Stripe
     */
    public function retrieveSubscription(string $subscriptionId)
    {
        return $this->getStripe()->subscriptions->retrieve($subscriptionId);
    }

    /**
     * Get customer payment methods
     */
    public function getPaymentMethods(string $customerId): array
    {
        $paymentMethods = $this->getStripe()->paymentMethods->all([
            'customer' => $customerId,
            'type' => 'card',
        ]);

        return $paymentMethods->data;
    }

    /**
     * Set default payment method
     */
    public function setDefaultPaymentMethod(string $customerId, string $paymentMethodId): void
    {
        $this->getStripe()->customers->update($customerId, [
            'invoice_settings' => [
                'default_payment_method' => $paymentMethodId,
            ],
        ]);
    }

    /**
     * Detach payment method
     */
    public function detachPaymentMethod(string $paymentMethodId): void
    {
        $this->getStripe()->paymentMethods->detach($paymentMethodId);
    }

    /**
     * Create customer portal session
     */
    public function createPortalSession(string $customerId, string $returnUrl): string
    {
        $session = $this->getStripe()->billingPortal->sessions->create([
            'customer' => $customerId,
            'return_url' => $returnUrl,
        ]);

        return $session->url;
    }

    /**
     * Get upcoming invoice
     */
    public function getUpcomingInvoice(string $customerId)
    {
        return $this->getStripe()->invoices->retrieveUpcoming([
            'customer' => $customerId,
        ]);
    }
}

