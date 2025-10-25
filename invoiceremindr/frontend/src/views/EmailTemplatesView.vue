<template>
  <AppLayout>
    <div class="space-y-6">
      <!-- Header -->
      <div>
        <h1 class="text-2xl font-bold text-neutral-900 dark:text-neutral-50">Email Templates</h1>
        <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">
          Customize your reminder email templates with placeholders
        </p>
      </div>

      <!-- Available Placeholders Info -->
      <div class="bg-gradient-to-r from-primary-50 to-secondary-50 dark:from-primary-900/20 dark:to-secondary-900/20 border border-primary-200 dark:border-primary-800 rounded-xl p-4">
        <div class="flex">
          <div class="flex-shrink-0">
            <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/40 rounded-lg flex items-center justify-center">
              <svg class="h-5 w-5 text-primary-600 dark:text-primary-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
              </svg>
            </div>
          </div>
          <div class="ml-4 flex-1">
            <h3 class="text-sm font-semibold text-primary-900 dark:text-primary-300 mb-2">Available Placeholders</h3>
            <div class="text-sm text-primary-800 dark:text-primary-400">
              <p class="mb-2">Use these placeholders in your templates:</p>
              <div class="grid grid-cols-2 gap-2 mt-2" v-pre>
                <code class="bg-primary-100 dark:bg-primary-900/40 text-primary-800 dark:text-primary-300 px-2 py-1 rounded text-xs">{{client_name}}</code>
                <code class="bg-primary-100 dark:bg-primary-900/40 text-primary-800 dark:text-primary-300 px-2 py-1 rounded text-xs">{{invoice_number}}</code>
                <code class="bg-primary-100 dark:bg-primary-900/40 text-primary-800 dark:text-primary-300 px-2 py-1 rounded text-xs">{{invoice_amount}}</code>
                <code class="bg-primary-100 dark:bg-primary-900/40 text-primary-800 dark:text-primary-300 px-2 py-1 rounded text-xs">{{due_date}}</code>
                <code class="bg-primary-100 dark:bg-primary-900/40 text-primary-800 dark:text-primary-300 px-2 py-1 rounded text-xs">{{company_name}}</code>
                <code class="bg-primary-100 dark:bg-primary-900/40 text-primary-800 dark:text-primary-300 px-2 py-1 rounded text-xs">{{days_overdue}}</code>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="isLoading" class="bg-white dark:bg-dark-800 shadow-soft rounded-xl p-8">
        <div class="flex justify-center items-center">
          <svg class="animate-spin h-8 w-8 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          <span class="ml-3 text-neutral-600 dark:text-neutral-400">Loading templates...</span>
        </div>
      </div>

      <!-- Templates List -->
      <div v-else class="space-y-4">
        <div
          v-for="template in templates"
          :key="template.id"
          class="bg-white dark:bg-dark-800 shadow-soft rounded-xl overflow-hidden"
        >
          <div class="px-6 py-4 border-b border-neutral-200 dark:border-dark-700">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-3">
                <div>
                  <h3 class="text-lg font-medium text-neutral-900 dark:text-neutral-50">{{ template.name }}</h3>
                  <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">{{ template.description }}</p>
                </div>
              </div>
              <div class="flex items-center gap-3">
                <!-- Language Selector in View Mode -->
                <div class="flex items-center gap-2">
                  <label :for="`view-language-${template.id}`" class="text-sm font-medium text-neutral-700 dark:text-neutral-300">
                    Language:
                  </label>
                  <select
                    :id="`view-language-${template.id}`"
                    v-model="template.selectedLanguage"
                    @change="switchViewLanguage(template)"
                    class="block bg-white dark:bg-dark-900 border border-neutral-300 dark:border-dark-600 text-neutral-900 dark:text-neutral-50 rounded-lg shadow-sm py-1.5 px-2 pr-8 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm"
                  >
                    <option value="en">🇬🇧 EN</option>
                    <option value="de">🇩🇪 DE</option>
                    <option value="fr">🇫🇷 FR</option>
                    <option value="es">🇪🇸 ES</option>
                  </select>
                </div>
                <button
                  @click="toggleEdit(template.id)"
                  class="ml-4 inline-flex items-center px-3 py-2 border border-neutral-300 dark:border-dark-600 shadow-soft text-sm leading-4 font-medium rounded-lg text-neutral-700 dark:text-neutral-300 bg-white dark:bg-dark-700 hover:bg-neutral-50 dark:hover:bg-dark-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors"
                >
                  <svg v-if="editingId !== template.id" class="-ml-0.5 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                  </svg>
                  <svg v-else class="-ml-0.5 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                  </svg>
                  {{ editingId === template.id ? 'Cancel' : 'Edit' }}
                </button>
            </div>
          </div>

          <!-- View Mode -->
          <div v-if="editingId !== template.id" class="px-6 py-5">
            <div class="space-y-4">
              <div>
                <dt class="text-sm font-medium text-neutral-500 dark:text-neutral-400 mb-1">Subject</dt>
                <dd class="text-sm text-neutral-900 dark:text-neutral-50 bg-neutral-50 dark:bg-dark-700 p-3 rounded-lg">{{ template.subject }}</dd>
              </div>
              <div>
                <dt class="text-sm font-medium text-neutral-500 dark:text-neutral-400 mb-1">Email Body</dt>
                <dd class="text-sm text-neutral-900 dark:text-neutral-50 bg-neutral-50 dark:bg-dark-700 p-3 rounded-lg whitespace-pre-wrap">{{ template.body }}</dd>
              </div>
            </div>
          </div>

          <!-- Edit Mode -->
          <form v-else @submit.prevent="saveTemplate(template.id)" class="px-6 py-5">
            <div class="space-y-4">
              <!-- Tone Presets -->
              <div class="bg-gradient-to-r from-secondary-50 to-primary-50 dark:from-secondary-900/20 dark:to-primary-900/20 border border-secondary-200 dark:border-secondary-800 rounded-xl p-4">
                <div class="flex items-center justify-between">
                  <div>
                    <h4 class="text-sm font-semibold text-secondary-900 dark:text-secondary-300 mb-1">Load Preset Tone</h4>
                    <p class="text-xs text-secondary-700 dark:text-secondary-400">Choose a pre-written template optimized for conversion</p>
                  </div>
                  <div class="flex gap-2">
                    <button
                      type="button"
                      @click="loadPreset(template.id, 'friendly')"
                      class="px-3 py-1.5 text-xs font-medium rounded-lg border-2 border-success-300 dark:border-success-700 bg-white dark:bg-dark-800 text-success-700 dark:text-success-300 hover:bg-success-50 dark:hover:bg-success-900/20 transition-colors"
                    >
                      Friendly
                    </button>
                    <button
                      type="button"
                      @click="loadPreset(template.id, 'neutral')"
                      class="px-3 py-1.5 text-xs font-medium rounded-lg border-2 border-primary-300 dark:border-primary-700 bg-white dark:bg-dark-800 text-primary-700 dark:text-primary-300 hover:bg-primary-50 dark:hover:bg-primary-900/20 transition-colors"
                    >
                      Neutral
                    </button>
                    <button
                      type="button"
                      @click="loadPreset(template.id, 'firm')"
                      class="px-3 py-1.5 text-xs font-medium rounded-lg border-2 border-warning-300 dark:border-warning-700 bg-white dark:bg-dark-800 text-warning-700 dark:text-warning-300 hover:bg-warning-50 dark:hover:bg-warning-900/20 transition-colors"
                    >
                      Firm
                    </button>
                  </div>
                </div>
              </div>

              <div>
                <label :for="`subject-${template.id}`" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1">
                  Subject <span class="text-danger-500 dark:text-danger-400">*</span>
                </label>
                <input
                  :id="`subject-${template.id}`"
                  v-model="editForms[template.id].subject"
                  type="text"
                  required
                  class="block w-full bg-white dark:bg-dark-900 border border-neutral-300 dark:border-dark-600 text-neutral-900 dark:text-neutral-50 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm"
                  placeholder="Payment Reminder: Invoice {{invoice_number}}"
                />
              </div>
              <div>
                <label :for="`body-${template.id}`" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1">
                  Email Body <span class="text-danger-500 dark:text-danger-400">*</span>
                </label>
                <textarea
                  :id="`body-${template.id}`"
                  v-model="editForms[template.id].body"
                  rows="12"
                  required
                  class="block w-full bg-white dark:bg-dark-900 border border-neutral-300 dark:border-dark-600 text-neutral-900 dark:text-neutral-50 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm font-mono text-xs"
                  placeholder="Dear {{client_name}}..."
                ></textarea>
                <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400" v-pre>Use placeholders like {{client_name}}, {{invoice_number}}, etc.</p>
              </div>
              <div class="flex justify-end space-x-3 pt-4 border-t border-neutral-200 dark:border-dark-700">
                <button
                  type="button"
                  @click="cancelEdit"
                  class="inline-flex items-center px-4 py-2 border border-neutral-300 dark:border-dark-600 shadow-soft text-sm font-medium rounded-lg text-neutral-700 dark:text-neutral-300 bg-white dark:bg-dark-700 hover:bg-neutral-50 dark:hover:bg-dark-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors"
                >
                  Cancel
                </button>
                <button
                  type="button"
                  @click="previewTemplate(template.id)"
                  class="inline-flex items-center px-4 py-2 border border-neutral-300 dark:border-dark-600 shadow-soft text-sm font-medium rounded-lg text-neutral-700 dark:text-neutral-300 bg-white dark:bg-dark-700 hover:bg-neutral-50 dark:hover:bg-dark-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors"
                >
                  <svg class="-ml-1 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                  </svg>
                  Preview
                </button>
                <button
                  type="button"
                  @click="sendTestEmail(template.id)"
                  :disabled="isSendingTest"
                  class="inline-flex items-center px-4 py-2 border border-neutral-300 dark:border-dark-600 shadow-soft text-sm font-medium rounded-lg text-neutral-700 dark:text-neutral-300 bg-white dark:bg-dark-700 hover:bg-neutral-50 dark:hover:bg-dark-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  <svg v-if="isSendingTest" class="animate-spin -ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  <svg v-else class="-ml-1 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                  </svg>
                  {{ isSendingTest ? 'Sending...' : 'Send Test' }}
                </button>
                <button
                  type="submit"
                  :disabled="isSaving"
                  class="inline-flex items-center px-4 py-2 border border-transparent shadow-soft text-sm font-medium rounded-lg text-white bg-primary hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary disabled:opacity-50 transition-colors"
                >
                  <svg v-if="isSaving" class="animate-spin -ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  {{ isSaving ? 'Saving...' : 'Save Changes' }}
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- Preview Modal -->
      <div v-if="previewData" class="fixed z-10 inset-0 overflow-y-auto">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
          <div class="fixed inset-0 bg-neutral-500 dark:bg-neutral-900 bg-opacity-75 dark:bg-opacity-75 transition-opacity" @click="closePreview"></div>
          
          <div class="inline-block align-bottom bg-white dark:bg-dark-800 rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full">
            <div class="bg-white dark:bg-dark-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
              <div class="sm:flex sm:items-start">
                <div class="w-full mt-3 text-center sm:mt-0 sm:text-left">
                  <h3 class="text-lg leading-6 font-medium text-neutral-900 dark:text-neutral-50 mb-4">
                    Email Preview
                  </h3>
                  <div class="border border-neutral-300 dark:border-dark-600 rounded-xl overflow-hidden">
                    <div class="bg-neutral-50 dark:bg-dark-700 px-4 py-3 border-b border-neutral-300 dark:border-dark-600">
                      <div class="text-sm">
                        <span class="font-medium text-neutral-700 dark:text-neutral-300">Subject:</span>
                        <span class="ml-2 text-neutral-900 dark:text-neutral-50">{{ previewData.subject }}</span>
                      </div>
                    </div>
                    <div class="bg-white dark:bg-dark-800 px-4 py-4">
                      <div class="text-sm text-neutral-900 dark:text-neutral-50 whitespace-pre-wrap">{{ previewData.body }}</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="bg-neutral-50 dark:bg-dark-900 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
              <button
                @click="closePreview"
                type="button"
                class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-soft px-4 py-2 bg-primary text-base font-medium text-white hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:ml-3 sm:w-auto sm:text-sm transition-colors"
              >
                Close
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  </AppLayout>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import AppLayout from '@/components/AppLayout.vue'
import { useEmailTemplateStore } from '@/stores/emailTemplates'
import { useAuthStore } from '@/stores/auth'
import { useNotificationStore } from '@/stores/notifications'

const emailTemplateStore = useEmailTemplateStore()
const authStore = useAuthStore()
const notificationStore = useNotificationStore()

const templates = ref([])
const isLoading = ref(true)
const isSaving = ref(false)
const isSendingTest = ref(false)
const editingId = ref(null)
const editForms = reactive({})
const previewData = ref(null)
const allTemplates = ref([]) // Store all templates for all languages

// High-converting preset templates with multi-language support
const tonePresets = {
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

const toggleEdit = (templateId) => {
  if (editingId.value === templateId) {
    editingId.value = null
  } else {
    editingId.value = templateId
    const template = templates.value.find(t => t.id === templateId)
    if (template) {
      editForms[templateId] = {
        subject: template.subject,
        body: template.body,
        language: template.selectedLanguage || template.language,
        template_type: template.template_type
      }
    }
  }
}

const switchViewLanguage = (template) => {
  const selectedLang = template.selectedLanguage
  
  // Find the template with the same type but the selected language
  const targetTemplate = allTemplates.value.find(t => 
    t.template_type === template.template_type && 
    t.language === selectedLang
  )
  
  if (targetTemplate) {
    // Update the template in the view
    const index = templates.value.findIndex(t => t.template_type === template.template_type)
    if (index !== -1) {
      // Preserve the friendly name and description
      const name = templates.value[index].name
      const description = templates.value[index].description
      const selectedLanguage = template.selectedLanguage
      
      templates.value[index] = {
        ...targetTemplate,
        name,
        description,
        selectedLanguage
      }
    }
  } else {
    notificationStore.error(`No ${getLanguageLabel(selectedLang)} template found for this type`)
    // Revert language selection
    template.selectedLanguage = template.language
  }
}

const cancelEdit = () => {
  editingId.value = null
}

const saveTemplate = async (templateId) => {
  isSaving.value = true
  try {
    // Update template via API
    const updatedTemplate = await emailTemplateStore.updateTemplate(templateId, editForms[templateId])
    
    // Update the template in templates array
    const templateIndex = templates.value.findIndex(t => t.id === templateId)
    if (templateIndex !== -1) {
      const currentTemplate = templates.value[templateIndex]
      templates.value[templateIndex] = {
        ...updatedTemplate,
        name: currentTemplate.name,
        description: currentTemplate.description,
        selectedLanguage: updatedTemplate.language
      }
    }
    
    // Update the template in allTemplates array
    const allTemplateIndex = allTemplates.value.findIndex(t => t.id === templateId)
    if (allTemplateIndex !== -1) {
      allTemplates.value[allTemplateIndex] = {
        ...updatedTemplate
      }
    }
    
    notificationStore.success('Email template updated successfully!')
    editingId.value = null
  } catch (error) {
    console.error('Failed to save template:', error)
    const errorMessage = error.response?.data?.message || 'Failed to save template'
    notificationStore.error(errorMessage)
  } finally {
    isSaving.value = false
  }
}

const previewTemplate = async (templateId) => {
  try {
    const formData = editForms[templateId]
    const template = templates.value.find(t => t.id === templateId)
    
    // Call the preview API endpoint with language and template_type
    const preview = await emailTemplateStore.previewTemplate({
      subject: formData.subject,
      body: formData.body,
      language: formData.language,
      template_type: template.template_type
    })
    
    previewData.value = preview
  } catch (error) {
    console.error('Failed to preview template:', error)
    
    // Fallback to local preview if API fails
    const formData = editForms[templateId]
    
    // Sample data for preview
    const sampleData = {
      client_name: 'John Doe',
      invoice_number: 'INV-2024-001',
      invoice_amount: '$1,500.00',
      due_date: 'February 15, 2024',
      company_name: 'Your Company Name',
      days_overdue: '5'
    }
    
    let subject = formData.subject
    let body = formData.body
    
    // Replace placeholders
    Object.keys(sampleData).forEach(key => {
      const placeholder = `{{${key}}}`
      subject = subject.replace(new RegExp(placeholder, 'g'), sampleData[key])
      body = body.replace(new RegExp(placeholder, 'g'), sampleData[key])
    })
    
    previewData.value = { subject, body }
  }
}

const closePreview = () => {
  previewData.value = null
}

const getLanguageLabel = (languageCode) => {
  const labels = {
    'en': '🇬🇧 English',
    'de': '🇩🇪 Deutsch',
    'fr': '🇫🇷 Français',
    'es': '🇪🇸 Español'
  }
  return labels[languageCode] || languageCode
}

const loadAllTemplates = async () => {
  isLoading.value = true
  try {
    // Load templates for all languages
    const languages = ['en', 'de', 'fr', 'es']
    const allTemplatesData = []
    
    for (const lang of languages) {
      await emailTemplateStore.fetchTemplates(lang)
      allTemplatesData.push(...emailTemplateStore.templates.map(t => ({ ...t, language: lang })))
    }
    
    allTemplates.value = allTemplatesData
    
    // Get user's preferred language (default to 'en' if not set)
    const userLanguage = authStore.user?.language || 'en'
    
    // Group templates by type and show one of each type (default to user's language)
    const templatesByType = {}
    const requiredTypes = ['before_due', 'on_due', 'overdue']
    
    requiredTypes.forEach(type => {
      // Try to find user's language version first, fallback to English, then any language
      const template = allTemplatesData.find(t => t.template_type === type && t.language === userLanguage) ||
                      allTemplatesData.find(t => t.template_type === type && t.language === 'en') ||
                      allTemplatesData.find(t => t.template_type === type)
      if (template) {
        templatesByType[type] = template
      }
    })
    
    templates.value = Object.values(templatesByType)
    
    // Map template types to friendly names and descriptions
    const templateTypeMap = {
      'before_due': {
        name: 'Before Due Date',
        description: 'Sent before the invoice is due'
      },
      'on_due': {
        name: 'On Due Date',
        description: 'Sent on the day the invoice is due'
      },
      'overdue': {
        name: 'After Due Date',
        description: 'Sent after the invoice is overdue'
      }
    }
    
    // Enhance templates with friendly names
    templates.value = templates.value.map(template => ({
      ...template,
      name: templateTypeMap[template.template_type]?.name || template.template_type,
      description: templateTypeMap[template.template_type]?.description || '',
      selectedLanguage: template.language // Initialize selectedLanguage for the view mode selector
    }))
  } catch (error) {
    console.error('Failed to load templates:', error)
    notificationStore.error('Failed to load email templates. Please try again.')
  } finally {
    isLoading.value = false
  }
}

const loadPreset = (templateId, tone) => {
  const formData = editForms[templateId]
  if (!formData) return
  
  const template = templates.value.find(t => t.id === templateId)
  if (!template) return
  
  const currentLanguage = formData.language
  const preset = tonePresets[template.template_type]?.[tone]?.[currentLanguage]
  
  if (!preset) {
    notificationStore.error('Preset not found for this template type and language')
    return
  }
  
  editForms[templateId] = {
    subject: preset.subject,
    body: preset.body,
    language: currentLanguage,
    template_type: template.template_type
  }
  
  notificationStore.success(`${tone.charAt(0).toUpperCase() + tone.slice(1)} tone loaded! You can customize it further.`)
}

const sendTestEmail = async (templateId) => {
  const formData = editForms[templateId]
  const template = templates.value.find(t => t.id === templateId)
  
  if (!formData || !formData.subject || !formData.body) {
    notificationStore.error('Please fill in subject and body before sending test email')
    return
  }
  
  isSendingTest.value = true
  try {
    // Call API endpoint to send test email with language and template_type
    await emailTemplateStore.sendTestEmail({
      subject: formData.subject,
      body: formData.body,
      language: formData.language,
      template_type: template.template_type
    })
    
    notificationStore.success(`Test email sent to ${authStore.user?.email || 'your email'}!`)
  } catch (error) {
    console.error('Failed to send test email:', error)
    notificationStore.error(error.response?.data?.message || 'Failed to send test email')
  } finally {
    isSendingTest.value = false
  }
}

onMounted(async () => {
  isLoading.value = true
  try {
    // Load all templates for all languages
    await loadAllTemplates()
  } catch (error) {
    console.error('Failed to load templates:', error)
    notificationStore.error('Failed to load email templates. Please try again.')
  } finally {
    isLoading.value = false
  }
})
</script>
