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
              <div>
                <h3 class="text-lg font-medium text-neutral-900 dark:text-neutral-50">{{ template.name }}</h3>
                <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">{{ template.description }}</p>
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

// High-converting preset templates
const tonePresets = {
  before_due: {
    friendly: {
      subject: 'Friendly reminder — invoice {{invoice_number}} is due on {{due_date}}',
      body: `Hi {{client_name}},

I hope this message finds you well! I wanted to send a friendly reminder that invoice {{invoice_number}} for {{invoice_amount}} is due on {{due_date}}.

If you've already taken care of this, please disregard this message — and thank you! If you have any questions about the invoice or need any clarification, I'm here to help.

You can make payment at your earliest convenience. Just reply to this email if you need anything.

Best regards,
{{company_name}}`
    },
    neutral: {
      subject: 'Payment reminder: Invoice {{invoice_number}} due {{due_date}}',
      body: `Dear {{client_name}},

This is a reminder that invoice {{invoice_number}} for {{invoice_amount}} is due on {{due_date}}.

Please process this payment at your earliest convenience. If you have any questions or concerns regarding this invoice, please don't hesitate to contact us.

Thank you for your prompt attention to this matter.

Best regards,
{{company_name}}`
    },
    firm: {
      subject: 'Action required: Invoice {{invoice_number}} due soon',
      body: `Dear {{client_name}},

This is to remind you that invoice {{invoice_number}} for {{invoice_amount}} is due on {{due_date}}.

To avoid any service interruption, please ensure payment is processed by the due date.

If you have any questions or need to discuss payment arrangements, please contact us immediately.

Thank you,
{{company_name}}`
    }
  },
  on_due: {
    friendly: {
      subject: 'Invoice {{invoice_number}} is due today',
      body: `Hi {{client_name}},

Just a quick note that invoice {{invoice_number}} for {{invoice_amount}} is due today.

If you've already sent payment, thank you so much! If not, I'd appreciate if you could process it today. Please let me know once it's done so I can confirm receipt.

If there are any issues or questions, just reply to this email.

Thanks!
{{company_name}}`
    },
    neutral: {
      subject: 'Invoice {{invoice_number}} due today — {{due_date}}',
      body: `Dear {{client_name}},

This is a reminder that invoice {{invoice_number}} for {{invoice_amount}} is due today ({{due_date}}).

Please confirm payment has been processed. If you've already paid, please disregard this message.

If you have any questions, please contact us.

Best regards,
{{company_name}}`
    },
    firm: {
      subject: 'Urgent: Invoice {{invoice_number}} due today',
      body: `Dear {{client_name}},

Invoice {{invoice_number}} for {{invoice_amount}} is due today ({{due_date}}).

Please process payment immediately to avoid late fees and service interruption.

Contact us immediately if there are any issues.

{{company_name}}`
    }
  },
  overdue: {
    friendly: {
      subject: 'Overdue invoice {{invoice_number}} — let\'s resolve this',
      body: `Hi {{client_name}},

I wanted to reach out regarding invoice {{invoice_number}} for {{invoice_amount}}, which was due on {{due_date}} ({{days_overdue}} days ago).

I understand that sometimes things slip through the cracks or unexpected issues come up. If there's a problem with the invoice or you need to discuss payment arrangements, please let me know — I'm happy to help work something out.

Could you please send payment this week or get in touch to discuss? I really appreciate your business and want to make this as smooth as possible.

Thanks for your attention to this,
{{company_name}}`
    },
    neutral: {
      subject: 'Overdue: Invoice {{invoice_number}}',
      body: `Dear {{client_name}},

Invoice {{invoice_number}} for {{invoice_amount}} is now {{days_overdue}} days overdue (due date was {{due_date}}).

Please process payment immediately. If you've already paid, please send confirmation.

If there are any issues preventing payment, please contact us to discuss.

Best regards,
{{company_name}}`
    },
    firm: {
      subject: 'Final notice: Invoice {{invoice_number}} overdue',
      body: `Dear {{client_name}},

Invoice {{invoice_number}} for {{invoice_amount}} is now {{days_overdue}} days overdue. The original due date was {{due_date}}.

This is a final courtesy notice. Payment must be received within 3 business days to avoid:
• Late payment fees
• Service suspension
• Collection proceedings

Please remit payment immediately or contact us to make arrangements.

{{company_name}}`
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
        body: template.body
      }
    }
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
    
    // Update local data
    const template = templates.value.find(t => t.id === templateId)
    if (template) {
      template.subject = updatedTemplate.subject
      template.body = updatedTemplate.body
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
    
    // Call the preview API endpoint
    const preview = await emailTemplateStore.previewTemplate({
      language: template?.language || 'en',
      template_type: template?.template_type || 'before_due',
      subject: formData.subject,
      body: formData.body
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

const loadPreset = (templateId, tone) => {
  const template = templates.value.find(t => t.id === templateId)
  if (!template) return
  
  const preset = tonePresets[template.template_type]?.[tone]
  if (!preset) {
    notificationStore.error('Preset not found for this template type')
    return
  }
  
  editForms[templateId] = {
    subject: preset.subject,
    body: preset.body
  }
  
  notificationStore.success(`${tone.charAt(0).toUpperCase() + tone.slice(1)} tone loaded! You can customize it further.`)
}

const sendTestEmail = async (templateId) => {
  const template = templates.value.find(t => t.id === templateId)
  const formData = editForms[templateId]
  
  if (!formData || !formData.subject || !formData.body) {
    notificationStore.error('Please fill in subject and body before sending test email')
    return
  }
  
  isSendingTest.value = true
  try {
    // Call API endpoint to send test email
    await emailTemplateStore.sendTestEmail({
      language: template?.language || 'en',
      template_type: template?.template_type || 'before_due',
      subject: formData.subject,
      body: formData.body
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
    // Ensure user is loaded
    if (!authStore.user) {
      await authStore.fetchUser()
    }

    // Get user's language preference (default to 'en' if not set)
    const userLanguage = authStore.user?.language || 'en'
    
    // Fetch templates from API
    await emailTemplateStore.fetchTemplates(userLanguage)
    
    templates.value = emailTemplateStore.templates
    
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
    
    // Enhance templates with friendly names and set language if missing
    templates.value = templates.value.map(template => {
      const enhancedTemplate = {
        ...template,
        language: template.language || userLanguage,
        name: templateTypeMap[template.template_type]?.name || template.template_type,
        description: templateTypeMap[template.template_type]?.description || ''
      }
      return enhancedTemplate
    })
  } catch (error) {
    console.error('Failed to load templates:', error)
    notificationStore.error('Failed to load email templates. Please try again.')
  } finally {
    isLoading.value = false
  }
})
</script>
