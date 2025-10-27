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

    public function test_multiple_schedules_for_different_users()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        
        $client1 = Client::factory()->create(['user_id' => $user1->id]);
        $client2 = Client::factory()->create(['user_id' => $user2->id]);
        
        // User 1 schedule: -7 days
        $schedule1 = ReminderSchedule::factory()->create([
            'user_id' => $user1->id,
            'is_default' => true,
        ]);
        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $schedule1->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        // User 2 schedule: -14 days
        $schedule2 = ReminderSchedule::factory()->create([
            'user_id' => $user2->id,
            'is_default' => true,
        ]);
        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $schedule2->id,
            'day_offset' => -14,
            'template_type' => 'before_due',
        ]);

        // Create invoices for both users
        $invoice1 = Invoice::factory()->create([
            'user_id' => $user1->id,
            'client_id' => $client1->id,
            'reminder_schedule_id' => $schedule1->id,
            'due_date' => now()->addDays(7),
            'is_paid' => false,
        ]);

        $invoice2 = Invoice::factory()->create([
            'user_id' => $user2->id,
            'client_id' => $client2->id,
            'reminder_schedule_id' => $schedule2->id,
            'due_date' => now()->addDays(14),
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // User 1's invoice should be queued (7 days before due)
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice1) {
            return $job->invoice->id === $invoice1->id && $job->dayOffset === -7;
        });

        // User 2's invoice should be queued (14 days before due)
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice2) {
            return $job->invoice->id === $invoice2->id && $job->dayOffset === -14;
        });
    }

    public function test_multiple_offsets_in_same_schedule()
    {
        $user = User::factory()->create();
        $client = Client::factory()->create(['user_id' => $user->id]);
        
        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
        ]);

        // Create multiple offsets
        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -14,
            'template_type' => 'before_due',
        ]);
        
        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);
        
        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => 0,
            'template_type' => 'on_due',
        ]);

        // Create invoice due in 7 days
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => now()->addDays(7),
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Only -7 offset should be queued (matches current date)
        Queue::assertPushed(SendReminderEmailJob::class, 1);
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id && $job->dayOffset === -7;
        });
    }

    public function test_invoice_specific_schedule_overrides_default()
    {
        $user = User::factory()->create();
        $client = Client::factory()->create(['user_id' => $user->id]);
        
        // Default schedule: -7 days
        $defaultSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
        ]);
        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $defaultSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        // Invoice-specific schedule: -14 days
        $invoiceSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => false,
        ]);
        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $invoiceSchedule->id,
            'day_offset' => -14,
            'template_type' => 'before_due',
        ]);

        // Invoice uses specific schedule, due in 14 days
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $invoiceSchedule->id,
            'due_date' => now()->addDays(14),
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should use invoice-specific schedule (-14), not default (-7)
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id && $job->dayOffset === -14;
        });
    }

    public function test_processes_all_template_types_correctly()
    {
        $user = User::factory()->create();
        $client = Client::factory()->create(['user_id' => $user->id]);
        
        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
        ]);

        // Create offsets for all template types
        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);
        
        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => 0,
            'template_type' => 'on_due',
        ]);
        
        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => 7,
            'template_type' => 'overdue',
        ]);

        // Create invoices for each scenario
        $invoiceBeforeDue = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => now()->addDays(7),
            'is_paid' => false,
        ]);

        $invoiceOnDue = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => now(),
            'is_paid' => false,
        ]);

        $invoiceOverdue = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => now()->subDays(7),
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // All three should be queued with correct template types
        Queue::assertPushed(SendReminderEmailJob::class, 3);
        
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoiceBeforeDue) {
            return $job->invoice->id === $invoiceBeforeDue->id 
                && $job->dayOffset === -7 
                && $job->templateType === 'before_due';
        });

        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoiceOnDue) {
            return $job->invoice->id === $invoiceOnDue->id 
                && $job->dayOffset === 0 
                && $job->templateType === 'on_due';
        });

        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoiceOverdue) {
            return $job->invoice->id === $invoiceOverdue->id 
                && $job->dayOffset === 7 
                && $job->templateType === 'overdue';
        });
    }

    public function test_skips_invoices_with_mismatched_template_types()
    {
        $user = User::factory()->create();
        $client = Client::factory()->create(['user_id' => $user->id]);
        
        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
        ]);

        // Schedule has offset -7 but wrong template type
        ReminderScheduleOffset::factory()->create([
            'reminder_schedule_id' => $reminderSchedule->id,
            'day_offset' => -7,
            'template_type' => 'overdue', // Wrong! Should be 'before_due'
        ]);

        // Invoice due in 7 days
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => now()->addDays(7),
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should not be queued (template type mismatch)
        Queue::assertNotPushed(SendReminderEmailJob::class);
    }

    public function test_handles_invoices_across_multiple_time_zones()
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

        // Create invoice due today (should trigger regardless of time)
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => now()->startOfDay(),
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id && $job->dayOffset === 0;
        });
    }

    public function test_batch_processing_with_many_invoices()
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

        // Create 50 invoices all due in 7 days
        $invoices = Invoice::factory()->count(50)->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => now()->addDays(7),
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // All 50 should be queued
        Queue::assertPushed(SendReminderEmailJob::class, 50);
    }

    public function test_complex_schedule_with_multiple_offsets_and_types()
    {
        $user = User::factory()->create();
        $client = Client::factory()->create(['user_id' => $user->id]);
        
        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
            'name' => 'Complex Schedule',
        ]);

        // Create a comprehensive schedule
        $offsets = [
            ['day_offset' => -30, 'template_type' => 'before_due'],
            ['day_offset' => -14, 'template_type' => 'before_due'],
            ['day_offset' => -7, 'template_type' => 'before_due'],
            ['day_offset' => -3, 'template_type' => 'before_due'],
            ['day_offset' => 0, 'template_type' => 'on_due'],
            ['day_offset' => 1, 'template_type' => 'overdue'],
            ['day_offset' => 3, 'template_type' => 'overdue'],
            ['day_offset' => 7, 'template_type' => 'overdue'],
            ['day_offset' => 14, 'template_type' => 'overdue'],
        ];

        foreach ($offsets as $offset) {
            ReminderScheduleOffset::factory()->create([
                'reminder_schedule_id' => $reminderSchedule->id,
                'day_offset' => $offset['day_offset'],
                'template_type' => $offset['template_type'],
            ]);
        }

        // Create invoice due in 14 days
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'due_date' => now()->addDays(14),
            'is_paid' => false,
        ]);

        $this->artisan('reminders:send');

        // Should queue -14 offset
        Queue::assertPushed(SendReminderEmailJob::class, function ($job) use ($invoice) {
            return $job->invoice->id === $invoice->id && $job->dayOffset === -14;
        });
    }

    public function test_no_duplicate_automatic_reminders_sent()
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

        // Run command first time
        $this->artisan('reminders:send');

        // Job should be queued once
        Queue::assertPushed(SendReminderEmailJob::class, 1);

        // Mark as sent (simulate job completion)
        InvoiceReminderSent::factory()->create([
            'invoice_id' => $invoice->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
            'is_manual' => false,
        ]);

        // Clear queue to reset count
        Queue::fake();

        // Run command second time
        $this->artisan('reminders:send');

        // Should not queue again (scheduler checks for is_manual=false)
        Queue::assertNotPushed(SendReminderEmailJob::class);
    }
}
