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
            ->with(['client', 'reminderSchedule.offsets', 'remindersSent', 'user'])
            ->get();

        $processedCount = 0;
        $sentCount = 0;

        foreach ($invoices as $invoice) {
            $processedCount++;
            
            // Calculate day offset
            // Negative = days before due date, Positive = days overdue
            $daysUntilDue = now()->startOfDay()->diffInDays($invoice->due_date->startOfDay(), false);
            $dayOffset = -$daysUntilDue; // Negate so negative = before, positive = after
            
            // Determine template type based on day offset
            $templateType = $this->getTemplateType($dayOffset);
            
            // Check if reminder already sent for this offset
            $alreadySent = $invoice->remindersSent()
                ->where('day_offset', $dayOffset)
                ->where('is_manual', false)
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

            // Dispatch job to send reminder
            SendReminderEmailJob::dispatch($invoice, $dayOffset, $templateType);
            $sentCount++;

            $this->line("Queued reminder for invoice {$invoice->invoice_number} (offset: {$dayOffset}, type: {$templateType})");
        }

        $this->info("Processed {$processedCount} invoices, queued {$sentCount} reminders");
        
        Log::info('Reminder process completed', [
            'processed_invoices' => $processedCount,
            'queued_reminders' => $sentCount,
        ]);
    }

    protected function getTemplateType(int $dayOffset): string
    {
        if ($dayOffset > 0) {
            return 'overdue';
        } elseif ($dayOffset === 0) {
            return 'on_due';
        } else {
            return 'before_due';
        }
    }
}
