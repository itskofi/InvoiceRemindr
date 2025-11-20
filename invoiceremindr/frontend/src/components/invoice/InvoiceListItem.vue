<template>
  <li
    class="px-6 py-5 hover:bg-neutral-50 dark:hover:bg-dark-700/50 transition-all duration-200 animate-fade-in-up"
    :style="{ animationDelay: `${animationDelay}ms` }"
  >
    <div class="flex items-center justify-between">
      <div class="flex-1 min-w-0">
        <div class="flex items-center space-x-3 mb-2">
          <router-link
            :to="`/invoices/${invoice.id}`"
            class="text-base font-semibold text-neutral-900 dark:text-neutral-50 hover:text-primary-600 dark:hover:text-primary-400 transition-colors"
          >
            {{ invoice.invoice_number }}
          </router-link>
          <Badge
            :variant="statusVariant"
            :pulse="isOverdue"
          >
            {{ statusText }}
          </Badge>
        </div>

        <div class="flex items-center space-x-3 text-sm text-neutral-600 dark:text-neutral-400">
          <div class="flex items-center space-x-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            <span>{{ invoice.client?.name }}</span>
          </div>
          <span class="text-neutral-300 dark:text-neutral-600">•</span>
          <div class="flex items-center space-x-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            <span>Due {{ formattedDueDate }}</span>
          </div>
          <span class="text-neutral-300 dark:text-neutral-600">•</span>
          <div class="flex items-center space-x-1.5 font-semibold text-neutral-900 dark:text-neutral-50">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>{{ formattedAmount }}</span>
          </div>
        </div>

        <div v-if="invoice.reminder_schedule" class="flex items-center space-x-2 mt-2">
          <div class="flex items-center space-x-1.5 text-xs px-2 py-1 rounded-md bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400 border border-primary-200 dark:border-primary-800">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
            </svg>
            <span class="font-medium">Reminders: {{ invoice.reminder_schedule.name }}</span>
          </div>
          <span v-if="invoice.reminders_enabled === false" class="text-xs px-2 py-1 rounded-md bg-neutral-100 dark:bg-dark-700 text-neutral-600 dark:text-neutral-400 border border-neutral-200 dark:border-dark-600">
            (Disabled)
          </span>
        </div>
        <div v-else-if="!invoice.is_paid" class="flex items-center space-x-1.5 text-xs text-neutral-500 dark:text-neutral-400 mt-2">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
          </svg>
          <span>No reminder schedule</span>
        </div>
      </div>

      <div class="flex items-center space-x-2">
        <router-link :to="`/invoices/${invoice.id}`">
          <Button variant="ghost" size="sm">View</Button>
        </router-link>
        <Button
          v-if="!invoice.is_paid"
          @click="handleMarkAsPaid"
          variant="success"
          size="sm"
        >
          Mark Paid
        </Button>
        <Button
          @click="handleDelete"
          variant="danger"
          size="sm"
        >
          Delete
        </Button>
      </div>
    </div>
  </li>
</template>

<script setup>
import { computed } from 'vue'
import Badge from '../ui/Badge.vue'
import Button from '../ui/Button.vue'

const props = defineProps({
  invoice: {
    type: Object,
    required: true
  },
  animationDelay: {
    type: Number,
    default: 0
  }
})

const emit = defineEmits(['mark-paid', 'delete'])

const isOverdue = computed(() => {
  if (props.invoice.is_paid) return false
  const today = new Date()
  today.setHours(0, 0, 0, 0)
  const dueDate = new Date(props.invoice.due_date)
  dueDate.setHours(0, 0, 0, 0)
  return dueDate < today
})

const statusVariant = computed(() => {
  if (props.invoice.is_paid) return 'success'
  if (isOverdue.value) return 'danger'
  return 'warning'
})

const statusText = computed(() => {
  if (props.invoice.is_paid) return 'Paid'
  if (isOverdue.value) return 'Overdue'
  return 'Pending'
})

const formattedDueDate = computed(() => {
  return new Date(props.invoice.due_date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  })
})

const formattedAmount = computed(() => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: props.invoice.currency || 'EUR'
  }).format(props.invoice.amount)
})

const handleMarkAsPaid = () => {
  emit('mark-paid', props.invoice.id)
}

const handleDelete = () => {
  emit('delete', props.invoice.id)
}
</script>
