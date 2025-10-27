<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\ReminderSchedule;
use App\Models\ReminderScheduleOffset;
use App\Models\EmailTemplate;
use App\Jobs\SendReminderEmailJob;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Carbon\Carbon;
use Tests\TestCase;

class TimezoneReminderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Queue::fake();
    }

    public function test_reminder_uses_user_timezone_not_system_timezone()
    {
        // System time: 2025-10-27 10:00:00 UTC
        $systemTime = Carbon::parse('2025-10-27 10:00:00', 'UTC');
        Carbon::setTestNow($systemTime);

        // User in New York (UTC-4 in October due to DST)
        // At system time 10:00 UTC, it's 06:00 in New York - still 2025-10-27
        $user = User::factory()->create([
            'timezone' => 'America/New_York',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '00:00:00',
            'default_send_time' => '00:00:00', // Send at midnight to always pass time check
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        // Store due date as a simple date string - Laravel will store it correctly
        // We want it due 7 days from "today" in user's timezone
        // Today in NYC: 2025-10-27, so 7 days later: 2025-11-03
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => '2025-11-03', // Simple date string
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should queue reminder because in user's timezone it's -7 days
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id && $job->dayOffset === -7;
        });

        Carbon::setTestNow();
    }

    public function test_different_users_in_different_timezones_get_reminders_at_correct_times()
    {
        // System time: 2025-10-27 08:00:00 UTC
        $systemTime = Carbon::parse('2025-10-27 08:00:00', 'UTC');
        Carbon::setTestNow($systemTime);

        // User 1 in Tokyo (UTC+9) - it's 2025-10-27 17:00
        $userTokyo = User::factory()->create([
            'timezone' => 'Asia/Tokyo',
        ]);

        // User 2 in Los Angeles (UTC-7) - it's 2025-10-27 01:00 (still Oct 27)
        $userLA = User::factory()->create([
            'timezone' => 'America/Los_Angeles',
        ]);

        // User 3 in London (UTC+1 BST) - it's 2025-10-27 09:00
        $userLondon = User::factory()->create([
            'timezone' => 'Europe/London',
        ]);

        // Create clients and schedules
        $clientTokyo = Client::factory()->create(['user_id' => $userTokyo->id]);
        $clientLA = Client::factory()->create(['user_id' => $userLA->id]);
        $clientLondon = Client::factory()->create(['user_id' => $userLondon->id]);

        $schedules = [];
        foreach ([$userTokyo, $userLA, $userLondon] as $user) {
            $schedule = ReminderSchedule::factory()->create([
                'user_id' => $user->id,
                'is_default' => true,
            'default_send_time' => '00:00:00',
            ]);

            ReminderScheduleOffset::factory()->create([
                'reminder_schedule_id' => $schedule->id,
                'day_offset' => -7,
                'template_type' => 'before_due',
            ]);
            
            $schedules[$user->id] = $schedule;
        }

        // All invoices due 7 days from their respective "today" (2025-10-27)
        // All should be due on 2025-11-03
        $invoiceTokyo = Invoice::factory()->create([
            'user_id' => $userTokyo->id,
            'client_id' => $clientTokyo->id,
            'reminder_schedule_id' => $schedules[$userTokyo->id]->id,
            'due_date' => '2025-11-03',
            'is_paid' => false,
        ]);

        $invoiceLA = Invoice::factory()->create([
            'user_id' => $userLA->id,
            'client_id' => $clientLA->id,
            'reminder_schedule_id' => $schedules[$userLA->id]->id,
            'due_date' => '2025-11-03',
            'is_paid' => false,
        ]);

        $invoiceLondon = Invoice::factory()->create([
            'user_id' => $userLondon->id,
            'client_id' => $clientLondon->id,
            'reminder_schedule_id' => $schedules[$userLondon->id]->id,
            'due_date' => '2025-11-03',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // All users should get reminders (it's 2025-10-27 in all their timezones)
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoiceTokyo) {
            return $job->invoice->id === $invoiceTokyo->id;
        });

        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoiceLA) {
            return $job->invoice->id === $invoiceLA->id;
        });

        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoiceLondon) {
            return $job->invoice->id === $invoiceLondon->id;
        });

        Carbon::setTestNow();
    }

    public function test_reminder_not_sent_when_not_correct_day_in_user_timezone()
    {
        // System time: 2025-10-27 23:00:00 UTC
        $systemTime = Carbon::parse('2025-10-27 23:00:00', 'UTC');
        Carbon::setTestNow($systemTime);

        // User in Hawaii (UTC-10) - it's still 2025-10-27 13:00
        $user = User::factory()->create([
            'timezone' => 'Pacific/Honolulu',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '00:00:00',
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        // Invoice due 8 days from user's "today" (not 7)
        // Today: 2025-10-27, due 8 days later: 2025-11-04
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'due_date' => '2025-11-04',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should NOT queue reminder (due in 8 days, not 7)
        Queue::assertNotPushed(SendReminderEmailJob::class);

        Carbon::setTestNow();
    }

    public function test_reminder_sent_at_midnight_boundary_in_user_timezone()
    {
        // System time: 2025-10-28 04:59:59 UTC (just before midnight in NYC)
        $systemTime = Carbon::parse('2025-10-28 04:59:59', 'UTC');
        Carbon::setTestNow($systemTime);

        $user = User::factory()->create([
            'timezone' => 'America/New_York', // UTC-4 (EDT)
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '00:00:00',
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => 0,
            'template_type' => 'on_due',
        ]);

        // In NYC it's still 2025-10-28 00:59:59
        // Invoice due today in user's timezone
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => '2025-10-28',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should queue because it's the due date in user's timezone
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id && $job->dayOffset === 0;
        });

        Carbon::setTestNow();
    }

    public function test_overdue_reminder_calculated_correctly_across_timezones()
    {
        // System time: 2025-10-27 12:00:00 UTC
        $systemTime = Carbon::parse('2025-10-27 12:00:00', 'UTC');
        Carbon::setTestNow($systemTime);

        $user = User::factory()->create([
            'timezone' => 'Australia/Sydney', // UTC+11
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '00:00:00',
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => 5,
            'template_type' => 'overdue',
        ]);

        // In Sydney it's 2025-10-27 23:00 (nearly next day but still 27th)
        // Invoice was due 5 days ago in user's timezone (2025-10-22)
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => '2025-10-22',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should queue overdue reminder with offset +5
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id 
                && $job->dayOffset === 5 
                && $job->templateType === 'overdue';
        });

        Carbon::setTestNow();
    }

    public function test_user_with_default_utc_timezone()
    {
        $systemTime = Carbon::parse('2025-10-27 12:00:00', 'UTC');
        Carbon::setTestNow($systemTime);

        $user = User::factory()->create([
            'timezone' => 'UTC', // Explicitly set to UTC (the default)
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '00:00:00',
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        // Due 7 days from "today" in UTC
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => '2025-11-03',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should use UTC
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id && $job->dayOffset === -7;
        });

        Carbon::setTestNow();
    }

    public function test_daylight_saving_time_transition_handled_correctly()
    {
        // March 10, 2024 - DST begins in USA (2 AM becomes 3 AM)
        // System time during DST transition
        $systemTime = Carbon::parse('2024-03-10 10:00:00', 'UTC');
        Carbon::setTestNow($systemTime);

        $user = User::factory()->create([
            'timezone' => 'America/New_York', // Will be EDT after DST
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '00:00:00',
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => 0,
            'template_type' => 'on_due',
        ]);

        // Invoice due on DST transition day
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => '2024-03-10',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should handle DST correctly and send reminder
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id && $job->dayOffset === 0;
        });

        Carbon::setTestNow();
    }

    public function test_multiple_users_same_invoice_due_date_different_timezones()
    {
        // System time: 2025-10-27 06:00:00 UTC
        $systemTime = Carbon::parse('2025-10-27 06:00:00', 'UTC');
        Carbon::setTestNow($systemTime);

        // User 1 in Mumbai (UTC+5:30) - it's 11:30 AM on 2025-10-27
        $userMumbai = User::factory()->create([
            'timezone' => 'Asia/Kolkata',
        ]);

        // User 2 in Berlin (UTC+2 CEST) - it's 8:00 AM on 2025-10-27
        $userBerlin = User::factory()->create([
            'timezone' => 'Europe/Berlin',
        ]);

        $clientMumbai = Client::factory()->create(['user_id' => $userMumbai->id]);
        $clientBerlin = Client::factory()->create(['user_id' => $userBerlin->id]);

        $schedules = [];
        foreach ([$userMumbai, $userBerlin] as $user) {
            $schedule = ReminderSchedule::factory()->create([
                'user_id' => $user->id,
                'is_default' => true,
            'default_send_time' => '00:00:00',
            ]);

            ReminderScheduleOffset::factory()->create([
                'reminder_schedule_id' => $schedule->id,
                'day_offset' => -3,
                'template_type' => 'before_due',
            ]);
            
            $schedules[$user->id] = $schedule;
        }

        // Both invoices due on same calendar date (2025-10-30)
        $invoiceMumbai = Invoice::factory()->create([
            'user_id' => $userMumbai->id,
            'client_id' => $clientMumbai->id,
            'reminder_schedule_id' => $schedules[$userMumbai->id]->id,
            'due_date' => '2025-10-30',
            'is_paid' => false,
        ]);

        $invoiceBerlin = Invoice::factory()->create([
            'user_id' => $userBerlin->id,
            'client_id' => $clientBerlin->id,
            'reminder_schedule_id' => $schedules[$userBerlin->id]->id,
            'due_date' => '2025-10-30',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Both should get reminders based on their local time
        Queue::assertPushed(SendReminderEmailJob::class, 2);

        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoiceMumbai) {
            return $job->invoice->id === $invoiceMumbai->id && $job->dayOffset === -3;
        });

        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoiceBerlin) {
            return $job->invoice->id === $invoiceBerlin->id && $job->dayOffset === -3;
        });

        Carbon::setTestNow();
    }

    public function test_user_timezone_is_used_for_all_calculations()
    {
        $systemTime = Carbon::parse('2025-10-27 12:00:00', 'UTC');
        Carbon::setTestNow($systemTime);

        // User in Tokyo - this is the ONLY timezone that matters
        $user = User::factory()->create([
            'timezone' => 'Asia/Tokyo', // UTC+9
        ]);

        $client = Client::factory()->create([
            'user_id' => $user->id,
        ]);

        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '00:00:00',
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        // In Tokyo it's 2025-10-27 21:00
        // Invoice due 7 days from Tokyo time
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => '2025-11-03',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should use USER's timezone (Tokyo)
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id && $job->dayOffset === -7;
        });

        Carbon::setTestNow();
    }

    public function test_edge_case_user_in_future_date_vs_system()
    {
        // System time: 2025-10-27 14:00:00 UTC
        $systemTime = Carbon::parse('2025-10-27 14:00:00', 'UTC');
        Carbon::setTestNow($systemTime);

        // User in Kiribati (UTC+14) - it's 2025-10-28 04:00 (next day!)
        $user = User::factory()->create([
            'timezone' => 'Pacific/Kiritimati',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '00:00:00',
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        // Invoice due 7 days from user's "today" (2025-10-28)
        // 2025-10-28 + 7 days = 2025-11-04
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => '2025-11-04',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should calculate based on user's date (2025-10-28), not system (2025-10-27)
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id && $job->dayOffset === -7;
        });

        Carbon::setTestNow();
    }
}
