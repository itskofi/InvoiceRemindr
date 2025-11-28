<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\ReminderSchedule;
use App\Models\ReminderScheduleOffset;
use App\Jobs\SendReminderEmailJob;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Carbon\Carbon;
use Tests\TestCase;

class ReminderTimeCheckTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Queue::fake();
    }

    public function test_reminder_not_sent_before_default_send_time()
    {
        // Today at 08:00 UTC (before 09:00 default send time)
        $systemTime = Carbon::parse('2025-11-01 08:00:00', 'UTC');
        Carbon::setTestNow($systemTime);

        $user = User::factory()->create([
            'timezone' => 'UTC',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '09:00:00', // 9 AM
        ]);

        ReminderScheduleOffset::factory()->create([
            'send_time' => null, // Use schedule's default_send_time
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => '2025-11-08',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should NOT send before 09:00
        Queue::assertNotPushed(SendReminderEmailJob::class);

        Carbon::setTestNow();
    }

    public function test_reminder_sent_after_default_send_time()
    {
        // Today at 09:00 UTC (at default send time)
        $systemTime = Carbon::parse('2025-11-01 09:00:00', 'UTC');
        Carbon::setTestNow($systemTime);

        $user = User::factory()->create([
            'timezone' => 'UTC',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '09:00:00', // 9 AM
        ]);

        ReminderScheduleOffset::factory()->create([
            'send_time' => null, // Use schedule's default_send_time
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => '2025-11-08',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should send at or after 09:00
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id;
        });

        Carbon::setTestNow();
    }

    public function test_reminder_sent_well_after_default_send_time()
    {
        // Today at 15:00 UTC (well after 09:00 default send time)
        $systemTime = Carbon::parse('2025-11-01 15:00:00', 'UTC');
        Carbon::setTestNow($systemTime);

        $user = User::factory()->create([
            'timezone' => 'UTC',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '09:00:00', // 9 AM
        ]);

        ReminderScheduleOffset::factory()->create([
            'send_time' => null, // Use schedule's default_send_time
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => '2025-11-08',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should send when run after send time
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id;
        });

        Carbon::setTestNow();
    }





    public function test_late_night_send_time()
    {
        // Test with a late send time (23:00)
        // System: 2025-11-01 14:00:00 UTC
        // User UTC: 2025-11-01 14:00:00 (before 23:00)
        $systemTime = Carbon::parse('2025-11-01 14:00:00', 'UTC');
        Carbon::setTestNow($systemTime);

        $user = User::factory()->create([
            'timezone' => 'UTC',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $schedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '23:00:00', // 11 PM
        ]);

        ReminderScheduleOffset::factory()->create([
            'send_time' => null, // Use schedule's default_send_time
            'reminder_schedule_id' => $schedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $schedule->id,
            'due_date' => '2025-11-08',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should NOT send (it's only 14:00, before 23:00)
        Queue::assertNotPushed(SendReminderEmailJob::class);

        Carbon::setTestNow();
    }

    public function test_early_morning_send_time()
    {
        // Test with an early send time (06:00)
        // System: 2025-11-01 06:00:00 UTC
        $systemTime = Carbon::parse('2025-11-01 06:00:00', 'UTC');
        Carbon::setTestNow($systemTime);

        $user = User::factory()->create([
            'timezone' => 'UTC',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $schedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '06:00:00', // 6 AM
        ]);

        ReminderScheduleOffset::factory()->create([
            'send_time' => null, // Use schedule's default_send_time
            'reminder_schedule_id' => $schedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $schedule->id,
            'due_date' => '2025-11-08',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should send (it's exactly 06:00)
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id;
        });

        Carbon::setTestNow();
    }



    public function test_dst_transition_fall_back()
    {
        // Test during DST transition (fall back)
        // On November 2, 2025 at 2:00 AM PDT, clocks fall back to 1:00 AM PST
        
        // After DST transition: November 2, 2025 09:00:00 PST (UTC-8) = 17:00:00 UTC
        $systemTime = Carbon::parse('2025-11-02 17:00:00', 'UTC');
        Carbon::setTestNow($systemTime);

        $user = User::factory()->create([
            'timezone' => 'UTC',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $schedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '09:00:00',
        ]);

        ReminderScheduleOffset::factory()->create([
            'send_time' => null, // Use schedule's default_send_time
            'reminder_schedule_id' => $schedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $schedule->id,
            'due_date' => '2025-11-09',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should send (it's 09:00 PST in LA)
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id;
        });

        Carbon::setTestNow();
    }



    public function test_multiple_users_different_send_times()
    {
        // System time: 2025-11-01 10:00:00 UTC
        $systemTime = Carbon::parse('2025-11-01 10:00:00', 'UTC');
        Carbon::setTestNow($systemTime);

        // User 1: Send time at 09:00 (should send)
        $user1 = User::factory()->create(['timezone' => 'UTC']);
        $client1 = Client::factory()->create(['user_id' => $user1->id]);
        $schedule1 = ReminderSchedule::factory()->create([
            'user_id' => $user1->id,
            'is_default' => true,
            'default_send_time' => '09:00:00',
        ]);
        ReminderScheduleOffset::factory()->create([
            'send_time' => null, // Use schedule's default_send_time
            'reminder_schedule_id' => $schedule1->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);
        $invoice1 = Invoice::factory()->create([
            'user_id' => $user1->id,
            'client_id' => $client1->id,
            'reminder_schedule_id' => $schedule1->id,
            'due_date' => '2025-11-08',
            'is_paid' => false,
        ]);

        // User 2: Send time at 11:00 (should NOT send yet)
        $user2 = User::factory()->create(['timezone' => 'UTC']);
        $client2 = Client::factory()->create(['user_id' => $user2->id]);
        $schedule2 = ReminderSchedule::factory()->create([
            'user_id' => $user2->id,
            'is_default' => true,
            'default_send_time' => '11:00:00',
        ]);
        ReminderScheduleOffset::factory()->create([
            'send_time' => null, // Use schedule's default_send_time
            'reminder_schedule_id' => $schedule2->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);
        $invoice2 = Invoice::factory()->create([
            'user_id' => $user2->id,
            'client_id' => $client2->id,
            'reminder_schedule_id' => $schedule2->id,
            'due_date' => '2025-11-08',
            'is_paid' => false,
        ]);

        // User 3: Send time at 08:00 (should send)
        $user3 = User::factory()->create(['timezone' => 'UTC']);
        $client3 = Client::factory()->create(['user_id' => $user3->id]);
        $schedule3 = ReminderSchedule::factory()->create([
            'user_id' => $user3->id,
            'is_default' => true,
            'default_send_time' => '08:00:00',
        ]);
        ReminderScheduleOffset::factory()->create([
            'send_time' => null, // Use schedule's default_send_time
            'reminder_schedule_id' => $schedule3->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);
        $invoice3 = Invoice::factory()->create([
            'user_id' => $user3->id,
            'client_id' => $client3->id,
            'reminder_schedule_id' => $schedule3->id,
            'due_date' => '2025-11-08',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // User 1 and 3 should send, User 2 should not
        Queue::assertPushed(SendReminderEmailJob::class, 2);
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice1) {
            return $job->invoice->id === $invoice1->id;
        });
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice3) {
            return $job->invoice->id === $invoice3->id;
        });
        Queue::assertNotPushed(SendReminderEmailJob::class, function ($job) use ($invoice2) {
            return $job->invoice->id === $invoice2->id;
        });

        Carbon::setTestNow();
    }

    public function test_send_time_with_weekend_skipping()
    {
        // Saturday at 10:00 UTC
        $systemTime = Carbon::parse('2025-11-01 10:00:00', 'UTC'); // Saturday
        Carbon::setTestNow($systemTime);

        $user = User::factory()->create([
            'timezone' => 'UTC',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $schedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '09:00:00',
            'skip_weekends' => true,
        ]);

        ReminderScheduleOffset::factory()->create([
            'send_time' => null, // Use schedule's default_send_time
            'reminder_schedule_id' => $schedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $schedule->id,
            'due_date' => '2025-11-08',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should NOT send (weekend + after send time, but weekends are skipped)
        Queue::assertNotPushed(SendReminderEmailJob::class);

        Carbon::setTestNow();
    }

    public function test_monday_catchup_respects_send_time()
    {
        // Monday at 08:00 UTC (before 09:00 send time)
        $systemTime = Carbon::parse('2025-11-03 08:00:00', 'UTC'); // Monday
        Carbon::setTestNow($systemTime);

        $user = User::factory()->create([
            'timezone' => 'UTC',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $schedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '09:00:00',
            'skip_weekends' => true,
        ]);

        ReminderScheduleOffset::factory()->create([
            'send_time' => null, // Use schedule's default_send_time
            'reminder_schedule_id' => $schedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        // Invoice due on Saturday, reminder was supposed to go on Saturday (skipped)
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $schedule->id,
            'due_date' => '2025-11-08',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should NOT send (it's Monday but before send time)
        Queue::assertNotPushed(SendReminderEmailJob::class);

        Carbon::setTestNow();
    }

    public function test_exact_send_time_boundary()
    {
        // Test at exactly the send time (09:00:00)
        $systemTime = Carbon::parse('2025-11-01 09:00:00', 'UTC');
        Carbon::setTestNow($systemTime);

        $user = User::factory()->create([
            'timezone' => 'UTC',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $schedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '09:00:00',
        ]);

        ReminderScheduleOffset::factory()->create([
            'send_time' => null, // Use schedule's default_send_time
            'reminder_schedule_id' => $schedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $schedule->id,
            'due_date' => '2025-11-08',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should send (>= send time)
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id;
        });

        Carbon::setTestNow();
    }

    public function test_one_second_before_send_time()
    {
        // Test at 08:59:59 (one second before send time)
        $systemTime = Carbon::parse('2025-11-01 08:59:59', 'UTC');
        Carbon::setTestNow($systemTime);

        $user = User::factory()->create([
            'timezone' => 'UTC',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $schedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '09:00:00',
        ]);

        ReminderScheduleOffset::factory()->create([
            'send_time' => null, // Use schedule's default_send_time
            'reminder_schedule_id' => $schedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $schedule->id,
            'due_date' => '2025-11-08',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should NOT send (before send time)
        Queue::assertNotPushed(SendReminderEmailJob::class);

        Carbon::setTestNow();
    }
}
