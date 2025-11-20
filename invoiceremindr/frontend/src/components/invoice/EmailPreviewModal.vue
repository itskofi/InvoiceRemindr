<template>
  <Modal
    :model-value="show"
    title="Email Preview"
    size="3xl"
    @close="handleClose"
  >
    <template #default>
      <div v-if="isLoading" class="flex justify-center items-center py-12">
        <svg class="animate-spin h-8 w-8 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
      </div>

      <div v-else-if="emailData" class="border border-neutral-300 dark:border-dark-600 rounded-xl overflow-hidden">
        <div class="bg-neutral-50 dark:bg-dark-700 px-4 py-3 border-b border-neutral-300 dark:border-dark-600 space-y-2">
          <div class="text-sm">
            <span class="font-medium text-neutral-700 dark:text-neutral-300">To:</span>
            <span class="ml-2 text-neutral-900 dark:text-neutral-50">{{ recipientEmail }}</span>
          </div>
          <div class="text-sm">
            <span class="font-medium text-neutral-700 dark:text-neutral-300">Subject:</span>
            <span class="ml-2 text-neutral-900 dark:text-neutral-50">{{ emailData.subject }}</span>
          </div>
        </div>
        <div class="bg-white dark:bg-dark-800 px-4 py-4 max-h-96 overflow-y-auto">
          <div class="text-sm text-neutral-900 dark:text-neutral-50 whitespace-pre-wrap">{{ emailData.body }}</div>
        </div>
      </div>
    </template>

    <template #footer>
      <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
        <Button
          @click="handleClose"
          variant="ghost"
        >
          Cancel
        </Button>

        <Button
          @click="handleSendTest"
          :loading="isSendingTest"
          :disabled="isSendingTest"
          variant="secondary"
        >
          {{ isSendingTest ? 'Queueing...' : 'Send Test to Me' }}
        </Button>

        <Button
          @click="handleSendNow"
          :loading="isSending"
          :disabled="isSending"
          variant="primary"
        >
          {{ isSending ? 'Queueing...' : 'Send Now' }}
        </Button>
      </div>
    </template>
  </Modal>
</template>

<script setup>
import Modal from '../ui/Modal.vue'
import Button from '../ui/Button.vue'

const props = defineProps({
  show: {
    type: Boolean,
    default: false
  },
  emailData: {
    type: Object,
    default: null
  },
  recipientEmail: {
    type: String,
    default: ''
  },
  isLoading: {
    type: Boolean,
    default: false
  },
  isSending: {
    type: Boolean,
    default: false
  },
  isSendingTest: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['close', 'send', 'send-test'])

const handleClose = () => {
  emit('close')
}

const handleSendNow = () => {
  emit('send')
}

const handleSendTest = () => {
  emit('send-test')
}
</script>
