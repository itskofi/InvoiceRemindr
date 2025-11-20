<template>
  <div class="mb-8 flex flex-wrap gap-3">
    <Button
      v-if="!isPaid"
      @click="handleMarkAsPaid"
      variant="success"
      size="md"
    >
      <template #icon>
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
      </template>
      Mark as Paid
    </Button>

    <Button
      @click="handlePreviewEmail"
      variant="ghost"
      size="md"
    >
      <template #icon>
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
        </svg>
      </template>
      Preview Email
    </Button>

    <Button
      @click="handleSendReminder"
      :loading="isSendingReminder"
      :disabled="isSendingReminder"
      variant="secondary"
      size="md"
    >
      <template #icon>
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
        </svg>
      </template>
      Send Reminder
    </Button>

    <router-link :to="`/invoices/${invoiceId}/edit`">
      <Button variant="ghost" size="md">
        <template #icon>
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
          </svg>
        </template>
        Edit
      </Button>
    </router-link>

    <Button
      @click="handleDelete"
      variant="danger"
      size="md"
    >
      <template #icon>
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
        </svg>
      </template>
      Delete
    </Button>
  </div>
</template>

<script setup>
import Button from '../ui/Button.vue'

const props = defineProps({
  invoiceId: {
    type: [String, Number],
    required: true
  },
  isPaid: {
    type: Boolean,
    default: false
  },
  isSendingReminder: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['mark-paid', 'preview-email', 'send-reminder', 'delete'])

const handleMarkAsPaid = () => {
  emit('mark-paid')
}

const handlePreviewEmail = () => {
  emit('preview-email')
}

const handleSendReminder = () => {
  emit('send-reminder')
}

const handleDelete = () => {
  emit('delete')
}
</script>
