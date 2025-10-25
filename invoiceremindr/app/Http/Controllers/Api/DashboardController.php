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
            // Calculate day offset (positive = before due, 0 = on due date, negative = overdue)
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
            
            // Get reminder schedule
            $schedule = $invoice->reminderSchedule ?? $user->reminderSchedules()->where('is_default', true)->first();
            
            if (!$schedule || !$schedule->is_active) {
                continue;
            }
            
            // Check if this offset is configured
            $scheduleOffset = $schedule->offsets()
                ->where('day_offset', $dayOffset)
                ->where('template_type', $templateType)
                ->first();
            
            if (!$scheduleOffset) {
                continue;
            }
            
            // Calculate scheduled send time in user's timezone
            $sendTime = \Carbon\Carbon::parse($scheduleOffset->send_time, $userTimezone);
            
            // Calculate when the reminder will be sent
            // dayOffset: positive = before due, 0 = due today, negative = overdue
            if ($dayOffset > 0) {
                // Before due date: reminder scheduled for today at send_time
                $scheduledAt = now()->setTimezone($userTimezone)->startOfDay()->setTimeFrom($sendTime);
            } else if ($dayOffset < 0) {
                // Overdue: reminder scheduled for today at send_time
                $scheduledAt = now()->setTimezone($userTimezone)->startOfDay()->setTimeFrom($sendTime);
            } else {
                // Due today: reminder scheduled for today at send_time
                $scheduledAt = now()->setTimezone($userTimezone)->startOfDay()->setTimeFrom($sendTime);
            }
            
            // Only include if within next 48 hours
            if ($scheduledAt->isAfter($now) && $scheduledAt->isBefore($now->copy()->addHours(48))) {
                $upcomingReminders[] = [
                    'id' => $invoice->id . '_' . $dayOffset,
                    'invoice_id' => $invoice->id,
                    'invoice_number' => $invoice->invoice_number,
                    'client_name' => $invoice->client->name,
                    'amount' => $invoice->amount,
                    'currency' => $invoice->currency,
                    'due_date' => $invoice->due_date,
                    'scheduled_at' => $scheduledAt->toDateTimeString(),
                    'reminder_type' => $templateType,
                    'day_offset' => $dayOffset,
                ];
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
        if ($dayOffset > 0) {
            return 'before_due';
        } elseif ($dayOffset === 0) {
            return 'on_due';
        } else {
            return 'overdue';
        }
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
