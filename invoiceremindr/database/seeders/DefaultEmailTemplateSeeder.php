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
                'body' => "Dear {{client_name}},\n\nThis is a friendly reminder that your invoice {{invoice_number}} for {{amount}} {{currency}} is due on {{due_date}}.\n\nPlease ensure payment is made by the due date to avoid any late fees.\n\nThank you for your business!\n\nBest regards"
            ],
            'on_due' => [
                'subject' => 'Payment Due Today - Invoice {{invoice_number}}',
                'body' => "Dear {{client_name}},\n\nYour invoice {{invoice_number}} for {{amount}} {{currency}} is due today ({{due_date}}).\n\nPlease process payment as soon as possible to avoid any late fees.\n\nThank you for your prompt attention to this matter.\n\nBest regards"
            ],
            'overdue' => [
                'subject' => 'Overdue Payment - Invoice {{invoice_number}}',
                'body' => "Dear {{client_name}},\n\nYour invoice {{invoice_number}} for {{amount}} {{currency}} was due on {{due_date}} and is now overdue.\n\nPlease remit payment immediately to avoid further collection actions.\n\nIf you have already made payment, please disregard this notice.\n\nBest regards"
            ]
        ];

        // German templates
        $germanTemplates = [
            'before_due' => [
                'subject' => 'Zahlungserinnerung - Rechnung {{invoice_number}}',
                'body' => "Sehr geehrte/r {{client_name}},\n\nhiermit erinnern wir Sie freundlich daran, dass Ihre Rechnung {{invoice_number}} über {{amount}} {{currency}} am {{due_date}} fällig ist.\n\nBitte stellen Sie sicher, dass die Zahlung bis zum Fälligkeitsdatum erfolgt, um Verspätungsgebühren zu vermeiden.\n\nVielen Dank für Ihr Vertrauen!\n\nMit freundlichen Grüßen"
            ],
            'on_due' => [
                'subject' => 'Zahlung fällig heute - Rechnung {{invoice_number}}',
                'body' => "Sehr geehrte/r {{client_name}},\n\nIhre Rechnung {{invoice_number}} über {{amount}} {{currency}} ist heute fällig ({{due_date}}).\n\nBitte leiten Sie die Zahlung umgehend ein, um Verspätungsgebühren zu vermeiden.\n\nVielen Dank für Ihre schnelle Bearbeitung.\n\nMit freundlichen Grüßen"
            ],
            'overdue' => [
                'subject' => 'Überfällige Zahlung - Rechnung {{invoice_number}}',
                'body' => "Sehr geehrte/r {{client_name}},\n\nIhre Rechnung {{invoice_number}} über {{amount}} {{currency}} war am {{due_date}} fällig und ist nun überfällig.\n\nBitte überweisen Sie den Betrag umgehend, um weitere Mahnmaßnahmen zu vermeiden.\n\nFalls Sie bereits gezahlt haben, ignorieren Sie diese Nachricht bitte.\n\nMit freundlichen Grüßen"
            ]
        ];

        // French templates
        $frenchTemplates = [
            'before_due' => [
                'subject' => 'Rappel de paiement - Facture {{invoice_number}}',
                'body' => "Cher/Chère {{client_name}},\n\nCeci est un rappel amical que votre facture {{invoice_number}} de {{amount}} {{currency}} est due le {{due_date}}.\n\nVeuillez vous assurer que le paiement est effectué avant la date d'échéance pour éviter tout frais de retard.\n\nMerci pour votre confiance!\n\nCordialement"
            ],
            'on_due' => [
                'subject' => 'Paiement dû aujourd\'hui - Facture {{invoice_number}}',
                'body' => "Cher/Chère {{client_name}},\n\nVotre facture {{invoice_number}} de {{amount}} {{currency}} est due aujourd'hui ({{due_date}}).\n\nVeuillez traiter le paiement dès que possible pour éviter tout frais de retard.\n\nMerci de votre attention rapide à cette question.\n\nCordialement"
            ],
            'overdue' => [
                'subject' => 'Paiement en retard - Facture {{invoice_number}}',
                'body' => "Cher/Chère {{client_name}},\n\nVotre facture {{invoice_number}} de {{amount}} {{currency}} était due le {{due_date}} et est maintenant en retard.\n\nVeuillez effectuer le paiement immédiatement pour éviter toute action de recouvrement supplémentaire.\n\nSi vous avez déjà effectué le paiement, veuillez ignorer cet avis.\n\nCordialement"
            ]
        ];

        // Spanish templates
        $spanishTemplates = [
            'before_due' => [
                'subject' => 'Recordatorio de pago - Factura {{invoice_number}}',
                'body' => "Estimado/a {{client_name}},\n\nEste es un recordatorio amable de que su factura {{invoice_number}} por {{amount}} {{currency}} vence el {{due_date}}.\n\nPor favor asegúrese de realizar el pago antes de la fecha de vencimiento para evitar cargos por mora.\n\n¡Gracias por su confianza!\n\nSaludos cordiales"
            ],
            'on_due' => [
                'subject' => 'Pago vence hoy - Factura {{invoice_number}}',
                'body' => "Estimado/a {{client_name}},\n\nSu factura {{invoice_number}} por {{amount}} {{currency}} vence hoy ({{due_date}}).\n\nPor favor procese el pago lo antes posible para evitar cargos por mora.\n\nGracias por su pronta atención a este asunto.\n\nSaludos cordiales"
            ],
            'overdue' => [
                'subject' => 'Pago vencido - Factura {{invoice_number}}',
                'body' => "Estimado/a {{client_name}},\n\nSu factura {{invoice_number}} por {{amount}} {{currency}} venció el {{due_date}} y ahora está vencida.\n\nPor favor realice el pago inmediatamente para evitar acciones de cobro adicionales.\n\nSi ya ha realizado el pago, ignore este aviso.\n\nSaludos cordiales"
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

        // Create German templates
        foreach ($germanTemplates as $type => $template) {
            EmailTemplate::create([
                'user_id' => null, // System default
                'language' => 'de',
                'template_type' => $type,
                'subject' => $template['subject'],
                'body' => $template['body'],
            ]);
        }

        // Create French templates
        foreach ($frenchTemplates as $type => $template) {
            EmailTemplate::create([
                'user_id' => null, // System default
                'language' => 'fr',
                'template_type' => $type,
                'subject' => $template['subject'],
                'body' => $template['body'],
            ]);
        }

        // Create Spanish templates
        foreach ($spanishTemplates as $type => $template) {
            EmailTemplate::create([
                'user_id' => null, // System default
                'language' => 'es',
                'template_type' => $type,
                'subject' => $template['subject'],
                'body' => $template['body'],
            ]);
        }
    }
}
