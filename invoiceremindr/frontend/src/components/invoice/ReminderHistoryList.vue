<template>
  <Card title="Reminder History" class="animate-fade-in-up animation-delay-200">
    <div v-if="!reminderHistory || reminderHistory.length === 0" class="text-center py-12">
      <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-neutral-100 to-neutral-200 dark:from-dark-700 dark:to-dark-600 rounded-2xl mb-4">
        <svg class="w-8 h-8 text-neutral-400 dark:text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
        </svg>
      </div>
      <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">No reminders sent yet</p>
      <p class="text-xs text-neutral-500 dark:text-neutral-500 mt-1">Reminder history will appear here</p>
    </div>

    <div v-else class="space-y-4">
      <div
        v-for="reminder in reminderHistory"
        :key="reminder.id"
        class="relative flex items-start space-x-4 p-3 rounded-lg hover:bg-neutral-50 dark:hover:bg-dark-700 transition-colors"
      >
        <div class="flex-shrink-0">
          <div :class="getIconContainerClass(reminder)" class="w-11 h-11 rounded-xl flex items-center justify-center shadow-soft">
            <svg :class="getIconColorClass(reminder)" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
              <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
              <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
            </svg>
          </div>
        </div>

        <div class="flex-1 min-w-0">
          <div class="flex items-start justify-between">
            <div class="flex-1">
              <p class="text-sm font-semibold" :class="getTextColorClass(reminder)">
                {{ reminder.reminder_description || 'Reminder' }}
              </p>
              <p class="mt-0.5 text-xs text-neutral-600 dark:text-neutral-400">
                to {{ reminder.email_to }}
              </p>
            </div>
            <Badge v-if="reminder.status === 'sent'" variant="success" class="text-xs">Sent</Badge>
            <Badge v-else-if="reminder.status === 'failed'" variant="danger" class="text-xs">Failed</Badge>
          </div>
          <p class="mt-2 text-xs text-neutral-500 dark:text-neutral-400">{{ formatDateTime(reminder.sent_at) }}</p>
        </div>
      </div>
    </div>
  </Card>
</template>

<script setup>
import Card from '../ui/Card.vue'
import Badge from '../ui/Badge.vue'

const props = defineProps({
  reminderHistory: {
    type: Array,
    default: () => []
  }
})

const getIconContainerClass = (reminder) => {
  if (reminder.status === 'failed' || reminder.reminder_description?.includes('overdue')) {
    return 'bg-danger-100 dark:bg-danger-900/20'
  }
  if (reminder.status === 'sent' && reminder.reminder_description?.includes('Due today')) {
    return 'bg-warning-100 dark:bg-warning-900/20'
  }
  if (reminder.status === 'sent' && reminder.reminder_description?.includes('before due')) {
    return 'bg-primary-100 dark:bg-primary-900/20'
  }
  return 'bg-success-100 dark:bg-success-900/20'
}

const getIconColorClass = (reminder) => {
  if (reminder.status === 'failed' || reminder.reminder_description?.includes('overdue')) {
    return 'text-danger-600 dark:text-danger-400'
  }
  if (reminder.status === 'sent' && reminder.reminder_description?.includes('Due today')) {
    return 'text-warning-600 dark:text-warning-400'
  }
  if (reminder.status === 'sent' && reminder.reminder_description?.includes('before due')) {
    return 'text-primary-600 dark:text-primary-400'
  }
  return 'text-success-600 dark:text-success-400'
}

const getTextColorClass = (reminder) => {
  if (reminder.reminder_description?.includes('overdue')) {
    return 'text-danger-600 dark:text-danger-400'
  }
  if (reminder.reminder_description?.includes('Due today')) {
    return 'text-warning-600 dark:text-warning-400'
  }
  if (reminder.reminder_description?.includes('before due')) {
    return 'text-primary-600 dark:text-primary-400'
  }
  return 'text-neutral-900 dark:text-neutral-50'
}

const formatDateTime = (dateString) => {
  if (!dateString) return ''
  return new Date(dateString).toLocaleString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}
</script>
