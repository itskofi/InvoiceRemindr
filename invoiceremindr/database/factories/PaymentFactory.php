<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\User;
use App\Models\Subscription;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'subscription_id' => Subscription::factory(),
            'stripe_payment_intent_id' => 'pi_' . $this->faker->unique()->lexify('????????????'),
            'stripe_invoice_id' => 'in_' . $this->faker->unique()->lexify('????????????'),
            'amount' => $this->faker->randomFloat(2, 9.99, 99.99),
            'currency' => 'USD',
            'status' => 'succeeded',
            'paid_at' => now(),
            'metadata' => [],
        ];
    }

    public function succeeded(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'succeeded',
            'paid_at' => now(),
        ]);
    }

    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'failed',
            'paid_at' => null,
        ]);
    }
}


