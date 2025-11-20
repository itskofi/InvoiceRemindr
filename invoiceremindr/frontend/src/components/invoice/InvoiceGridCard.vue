<template>
  <Card
    hoverable
    class="animate-fade-in-up"
    :style="{ animationDelay: `${animationDelay}ms` }"
  >
    <div class="space-y-4">
      <div class="flex items-start justify-between">
        <div>
          <router-link
            :to="`/invoices/${invoice.id}`"
            class="text-lg font-semibold text-neutral-900 dark:text-neutral-50 hover:text-primary-600 dark:hover:text-primary-400 transition-colors"
          >
            {{ invoice.invoice_number }}
          </router-link>
          <p class="text-sm text-neutral-600 dark:text-neutral-400 mt-1">{{ invoice.client?.name }}</p>
        </div>
        <Badge
          :variant="statusVariant"
          :pulse="isOverdue"
        >
          {{ statusText }}
        </Badge>
      </div>

      <div class="space-y-2">
        <div class="flex items-center justify-between text-sm">
          <span class="text-neutral-600 dark:text-neutral-400">Amount</span>
          <span class="font-semibold text-neutral-900 dark:text-neutral-50">{{ formattedAmount }}</span>
        </div>
        <div class="flex items-center justify-between text-sm">
          <span class="text-neutral-600 dark:text-neutral-400">Due Date</span>
          <span class="text-neutral-900 dark:text-neutral-50">{{ formattedDueDate }}</span>
        </div>
        <div v-if="invoice.reminder_schedule" class="pt-2 border-t border-neutral-100 dark:border-dark-600">
          <div class="flex items-start space-x-2">
            <svg class="w-4 h-4 text-primary-600 dark:text-primary-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
            </svg>
            <div class="flex-1 min-w-0">
              <p class="text-xs font-medium text-primary-700 dark:text-primary-400">{{ invoice.reminder_schedule.name }}</p>
              <p v-if="invoice.reminders_enabled === false" class="text-xs text-neutral-500 dark:text-neutral-400 mt-0.5">(Reminders disabled)</p>
            </div>
          </div>
        </div>
        <div v-else-if="!invoice.is_paid" class="pt-2 border-t border-neutral-100 dark:border-dark-600">
          <div class="flex items-center space-x-1.5 text-xs text-neutral-500 dark:text-neutral-400">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
            </svg>
            <span>No reminder schedule</span>
          </div>
        </div>
      </div>

      <div class="flex items-center space-x-2 pt-4 border-t border-neutral-200 dark:border-dark-700">
        <router-link :to="`/invoices/${invoice.id}`" class="flex-1">
          <Button variant="ghost" size="sm" full-width>View</Button>
        </router-link>
        <Button
          v-if="!invoice.is_paid"
          @click="handleMarkAsPaid"
          variant="success"
          size="sm"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
          </svg>
        </Button>
        <Button
          @click="handleDelete"
          variant="danger"
          size="sm"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
          </svg>
        </Button>
      </div>
    </div>
  </Card>
</template>

<script setup>
import { computed } from 'vue'
import Card from '../ui/Card.vue'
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
