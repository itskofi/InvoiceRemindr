export const tonePresets = {
    before_due: {
        friendly: {
            en: {
                subject: 'Friendly reminder — invoice {{invoice_number}} is due on {{due_date}}',
                body: `Hi {{client_name}},

I hope this message finds you well! I wanted to send a friendly reminder that invoice {{invoice_number}} for {{invoice_amount}} is due on {{due_date}}.

If you've already taken care of this, please disregard this message — and thank you! If you have any questions about the invoice or need any clarification, I'm here to help.

You can make payment at your earliest convenience. Just reply to this email if you need anything.

Best regards,
{{company_name}}`
            },
            de: {
                subject: 'Freundliche Erinnerung — Rechnung {{invoice_number}} fällig am {{due_date}}',
                body: `Hallo {{client_name}},

ich hoffe, es geht Ihnen gut! Ich wollte Sie freundlich daran erinnern, dass die Rechnung {{invoice_number}} über {{invoice_amount}} am {{due_date}} fällig ist.

Falls Sie sich bereits darum gekümmert haben, ignorieren Sie bitte diese Nachricht — und vielen Dank! Wenn Sie Fragen zur Rechnung haben oder eine Klärung benötigen, bin ich gerne für Sie da.

Sie können die Zahlung zu Ihrer frühesten Gelegenheit vornehmen. Antworten Sie einfach auf diese E-Mail, wenn Sie etwas benötigen.

Beste Grüße,
{{company_name}}`
            },
            fr: {
                subject: 'Rappel amical — facture {{invoice_number}} échue le {{due_date}}',
                body: `Bonjour {{client_name}},

J'espère que ce message vous trouve bien ! Je voulais vous envoyer un rappel amical que la facture {{invoice_number}} de {{invoice_amount}} est due le {{due_date}}.

Si vous vous en êtes déjà occupé, veuillez ignorer ce message — et merci ! Si vous avez des questions sur la facture ou besoin de clarifications, je suis là pour vous aider.

Vous pouvez effectuer le paiement à votre convenance. Répondez simplement à cet e-mail si vous avez besoin de quoi que ce soit.

Cordialement,
{{company_name}}`
            },
            es: {
                subject: 'Recordatorio amable — factura {{invoice_number}} vence el {{due_date}}',
                body: `Hola {{client_name}},

¡Espero que este mensaje te encuentre bien! Quería enviarte un recordatorio amable de que la factura {{invoice_number}} por {{invoice_amount}} vence el {{due_date}}.

Si ya te has encargado de esto, ignora este mensaje — ¡y gracias! Si tienes alguna pregunta sobre la factura o necesitas alguna aclaración, estoy aquí para ayudarte.

Puedes realizar el pago cuando te sea conveniente. Simplemente responde a este correo si necesitas algo.

Saludos cordiales,
{{company_name}}`
            }
        },
        neutral: {
            en: {
                subject: 'Payment reminder: Invoice {{invoice_number}} due {{due_date}}',
                body: `Dear {{client_name}},

This is a reminder that invoice {{invoice_number}} for {{invoice_amount}} is due on {{due_date}}.

Please process this payment at your earliest convenience. If you have any questions or concerns regarding this invoice, please don't hesitate to contact us.

Thank you for your prompt attention to this matter.

Best regards,
{{company_name}}`
            },
            de: {
                subject: 'Zahlungserinnerung: Rechnung {{invoice_number}} fällig {{due_date}}',
                body: `Sehr geehrte/r {{client_name}},

dies ist eine Erinnerung, dass die Rechnung {{invoice_number}} über {{invoice_amount}} am {{due_date}} fällig ist.

Bitte veranlassen Sie diese Zahlung baldmöglichst. Wenn Sie Fragen oder Bedenken bezüglich dieser Rechnung haben, zögern Sie bitte nicht, uns zu kontaktieren.

Vielen Dank für Ihre prompte Aufmerksamkeit in dieser Angelegenheit.

Mit freundlichen Grüßen,
{{company_name}}`
            },
            fr: {
                subject: 'Rappel de paiement: Facture {{invoice_number}} échue {{due_date}}',
                body: `Cher/Chère {{client_name}},

Ceci est un rappel que la facture {{invoice_number}} de {{invoice_amount}} est due le {{due_date}}.

Veuillez traiter ce paiement dès que possible. Si vous avez des questions ou des préoccupations concernant cette facture, n'hésitez pas à nous contacter.

Merci pour votre attention rapide à cette question.

Cordialement,
{{company_name}}`
            },
            es: {
                subject: 'Recordatorio de pago: Factura {{invoice_number}} vence {{due_date}}',
                body: `Estimado/a {{client_name}},

Este es un recordatorio de que la factura {{invoice_number}} por {{invoice_amount}} vence el {{due_date}}.

Por favor procese este pago lo antes posible. Si tiene alguna pregunta o inquietud sobre esta factura, no dude en contactarnos.

Gracias por su pronta atención a este asunto.

Saludos cordiales,
{{company_name}}`
            }
        },
        firm: {
            en: {
                subject: 'Action required: Invoice {{invoice_number}} due soon',
                body: `Dear {{client_name}},

This is to remind you that invoice {{invoice_number}} for {{invoice_amount}} is due on {{due_date}}.

To avoid any service interruption, please ensure payment is processed by the due date.

If you have any questions or need to discuss payment arrangements, please contact us immediately.

Thank you,
{{company_name}}`
            },
            de: {
                subject: 'Handlung erforderlich: Rechnung {{invoice_number}} bald fällig',
                body: `Sehr geehrte/r {{client_name}},

dies ist eine Erinnerung, dass die Rechnung {{invoice_number}} über {{invoice_amount}} am {{due_date}} fällig ist.

Um eine Dienstunterbrechung zu vermeiden, stellen Sie bitte sicher, dass die Zahlung bis zum Fälligkeitsdatum erfolgt.

Wenn Sie Fragen haben oder Zahlungsvereinbarungen besprechen müssen, kontaktieren Sie uns bitte umgehend.

Vielen Dank,
{{company_name}}`
            },
            fr: {
                subject: 'Action requise: Facture {{invoice_number}} bientôt échue',
                body: `Cher/Chère {{client_name}},

Ceci est pour vous rappeler que la facture {{invoice_number}} de {{invoice_amount}} est due le {{due_date}}.

Pour éviter toute interruption de service, veuillez vous assurer que le paiement est traité avant la date d'échéance.

Si vous avez des questions ou devez discuter d'arrangements de paiement, veuillez nous contacter immédiatement.

Merci,
{{company_name}}`
            },
            es: {
                subject: 'Acción requerida: Factura {{invoice_number}} vence pronto',
                body: `Estimado/a {{client_name}},

Este es un recordatorio de que la factura {{invoice_number}} por {{invoice_amount}} vence el {{due_date}}.

Para evitar cualquier interrupción del servicio, asegúrese de que el pago se procese antes de la fecha de vencimiento.

Si tiene alguna pregunta o necesita discutir arreglos de pago, contáctenos de inmediato.

Gracias,
{{company_name}}`
            }
        }
    },
    on_due: {
        friendly: {
            en: {
                subject: 'Invoice {{invoice_number}} is due today',
                body: `Hi {{client_name}},

Just a quick note that invoice {{invoice_number}} for {{invoice_amount}} is due today.

If you've already sent payment, thank you so much! If not, I'd appreciate if you could process it today. Please let me know once it's done so I can confirm receipt.

If there are any issues or questions, just reply to this email.

Thanks!
{{company_name}}`
            },
            de: {
                subject: 'Rechnung {{invoice_number}} ist heute fällig',
                body: `Hallo {{client_name}},

nur eine kurze Notiz, dass die Rechnung {{invoice_number}} über {{invoice_amount}} heute fällig ist.

Falls Sie die Zahlung bereits gesendet haben, vielen Dank! Falls nicht, würde ich mich freuen, wenn Sie sie heute bearbeiten könnten. Bitte lassen Sie mich wissen, sobald es erledigt ist, damit ich den Eingang bestätigen kann.

Bei Fragen oder Problemen antworten Sie einfach auf diese E-Mail.

Danke!
{{company_name}}`
            },
            fr: {
                subject: 'La facture {{invoice_number}} est due aujourd\'hui',
                body: `Bonjour {{client_name}},

Juste une petite note pour vous rappeler que la facture {{invoice_number}} de {{invoice_amount}} est due aujourd'hui.

Si vous avez déjà envoyé le paiement, merci beaucoup ! Sinon, j'apprécierais si vous pouviez le traiter aujourd'hui. Faites-moi savoir une fois terminé pour que je puisse confirmer la réception.

S'il y a des problèmes ou des questions, répondez simplement à cet e-mail.

Merci !
{{company_name}}`
            },
            es: {
                subject: 'La factura {{invoice_number}} vence hoy',
                body: `Hola {{client_name}},

Solo una nota rápida de que la factura {{invoice_number}} por {{invoice_amount}} vence hoy.

Si ya enviaste el pago, ¡muchas gracias! Si no, agradecería si pudieras procesarlo hoy. Por favor avísame una vez que esté hecho para poder confirmar la recepción.

Si hay algún problema o pregunta, solo responde a este correo.

¡Gracias!
{{company_name}}`
            }
        },
        neutral: {
            en: {
                subject: 'Invoice {{invoice_number}} due today — {{due_date}}',
                body: `Dear {{client_name}},

This is a reminder that invoice {{invoice_number}} for {{invoice_amount}} is due today ({{due_date}}).

Please confirm payment has been processed. If you've already paid, please disregard this message.

If you have any questions, please contact us.

Best regards,
{{company_name}}`
            },
            de: {
                subject: 'Rechnung {{invoice_number}} heute fällig — {{due_date}}',
                body: `Sehr geehrte/r {{client_name}},

dies ist eine Erinnerung, dass die Rechnung {{invoice_number}} über {{invoice_amount}} heute fällig ist ({{due_date}}).

Bitte bestätigen Sie, dass die Zahlung bearbeitet wurde. Falls Sie bereits bezahlt haben, ignorieren Sie bitte diese Nachricht.

Wenn Sie Fragen haben, kontaktieren Sie uns bitte.

Mit freundlichen Grüßen,
{{company_name}}`
            },
            fr: {
                subject: 'Facture {{invoice_number}} due aujourd\'hui — {{due_date}}',
                body: `Cher/Chère {{client_name}},

Ceci est un rappel que la facture {{invoice_number}} de {{invoice_amount}} est due aujourd'hui ({{due_date}}).

Veuillez confirmer que le paiement a été traité. Si vous avez déjà payé, veuillez ignorer ce message.

Si vous avez des questions, veuillez nous contacter.

Cordialement,
{{company_name}}`
            },
            es: {
                subject: 'Factura {{invoice_number}} vence hoy — {{due_date}}',
                body: `Estimado/a {{client_name}},

Este es un recordatorio de que la factura {{invoice_number}} por {{invoice_amount}} vence hoy ({{due_date}}).

Por favor confirme que el pago ha sido procesado. Si ya ha pagado, ignore este mensaje.

Si tiene alguna pregunta, contáctenos.

Saludos cordiales,
{{company_name}}`
            }
        },
        firm: {
            en: {
                subject: 'Urgent: Invoice {{invoice_number}} due today',
                body: `Dear {{client_name}},

Invoice {{invoice_number}} for {{invoice_amount}} is due today ({{due_date}}).

Please process payment immediately to avoid late fees and service interruption.

Contact us immediately if there are any issues.

{{company_name}}`
            },
            de: {
                subject: 'Dringend: Rechnung {{invoice_number}} heute fällig',
                body: `Sehr geehrte/r {{client_name}},

die Rechnung {{invoice_number}} über {{invoice_amount}} ist heute fällig ({{due_date}}).

Bitte veranlassen Sie die Zahlung umgehend, um Verzugsgebühren und Dienstunterbrechungen zu vermeiden.

Kontaktieren Sie uns sofort, falls es Probleme gibt.

{{company_name}}`
            },
            fr: {
                subject: 'Urgent: Facture {{invoice_number}} due aujourd\'hui',
                body: `Cher/Chère {{client_name}},

La facture {{invoice_number}} de {{invoice_amount}} est due aujourd'hui ({{due_date}}).

Veuillez traiter le paiement immédiatement pour éviter les frais de retard et l'interruption de service.

Contactez-nous immédiatement s'il y a des problèmes.

{{company_name}}`
            },
            es: {
                subject: 'Urgente: Factura {{invoice_number}} vence hoy',
                body: `Estimado/a {{client_name}},

La factura {{invoice_number}} por {{invoice_amount}} vence hoy ({{due_date}}).

Por favor procese el pago inmediatamente para evitar cargos por mora e interrupción del servicio.

Contáctenos inmediatamente si hay algún problema.

{{company_name}}`
            }
        }
    },
    overdue: {
        friendly: {
            en: {
                subject: 'Overdue invoice {{invoice_number}} — let\'s resolve this',
                body: `Hi {{client_name}},

I wanted to reach out regarding invoice {{invoice_number}} for {{invoice_amount}}, which was due on {{due_date}} ({{days_overdue}} days ago).

I understand that sometimes things slip through the cracks or unexpected issues come up. If there's a problem with the invoice or you need to discuss payment arrangements, please let me know — I'm happy to help work something out.

Could you please send payment this week or get in touch to discuss? I really appreciate your business and want to make this as smooth as possible.

Thanks for your attention to this,
{{company_name}}`
            },
            de: {
                subject: 'Überfällige Rechnung {{invoice_number}} — lassen Sie uns das klären',
                body: `Hallo {{client_name}},

ich wollte mich bezüglich der Rechnung {{invoice_number}} über {{invoice_amount}} melden, die am {{due_date}} fällig war (vor {{days_overdue}} Tagen).

Ich verstehe, dass manchmal Dinge durchrutschen oder unerwartete Probleme auftreten. Wenn es ein Problem mit der Rechnung gibt oder Sie Zahlungsvereinbarungen besprechen möchten, lassen Sie es mich bitte wissen — ich helfe gerne, eine Lösung zu finden.

Könnten Sie bitte diese Woche die Zahlung senden oder sich melden, um zu besprechen? Ich schätze Ihr Geschäft sehr und möchte dies so reibungslos wie möglich gestalten.

Danke für Ihre Aufmerksamkeit,
{{company_name}}`
            },
            fr: {
                subject: 'Facture en retard {{invoice_number}} — résolvons cela',
                body: `Bonjour {{client_name}},

Je voulais vous contacter concernant la facture {{invoice_number}} de {{invoice_amount}}, qui était due le {{due_date}} (il y a {{days_overdue}} jours).

Je comprends que parfois les choses passent entre les mailles du filet ou que des problèmes imprévus surviennent. S'il y a un problème avec la facture ou si vous devez discuter d'arrangements de paiement, faites-le moi savoir — je suis heureux d'aider à trouver une solution.

Pourriez-vous s'il vous plaît envoyer le paiement cette semaine ou nous contacter pour en discuter ? J'apprécie vraiment votre entreprise et veux rendre cela aussi fluide que possible.

Merci pour votre attention,
{{company_name}}`
            },
            es: {
                subject: 'Factura vencida {{invoice_number}} — resolvamos esto',
                body: `Hola {{client_name}},

Quería contactarte sobre la factura {{invoice_number}} por {{invoice_amount}}, que venció el {{due_date}} (hace {{days_overdue}} días).

Entiendo que a veces las cosas se pasan por alto o surgen problemas inesperados. Si hay algún problema con la factura o necesitas discutir arreglos de pago, avísame — estaré feliz de ayudar a encontrar una solución.

¿Podrías enviar el pago esta semana o ponerte en contacto para discutirlo? Realmente aprecio tu negocio y quiero hacer esto lo más fluido posible.

Gracias por tu atención,
{{company_name}}`
            }
        },
        neutral: {
            en: {
                subject: 'Overdue: Invoice {{invoice_number}}',
                body: `Dear {{client_name}},

Invoice {{invoice_number}} for {{invoice_amount}} is now {{days_overdue}} days overdue (due date was {{due_date}}).

Please process payment immediately. If you've already paid, please send confirmation.

If there are any issues preventing payment, please contact us to discuss.

Best regards,
{{company_name}}`
            },
            de: {
                subject: 'Überfällig: Rechnung {{invoice_number}}',
                body: `Sehr geehrte/r {{client_name}},

die Rechnung {{invoice_number}} über {{invoice_amount}} ist nun {{days_overdue}} Tage überfällig (Fälligkeitsdatum war {{due_date}}).

Bitte veranlassen Sie die Zahlung umgehend. Falls Sie bereits bezahlt haben, senden Sie bitte eine Bestätigung.

Wenn es Probleme gibt, die die Zahlung verhindern, kontaktieren Sie uns bitte, um zu besprechen.

Mit freundlichen Grüßen,
{{company_name}}`
            },
            fr: {
                subject: 'En retard: Facture {{invoice_number}}',
                body: `Cher/Chère {{client_name}},

La facture {{invoice_number}} de {{invoice_amount}} est maintenant en retard de {{days_overdue}} jours (la date d'échéance était {{due_date}}).

Veuillez traiter le paiement immédiatement. Si vous avez déjà payé, veuillez envoyer une confirmation.

S'il y a des problèmes empêchant le paiement, veuillez nous contacter pour en discuter.

Cordialement,
{{company_name}}`
            },
            es: {
                subject: 'Vencida: Factura {{invoice_number}}',
                body: `Estimado/a {{client_name}},

La factura {{invoice_number}} por {{invoice_amount}} ahora está vencida por {{days_overdue}} días (la fecha de vencimiento fue {{due_date}}).

Por favor procese el pago inmediatamente. Si ya ha pagado, envíe una confirmación.

Si hay algún problema que impida el pago, contáctenos para discutirlo.

Saludos cordiales,
{{company_name}}`
            }
        },
        firm: {
            en: {
                subject: 'Final notice: Invoice {{invoice_number}} overdue',
                body: `Dear {{client_name}},

Invoice {{invoice_number}} for {{invoice_amount}} is now {{days_overdue}} days overdue. The original due date was {{due_date}}.

This is a final courtesy notice. Payment must be received within 3 business days to avoid:
• Late payment fees
• Service suspension
• Collection proceedings

Please remit payment immediately or contact us to make arrangements.

{{company_name}}`
            },
            de: {
                subject: 'Letzte Mahnung: Rechnung {{invoice_number}} überfällig',
                body: `Sehr geehrte/r {{client_name}},

die Rechnung {{invoice_number}} über {{invoice_amount}} ist nun {{days_overdue}} Tage überfällig. Das ursprüngliche Fälligkeitsdatum war {{due_date}}.

Dies ist eine letzte Höflichkeitsmitteilung. Die Zahlung muss innerhalb von 3 Werktagen eingehen, um Folgendes zu vermeiden:
• Verzugsgebühren
• Aussetzung des Dienstes
• Inkassoverfahren

Bitte leisten Sie die Zahlung umgehend oder kontaktieren Sie uns, um Vereinbarungen zu treffen.

{{company_name}}`
            },
            fr: {
                subject: 'Dernier avis: Facture {{invoice_number}} en retard',
                body: `Cher/Chère {{client_name}},

La facture {{invoice_number}} de {{invoice_amount}} est maintenant en retard de {{days_overdue}} jours. La date d'échéance originale était {{due_date}}.

Ceci est un dernier avis de courtoisie. Le paiement doit être reçu dans les 3 jours ouvrables pour éviter:
• Frais de retard de paiement
• Suspension du service
• Procédures de recouvrement

Veuillez effectuer le paiement immédiatement ou nous contacter pour prendre des arrangements.

{{company_name}}`
            },
            es: {
                subject: 'Aviso final: Factura {{invoice_number}} vencida',
                body: `Estimado/a {{client_name}},

La factura {{invoice_number}} por {{invoice_amount}} ahora está vencida por {{days_overdue}} días. La fecha de vencimiento original fue {{due_date}}.

Este es un aviso final de cortesía. El pago debe recibirse dentro de 3 días hábiles para evitar:
• Cargos por mora
• Suspensión del servicio
• Procedimientos de cobro

Por favor remita el pago inmediatamente o contáctenos para hacer arreglos.

{{company_name}}`
            }
        }
    }
}
