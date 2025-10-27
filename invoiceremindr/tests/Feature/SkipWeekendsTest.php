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

class SkipWeekendsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Queue::fake();
    }

    public function test_reminder_scheduled_for_saturday_skips_to_monday()
    {
        // Saturday, November 1, 2025 at 10:00 UTC
        $systemTime = Carbon::parse('2025-11-01 10:00:00', 'UTC'); // Saturday
        Carbon::setTestNow($systemTime);

        $user = User::factory()->create([
            'timezone' => 'UTC',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '00:00:00',
            'skip_weekends' => true,
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        // Invoice due 7 days from Saturday (would normally trigger today)
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => '2025-11-08',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should NOT queue on Saturday (will be queued on Monday instead)
        Queue::assertNotPushed(SendReminderEmailJob::class);

        Carbon::setTestNow();
    }

    public function test_reminder_sends_on_monday_after_skipped_saturday()
    {
        // Monday, November 3, 2025 at 10:00 UTC
        $systemTime = Carbon::parse('2025-11-03 10:00:00', 'UTC'); // Monday
        Carbon::setTestNow($systemTime);

        $user = User::factory()->create([
            'timezone' => 'UTC',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '00:00:00',
            'skip_weekends' => true,
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        // Invoice due on 2025-11-08 (Saturday)
        // Reminder was supposed to go on 2025-11-01 (7 days before, Saturday)
        // But was skipped, so should send on Monday (2025-11-03)
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => '2025-11-08',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should queue on Monday for the Saturday reminder
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id;
        });

        Carbon::setTestNow();
    }

    public function test_reminder_scheduled_for_sunday_skips_to_monday()
    {
        // Sunday, November 2, 2025 at 10:00 UTC
        $systemTime = Carbon::parse('2025-11-02 10:00:00', 'UTC'); // Sunday
        Carbon::setTestNow($systemTime);

        $user = User::factory()->create([
            'timezone' => 'UTC',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '00:00:00',
            'skip_weekends' => true,
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        // Invoice due 7 days from Sunday
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => '2025-11-09',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should NOT queue on Sunday
        Queue::assertNotPushed(SendReminderEmailJob::class);

        Carbon::setTestNow();
    }

    public function test_reminder_scheduled_for_friday_sends_normally()
    {
        // Friday, October 31, 2025 at 10:00 UTC
        $systemTime = Carbon::parse('2025-10-31 10:00:00', 'UTC'); // Friday
        Carbon::setTestNow($systemTime);

        $user = User::factory()->create([
            'timezone' => 'UTC',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '00:00:00',
            'skip_weekends' => true,
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        // Invoice due 7 days from Friday
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => '2025-11-07',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should queue on Friday (not a weekend)
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id;
        });

        Carbon::setTestNow();
    }

    public function test_reminder_sends_on_weekend_when_skip_weekends_is_false()
    {
        // Saturday, November 1, 2025 at 10:00 UTC
        $systemTime = Carbon::parse('2025-11-01 10:00:00', 'UTC'); // Saturday
        Carbon::setTestNow($systemTime);

        $user = User::factory()->create([
            'timezone' => 'UTC',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '00:00:00',
            'skip_weekends' => false, // Do NOT skip weekends
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        // Invoice due 7 days from Saturday
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => '2025-11-08',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should queue on Saturday because skip_weekends is false
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id;
        });

        Carbon::setTestNow();
    }

    public function test_weekend_skipping_respects_user_timezone()
    {
        // Friday, October 31, 2025 at 23:00 UTC
        // In Tokyo (UTC+9), this is Saturday morning
        $systemTime = Carbon::parse('2025-10-31 23:00:00', 'UTC');
        Carbon::setTestNow($systemTime);

        $user = User::factory()->create([
            'timezone' => 'Asia/Tokyo', // UTC+9
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '00:00:00',
            'skip_weekends' => true,
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        // Invoice due 7 days from Saturday in Tokyo
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => '2025-11-08',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should NOT queue because it's Saturday in user's timezone (Tokyo)
        Queue::assertNotPushed(SendReminderEmailJob::class);

        Carbon::setTestNow();
    }

    public function test_monday_in_user_timezone_sends_skipped_weekend_reminder()
    {
        // Sunday, November 2, 2025 at 15:00 UTC
        // In Tokyo (UTC+9), this is Monday morning (00:00)
        $systemTime = Carbon::parse('2025-11-02 15:00:00', 'UTC');
        Carbon::setTestNow($systemTime);

        $user = User::factory()->create([
            'timezone' => 'Asia/Tokyo', // UTC+9
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '00:00:00',
            'skip_weekends' => true,
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        // Invoice due on November 8 (Saturday in Tokyo)
        // Reminder should have been sent on November 1 (Saturday)
        // Skipped, so sends on Monday November 3
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => '2025-11-08',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should queue because it's Monday in user's timezone (Tokyo)
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id;
        });

        Carbon::setTestNow();
    }

    public function test_overdue_reminder_on_weekend_skips_to_monday()
    {
        // Saturday, November 1, 2025 at 10:00 UTC
        $systemTime = Carbon::parse('2025-11-01 10:00:00', 'UTC'); // Saturday
        Carbon::setTestNow($systemTime);

        $user = User::factory()->create([
            'timezone' => 'UTC',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '00:00:00',
            'skip_weekends' => true,
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => 3, // 3 days overdue
            'template_type' => 'overdue',
        ]);

        // Invoice was due on October 29 (Wednesday), 3 days ago
        // Overdue reminder would trigger on Saturday
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => '2025-10-29',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should NOT queue on Saturday
        Queue::assertNotPushed(SendReminderEmailJob::class);

        Carbon::setTestNow();
    }

    public function test_on_due_reminder_on_weekend_skips_to_monday()
    {
        // Saturday, November 1, 2025 at 10:00 UTC
        $systemTime = Carbon::parse('2025-11-01 10:00:00', 'UTC'); // Saturday
        Carbon::setTestNow($systemTime);

        $user = User::factory()->create([
            'timezone' => 'UTC',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '00:00:00',
            'skip_weekends' => true,
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => 0, // Due today
            'template_type' => 'on_due',
        ]);

        // Invoice due today (Saturday)
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => '2025-11-01',
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should NOT queue on Saturday
        Queue::assertNotPushed(SendReminderEmailJob::class);

        Carbon::setTestNow();
    }

    public function test_multiple_invoices_some_weekend_some_weekday()
    {
        // Friday, October 31, 2025 at 10:00 UTC
        $systemTime = Carbon::parse('2025-10-31 10:00:00', 'UTC'); // Friday
        Carbon::setTestNow($systemTime);

        $user = User::factory()->create([
            'timezone' => 'UTC',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);

        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'default_send_time' => '00:00:00',
            'skip_weekends' => true,
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        // Invoice 1: Due on Friday (7 days from today = November 7, Friday)
        $invoice1 = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => '2025-11-07', // Friday
            'is_paid' => false,
        ]);

        // Invoice 2: Due on Saturday (7 days from tomorrow = November 8, Saturday)
        // Won't trigger today
        $invoice2 = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => '2025-11-08', // Saturday
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Only invoice1 should queue (Friday is not a weekend)
        Queue::assertPushed(SendReminderEmailJob::class, 1);
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice1) {
            return $job->invoice->id === $invoice1->id;
        });

        Carbon::setTestNow();
    }
}
