<?php

namespace Database\Factories;

use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Plan>
 */
class PlanFactory extends Factory
{
    protected $model = Plan::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->words(2, true),
            'stripe_price_id' => 'price_' . $this->faker->unique()->lexify('????????????'),
            'stripe_product_id' => 'prod_' . $this->faker->unique()->lexify('????????????'),
            'amount' => $this->faker->randomFloat(2, 9.99, 99.99),
            'currency' => 'USD',
            'interval' => $this->faker->randomElement(['monthly', 'annual']),
            'invoice_limit' => $this->faker->numberBetween(10, 1000),
            'features' => [
                'Feature 1',
                'Feature 2',
                'Feature 3',
            ],
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    public function free(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Free',
            'amount' => 0,
            'invoice_limit' => 5,
            'stripe_price_id' => null,
            'stripe_product_id' => null,
        ]);
    }

    public function pro(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Pro',
            'amount' => 19.99,
            'invoice_limit' => 100,
        ]);
    }
}


