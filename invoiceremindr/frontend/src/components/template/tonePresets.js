export const tonePresets = {
    before_due: {
        friendly: {
            en: {
                subject: 'Friendly reminder - invoice {{invoice_number}} is due on {{due_date}}',
                body: `Hi {{client_name}},

I hope this message finds you well! I wanted to send a friendly reminder that invoice {{invoice_number}} for {{invoice_amount}} {{currency}} is due on {{due_date}}.

If you've already taken care of this, please disregard this message - and thank you! If you have any questions about the invoice or need any clarification, I'm here to help.

You can make payment at your earliest convenience. Just reply to this email if you need anything.

Best regards,
{{user_name}}`
            }
        },
        neutral: {
            en: {
                subject: 'Payment reminder: Invoice {{invoice_number}} due {{due_date}}',
                body: `Dear {{client_name}},

This is a reminder that invoice {{invoice_number}} for {{invoice_amount}} {{currency}} is due on {{due_date}}.

Please process this payment at your earliest convenience. If you have any questions or concerns regarding this invoice, please don't hesitate to contact us.

Thank you for your prompt attention to this matter.

Best regards,
{{user_name}}`
            }
        },
        firm: {
            en: {
                subject: 'Action required: Invoice {{invoice_number}} due soon',
                body: `Dear {{client_name}},

This is to remind you that invoice {{invoice_number}} for {{invoice_amount}} {{currency}} is due on {{due_date}}.

To avoid any service interruption, please ensure payment is processed by the due date.

If you have any questions or need to discuss payment arrangements, please contact us immediately.

Thank you,
{{user_name}}`
            }
        }
    },
    on_due: {
        friendly: {
            en: {
                subject: 'Invoice {{invoice_number}} is due today',
                body: `Hi {{client_name}},

Just a quick note that invoice {{invoice_number}} for {{invoice_amount}} {{currency}} is due today.

If you've already sent payment, thank you so much! If not, I'd appreciate if you could process it today. Please let me know once it's done so I can confirm receipt.

If there are any issues or questions, just reply to this email.

Thanks!
{{user_name}}`
            }
        },
        neutral: {
            en: {
                subject: 'Invoice {{invoice_number}} due today — {{due_date}}',
                body: `Dear {{client_name}},

This is a reminder that invoice {{invoice_number}} for {{invoice_amount}} {{currency}} is due today ({{due_date}}).

Please confirm payment has been processed. If you've already paid, please disregard this message.

If you have any questions, please contact us.

Best regards,
{{user_name}}`
            }
        },
        firm: {
            en: {
                subject: 'Urgent: Invoice {{invoice_number}} due today',
                body: `Dear {{client_name}},

Invoice {{invoice_number}} for {{invoice_amount}} {{currency}} is due today ({{due_date}}).

Please process payment immediately to avoid late fees and service interruption.

Contact us immediately if there are any issues.

{{user_name}}`
            }
        }
    },
    overdue: {
        friendly: {
            en: {
                subject: 'Overdue invoice {{invoice_number}} — let\'s resolve this',
                body: `Hi {{client_name}},

I wanted to reach out regarding invoice {{invoice_number}} for {{invoice_amount}} {{currency}}, which was due on {{due_date}} ({{days_overdue}} days ago).

I understand that sometimes things slip through the cracks or unexpected issues come up. If there's a problem with the invoice or you need to discuss payment arrangements, please let me know — I'm happy to help work something out.

Could you please send payment this week or get in touch to discuss? I really appreciate your business and want to make this as smooth as possible.

Thanks for your attention to this,
{{user_name}}`
            }
        },
        neutral: {
            en: {
                subject: 'Overdue: Invoice {{invoice_number}}',
                body: `Dear {{client_name}},

Invoice {{invoice_number}} for {{invoice_amount}} {{currency}} is now {{days_overdue}} days overdue (due date was {{due_date}}).

Please process payment immediately. If you've already paid, please send confirmation.

If there are any issues preventing payment, please contact us to discuss.

Best regards,
{{user_name}}`
            }
        },
        firm: {
            en: {
                subject: 'Final notice: Invoice {{invoice_number}} overdue',
                body: `Dear {{client_name}},

Invoice {{invoice_number}} for {{invoice_amount}} {{currency}} is now {{days_overdue}} days overdue. The original due date was {{due_date}}.

This is a final courtesy notice. Payment must be received within 3 business days to avoid:
• Late payment fees
• Service suspension
• Collection proceedings

Please remit payment immediately or contact us to make arrangements.

{{user_name}}`
            }
        }
    }
}
