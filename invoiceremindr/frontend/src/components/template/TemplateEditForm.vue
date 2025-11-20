<template>
  <form @submit.prevent="handleSubmit" class="px-6 py-5">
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
              @click="loadPreset('friendly')"
              class="px-3 py-1.5 text-xs font-medium rounded-lg border-2 border-success-300 dark:border-success-700 bg-white dark:bg-dark-800 text-success-700 dark:text-success-300 hover:bg-success-50 dark:hover:bg-success-900/20 transition-colors"
            >
              Friendly
            </button>
            <button
              type="button"
              @click="loadPreset('neutral')"
              class="px-3 py-1.5 text-xs font-medium rounded-lg border-2 border-primary-300 dark:border-primary-700 bg-white dark:bg-dark-800 text-primary-700 dark:text-primary-300 hover:bg-primary-50 dark:hover:bg-primary-900/20 transition-colors"
            >
              Neutral
            </button>
            <button
              type="button"
              @click="loadPreset('firm')"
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
          v-model="form.subject"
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
          v-model="form.body"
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
          @click="$emit('cancel')"
          class="inline-flex items-center px-4 py-2 border border-neutral-300 dark:border-dark-600 shadow-soft text-sm font-medium rounded-lg text-neutral-700 dark:text-neutral-300 bg-white dark:bg-dark-700 hover:bg-neutral-50 dark:hover:bg-dark-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors"
        >
          Cancel
        </button>
        <button
          type="button"
          @click="handlePreview"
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
          @click="handleSendTest"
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
</template>

<script setup>
import { reactive } from 'vue'
import { tonePresets } from './tonePresets'
import { useNotificationStore } from '@/stores/notifications'

const props = defineProps({
  template: {
    type: Object,
    required: true
  },
  isSaving: {
    type: Boolean,
    default: false
  },
  isSendingTest: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['save', 'cancel', 'preview', 'send-test'])

const notificationStore = useNotificationStore()

const form = reactive({
  subject: props.template.subject,
  body: props.template.body,
  language: 'en', // Default to en for now
  template_type: props.template.template_type
})

const loadPreset = (tone) => {
  const currentLanguage = form.language
  const preset = tonePresets[form.template_type]?.[tone]?.[currentLanguage]
  
  if (!preset) {
    notificationStore.error('Preset not found for this template type and language')
    return
  }
  
  form.subject = preset.subject
  form.body = preset.body
  
  notificationStore.success(`${tone.charAt(0).toUpperCase() + tone.slice(1)} tone loaded! You can customize it further.`)
}

const handleSubmit = () => {
  emit('save', { ...form })
}

const handlePreview = () => {
  emit('preview', { ...form })
}

const handleSendTest = () => {
  emit('send-test', { ...form })
}
</script>
