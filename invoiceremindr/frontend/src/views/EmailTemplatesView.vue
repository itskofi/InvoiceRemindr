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
const editingId = ref(null)
const editForms = reactive({})
const previewData = ref(null)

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
