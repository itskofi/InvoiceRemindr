<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EmailTemplate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class EmailTemplateController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $language = $request->get('language', $request->user()->language ?? 'en');

        // Get user's own templates
        $userTemplates = $request->user()->emailTemplates()
            ->where('language', $language)
            ->get()
            ->keyBy('template_type');

        // Get all template types that should exist
        $requiredTypes = ['before_due', 'on_due', 'overdue'];
        
        // Find missing template types
        $missingTypes = array_diff($requiredTypes, $userTemplates->keys()->toArray());

        // If user is missing templates, get system defaults for missing types
        if (!empty($missingTypes)) {
            $defaultTemplates = EmailTemplate::whereNull('user_id')
                ->where('language', $language)
                ->whereIn('template_type', $missingTypes)
                ->get();
            
            // Merge user templates with defaults
            $templates = $userTemplates->merge($defaultTemplates->keyBy('template_type'));
        } else {
            $templates = $userTemplates;
        }

        // Sort by template_type
        $templates = $templates->sortBy('template_type')->values();

        return response()->json([
            'data' => $templates
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'language' => 'required|string|in:en,de,fr,es',
            'template_type' => 'required|string|in:before_due,on_due,overdue',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $template = $request->user()->emailTemplates()->create($request->all());

        return response()->json($template, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, EmailTemplate $emailTemplate)
    {
        $this->authorize('view', $emailTemplate);
        return response()->json($emailTemplate);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EmailTemplate $emailTemplate)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        // If this is a system default template (user_id is null), create a copy for the user
        if ($emailTemplate->user_id === null) {
            // Check if user already has this template type
            $existingUserTemplate = $request->user()->emailTemplates()
                ->where('language', $emailTemplate->language)
                ->where('template_type', $emailTemplate->template_type)
                ->first();

            if ($existingUserTemplate) {
                // Update existing user template
                $existingUserTemplate->update($request->only(['subject', 'body']));
                return response()->json($existingUserTemplate);
            } else {
                // Create new user template based on default
                $userTemplate = $request->user()->emailTemplates()->create([
                    'language' => $emailTemplate->language,
                    'template_type' => $emailTemplate->template_type,
                    'subject' => $request->subject,
                    'body' => $request->body,
                ]);
                return response()->json($userTemplate);
            }
        }

        // Otherwise, check if user owns this template
        if ($emailTemplate->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Update user's own template
        $emailTemplate->update($request->only(['subject', 'body']));

        return response()->json($emailTemplate);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmailTemplate $emailTemplate)
    {
        $this->authorize('delete', $emailTemplate);
        $emailTemplate->delete();

        return response()->json(null, 204);
    }

    /**
     * Preview template with sample data.
     */
    public function preview(Request $request)
    {
        $request->validate([
            'language' => 'required|string|in:en,de,fr,es',
            'template_type' => 'required|string|in:before_due,on_due,overdue',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        // Sample data for preview
        $sampleData = [
            'invoice_number' => 'INV-2024-001',
            'amount' => '1,250.00',
            'currency' => 'EUR',
            'due_date' => now()->addDays(7)->format('Y-m-d'),
            'client_name' => 'John Doe',
            'invoice_amount' => '$1,500.00',
            'company_name' => $request->user()->company_name ?? 'Your Company',
            'days_overdue' => '5',
        ];

        $subject = $request->subject;
        $body = $request->body;

        // Replace placeholders
        foreach ($sampleData as $key => $value) {
            $placeholder = '{{' . $key . '}}';
            $subject = str_replace($placeholder, $value, $subject);
            $body = str_replace($placeholder, $value, $body);
        }

        return response()->json([
            'subject' => $subject,
            'body' => $body,
        ]);
    }

    /**
     * Send test email with sample data.
     */
    public function sendTest(Request $request)
    {
        $request->validate([
            'language' => 'required|string|in:en,de,fr,es',
            'template_type' => 'required|string|in:before_due,on_due,overdue',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        // Sample data for test email
        $sampleData = [
            'invoice_number' => 'INV-2024-001',
            'amount' => '1,250.00',
            'currency' => 'EUR',
            'due_date' => now()->addDays(7)->format('F j, Y'),
            'client_name' => 'John Doe',
            'invoice_amount' => '$1,500.00',
            'company_name' => $request->user()->company_name ?? 'Your Company',
            'days_overdue' => '5',
        ];

        $subject = $request->subject;
        $body = $request->body;

        // Replace placeholders
        foreach ($sampleData as $key => $value) {
            $placeholder = '{{' . $key . '}}';
            $subject = str_replace($placeholder, $value, $subject);
            $body = str_replace($placeholder, $value, $body);
        }

        // Send test email
        try {
            \Illuminate\Support\Facades\Mail::raw($body, function ($message) use ($request, $subject) {
                $message->to($request->user()->email)
                    ->subject('[TEST] ' . $subject);
            });

            return response()->json([
                'message' => 'Test email sent successfully to ' . $request->user()->email
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to send test email: ' . $e->getMessage()
            ], 500);
        }
    }
}
