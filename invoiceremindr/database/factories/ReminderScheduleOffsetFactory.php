<?php

namespace Database\Factories;

use App\Models\ReminderScheduleOffset;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReminderScheduleOffsetFactory extends Factory
{
    protected $model = ReminderScheduleOffset::class;

    public function definition(): array
    {
        return [
            'reminder_schedule_id' => \App\Models\ReminderSchedule::factory(),
            'day_offset' => $this->faker->randomElement([-7, -3, 0, 3, 7, 14, 21]),
            'template_type' => $this->faker->randomElement(['before_due', 'on_due', 'overdue']),
            'send_time' => $this->faker->time('H:i:s'),
        ];
    }
}
