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
            
            // Get the current date and time in the USER's timezone (not system timezone)
            $userTimezone = $invoice->user->timezone ?? 'UTC';
            $nowInUserTimezone = now($userTimezone);
            $todayInUserTimezone = $nowInUserTimezone->copy()->startOfDay();
            
            // Parse the due date in the user's timezone
            // The due_date is stored as a date (no time), so we parse it as if it's in the user's timezone
            $dueDateInUserTimezone = \Carbon\Carbon::parse($invoice->due_date->format('Y-m-d'), $userTimezone)->startOfDay();
            
            // Calculate day offset based on user's timezone
            // Negative = days before due date, Positive = days overdue
            $daysUntilDue = $todayInUserTimezone->diffInDays($dueDateInUserTimezone, false);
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
                // If no exact offset match, check if we should catch up weekend reminders on Monday
                if ($schedule->skip_weekends && $todayInUserTimezone->dayOfWeek === 1) { // Monday
                    // Check if there are offsets for Saturday (-2 days ago) or Sunday (-1 day ago)
                    $saturdayOffset = $dayOffset - 2; // What the offset would have been on Saturday
                    $sundayOffset = $dayOffset - 1;   // What the offset would have been on Sunday
                    
                    // Check Saturday's offset
                    $scheduleOffset = $schedule->offsets()
                        ->where('day_offset', $saturdayOffset)
                        ->where('template_type', $this->getTemplateType($saturdayOffset))
                        ->first();
                    
                    if ($scheduleOffset) {
                        // Check if reminder wasn't already sent
                        $alreadySent = $invoice->remindersSent()
                            ->where('day_offset', $saturdayOffset)
                            ->where('is_manual', false)
                            ->exists();
                        
                        if (!$alreadySent) {
                            // Check if current time has passed the send time for this offset
                            $sendTime = $scheduleOffset->send_time ?? $schedule->default_send_time ?? '09:00:00';
                            $sendTimeToday = \Carbon\Carbon::parse($todayInUserTimezone->format('Y-m-d') . ' ' . $sendTime, $userTimezone);
                            
                            if ($nowInUserTimezone->gte($sendTimeToday)) {
                                // Send the Saturday reminder on Monday
                                SendReminderEmailJob::dispatch($invoice, $saturdayOffset, $this->getTemplateType($saturdayOffset));
                                $sentCount++;
                                $this->line("Queued weekend catch-up reminder for invoice {$invoice->invoice_number} (offset: {$saturdayOffset}, type: {$this->getTemplateType($saturdayOffset)})");
                            }
                        }
                    }
                    
                    // Check Sunday's offset
                    $scheduleOffset = $schedule->offsets()
                        ->where('day_offset', $sundayOffset)
                        ->where('template_type', $this->getTemplateType($sundayOffset))
                        ->first();
                    
                    if ($scheduleOffset) {
                        // Check if reminder wasn't already sent
                        $alreadySent = $invoice->remindersSent()
                            ->where('day_offset', $sundayOffset)
                            ->where('is_manual', false)
                            ->exists();
                        
                        if (!$alreadySent) {
                            // Check if current time has passed the send time for this offset
                            $sendTime = $scheduleOffset->send_time ?? $schedule->default_send_time ?? '09:00:00';
                            $sendTimeToday = \Carbon\Carbon::parse($todayInUserTimezone->format('Y-m-d') . ' ' . $sendTime, $userTimezone);
                            
                            if ($nowInUserTimezone->gte($sendTimeToday)) {
                                // Send the Sunday reminder on Monday
                                SendReminderEmailJob::dispatch($invoice, $sundayOffset, $this->getTemplateType($sundayOffset));
                                $sentCount++;
                                $this->line("Queued weekend catch-up reminder for invoice {$invoice->invoice_number} (offset: {$sundayOffset}, type: {$this->getTemplateType($sundayOffset)})");
                            }
                        }
                    }
                }
                continue;
            }

            // Check if current time has passed the send time for this specific offset
            // Use offset's send_time if set, otherwise fall back to schedule's default_send_time
            $sendTime = $scheduleOffset->send_time ?? $schedule->default_send_time ?? '09:00:00';
            $sendTimeToday = \Carbon\Carbon::parse($todayInUserTimezone->format('Y-m-d') . ' ' . $sendTime, $userTimezone);
            
            if ($nowInUserTimezone->lt($sendTimeToday)) {
                // Current time in user's timezone is before the send time for this offset
                continue;
            }

            // Handle weekend skipping logic
            if ($schedule->skip_weekends) {
                $reminderDate = $dueDateInUserTimezone->copy()->subDays(-$dayOffset); // Calculate when reminder should be sent
                $dayOfWeek = $reminderDate->dayOfWeek; // 0 = Sunday, 6 = Saturday
                $todayDayOfWeek = $todayInUserTimezone->dayOfWeek;
                
                // If reminder date is on a weekend (Saturday=6 or Sunday=0)
                if ($dayOfWeek === 0 || $dayOfWeek === 6) {
                    // Skip - will be handled by Monday catch-up logic above
                    continue;
                }
                // If today is a weekend, skip sending any reminders
                elseif ($todayDayOfWeek === 0 || $todayDayOfWeek === 6) {
                    continue;
                }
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
