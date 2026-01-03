<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmailTemplateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'language' => 'required|string|in:en',
            'template_type' => 'required|string|in:before_due,on_due,overdue',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'language.in' => 'Language must be English (en).',
            'template_type.in' => 'Template type must be one of: before_due, on_due, or overdue.',
            'subject.required' => 'Email subject is required.',
            'subject.max' => 'Email subject must not exceed 255 characters.',
            'body.required' => 'Email body is required.',
        ];
    }
}
