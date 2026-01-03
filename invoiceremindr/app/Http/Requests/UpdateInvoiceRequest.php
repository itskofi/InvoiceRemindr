<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInvoiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Authorization is handled by middleware
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $invoice = $this->route('invoice');

        return [
            'client_id' => 'required|exists:clients,id',
            'reminder_schedule_id' => 'nullable|exists:reminder_schedules,id',
            'invoice_number' => [
                'required',
                'string',
                'max:255',
                'unique:invoices,invoice_number,' . $invoice->id . ',id,user_id,' . $this->user()->id,
            ],
            'invoice_date' => 'required|date',
            'due_date' => 'required|date|after:invoice_date',
            'amount' => 'required|numeric|min:0|max:999999999.99',
            'currency' => 'required|string|size:3',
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
            'client_id.required' => 'Please select a client.',
            'client_id.exists' => 'The selected client is invalid.',
            'invoice_number.required' => 'Invoice number is required.',
            'invoice_number.unique' => 'This invoice number already exists for your account.',
            'due_date.after' => 'Due date must be after the invoice date.',
            'amount.min' => 'Amount must be at least 0.',
            'amount.max' => 'Amount is too large.',
            'currency.size' => 'Currency must be a 3-letter code (e.g., USD, EUR).',
        ];
    }
}
