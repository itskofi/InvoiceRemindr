<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\ReminderSchedule;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Invoice::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $invoiceDate = $this->faker->dateTimeBetween('-1 year', 'now');
        $dueDate = $this->faker->dateTimeBetween($invoiceDate, '+1 year');

        return [
            'user_id' => User::factory(),
            'client_id' => Client::factory(),
            'reminder_schedule_id' => ReminderSchedule::factory(),
            'invoice_number' => $this->faker->unique()->regexify('INV-[0-9]{4}-[0-9]{3}'),
            'invoice_date' => $invoiceDate,
            'due_date' => $dueDate,
            'amount' => $this->faker->randomFloat(2, 100, 10000),
            'currency' => $this->faker->randomElement(['EUR', 'USD', 'GBP']),
            'is_paid' => false,
            'paid_at' => null,
        ];
    }

    /**
     * Indicate that the invoice is paid.
     */
    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_paid' => true,
            'paid_at' => $this->faker->dateTimeBetween($attributes['invoice_date'], 'now'),
        ]);
    }

    /**
     * Indicate that the invoice is overdue.
     */
    public function overdue(): static
    {
        return $this->state(fn (array $attributes) => [
            'due_date' => $this->faker->dateTimeBetween('-1 year', '-1 day'),
            'is_paid' => false,
        ]);
    }

    /**
     * Indicate that the invoice is upcoming.
     */
    public function upcoming(): static
    {
        return $this->state(fn (array $attributes) => [
            'due_date' => $this->faker->dateTimeBetween('+1 day', '+30 days'),
            'is_paid' => false,
        ]);
    }
}
