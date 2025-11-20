<template>
  <Card title="Quick Stats" class="animate-fade-in-up">
    <dl class="space-y-5">
      <!-- Days Since Invoice -->
      <div class="relative overflow-hidden rounded-lg bg-gradient-to-br from-primary-50 to-primary-100 dark:from-primary-900/20 dark:to-primary-800/10 p-4">
        <dt class="text-xs font-medium text-primary-600 dark:text-primary-400 mb-2">Days Since Invoice</dt>
        <dd class="text-3xl font-bold text-primary-700 dark:text-primary-300">{{ daysSinceInvoice }}</dd>
        <div class="absolute top-2 right-2 w-12 h-12 bg-primary-200/30 dark:bg-primary-700/20 rounded-full blur-xl"></div>
      </div>

      <!-- Days Until Due -->
      <div
        class="relative overflow-hidden rounded-lg bg-gradient-to-br p-4"
        :class="daysUntilDue < 0
          ? 'from-danger-50 to-danger-100 dark:from-danger-900/20 dark:to-danger-800/10'
          : 'from-warning-50 to-warning-100 dark:from-warning-900/20 dark:to-warning-800/10'"
      >
        <dt
          class="text-xs font-medium mb-2"
          :class="daysUntilDue < 0
            ? 'text-danger-600 dark:text-danger-400'
            : 'text-warning-600 dark:text-warning-400'"
        >
          Days Until Due
        </dt>
        <dd
          class="text-3xl font-bold"
          :class="daysUntilDue < 0
            ? 'text-danger-700 dark:text-danger-300'
            : 'text-warning-700 dark:text-warning-300'"
        >
          {{ daysUntilDue }}
        </dd>
        <div
          class="absolute top-2 right-2 w-12 h-12 rounded-full blur-xl"
          :class="daysUntilDue < 0
            ? 'bg-danger-200/30 dark:bg-danger-700/20'
            : 'bg-warning-200/30 dark:bg-warning-700/20'"
        ></div>
      </div>

      <!-- Reminders Sent -->
      <div class="relative overflow-hidden rounded-lg bg-gradient-to-br from-secondary-50 to-secondary-100 dark:from-secondary-900/20 dark:to-secondary-800/10 p-4">
        <dt class="text-xs font-medium text-secondary-600 dark:text-secondary-400 mb-2">Reminders Sent</dt>
        <dd class="text-3xl font-bold text-secondary-700 dark:text-secondary-300">{{ remindersSentCount }}</dd>
        <div class="absolute top-2 right-2 w-12 h-12 bg-secondary-200/30 dark:bg-secondary-700/20 rounded-full blur-xl"></div>
      </div>
    </dl>

    <!-- Next Scheduled Reminder -->
    <div
      v-if="nextReminder && !isPaid"
      class="mt-6 p-4 bg-gradient-to-r from-primary-50 to-secondary-50 dark:from-primary-900/20 dark:to-secondary-900/20 rounded-xl border border-primary-200 dark:border-primary-800"
    >
      <div class="flex items-start">
        <div class="flex-shrink-0">
          <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/40 rounded-lg flex items-center justify-center">
            <svg class="h-5 w-5 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
        </div>
        <div class="ml-3 flex-1">
          <h4 class="text-sm font-semibold text-primary-900 dark:text-primary-300 mb-1">Next Auto-Reminder</h4>
          <p class="text-sm text-primary-800 dark:text-primary-400">
            {{ nextReminder.date }} at {{ nextReminder.time }}
          </p>
          <p class="text-xs text-primary-600 dark:text-primary-500 mt-1">
            Type: {{ nextReminder.type }}
          </p>
        </div>
      </div>
    </div>
  </Card>
</template>

<script setup>
import { computed } from 'vue'
import Card from '../ui/Card.vue'

const props = defineProps({
  invoiceDate: {
    type: String,
    required: true
  },
  dueDate: {
    type: String,
    required: true
  },
  isPaid: {
    type: Boolean,
    default: false
  },
  reminderHistory: {
    type: Array,
    default: () => []
  },
  nextReminder: {
    type: Object,
    default: null
  }
})

const daysSinceInvoice = computed(() => {
  const today = new Date()
  today.setHours(0, 0, 0, 0)
  const invoiceDate = new Date(props.invoiceDate)
  invoiceDate.setHours(0, 0, 0, 0)
  const diffTime = today - invoiceDate
  return Math.floor(diffTime / (1000 * 60 * 60 * 24))
})

const daysUntilDue = computed(() => {
  const today = new Date()
  today.setHours(0, 0, 0, 0)
  const dueDate = new Date(props.dueDate)
  dueDate.setHours(0, 0, 0, 0)
  const diffTime = dueDate - today
  return Math.floor(diffTime / (1000 * 60 * 60 * 24))
})

const remindersSentCount = computed(() => {
  return props.reminderHistory?.length || 0
})
</script>
