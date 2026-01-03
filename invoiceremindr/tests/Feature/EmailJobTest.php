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

    public function test_send_reminder_email_job_works_without_smtp_settings()
    {
        // With platform email, SMTP settings are no longer required
        Mail::fake();

        $user = User::factory()->create([
            'smtp_host' => null, // No SMTP settings needed
            'email' => 'user@example.com',
            'name' => 'Test User',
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

        $job = new SendReminderEmailJob($invoice, -7, 'before_due');
        $job->handle();

        // Email should be sent with platform email and Reply-To set to user's email
        Mail::assertSent(\App\Mail\InvoiceReminder::class, function ($mail) use ($user) {
            return $mail->replyToAddress === $user->email
                && $mail->replyToName === $user->name;
        });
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

    public function test_multiple_reminders_for_same_invoice_different_offsets()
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

        // Send reminders at different offsets
        $job1 = new SendReminderEmailJob($invoice, -14, 'before_due', false);
        $job1->handle();

        $job2 = new SendReminderEmailJob($invoice, -7, 'before_due', false);
        $job2->handle();

        $job3 = new SendReminderEmailJob($invoice, -3, 'before_due', false);
        $job3->handle();

        // All three should be sent and logged
        $reminders = InvoiceReminderSent::where('invoice_id', $invoice->id)->get();
        $this->assertCount(3, $reminders);
        
        $offsets = $reminders->pluck('day_offset')->toArray();
        $this->assertContains(-14, $offsets);
        $this->assertContains(-7, $offsets);
        $this->assertContains(-3, $offsets);
    }

    public function test_test_email_does_not_create_database_records()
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
            'subject' => 'Test Email',
            'body' => 'This is a test.',
        ]);

        // Send test email
        $job = new SendReminderEmailJob($invoice, -7, 'before_due', false, true);
        $job->handle();

        // Email should be sent
        Mail::assertSent(\App\Mail\InvoiceReminder::class);

        // But no database records should be created
        $this->assertDatabaseCount('invoice_reminders_sent', 0);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_email_template_language_fallback()
    {
        Mail::fake();
        
        $user = User::factory()->create([
            'smtp_host' => 'smtp.test.com',
            'smtp_port' => 587,
            'smtp_username' => 'test@test.com',
            'smtp_password' => 'password',
            'smtp_encryption' => 'tls',
            'language' => 'en',
        ]);
        $client = Client::factory()->create([
            'user_id' => $user->id,
            'language' => 'de', // German client
        ]);
        $invoice = Invoice::factory()->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
        ]);

        // Only create English template (no German template)
        EmailTemplate::factory()->create([
            'user_id' => $user->id,
            'language' => 'en',
            'template_type' => 'before_due',
            'subject' => 'Payment Reminder (EN)',
            'body' => 'This is English template.',
        ]);

        // Should fallback to English template
        $job = new SendReminderEmailJob($invoice, -7, 'before_due', false);
        $job->handle();

        $reminder = InvoiceReminderSent::where('invoice_id', $invoice->id)->first();
        $this->assertNotNull($reminder);
        $this->assertEquals('Payment Reminder (EN)', $reminder->subject);
    }

    public function test_concurrent_manual_reminders_all_logged()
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
            'subject' => 'Payment Overdue',
            'body' => 'Invoice {{invoice_number}} is overdue.',
        ]);

        // Send multiple manual reminders at same offset
        for ($i = 0; $i < 3; $i++) {
            $job = new SendReminderEmailJob($invoice, 5, 'overdue', true);
            $job->handle();
        }

        // All three manual reminders should be logged
        $reminders = InvoiceReminderSent::where('invoice_id', $invoice->id)
            ->where('is_manual', true)
            ->get();
        $this->assertCount(3, $reminders);
    }

    public function test_different_template_types_use_correct_templates()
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

        // Create templates for each type
        EmailTemplate::factory()->create([
            'user_id' => $user->id,
            'language' => $user->language,
            'template_type' => 'before_due',
            'subject' => 'BEFORE DUE',
            'body' => 'Before due template.',
        ]);
        
        EmailTemplate::factory()->create([
            'user_id' => $user->id,
            'language' => $user->language,
            'template_type' => 'on_due',
            'subject' => 'ON DUE',
            'body' => 'On due template.',
        ]);
        
        EmailTemplate::factory()->create([
            'user_id' => $user->id,
            'language' => $user->language,
            'template_type' => 'overdue',
            'subject' => 'OVERDUE',
            'body' => 'Overdue template.',
        ]);

        // Test each template type
        $job1 = new SendReminderEmailJob($invoice, -7, 'before_due', false);
        $job1->handle();
        
        $job2 = new SendReminderEmailJob($invoice, 0, 'on_due', false);
        $job2->handle();
        
        $job3 = new SendReminderEmailJob($invoice, 7, 'overdue', false);
        $job3->handle();

        $reminders = InvoiceReminderSent::where('invoice_id', $invoice->id)->get();
        $this->assertCount(3, $reminders);

        $beforeDue = $reminders->where('template_type', 'before_due')->first();
        $this->assertEquals('BEFORE DUE', $beforeDue->subject);

        $onDue = $reminders->where('template_type', 'on_due')->first();
        $this->assertEquals('ON DUE', $onDue->subject);

        $overdue = $reminders->where('template_type', 'overdue')->first();
        $this->assertEquals('OVERDUE', $overdue->subject);
    }

    public function test_reply_to_uses_user_email()
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'user@example.com',
            'name' => 'John Doe',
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

        $job = new SendReminderEmailJob($invoice, -7, 'before_due', false);
        $job->handle();

        // Reply-To should use the user's email (not SMTP settings)
        Mail::assertSent(\App\Mail\InvoiceReminder::class, function ($mail) use ($user) {
            return $mail->replyToAddress === $user->email
                && $mail->replyToName === $user->name;
        });
    }

    public function test_failed_test_email_does_not_create_database_records()
    {
        Mail::fake();
        Mail::shouldReceive('to')->andThrow(new \Exception('SMTP error'));
        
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
            'subject' => 'Test Email',
            'body' => 'This is a test.',
        ]);

        // Send test email that fails
        $job = new SendReminderEmailJob($invoice, -7, 'before_due', false, true);
        
        try {
            $job->handle();
        } catch (\Exception $e) {
            // Expected to fail
        }

        // No database records should be created even on failure
        $this->assertDatabaseCount('invoice_reminders_sent', 0);
        $this->assertDatabaseCount('audit_logs', 0);
    }
}
