<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmailTemplateRequest;
use App\Http\Requests\UpdateEmailTemplateRequest;
use App\Models\EmailTemplate;
use App\Services\TemplateDataBuilder;
use App\Services\TemplateRendererService;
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
    public function store(StoreEmailTemplateRequest $request)
    {
        $validated = $request->validated();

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
    public function update(UpdateEmailTemplateRequest $request, EmailTemplate $emailTemplate)
    {
        $validated = $request->validated();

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

        // Build sample data with optional overrides from request
        $overrides = $request->only([
            'invoice_number', 'amount', 'currency', 'due_date',
            'client_name', 'invoice_amount', 'company_name', 'user_name', 'days_overdue'
        ]);
        $sampleData = TemplateDataBuilder::buildSampleData($request->user(), $overrides);

        // Render templates
        $renderer = new TemplateRendererService();
        $subject = $renderer->render($request->subject, $sampleData);
        $body = $renderer->render($request->body, $sampleData);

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

        // Build test email sample data
        $sampleData = TemplateDataBuilder::buildTestEmailData($request->user());

        // Render templates
        $renderer = new TemplateRendererService();
        $subject = $renderer->render($request->subject, $sampleData);
        $body = $renderer->render($request->body, $sampleData);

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
