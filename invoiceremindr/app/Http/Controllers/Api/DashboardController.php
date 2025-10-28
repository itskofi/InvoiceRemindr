<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Client;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Get dashboard statistics
     */
    public function stats(Request $request)
    {
        $user = $request->user();
        
        // Get total invoices count
        $totalInvoices = Invoice::where('user_id', $user->id)->count();
        
        // Get paid invoices count and total amount
        $paidInvoices = Invoice::where('user_id', $user->id)
            ->where('is_paid', true)
            ->count();
        
        $paidAmount = Invoice::where('user_id', $user->id)
            ->where('is_paid', true)
            ->sum('amount');
        
        // Get unpaid invoices count and total amount
        $unpaidInvoices = Invoice::where('user_id', $user->id)
            ->where('is_paid', false)
            ->count();
        
        $unpaidAmount = Invoice::where('user_id', $user->id)
            ->where('is_paid', false)
            ->sum('amount');
        
        // Get overdue invoices count and total amount
        // An invoice is overdue if its due_date is before today (not including today)
        // Use the user's timezone to determine "today"
        $userTimezone = $user->timezone ?? config('app.timezone');
        $todayInUserTimezone = now()->setTimezone($userTimezone)->toDateString();
        
        $overdueInvoices = Invoice::where('user_id', $user->id)
            ->where('is_paid', false)
            ->whereDate('due_date', '<', $todayInUserTimezone)
            ->count();
        
        $overdueAmount = Invoice::where('user_id', $user->id)
            ->where('is_paid', false)
            ->whereDate('due_date', '<', $todayInUserTimezone)
            ->sum('amount');
        
        // Get upcoming invoices (due in next 7 days, in user's timezone)
        $nowInUserTimezone = now()->setTimezone($userTimezone);
        $upcomingInvoices = Invoice::where('user_id', $user->id)
            ->where('is_paid', false)
            ->whereBetween('due_date', [$nowInUserTimezone->toDateString(), $nowInUserTimezone->copy()->addDays(7)->toDateString()])
            ->count();
        
        // Get total clients count
        $totalClients = Client::where('user_id', $user->id)->count();
        
        // Get reminders sent this month
        $remindersSent = AuditLog::where('user_id', $user->id)
            ->where('action', 'email_sent')
            ->whereMonth('created_at', now()->month)
            ->count();
        
        return response()->json([
            'total_invoices' => $totalInvoices,
            'paid_invoices' => $paidInvoices,
            'paid_amount' => $paidAmount,
            'unpaid_invoices' => $unpaidInvoices,
            'unpaid_amount' => $unpaidAmount,
            'overdue_invoices' => $overdueInvoices,
            'overdue_amount' => $overdueAmount,
            'upcoming_invoices' => $upcomingInvoices,
            'total_clients' => $totalClients,
            'reminders_sent_this_month' => $remindersSent,
        ]);
    }
    
    /**
     * Get recent activity
     */
    public function recentActivity(Request $request)
    {
        $user = $request->user();
        
        $activities = AuditLog::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($log) {
                $description = $this->getActivityDescription($log);
                
                // Load related data if available
                $relatedData = null;
                if ($log->loggable_type === 'App\\Models\\Invoice') {
                    $invoice = Invoice::with('client')->find($log->loggable_id);
                    if ($invoice) {
                        // Invoice still exists
                        $relatedData = [
                            'invoice_number' => $invoice->invoice_number,
                            'client_name' => $invoice->client->name ?? 'Unknown',
                            'amount' => $invoice->amount,
                            'currency' => $invoice->currency,
                        ];
                    } else {
                        // Invoice was deleted, use metadata
                        $relatedData = [
                            'invoice_number' => $log->metadata['invoice_number'] ?? 'Unknown',
                            'client_name' => $log->metadata['client_name'] ?? 'Unknown',
                            'amount' => $log->metadata['amount'] ?? 0,
                            'currency' => $log->metadata['currency'] ?? 'USD',
                        ];
                    }
                } elseif ($log->loggable_type === 'App\\Models\\Client') {
                    $client = Client::find($log->loggable_id);
                    if ($client) {
                        // Client still exists
                        $relatedData = [
                            'client_name' => $client->name,
                            'client_email' => $client->email,
                        ];
                    } else {
                        // Client was deleted, use metadata
                        $relatedData = [
                            'client_name' => $log->metadata['name'] ?? 'Unknown',
                            'client_email' => $log->metadata['email'] ?? 'Unknown',
                        ];
                    }
                }
                
                return [
                    'id' => $log->id,
                    'action' => $log->action,
                    'description' => $description,
                    'loggable_type' => $log->loggable_type,
                    'loggable_id' => $log->loggable_id,
                    'metadata' => $log->metadata,
                    'related_data' => $relatedData,
                    'created_at' => $log->created_at,
                ];
            });
        
        return response()->json([
            'data' => $activities
        ]);
    }
    
    /**
     * Get overdue invoices
     */
    public function overdueInvoices(Request $request)
    {
        $user = $request->user();
        
        $invoices = Invoice::where('user_id', $user->id)
            ->where('is_paid', false)
            ->where('due_date', '<', now())
            ->with(['client', 'reminderSchedule'])
            ->orderBy('due_date', 'asc')
            ->get();
        
        return response()->json([
            'data' => $invoices
        ]);
    }
    
    /**
     * Get upcoming reminders (next 48 hours)
     */
    public function upcomingReminders(Request $request)
    {
        $user = $request->user();
        
        // Get all unpaid invoices with their reminder schedules
        $invoices = Invoice::where('user_id', $user->id)
            ->where('is_paid', false)
            ->with(['client', 'reminderSchedule.offsets', 'remindersSent'])
            ->get();
        
        $upcomingReminders = [];
        $now = now();
        $userTimezone = $user->timezone ?? 'UTC';
        
        foreach ($invoices as $invoice) {
            // Get reminder schedule
            $schedule = $invoice->reminderSchedule ?? $user->reminderSchedules()->where('is_default', true)->first();
            
            if (!$schedule || !$schedule->is_active) {
                continue;
            }
            
            // Loop through all configured offsets for this schedule
            foreach ($schedule->offsets as $scheduleOffset) {
                // Check if reminder already sent for this offset
                $alreadySent = $invoice->remindersSent()
                    ->where('day_offset', $scheduleOffset->day_offset)
                    ->exists();
                
                if ($alreadySent) {
                    continue;
                }
                
                // Calculate when this reminder should be sent
                // dayOffset: negative = before due, 0 = on due, positive = overdue
                
                // Determine the date when this reminder should be sent
                if ($scheduleOffset->day_offset < 0) {
                    // Before due date: send X days before due date
                    $sendDate = $invoice->due_date->copy()->addDays($scheduleOffset->day_offset);
                } else if ($scheduleOffset->day_offset > 0) {
                    // Overdue: send X days after due date
                    $sendDate = $invoice->due_date->copy()->addDays($scheduleOffset->day_offset);
                } else {
                    // On due date
                    $sendDate = $invoice->due_date->copy();
                }
                
                // Parse the send_time from the schedule offset and combine with send date
                // Use user's timezone for all calculations
                $timeComponents = explode(':', $scheduleOffset->send_time);
                $scheduledAt = $sendDate
                    ->setTimezone($userTimezone)
                    ->setTime((int)$timeComponents[0], (int)$timeComponents[1], (int)($timeComponents[2] ?? 0));
                
                // Only include if within next 48 hours (including current time)
                if ($scheduledAt->greaterThanOrEqualTo($now) && $scheduledAt->lessThan($now->copy()->addHours(48))) {
                    $upcomingReminders[] = [
                        'id' => $invoice->id . '_' . $scheduleOffset->day_offset,
                        'invoice_id' => $invoice->id,
                        'invoice_number' => $invoice->invoice_number,
                        'client_name' => $invoice->client->name,
                        'amount' => $invoice->amount,
                        'currency' => $invoice->currency,
                        'due_date' => $invoice->due_date,
                        'scheduled_at' => $scheduledAt->toDateTimeString(),
                        'reminder_type' => $scheduleOffset->template_type,
                        'day_offset' => $scheduleOffset->day_offset,
                        'send_time' => $scheduleOffset->send_time,
                    ];
                }
            }
        }
        
        // Sort by scheduled time
        usort($upcomingReminders, function ($a, $b) {
            return strtotime($a['scheduled_at']) - strtotime($b['scheduled_at']);
        });
        
        return response()->json([
            'data' => $upcomingReminders
        ]);
    }
    
    /**
     * Get template type based on day offset
     */
    private function getTemplateType(int $dayOffset): string
    {
        if ($dayOffset < 0) {
            return 'before_due';
        } elseif ($dayOffset === 0) {
            return 'on_due';
        } else {
            return 'overdue';
        }
    }
    
    /**
     * Get reminder effectiveness statistics
     */
    public function reminderEffectiveness(Request $request)
    {
        $user = $request->user();
        
        // Get all invoices that have had reminders sent and were eventually paid
        $invoicesWithReminders = Invoice::where('user_id', $user->id)
            ->where('is_paid', true)
            ->whereHas('remindersSent')
            ->with('remindersSent')
            ->get();
        
        // Initialize counters for each reminder sequence
        $firstReminderSuccess = 0;  // Paid after 1st reminder
        $secondReminderSuccess = 0; // Paid after 2nd reminder
        $thirdPlusReminderSuccess = 0; // Paid after 3+ reminders
        
        $firstReminderTotal = 0;
        $secondReminderTotal = 0;
        $thirdPlusReminderTotal = 0;
        
        foreach ($invoicesWithReminders as $invoice) {
            $reminderCount = $invoice->remindersSent->count();
            
            if ($reminderCount >= 1) {
                $firstReminderTotal++;
                
                // If paid after first reminder (assuming payment happened after first reminder was sent)
                if ($reminderCount == 1) {
                    $firstReminderSuccess++;
                } elseif ($reminderCount == 2) {
                    $secondReminderTotal++;
                    $secondReminderSuccess++;
                } elseif ($reminderCount >= 3) {
                    $secondReminderTotal++;
                    $thirdPlusReminderTotal++;
                    $thirdPlusReminderSuccess++;
                }
            }
        }
        
        // Calculate success rates as percentages
        $firstReminderRate = $firstReminderTotal > 0 
            ? round(($firstReminderSuccess / $firstReminderTotal) * 100, 1) 
            : 0;
            
        $secondReminderRate = $secondReminderTotal > 0 
            ? round(($secondReminderSuccess / $secondReminderTotal) * 100, 1) 
            : 0;
            
        $thirdPlusReminderRate = $thirdPlusReminderTotal > 0 
            ? round(($thirdPlusReminderSuccess / $thirdPlusReminderTotal) * 100, 1) 
            : 0;
        
        // Get total reminders sent by type
        $remindersByType = DB::table('invoice_reminders_sent')
            ->join('invoices', 'invoice_reminders_sent.invoice_id', '=', 'invoices.id')
            ->where('invoices.user_id', $user->id)
            ->select('invoice_reminders_sent.template_type', DB::raw('count(*) as count'))
            ->groupBy('invoice_reminders_sent.template_type')
            ->get()
            ->pluck('count', 'template_type')
            ->toArray();
        
        return response()->json([
            'success_rates' => [
                'first_reminder' => $firstReminderRate,
                'second_reminder' => $secondReminderRate,
                'third_plus_reminder' => $thirdPlusReminderRate,
            ],
            'totals' => [
                'first_reminder' => $firstReminderTotal,
                'second_reminder' => $secondReminderTotal,
                'third_plus_reminder' => $thirdPlusReminderTotal,
            ],
            'reminders_by_type' => [
                'before_due' => $remindersByType['before_due'] ?? 0,
                'on_due' => $remindersByType['on_due'] ?? 0,
                'overdue' => $remindersByType['overdue'] ?? 0,
            ],
        ]);
    }
    
    /**
     * Get revenue trends
     */
    public function revenueTrends(Request $request)
    {
        $user = $request->user();
        $months = $request->get('months', 6); // Default to 6 months
        
        // Validate months parameter
        if (!in_array($months, [3, 6, 12])) {
            $months = 6;
        }
        
        $trends = [];
        $now = now();
        
        for ($i = $months - 1; $i >= 0; $i--) {
            $monthStart = $now->copy()->subMonths($i)->startOfMonth();
            $monthEnd = $now->copy()->subMonths($i)->endOfMonth();
            
            // Get invoiced amount (all invoices created in this month)
            // Use toDateString() for date comparison since invoice_date is a DATE field
            $invoiced = Invoice::where('user_id', $user->id)
                ->whereBetween('invoice_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
                ->sum('amount');
            
            // Get collected amount (invoices paid in this month)
            $collected = Invoice::where('user_id', $user->id)
                ->where('is_paid', true)
                ->whereBetween('paid_at', [$monthStart, $monthEnd])
                ->sum('amount');
            
            $trends[] = [
                'month' => $monthStart->format('Y-m'),
                'month_name' => $monthStart->format('M'),
                'month_year' => $monthStart->format('M Y'),
                'invoiced' => round((float)$invoiced, 2),
                'collected' => round((float)$collected, 2),
            ];
        }
        
        return response()->json([
            'data' => $trends,
            'currency' => $user->default_currency ?? 'EUR',
        ]);
    }
    
    /**
     * Get human-readable activity description
     */
    private function getActivityDescription($log)
    {
        switch ($log->action) {
            case 'email_sent':
                return 'Reminder email sent';
            case 'invoice_created':
                return 'Invoice created';
            case 'invoice_updated':
                return 'Invoice updated';
            case 'invoice_deleted':
                return 'Invoice deleted';
            case 'invoice_paid':
                return 'Invoice marked as paid';
            case 'client_created':
                return 'Client created';
            case 'client_updated':
                return 'Client updated';
            case 'client_deleted':
                return 'Client deleted';
            default:
                return ucfirst(str_replace('_', ' ', $log->action));
        }
    }
}
