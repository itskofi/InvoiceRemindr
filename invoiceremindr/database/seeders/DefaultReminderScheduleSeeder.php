<?php

namespace Database\Seeders;

use App\Models\ReminderSchedule;
use App\Models\ReminderScheduleOffset;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DefaultReminderScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get user from parameters or create a default one
        $user = $this->command->parameters['user'] ?? \App\Models\User::first();
        
        if (!$user) {
            $this->command->error('No user available to create default reminder schedule');
            return;
        }

        // Create default reminder schedule for the user
        $schedule = ReminderSchedule::create([
            'user_id' => $user->id,
            'name' => 'Default Schedule',
            'is_default' => true,
        ]);

        // Create default offsets
        $offsets = [
            ['day_offset' => -7, 'template_type' => 'before_due'],
            ['day_offset' => 0, 'template_type' => 'on_due'],
            ['day_offset' => 7, 'template_type' => 'overdue'],
            ['day_offset' => 14, 'template_type' => 'overdue'],
            ['day_offset' => 21, 'template_type' => 'overdue'],
        ];

        foreach ($offsets as $offset) {
            ReminderScheduleOffset::create([
                'reminder_schedule_id' => $schedule->id,
                'day_offset' => $offset['day_offset'],
                'template_type' => $offset['template_type'],
            ]);
        }
    }
}
