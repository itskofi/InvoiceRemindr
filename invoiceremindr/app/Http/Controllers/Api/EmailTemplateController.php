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
        // Get user's custom templates
        $userTemplates = EmailTemplate::where('user_id', $request->user()->id)->get();
        
        // Get system templates (user_id is null)
        $systemTemplates = EmailTemplate::whereNull('user_id')->get();
        
        // Merge both collections
        $templates = $userTemplates->concat($systemTemplates);
        
        return response()->json([
            'data' => $templates
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'language' => 'required|string|in:en',
            'template_type' => 'required|string|in:before_due,on_due,overdue',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        // Validate template syntax
        $this->validateTemplateSyntax($validated['subject'], $validated['body']);

        // Check for duplicate template (same language and type for this user)
        $exists = EmailTemplate::where('user_id', $request->user()->id)
            ->where('language', $validated['language'])
            ->where('template_type', $validated['template_type'])
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'A template for this language and type already exists.',
                'errors' => [
                    'template_type' => ['A template for this language and type already exists.']
                ]
            ], 422);
        }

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
        $validated = $request->validate([
            'language' => 'required|string|in:en',
            'template_type' => 'required|string|in:before_due,on_due,overdue',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        // Validate template syntax
        $this->validateTemplateSyntax($validated['subject'], $validated['body']);

        // If trying to update a system template, create a user copy instead
        if ($emailTemplate->user_id === null) {
            // Check if user already has a custom template for this language/type
            $userTemplate = EmailTemplate::where('user_id', $request->user()->id)
                ->where('language', $validated['language'])
                ->where('template_type', $validated['template_type'])
                ->first();

            if ($userTemplate) {
                // Update existing user template
                $userTemplate->update($validated);
                return response()->json($userTemplate);
            } else {
                // Create new user template
                $newTemplate = $request->user()->emailTemplates()->create($validated);
                return response()->json($newTemplate, 201);
            }
        }

        $this->authorize('update', $emailTemplate);

        $emailTemplate->update($validated);

        return response()->json($emailTemplate);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, EmailTemplate $emailTemplate)
    {
        // Cannot delete system templates
        if ($emailTemplate->user_id === null) {
            return response()->json([
                'message' => 'Cannot delete system templates'
            ], 403);
        }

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
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        // Use provided sample data or defaults
        $sampleData = [
            'invoice_number' => $request->input('invoice_number', 'INV-2024-001'),
            'amount' => $request->input('amount', '1,250.00'),
            'currency' => $request->input('currency', 'USD'),
            'due_date' => $request->input('due_date', now()->addDays(7)->format('Y-m-d')),
            'client_name' => $request->input('client_name', 'John Doe'),
            'invoice_amount' => $request->input('invoice_amount', '1,250.00'),
            'company_name' => $request->input('company_name', $request->user()->company_name ?? $request->user()->name),
            'user_name' => $request->input('user_name', $request->user()->name),
            'days_overdue' => $request->input('days_overdue', '5'),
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
            'language' => 'required|string|in:en',
            'template_type' => 'required|string|in:before_due,on_due,overdue',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        // Sample data for test email
        $sampleData = [
            'invoice_number' => 'INV-2024-001',
            'amount' => '1,250.00',
            'currency' => 'USD',
            'due_date' => now()->addDays(7)->format('F j, Y'),
            'client_name' => 'John Doe',
            'invoice_amount' => '1,250.00',
            'company_name' => $request->user()->company_name ?? $request->user()->name,
            'user_name' => $request->user()->name,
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

    /**
     * Validate template syntax
     */
    protected function validateTemplateSyntax(string $subject, string $body)
    {
        $errors = [];

        // Check for unclosed placeholders in subject
        if (preg_match('/\{\{(?![^}]*\}\})/', $subject)) {
            $errors['subject'] = ['The subject contains unclosed placeholders.'];
        }

        // Check for unclosed placeholders in body
        if (preg_match('/\{\{(?![^}]*\}\})/', $body)) {
            $errors['body'] = ['The body contains unclosed placeholders.'];
        }

        // Get valid placeholders
        $validPlaceholders = [
            'invoice_number',
            'client_name',
            'amount',
            'currency',
            'due_date',
            'company_name',
            'invoice_date',
            'invoice_amount',
            'days_overdue',
            'user_name',
        ];

        // Check for invalid placeholders in subject
        preg_match_all('/\{\{([^}]+)\}\}/', $subject, $subjectMatches);
        foreach ($subjectMatches[1] as $placeholder) {
            $placeholder = trim($placeholder);
            if (!in_array($placeholder, $validPlaceholders)) {
                $errors['subject'] = ['The subject contains invalid placeholders: {{' . $placeholder . '}}'];
                break;
            }
        }

        // Check for invalid placeholders in body
        preg_match_all('/\{\{([^}]+)\}\}/', $body, $bodyMatches);
        foreach ($bodyMatches[1] as $placeholder) {
            $placeholder = trim($placeholder);
            if (!in_array($placeholder, $validPlaceholders)) {
                $errors['body'] = ['The body contains invalid placeholders: {{' . $placeholder . '}}'];
                break;
            }
        }

        if (!empty($errors)) {
            throw \Illuminate\Validation\ValidationException::withMessages($errors);
        }
    }
}
