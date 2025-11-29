<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->user()->invoices()->with(['client', 'reminderSchedule.offsets']);

        // Apply filters
        if ($request->has('is_paid')) {
            $query->where('is_paid', $request->boolean('is_paid'));
        }

        if ($request->has('overdue')) {
            $query->overdue();
        }

        if ($request->has('upcoming')) {
            $query->upcoming();
        }

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'LIKE', "%{$search}%")
                  ->orWhereHas('client', function ($q) use ($search) {
                      $q->where('name', 'LIKE', "%{$search}%");
                  });
            });
        }

        if ($request->has('client_id')) {
            $query->where('client_id', $request->get('client_id'));
        }

        if ($request->has('due_from')) {
            $query->where('due_date', '>=', $request->get('due_from'));
        }

        if ($request->has('due_to')) {
            $query->where('due_date', '<=', $request->get('due_to'));
        }

        if ($request->has('amount_min')) {
            $query->where('amount', '>=', $request->get('amount_min'));
        }

        if ($request->has('amount_max')) {
            $query->where('amount', '<=', $request->get('amount_max'));
        }

        $invoices = $query->orderBy('due_date', 'desc')->paginate(15);
        return response()->json($invoices);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'reminder_schedule_id' => 'nullable|exists:reminder_schedules,id',
            'invoice_number' => 'required|string|max:255|unique:invoices,invoice_number,NULL,id,user_id,' . $request->user()->id,
            'invoice_date' => 'required|date',
            'due_date' => 'required|date|after:invoice_date',
            'amount' => 'required|numeric|min:0|max:999999999.99',
            'currency' => 'required|string|size:3',
        ]);

        // Check if client belongs to user
        $client = $request->user()->clients()->findOrFail($request->client_id);

        // Check if reminder schedule belongs to user (if provided)
        if ($request->reminder_schedule_id) {
            $request->user()->reminderSchedules()->findOrFail($request->reminder_schedule_id);
        }

        // Check subscription limit before creating invoice
        $user = $request->user();
        if (!$user->canCreateInvoice()) {
            $remainingSlots = $user->remainingInvoiceSlots();
            return response()->json([
                'message' => 'You have reached your invoice limit. Please upgrade your subscription to create more invoices.',
                'requires_subscription' => true,
                'invoice_limit' => $user->invoiceLimit(),
                'remaining_slots' => $remainingSlots,
            ], 403);
        }

        $invoice = $user->invoices()->create($request->all());

        // Log the activity
        AuditLog::create([
            'user_id' => $request->user()->id,
            'loggable_type' => Invoice::class,
            'loggable_id' => $invoice->id,
            'action' => 'invoice_created',
            'metadata' => [
                'invoice_number' => $invoice->invoice_number,
                'amount' => $invoice->amount,
                'client_id' => $invoice->client_id,
            ],
        ]);

        return response()->json($invoice->load(['client', 'reminderSchedule.offsets']), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Invoice $invoice)
    {
        // Check if invoice belongs to user
        if ($invoice->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        
        return response()->json($invoice->load(['client', 'reminderSchedule.offsets']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Invoice $invoice)
    {
        // Check if invoice belongs to user
        if ($invoice->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'reminder_schedule_id' => 'nullable|exists:reminder_schedules,id',
            'invoice_number' => 'required|string|max:255|unique:invoices,invoice_number,' . $invoice->id . ',id,user_id,' . $request->user()->id,
            'invoice_date' => 'required|date',
            'due_date' => 'required|date|after:invoice_date',
            'amount' => 'required|numeric|min:0|max:999999999.99',
            'currency' => 'required|string|size:3',
        ]);

        // Check if client belongs to user
        $request->user()->clients()->findOrFail($request->client_id);

        // Check if reminder schedule belongs to user (if provided)
        if ($request->reminder_schedule_id) {
            $request->user()->reminderSchedules()->findOrFail($request->reminder_schedule_id);
        }

        $invoice->update($request->all());

        // Log the activity
        AuditLog::create([
            'user_id' => $request->user()->id,
            'loggable_type' => Invoice::class,
            'loggable_id' => $invoice->id,
            'action' => 'invoice_updated',
            'metadata' => [
                'invoice_number' => $invoice->invoice_number,
                'amount' => $invoice->amount,
                'client_id' => $invoice->client_id,
            ],
        ]);

        return response()->json($invoice->load(['client', 'reminderSchedule.offsets']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Invoice $invoice)
    {
        // Check if invoice belongs to user
        if ($invoice->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        
        // Load client data before deletion
        $invoice->load('client');
        
        // Log the activity with full invoice data before deletion
        AuditLog::create([
            'user_id' => $request->user()->id,
            'loggable_type' => Invoice::class,
            'loggable_id' => $invoice->id,
            'action' => 'invoice_deleted',
            'metadata' => [
                'invoice_number' => $invoice->invoice_number,
                'amount' => $invoice->amount,
                'currency' => $invoice->currency,
                'client_id' => $invoice->client_id,
                'client_name' => $invoice->client->name ?? 'Unknown',
                'invoice_date' => $invoice->invoice_date->toDateString(),
                'due_date' => $invoice->due_date->toDateString(),
                'is_paid' => $invoice->is_paid,
            ],
        ]);
        
        $invoice->delete();

        return response()->json(null, 204);
    }

    /**
     * Mark invoice as paid.
     */
    public function markPaid(Request $request, Invoice $invoice)
    {
        // Check if invoice belongs to user
        if ($invoice->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        if ($invoice->is_paid) {
            return response()->json(['message' => 'Invoice is already marked as paid'], 400);
        }

        $invoice->update([
            'is_paid' => true,
            'paid_at' => now(),
        ]);

        // Log the activity
        AuditLog::create([
            'user_id' => $request->user()->id,
            'loggable_type' => Invoice::class,
            'loggable_id' => $invoice->id,
            'action' => 'invoice_paid',
            'metadata' => [
                'invoice_number' => $invoice->invoice_number,
                'amount' => $invoice->amount,
                'client_id' => $invoice->client_id,
            ],
        ]);

        return response()->json($invoice->load(['client', 'reminderSchedule.offsets']));
    }
    
    /**
     * Send a reminder email for the invoice.
     */
    public function sendReminder(Request $request, Invoice $invoice)
    {
        // Check if invoice belongs to user
        if ($invoice->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        if ($invoice->is_paid) {
            return response()->json(['message' => 'Cannot send reminder for paid invoice'], 400);
        }

        try {
            // Load necessary relationships
            $invoice->load(['user', 'client']);
            
            // Determine template type based on invoice status
            $dueDate = \Carbon\Carbon::parse($invoice->due_date);
            $today = \Carbon\Carbon::today();
            $daysDifference = $today->diffInDays($dueDate, false);
            
            if ($daysDifference > 0) {
                $templateType = 'before_due';
            } elseif ($daysDifference === 0) {
                $templateType = 'on_due';
            } else {
                $templateType = 'overdue';
            }

            // Dispatch the reminder job asynchronously to queue (manual = true to bypass idempotency, isTest = false for real emails)
            \App\Jobs\SendReminderEmailJob::dispatch($invoice, (int)$daysDifference, $templateType, true, false);

            return response()->json(['message' => 'Reminder queued successfully']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to queue reminder', [
                'invoice_id' => $invoice->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'message' => 'Failed to queue reminder: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get reminder history for the invoice.
     */
    public function getReminders(Request $request, Invoice $invoice)
    {
        // Check if invoice belongs to user
        if ($invoice->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $reminders = $invoice->remindersSent()->orderBy('sent_at', 'desc')->get();

        return response()->json(['data' => $reminders]);
    }

    /**
     * Get email preview for the invoice.
     */
    public function getEmailPreview(Request $request, Invoice $invoice)
    {
        // Check if invoice belongs to user
        if ($invoice->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        try {
            // Load necessary relationships
            $invoice->load(['user', 'client']);
            
            // Determine template type based on invoice status
            $dueDate = \Carbon\Carbon::parse($invoice->due_date);
            $today = \Carbon\Carbon::today();
            $daysDifference = $today->diffInDays($dueDate, false);
            
            if ($daysDifference > 0) {
                $templateType = 'before_due';
            } elseif ($daysDifference === 0) {
                $templateType = 'on_due';
            } else {
                $templateType = 'overdue';
            }

            // Get email template using client's language
            $language = $invoice->client->language ?? $invoice->user->language;
            $template = $this->getEmailTemplate($invoice->user, $templateType, $language);

            if (!$template) {
                return response()->json([
                    'message' => "No email template found for type: {$templateType}"
                ], 404);
            }

            // Render template with invoice data
            $templateRenderer = new \App\Services\TemplateRendererService();
            $templateData = [
                'invoice_number' => $invoice->invoice_number,
                'amount' => number_format($invoice->amount, 2),
                'invoice_amount' => number_format($invoice->amount, 2),
                'currency' => $invoice->currency ?? 'USD',
                'due_date' => $invoice->due_date->format('Y-m-d'),
                'client_name' => $invoice->client->name,
                'company_name' => $invoice->user->company_name ?? $invoice->user->name,
                'user_name' => $invoice->user->name,
            ];
            
            $renderedSubject = $templateRenderer->render($template->subject, $templateData);
            $renderedBody = $templateRenderer->render($template->body, $templateData);

            return response()->json([
                'subject' => $renderedSubject,
                'body' => $renderedBody,
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to generate email preview', [
                'invoice_id' => $invoice->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'message' => 'Failed to generate email preview: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Send a test reminder email to the authenticated user.
     */
    public function sendTestReminder(Request $request, Invoice $invoice)
    {
        // Check if invoice belongs to user
        if ($invoice->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        if ($invoice->is_paid) {
            return response()->json(['message' => 'Cannot send test reminder for paid invoice'], 400);
        }

        try {
            // Load necessary relationships
            $invoice->load(['user', 'client']);
            
            // Check SMTP configuration
            if (!$invoice->user->smtp_host && !app()->environment('local')) {
                return response()->json([
                    'message' => 'Please configure your SMTP settings in Settings > SMTP before sending test emails.'
                ], 400);
            }
            
            // Determine template type based on invoice status
            $dueDate = \Carbon\Carbon::parse($invoice->due_date);
            $today = \Carbon\Carbon::today();
            $daysDifference = $today->diffInDays($dueDate, false);
            
            if ($daysDifference > 0) {
                $templateType = 'before_due';
            } elseif ($daysDifference === 0) {
                $templateType = 'on_due';
            } else {
                $templateType = 'overdue';
            }

            // Get email template using client's language
            $language = $invoice->client->language ?? $invoice->user->language;
            $template = $this->getEmailTemplate($invoice->user, $templateType, $language);

            if (!$template) {
                return response()->json([
                    'message' => "No email template found for type: {$templateType}"
                ], 404);
            }

            // Dispatch the test reminder job asynchronously to queue (manual = true, isTest = true)
            \App\Jobs\SendReminderEmailJob::dispatch($invoice, (int)$daysDifference, $templateType, true, true);

            \Illuminate\Support\Facades\Log::info('Test email queued successfully', [
                'invoice_id' => $invoice->id,
                'email_to' => $request->user()->email,
            ]);

            return response()->json(['message' => 'Test email queued successfully. It will be sent to ' . $request->user()->email]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to queue test email', [
                'invoice_id' => $invoice->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'message' => 'Failed to queue test email: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get email template for the user.
     */
    private function getEmailTemplate($user, string $templateType, string $language = null)
    {
        // Use provided language or fallback to user's language
        $language = $language ?? $user->language;
        
        // Try to get user's custom template first
        $template = $user->emailTemplates()
            ->where('language', $language)
            ->where('template_type', $templateType)
            ->first();

        if ($template) {
            return $template;
        }

        // Fallback to system default template
        return \App\Models\EmailTemplate::where('user_id', null)
            ->where('language', $language)
            ->where('template_type', $templateType)
            ->first();
    }
}
