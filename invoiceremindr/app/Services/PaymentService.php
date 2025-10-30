<?php

namespace App\Services;

use App\Models\User;
use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function __construct(
        protected StripeService $stripeService
    ) {
    }

    /**
     * Record successful payment
     */
    public function recordPayment(array $data): Payment
    {
        return DB::transaction(function () use ($data) {
            return Payment::create([
                'user_id' => $data['user_id'],
                'subscription_id' => $data['subscription_id'] ?? null,
                'stripe_payment_intent_id' => $data['payment_intent_id'] ?? null,
                'stripe_invoice_id' => $data['invoice_id'] ?? null,
                'amount' => $data['amount'],
                'currency' => $data['currency'] ?? 'USD',
                'status' => 'succeeded',
                'paid_at' => now(),
                'metadata' => $data['metadata'] ?? [],
            ]);
        });
    }

    /**
     * Record failed payment
     */
    public function recordFailedPayment(array $data): Payment
    {
        return DB::transaction(function () use ($data) {
            return Payment::create([
                'user_id' => $data['user_id'],
                'subscription_id' => $data['subscription_id'] ?? null,
                'stripe_payment_intent_id' => $data['payment_intent_id'] ?? null,
                'stripe_invoice_id' => $data['invoice_id'] ?? null,
                'amount' => $data['amount'],
                'currency' => $data['currency'] ?? 'USD',
                'status' => 'failed',
                'metadata' => $data['metadata'] ?? [],
            ]);
        });
    }

    /**
     * Get payment history for user
     */
    public function getPaymentHistory(User $user, int $limit = 10)
    {
        return Payment::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Update payment status
     */
    public function updatePaymentStatus(Payment $payment, string $status): Payment
    {
        $payment->update([
            'status' => $status,
            'paid_at' => $status === 'succeeded' ? now() : null,
        ]);

        return $payment->fresh();
    }
}


