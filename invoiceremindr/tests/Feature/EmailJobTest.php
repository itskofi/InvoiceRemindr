<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\ReminderSchedule;
use App\Models\ReminderScheduleOffset;
use App\Models\EmailTemplate;
use App\Models\InvoiceReminderSent;
use App\Models\AuditLog;
use App\Jobs\SendReminderEmailJob;
use App\Services\TemplateRendererService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class EmailJobTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
    }

    public function test_send_reminder_email_job_sends_email()
    {
        $user = User::factory()->create([
            'smtp_host' => 'smtp.test.com',
            'smtp_port' => 587,
            'smtp_username' => 'test@test.com',
            'smtp_password' => 'password',
            'smtp_encryption' => 'tls',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);
        
        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $user->id,
            'is_default' => true,
        ]);

        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'reminder_schedule_id' => $reminderSchedule->id,
            'invoice_number' => 'INV-2024-001',
            'amount' => 1500.00,
            'currency' => 'EUR',
            'due_date' => now()->addDays(7),
            'is_paid' => false,
        ]);

        $emailTemplate = EmailTemplate::factory()->create([
            'user_id' => $user->id,
            'language' => $user->language,
            'template_type' => 'before_due',
            'subject' => 'Payment Reminder: {{invoice_number}}',
            'body' => 'Dear {{client_name}}, your invoice {{invoice_number}} for {{amount}} {{currency}} is due on {{due_date}}.',
        ]);

        $job = new SendReminderEmailJob($invoice, -7, 'before_due');
        $job->handle();

        Mail::assertSent(\App\Mail\InvoiceReminder::class, function ($mail) use ($client) {
            return $mail->hasTo($client->email);
        });

        $this->assertDatabaseHas('invoice_reminders_sent', [
            'invoice_id' => $invoice->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
            'status' => 'sent',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'loggable_type' => 'invoice',
            'loggable_id' => $invoice->id,
            'action' => 'email_sent',
        ]);
    }

    public function test_send_reminder_email_job_skips_if_already_sent()
    {
        $user = User::factory()->create();
        $client = Client::factory()->create(['user_id' => $user->id]);
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
        ]);

        // Mark reminder as already sent
        InvoiceReminderSent::factory()->create([
            'invoice_id' => $invoice->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
        ]);

        $job = new SendReminderEmailJob($invoice, -7, 'before_due');
        $job->handle();

        Mail::assertNothingSent();
    }

    public function test_send_reminder_email_job_handles_missing_smtp_settings()
    {
        $user = User::factory()->create([
            'smtp_host' => null, // Missing SMTP settings
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
        ]);

        $job = new SendReminderEmailJob($invoice, -7, 'before_due');
        
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('User has not configured SMTP settings');
        
        $job->handle();
    }

    public function test_send_reminder_email_job_handles_missing_template()
    {
        $user = User::factory()->create([
            'smtp_host' => 'smtp.test.com',
            'smtp_port' => 587,
            'smtp_username' => 'test@test.com',
            'smtp_password' => 'password',
            'smtp_encryption' => 'tls',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
        ]);

        // No email template exists

        $job = new SendReminderEmailJob($invoice, -7, 'before_due');
        
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('No email template found for type: before_due');
        
        $job->handle();
    }

    public function test_send_reminder_email_job_logs_failure_on_exception()
    {
        $user = User::factory()->create([
            'smtp_host' => 'smtp.test.com',
            'smtp_port' => 587,
            'smtp_username' => 'test@test.com',
            'smtp_password' => 'password',
            'smtp_encryption' => 'tls',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
        ]);

        // Mock Mail to throw exception
        Mail::shouldReceive('to')
            ->andThrow(new \Exception('SMTP connection failed'));

        $job = new SendReminderEmailJob($invoice, -7, 'before_due');
        
        try {
            $job->handle();
        } catch (\Exception $e) {
            // Expected to throw
        }

        $this->assertDatabaseHas('invoice_reminders_sent', [
            'invoice_id' => $invoice->id,
            'day_offset' => -7,
            'template_type' => 'before_due',
            'status' => 'failed',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'loggable_type' => 'invoice',
            'loggable_id' => $invoice->id,
            'action' => 'email_failed',
        ]);
    }

    public function test_send_reminder_email_job_uses_user_custom_template()
    {
        $user = User::factory()->create([
            'smtp_host' => 'smtp.test.com',
            'smtp_port' => 587,
            'smtp_username' => 'test@test.com',
            'smtp_password' => 'password',
            'smtp_encryption' => 'tls',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
        ]);

        // Create user's custom template
        $customTemplate = EmailTemplate::factory()->create([
            'user_id' => $user->id,
            'language' => $user->language,
            'template_type' => 'before_due',
            'subject' => 'Custom Subject: {{invoice_number}}',
            'body' => 'Custom body for {{client_name}}',
        ]);

        $job = new SendReminderEmailJob($invoice, -7, 'before_due');
        $job->handle();

        $this->assertDatabaseHas('invoice_reminders_sent', [
            'invoice_id' => $invoice->id,
            'subject' => 'Custom Subject: ' . $invoice->invoice_number,
            'body' => 'Custom body for ' . $client->name,
        ]);
    }

    public function test_send_reminder_email_job_falls_back_to_system_template()
    {
        $user = User::factory()->create([
            'smtp_host' => 'smtp.test.com',
            'smtp_port' => 587,
            'smtp_username' => 'test@test.com',
            'smtp_password' => 'password',
            'smtp_encryption' => 'tls',
        ]);

        $client = Client::factory()->create(['user_id' => $user->id]);
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
        ]);

        // Create system default template (user_id = null)
        $systemTemplate = EmailTemplate::factory()->create([
            'user_id' => null,
            'language' => $user->language,
            'template_type' => 'before_due',
            'subject' => 'System Subject: {{invoice_number}}',
            'body' => 'System body for {{client_name}}',
        ]);

        $job = new SendReminderEmailJob($invoice, -7, 'before_due');
        $job->handle();

        $this->assertDatabaseHas('invoice_reminders_sent', [
            'invoice_id' => $invoice->id,
            'subject' => 'System Subject: ' . $invoice->invoice_number,
            'body' => 'System body for ' . $client->name,
        ]);
    }

    public function test_send_reminder_email_job_renders_template_placeholders()
    {
        $user = User::factory()->create([
            'smtp_host' => 'smtp.test.com',
            'smtp_port' => 587,
            'smtp_username' => 'test@test.com',
            'smtp_password' => 'password',
            'smtp_encryption' => 'tls',
        ]);

        $client = Client::factory()->create([
            'user_id' => $user->id,
            'name' => 'John Doe',
        ]);

        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'invoice_number' => 'INV-2024-001',
            'amount' => 1500.00,
            'currency' => 'EUR',
            'due_date' => now()->addDays(7),
        ]);

        $emailTemplate = EmailTemplate::factory()->create([
            'user_id' => $user->id,
            'language' => $user->language,
            'template_type' => 'before_due',
            'subject' => 'Reminder: {{invoice_number}} - {{amount}} {{currency}}',
            'body' => 'Dear {{client_name}}, invoice {{invoice_number}} for {{amount}} {{currency}} is due on {{due_date}}.',
        ]);

        $job = new SendReminderEmailJob($invoice, -7, 'before_due');
        $job->handle();

        $reminder = InvoiceReminderSent::where('invoice_id', $invoice->id)->first();
        
        $this->assertEquals('Reminder: INV-2024-001 - 1,500.00 EUR', $reminder->subject);
        $this->assertStringContainsString('Dear John Doe', $reminder->body);
        $this->assertStringContainsString('INV-2024-001', $reminder->body);
        $this->assertStringContainsString('1,500.00 EUR', $reminder->body);
    }

    public function test_send_reminder_email_job_has_retry_configuration()
    {
        $job = new SendReminderEmailJob(
            Invoice::factory()->make(),
            -7,
            'before_due'
        );

        $this->assertEquals(3, $job->tries);
        $this->assertEquals([60, 300, 900], $job->backoff);
    }

    public function test_manual_reminder_creates_history_even_with_duplicates()
    {
        Mail::fake();
        
        $user = User::factory()->create([
            'smtp_host' => 'smtp.test.com',
            'smtp_port' => 587,
            'smtp_username' => 'test@test.com',
            'smtp_password' => 'password',
            'smtp_encryption' => 'tls',
        ]);
        $client = Client::factory()->create(['user_id' => $user->id]);
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
        ]);

        EmailTemplate::factory()->create([
            'user_id' => $user->id,
            'language' => $user->language,
            'template_type' => 'overdue',
            'subject' => 'Payment Reminder',
            'body' => 'Invoice {{invoice_number}} is overdue.',
        ]);

        // Send automatic reminder first (positive offset = overdue)
        $job1 = new SendReminderEmailJob($invoice, 3, 'overdue', false);
        $job1->handle();

        // Send manual reminder with same offset (should not be skipped)
        $job2 = new SendReminderEmailJob($invoice, 3, 'overdue', true);
        $job2->handle();

        // Both reminders should be in history
        $reminders = InvoiceReminderSent::where('invoice_id', $invoice->id)->get();
        $this->assertCount(2, $reminders);

        // First should be automatic
        $this->assertFalse($reminders[0]->is_manual);
        $this->assertEquals('Automatic reminder - 3 days overdue', $reminders[0]->reminder_description);

        // Second should be manual
        $this->assertTrue($reminders[1]->is_manual);
        $this->assertEquals('Manual reminder - 3 days overdue', $reminders[1]->reminder_description);
    }

    public function test_reminder_description_formats_correctly()
    {
        Mail::fake();
        
        $user = User::factory()->create([
            'smtp_host' => 'smtp.test.com',
            'smtp_port' => 587,
            'smtp_username' => 'test@test.com',
            'smtp_password' => 'password',
            'smtp_encryption' => 'tls',
        ]);
        $client = Client::factory()->create(['user_id' => $user->id]);
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
        ]);

        EmailTemplate::factory()->create([
            'user_id' => $user->id,
            'language' => $user->language,
            'template_type' => 'before_due',
            'subject' => 'Payment Reminder',
            'body' => 'Invoice {{invoice_number}}.',
        ]);
        
        EmailTemplate::factory()->create([
            'user_id' => $user->id,
            'language' => $user->language,
            'template_type' => 'on_due',
            'subject' => 'Payment Due Today',
            'body' => 'Invoice {{invoice_number}} is due today.',
        ]);
        
        EmailTemplate::factory()->create([
            'user_id' => $user->id,
            'language' => $user->language,
            'template_type' => 'overdue',
            'subject' => 'Payment Overdue',
            'body' => 'Invoice {{invoice_number}} is overdue.',
        ]);

        // Test before due date (negative offset = before due)
        $jobBefore = new SendReminderEmailJob($invoice, -7, 'before_due', false);
        $jobBefore->handle();
        $reminder = InvoiceReminderSent::where('invoice_id', $invoice->id)->where('day_offset', -7)->first();
        $this->assertEquals('Automatic reminder - 7 days before due date', $reminder->reminder_description);

        // Test on due date
        $jobOnDue = new SendReminderEmailJob($invoice, 0, 'on_due', true);
        $jobOnDue->handle();
        $reminder = InvoiceReminderSent::where('invoice_id', $invoice->id)->where('day_offset', 0)->first();
        $this->assertEquals('Manual reminder - Due today', $reminder->reminder_description);

        // Test overdue (positive offset = overdue)
        $jobOverdue = new SendReminderEmailJob($invoice, 5, 'overdue', false);
        $jobOverdue->handle();
        $reminder = InvoiceReminderSent::where('invoice_id', $invoice->id)->where('day_offset', 5)->first();
        $this->assertEquals('Automatic reminder - 5 days overdue', $reminder->reminder_description);
    }
}
