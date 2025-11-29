<?php

namespace App\Services;

class TemplateRendererService
{
    /**
     * Render template with data.
     */
    public function render(string $template, array $data): string
    {
        $rendered = $template;

        foreach ($data as $key => $value) {
            // Handle null values
            $value = $value ?? '';
            
            // Replace {{key}} with value
            $placeholder = '{{' . $key . '}}';
            $rendered = str_replace($placeholder, $value, $rendered);
        }

        return $rendered;
    }

    /**
     * Validate template syntax.
     */
    public function validate(string $template): array
    {
        $errors = [];
        
        // Check for unclosed placeholders
        if (preg_match('/\{\{[^}]+\z/', $template)) {
            $errors[] = 'Unclosed placeholder found';
        }

        // Check for invalid placeholder syntax
        if (preg_match('/\{\{[^a-zA-Z_][^}]*\}\}/', $template)) {
            $errors[] = 'Invalid placeholder syntax found';
        }

        return $errors;
    }

    /**
     * Get available placeholders.
     */
    public function getAvailablePlaceholders(): array
    {
        return [
            'invoice_number' => 'Invoice number',
            'amount' => 'Invoice amount',
            'invoice_amount' => 'Invoice amount (alias)',
            'currency' => 'Currency code',
            'due_date' => 'Due date',
            'client_name' => 'Client name',
            'company_name' => 'Your company name',
            'user_name' => 'Your name',
        ];
    }
}
