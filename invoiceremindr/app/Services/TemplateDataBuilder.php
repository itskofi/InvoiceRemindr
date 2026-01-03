<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\User;
use Illuminate\Support\Carbon;

class TemplateDataBuilder
{
    /**
     * Build template data from an actual invoice.
     *
     * @param Invoice $invoice The invoice to build data from
     * @return array Template data array
     */
    public static function buildFromInvoice(Invoice $invoice): array
    {
        return [
            'invoice_number' => $invoice->invoice_number,
            'amount' => number_format($invoice->amount, 2),
            'invoice_amount' => number_format($invoice->amount, 2),
            'currency' => $invoice->currency ?? 'USD',
            'due_date' => $invoice->due_date->format('Y-m-d'),
            'client_name' => $invoice->client->name,
            'company_name' => $invoice->user->company_name ?? $invoice->user->name,
            'user_name' => $invoice->user->name,
            'days_overdue' => self::calculateDaysOverdue($invoice),
        ];
    }

    /**
     * Build sample/preview template data.
     *
     * @param User $user The user for context
     * @param array $overrides Optional data to override defaults
     * @return array Sample template data array
     */
    public static function buildSampleData(User $user, array $overrides = []): array
    {
        $defaults = [
            'invoice_number' => 'INV-2024-001',
            'amount' => '1,250.00',
            'currency' => 'USD',
            'due_date' => now()->addDays(7)->format('Y-m-d'),
            'client_name' => 'John Doe',
            'invoice_amount' => '1,250.00',
            'company_name' => $user->company_name ?? $user->name,
            'user_name' => $user->name,
            'days_overdue' => '5',
        ];

        return array_merge($defaults, $overrides);
    }

    /**
     * Build sample data for test emails (with formatted date).
     *
     * @param User $user The user for context
     * @return array Sample template data array
     */
    public static function buildTestEmailData(User $user): array
    {
        return [
            'invoice_number' => 'INV-2024-001',
            'amount' => '1,250.00',
            'currency' => 'USD',
            'due_date' => now()->addDays(7)->format('F j, Y'), // "January 15, 2024" format
            'client_name' => 'John Doe',
            'invoice_amount' => '1,250.00',
            'company_name' => $user->company_name ?? $user->name,
            'user_name' => $user->name,
            'days_overdue' => '5',
        ];
    }

    /**
     * Calculate days overdue for an invoice.
     *
     * @param Invoice $invoice The invoice
     * @return string Days overdue as a string, or "0" if not overdue
     */
    protected static function calculateDaysOverdue(Invoice $invoice): string
    {
        $dueDate = Carbon::parse($invoice->due_date);
        $today = Carbon::today();

        if ($today->greaterThan($dueDate)) {
            return (string) $today->diffInDays($dueDate);
        }

        return '0';
    }
}
