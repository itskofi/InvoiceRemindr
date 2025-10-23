<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EmailTemplate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class EmailTemplateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->user()->emailTemplates();

        if ($request->has('language')) {
            $query->where('language', $request->get('language'));
        }

        $templates = $query->orderBy('template_type')->paginate(15);
        return response()->json($templates);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'language' => 'required|string|in:en,de',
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
        $this->authorize('update', $emailTemplate);

        $request->validate([
            'language' => 'required|string|in:en,de',
            'template_type' => 'required|string|in:before_due,on_due,overdue',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $emailTemplate->update($request->all());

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
            'language' => 'required|string|in:en,de',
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
        ];

        $subject = $request->subject;
        $body = $request->body;

        // Replace placeholders
        foreach ($sampleData as $key => $value) {
            $subject = str_replace("{{$key}}", $value, $subject);
            $body = str_replace("{{$key}}", $value, $body);
        }

        return response()->json([
            'subject' => $subject,
            'body' => $body,
        ]);
    }
}
