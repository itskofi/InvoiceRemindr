<?php

namespace Database\Factories;

use App\Models\InvoiceReminderSent;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceReminderSentFactory extends Factory
{
    protected $model = InvoiceReminderSent::class;

    public function definition(): array
    {
        return [
            'invoice_id' => \App\Models\Invoice::factory(),
            'day_offset' => $this->faker->randomElement([-7, 0, 7, 14]),
            'template_type' => $this->faker->randomElement(['before_due', 'on_due', 'overdue']),
            'sent_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'email_to' => $this->faker->safeEmail,
            'subject' => $this->faker->sentence,
            'body' => $this->faker->paragraph,
            'status' => $this->faker->randomElement(['sent', 'failed']),
            'error_message' => $this->faker->optional(0.1)->sentence,
        ];
    }
}
