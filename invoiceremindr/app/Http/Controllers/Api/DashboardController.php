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
        $overdueInvoices = Invoice::where('user_id', $user->id)
            ->where('is_paid', false)
            ->where('due_date', '<', now())
            ->count();
        
        $overdueAmount = Invoice::where('user_id', $user->id)
            ->where('is_paid', false)
            ->where('due_date', '<', now())
            ->sum('amount');
        
        // Get upcoming invoices (due in next 7 days)
        $upcomingInvoices = Invoice::where('user_id', $user->id)
            ->where('is_paid', false)
            ->whereBetween('due_date', [now(), now()->addDays(7)])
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
                return [
                    'id' => $log->id,
                    'action' => $log->action,
                    'description' => $this->getActivityDescription($log),
                    'loggable_type' => $log->loggable_type,
                    'loggable_id' => $log->loggable_id,
                    'metadata' => $log->metadata,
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
