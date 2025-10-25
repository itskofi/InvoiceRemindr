<?php

namespace App\Console\Commands;

use App\Jobs\SendReminderEmailJob;
use App\Models\Invoice;
use App\Models\ReminderSchedule;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminders:send';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send payment reminder emails for overdue and due invoices';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting reminder email process...');

        // Get all unpaid invoices
        $invoices = Invoice::where('is_paid', false)
            ->with(['client', 'reminderSchedule.offsets', 'remindersSent'])
            ->get();

        $processedCount = 0;
        $sentCount = 0;

        foreach ($invoices as $invoice) {
            $processedCount++;
            
            // Calculate day offset (negative = before due, 0 = on due date, positive = overdue)
            // dayOffset = (today - due_date) in days, then negate it
            $dayOffset = $invoice->due_date->startOfDay()->diffInDays(now()->startOfDay(), false);
            
            // Determine template type based on day offset
            $templateType = $this->getTemplateType($dayOffset);
            
            // Check if reminder already sent for this offset
            $alreadySent = $invoice->remindersSent()
                ->where('day_offset', $dayOffset)
                ->exists();

            if ($alreadySent) {
                continue;
            }

            // Get reminder schedule (invoice-specific or user default)
            $schedule = $invoice->reminderSchedule ?? $invoice->user->reminderSchedules()->where('is_default', true)->first();
            
            if (!$schedule) {
                continue;
            }

            // Check if this offset is configured in the schedule
            $scheduleOffset = $schedule->offsets()
                ->where('day_offset', $dayOffset)
                ->where('template_type', $templateType)
                ->first();

            if (!$scheduleOffset) {
                continue;
            }

            // Check if current time matches the configured send_time (with 2 minute tolerance)
            // Use the invoice owner's timezone
            $userTimezone = $invoice->user->timezone ?? 'UTC';
            $sendTime = \Carbon\Carbon::parse($scheduleOffset->send_time, $userTimezone);
            $currentTime = now()->setTimezone($userTimezone);
            $timeDiffMinutes = abs($currentTime->diffInMinutes($sendTime->setDateFrom($currentTime)));
            
            // Only send if within 2 minutes of the configured time
            if ($timeDiffMinutes > 2) {
                continue;
            }

            // Dispatch job to send reminder
            SendReminderEmailJob::dispatch($invoice, $dayOffset, $templateType);
            $sentCount++;

            $this->line("Queued reminder for invoice {$invoice->invoice_number} (offset: {$dayOffset}, time: {$scheduleOffset->send_time})");
        }

        $this->info("Processed {$processedCount} invoices, queued {$sentCount} reminders");
        
        Log::info('Reminder process completed', [
            'processed_invoices' => $processedCount,
            'queued_reminders' => $sentCount,
        ]);
    }

    protected function getTemplateType(int $dayOffset): string
    {
        if ($dayOffset < 0) {
            return 'before_due';
        } elseif ($dayOffset === 0) {
            return 'on_due';
        } else {
            return 'overdue';
        }
    }
}
