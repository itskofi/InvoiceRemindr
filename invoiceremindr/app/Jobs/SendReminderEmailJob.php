<?php

namespace App\Jobs;

use App\Mail\InvoiceReminder;
use App\Models\Invoice;
use App\Models\InvoiceReminderSent;
use App\Models\EmailTemplate;
use App\Models\AuditLog;
use App\Services\TemplateRendererService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendReminderEmailJob implements ShouldQueue
{
    use Queueable;

    public $tries = 3;
    public $backoff = [60, 300, 900]; // 1 min, 5 min, 15 min

    public $invoice;
    public $dayOffset;
    public $templateType;
    public $isManual;
    public $isTest;

    /**
     * Create a new job instance.
     */
    public function __construct(Invoice $invoice, int $dayOffset, string $templateType, bool $isManual = false, bool $isTest = false)
    {
        $this->invoice = $invoice;
        $this->dayOffset = $dayOffset;
        $this->templateType = $templateType;
        $this->isManual = $isManual;
        $this->isTest = $isTest;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Check if reminder already sent (idempotency) - skip for manual reminders and test emails
            if (!$this->isManual && !$this->isTest) {
                $existingReminder = InvoiceReminderSent::where('invoice_id', $this->invoice->id)
                    ->where('day_offset', $this->dayOffset)
                    ->first();

                if ($existingReminder) {
                    Log::info('Reminder already sent, skipping', [
                        'invoice_id' => $this->invoice->id,
                        'day_offset' => $this->dayOffset,
                    ]);
                    return;
                }
            }

            // Load user and client
            $this->invoice->load(['user', 'client']);

            // Configure mail with user's SMTP settings
            $this->configureUserMail($this->invoice->user);

            // Get email template
            $template = $this->getEmailTemplate($this->invoice->user, $this->templateType);

            if (!$template) {
                throw new \Exception("No email template found for type: {$this->templateType}");
            }

            // Render template with invoice data
            $templateRenderer = new TemplateRendererService();
            $renderedSubject = $templateRenderer->render($template->subject, $this->getTemplateData());
            $renderedBody = $templateRenderer->render($template->body, $this->getTemplateData());

            // Determine recipient
            $recipientEmail = $this->isTest ? $this->invoice->user->email : $this->invoice->client->email;

            // Send email with user's from address and name
            Mail::to($recipientEmail)->send(
                new InvoiceReminder(
                    $renderedSubject, 
                    $renderedBody,
                    $this->invoice->user->smtp_from_address ?? $this->invoice->user->email,
                    $this->invoice->user->smtp_from_name ?? $this->invoice->user->name
                )
            );

            // Don't log test emails to database
            if (!$this->isTest) {
                // Log successful reminder
                InvoiceReminderSent::create([
                    'invoice_id' => $this->invoice->id,
                    'day_offset' => $this->dayOffset,
                    'template_type' => $this->templateType,
                    'sent_at' => now(),
                    'email_to' => $this->invoice->client->email,
                    'subject' => $renderedSubject,
                    'body' => $renderedBody,
                    'status' => 'sent',
                    'is_manual' => $this->isManual,
                    'reminder_description' => $this->getReminderDescription(),
                ]);

                // Create audit log
                $this->invoice->user->auditLogs()->create([
                    'loggable_type' => 'invoice',
                    'loggable_id' => $this->invoice->id,
                    'action' => 'email_sent',
                    'metadata' => [
                        'day_offset' => $this->dayOffset,
                        'template_type' => $this->templateType,
                        'email_to' => $this->invoice->client->email,
                    ],
                ]);
            }

            Log::info($this->isTest ? 'Test email sent successfully' : 'Reminder email sent successfully', [
                'invoice_id' => $this->invoice->id,
                'day_offset' => $this->dayOffset,
                'email_to' => $this->invoice->client->email,
                'is_test' => $this->isTest,
            ]);

        } catch (\Exception $e) {
            // Don't log test email failures to database
            if (!$this->isTest) {
                // Log failed reminder
                InvoiceReminderSent::create([
                    'invoice_id' => $this->invoice->id,
                    'day_offset' => $this->dayOffset,
                    'template_type' => $this->templateType,
                    'sent_at' => now(),
                    'email_to' => $this->invoice->client->email ?? 'unknown',
                    'subject' => '',
                    'body' => '',
                    'status' => 'failed',
                    'error_message' => $e->getMessage(),
                    'is_manual' => $this->isManual,
                    'reminder_description' => $this->getReminderDescription(),
                ]);

                // Create audit log
                $this->invoice->user->auditLogs()->create([
                    'loggable_type' => 'invoice',
                    'loggable_id' => $this->invoice->id,
                    'action' => 'email_failed',
                    'metadata' => [
                        'day_offset' => $this->dayOffset,
                        'template_type' => $this->templateType,
                        'error' => $e->getMessage(),
                    ],
                ]);
            }

            Log::error($this->isTest ? 'Failed to send test email' : 'Failed to send reminder email', [
                'invoice_id' => $this->invoice->id,
                'day_offset' => $this->dayOffset,
                'error' => $e->getMessage(),
                'is_test' => $this->isTest,
            ]);

            throw $e; // Re-throw to trigger retry
        }
    }

    protected function configureUserMail($user): void
    {
        if (!$user->smtp_host) {
            if (app()->environment('local')) {
                return;
            }
            throw new \Exception('User has not configured SMTP settings');
        }

        Config::set('mail.mailers.smtp', [
            'transport' => 'smtp',
            'host' => $user->smtp_host,
            'port' => $user->smtp_port,
            'encryption' => $user->smtp_encryption,
            'username' => $user->smtp_username,
            'password' => $user->smtp_password,
            'timeout' => null,
            'auth_mode' => null,
        ]);

        // Set the "from" address and name
        Config::set('mail.from', [
            'address' => $user->smtp_from_address ?? $user->email,
            'name' => $user->smtp_from_name ?? $user->name,
        ]);
    }

    protected function getEmailTemplate($user, string $templateType): ?EmailTemplate
    {
        // Use the language you (the user) assigned to this client
        // This is the language stored in the client record that YOU chose
        // $language = $this->invoice->client->language ?? 'en';

        // Log which language is being used for debugging
        Log::info('Email template selection', [
            'client_id' => $this->invoice->client->id,
            'client_name' => $this->invoice->client->name,
            'template_type' => $templateType,
            'invoice_id' => $this->invoice->id,
        ]);

        // Try to get user's custom template first (in the language you assigned)
        $template = $user->emailTemplates()
            //->where('language', $language) // currently not needed
            ->where('template_type', $templateType)
            ->first();

        if ($template) {
            Log::info('Using user custom template', [
                'template_id' => $template->id,
                'template_type' => $template->template_type,
            ]);
            return $template;
        }

        // Fallback to system default template (in the language you assigned)
        $template = EmailTemplate::where('user_id', null)
            ->where('template_type', $templateType)
            ->first();

        if ($template) {
            Log::info('Using system default template', [
                'template_id' => $template->id,
                'template_type' => $template->template_type,
            ]);
            return $template;
        }

        Log::warning('No email template found', [
            'template_type' => $templateType,
        ]);

        return null;
    }

    protected function getTemplateData(): array
    {
        return [
            'invoice_number' => $this->invoice->invoice_number,
            'amount' => number_format($this->invoice->amount, 2),
            'invoice_amount' => number_format($this->invoice->amount, 2),
            'currency' => $this->invoice->currency ?? 'USD',
            'due_date' => $this->invoice->due_date->format('Y-m-d'),
            'client_name' => $this->invoice->client->name,
            'company_name' => $this->invoice->user->company_name ?? $this->invoice->user->name,
            'user_name' => $this->invoice->user->name,
        ];
    }

    /**
     * Generate a human-readable description of the reminder.
     */
    protected function getReminderDescription(): string
    {
        $triggerType = $this->isManual ? 'Manual' : 'Automatic';
        
        if ($this->dayOffset > 0) {
            // Overdue (positive offset means days after/overdue)
            $days = abs($this->dayOffset);
            $dayText = $days === 1 ? '1 day' : "{$days} days";
            return "{$triggerType} reminder - {$dayText} overdue";
        } elseif ($this->dayOffset < 0) {
            // Before due date (negative offset means days before)
            $days = abs($this->dayOffset);
            $dayText = $days === 1 ? '1 day' : "{$days} days";
            return "{$triggerType} reminder - {$dayText} before due date";
        } else {
            // On due date
            return "{$triggerType} reminder - Due today";
        }
    }
}
