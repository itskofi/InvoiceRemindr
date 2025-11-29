<?php

namespace Database\Seeders;

use App\Models\EmailTemplate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DefaultEmailTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // English templates
        $englishTemplates = [
            'before_due' => [
                'subject' => 'Payment Reminder - Invoice {{invoice_number}}',
                'body' => "Dear {{client_name}},\n\nThis is a friendly reminder that your invoice {{invoice_number}} for {{amount}} {{currency}} is due on {{due_date}}.\n\nPlease ensure payment is made by the due date to avoid any late fees.\n\nThank you for your business!\n\nBest regards,\n{{user_name}}"
            ],
            'on_due' => [
                'subject' => 'Payment Due Today - Invoice {{invoice_number}}',
                'body' => "Dear {{client_name}},\n\nYour invoice {{invoice_number}} for {{amount}} {{currency}} is due today ({{due_date}}).\n\nPlease process payment as soon as possible to avoid any late fees.\n\nThank you for your prompt attention to this matter.\n\nBest regards,\n{{user_name}}"
            ],
            'overdue' => [
                'subject' => 'Overdue Payment - Invoice {{invoice_number}}',
                'body' => "Dear {{client_name}},\n\nYour invoice {{invoice_number}} for {{amount}} {{currency}} was due on {{due_date}} and is now overdue.\n\nPlease remit payment immediately to avoid further collection actions.\n\nIf you have already made payment, please disregard this notice.\n\nBest regards,\n{{user_name}}"
            ]
        ];

        // Create English templates
        foreach ($englishTemplates as $type => $template) {
            EmailTemplate::create([
                'user_id' => null, // System default
                'language' => 'en',
                'template_type' => $type,
                'subject' => $template['subject'],
                'body' => $template['body'],
            ]);
        }
    }
}
