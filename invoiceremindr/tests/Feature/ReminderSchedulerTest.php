<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\ReminderSchedule;
use App\Models\ReminderScheduleOffset;
use App\Models\EmailTemplate;
use App\Models\InvoiceReminderSent;
use App\Jobs\SendReminderEmailJob;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ReminderSchedulerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        Queue::fake();
    }

    public function test_reminder_command_processes_unpaid_invoices()
    {
        $user = User::factory()->create();
        $client = Client::factory()->create(['user_id' => $user->id]);
        
        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => now()->addDays(7),
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id;
        });
    }

    public function test_reminder_command_skips_paid_invoices()
    {
        $user = User::factory()->create();
        $client = Client::factory()->create(['user_id' => $user->id]);
        
        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => now()->addDays(7),
            'is_paid' => true,
        ]);

        $this->artisan('reminders:send');

        Queue::assertNotPushed(SendReminderEmailJob::class);
    }

    public function test_reminder_command_skips_already_sent_reminders()
    {
        $user = User::factory()->create();
        $client = Client::factory()->create(['user_id' => $user->id]);
        
        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => now()->addDays(7),
            'is_paid' => false,
        ]);

        // Mark reminder as already sent
        InvoiceReminderSent::factory()->create([
            'invoice_id' => $invoice->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        $this->artisan('reminders:send');

        Queue::assertNotPushed(SendReminderEmailJob::class);
    }

    public function test_reminder_command_uses_invoice_specific_schedule()
    {
        $user = User::factory()->create();
        $client = Client::factory()->create(['user_id' => $user->id]);
        
        $defaultSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
        ]);

        $invoiceSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => false,
        ]);

        // Only invoice schedule has the offset
        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $invoiceSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $invoiceSchedule->id,
            'due_date' => now()->addDays(7),
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id;
        });
    }

    public function test_reminder_command_uses_default_schedule_when_no_invoice_schedule()
    {
        $user = User::factory()->create();
        $client = Client::factory()->create(['user_id' => $user->id]);
        
        $defaultSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $defaultSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => null, // No specific schedule
            'due_date' => now()->addDays(7),
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id;
        });
    }

    public function test_reminder_command_skips_invoices_without_schedule()
    {
        $user = User::factory()->create();
        $client = Client::factory()->create(['user_id' => $user->id]);

        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => null,
            'due_date' => now()->addDays(7),
            'is_paid' => false,
        ]);

        // No default schedule exists

        $this->artisan('reminders:send');

        Queue::assertNotPushed(SendReminderEmailJob::class);
    }

    public function test_reminder_command_calculates_correct_day_offset()
    {
        $user = User::factory()->create();
        $client = Client::factory()->create(['user_id' => $user->id]);
        
        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        // Invoice due in 7 days (should trigger -7 offset)
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => now()->addDays(7),
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id && $job->dayOffset === -7;
        });
    }

    public function test_reminder_command_handles_overdue_invoices()
    {
        $user = User::factory()->create();
        $client = Client::factory()->create(['user_id' => $user->id]);
        
        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => 7,
            'template_type' => 'overdue',
        ]);

        // Invoice overdue by 7 days
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => now()->subDays(7),
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id && $job->dayOffset === 7;
        });
    }

    public function test_reminder_command_handles_due_today_invoices()
    {
        $user = User::factory()->create();
        $client = Client::factory()->create(['user_id' => $user->id]);
        
        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => 0,
            'template_type' => 'on_due',
        ]);

        // Invoice due today
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => now()->toDateString(),
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id && $job->dayOffset === 0;
        });
    }

    public function test_reminder_command_skips_invoices_without_matching_offset()
    {
        $user = User::factory()->create();
        $client = Client::factory()->create(['user_id' => $user->id]);
        
        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
        ]);

        // Only has -7 offset, but invoice is due in 3 days
        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => now()->addDays(3),
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        Queue::assertNotPushed(SendReminderEmailJob::class);
    }

    public function test_reminder_command_outputs_progress()
    {
        $user = User::factory()->create();
        $client = Client::factory()->create(['user_id' => $user->id]);
        
        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
        ]);

        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        Invoice::factory()->count(3)->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => now()->addDays(7),
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send')
             ->expectsOutput('Starting reminder email process...')
             ->expectsOutput('Processed 3 invoices, queued 3 reminders');
    }
}
