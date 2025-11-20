<template>
  <AppLayout>
    <div class="space-y-6">
      <!-- Header -->
      <TemplateListHeader />

      <!-- Available Placeholders Info -->
      <TemplatePlaceholders />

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
      <TemplateList
        v-else
        :templates="templates"
        :editing-id="editingId"
        :is-saving="isSaving"
        :is-sending-test="isSendingTest"
        @toggle-edit="toggleEdit"
        @cancel-edit="cancelEdit"
        @save="saveTemplate"
        @preview="previewTemplate"
        @send-test="sendTestEmail"
      />

      <!-- Preview Modal -->
      <TemplatePreviewModal
        :preview-data="previewData"
        @close="closePreview"
      />
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import AppLayout from '@/components/AppLayout.vue'
import TemplateListHeader from '@/components/template/TemplateListHeader.vue'
import TemplatePlaceholders from '@/components/template/TemplatePlaceholders.vue'
import TemplateList from '@/components/template/TemplateList.vue'
import TemplatePreviewModal from '@/components/template/TemplatePreviewModal.vue'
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
const previewData = ref(null)

const toggleEdit = (templateId) => {
  if (editingId.value === templateId) {
    editingId.value = null
  } else {
    editingId.value = templateId
  }
}

const cancelEdit = () => {
  editingId.value = null
}

const saveTemplate = async (formData) => {
  const { id: templateId, ...data } = formData
  isSaving.value = true
  try {
    // Update template via API
    const updatedTemplate = await emailTemplateStore.updateTemplate(templateId, data)
    
    // Update the template in templates array
    const templateIndex = templates.value.findIndex(t => t.id === templateId)
    if (templateIndex !== -1) {
      const currentTemplate = templates.value[templateIndex]
      templates.value[templateIndex] = {
        ...updatedTemplate,
        name: currentTemplate.name,
        description: currentTemplate.description,
        selectedLanguage: 'en'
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

const previewTemplate = async (formData) => {
  const { id: templateId, ...data } = formData
  try {
    const template = templates.value.find(t => t.id === templateId)
    
    // Call the preview API endpoint with language and template_type
    const preview = await emailTemplateStore.previewTemplate({
      subject: data.subject,
      body: data.body,
      language: data.language,
      template_type: template.template_type
    })
    
    previewData.value = preview
  } catch (error) {
    console.error('Failed to preview template:', error)
    
    // Fallback to local preview if API fails
    
    // Sample data for preview
    const sampleData = {
      client_name: 'John Doe',
      invoice_number: 'INV-2024-001',
      invoice_amount: '$1,500.00',
      due_date: 'February 15, 2024',
      company_name: 'Your Company Name',
      days_overdue: '5'
    }
    
    let subject = data.subject
    let body = data.body
    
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

const sendTestEmail = async (formData) => {
  const { id: templateId, ...data } = formData
  const template = templates.value.find(t => t.id === templateId)
  
  if (!data.subject || !data.body) {
    notificationStore.error('Please fill in subject and body before sending test email')
    return
  }
  
  isSendingTest.value = true
  try {
    // Call API endpoint to send test email with language and template_type
    await emailTemplateStore.sendTestEmail({
      subject: data.subject,
      body: data.body,
      language: data.language,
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

const loadAllTemplates = async () => {
  isLoading.value = true
  try {
    // Load English templates only
    await emailTemplateStore.fetchTemplates('en')
    const allTemplatesData = emailTemplateStore.templates.map(t => ({ ...t, language: 'en' }))

    // Group templates by type and show one of each required type
    const templatesByType = {}
    const requiredTypes = ['before_due', 'on_due', 'overdue']

    requiredTypes.forEach(type => {
      const template = allTemplatesData.find(t => t.template_type === type && t.language === 'en') ||
                      allTemplatesData.find(t => t.template_type === type)
      if (template) templatesByType[type] = template
    })

    templates.value = Object.values(templatesByType)

    // Map template types to friendly names and descriptions
    const templateTypeMap = {
      'before_due': { name: 'Before Due Date', description: 'Sent before the invoice is due' },
      'on_due': { name: 'On Due Date', description: 'Sent on the day the invoice is due' },
      'overdue': { name: 'After Due Date', description: 'Sent after the invoice is overdue' }
    }

    // Enhance templates with friendly names and fix language to 'en'
    templates.value = templates.value.map(template => ({
      ...template,
      name: templateTypeMap[template.template_type]?.name || template.template_type,
      description: templateTypeMap[template.template_type]?.description || '',
      selectedLanguage: 'en'
    }))
  } catch (error) {
    console.error('Failed to load templates:', error)
    notificationStore.error('Failed to load email templates. Please try again.')
  } finally {
    isLoading.value = false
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
