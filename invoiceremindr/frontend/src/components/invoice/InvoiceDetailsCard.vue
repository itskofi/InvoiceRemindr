<template>
  <Card title="Invoice Details" class="animate-fade-in-up">
    <dl class="grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-2">
      <!-- Invoice Number -->
      <div class="flex items-start space-x-3">
        <div class="flex-shrink-0 w-10 h-10 bg-primary-100 dark:bg-primary-900/20 rounded-lg flex items-center justify-center">
          <svg class="w-5 h-5 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
          </svg>
        </div>
        <div class="flex-1">
          <dt class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Invoice Number</dt>
          <dd class="mt-1 text-base font-semibold text-neutral-900 dark:text-neutral-50">{{ invoice.invoice_number }}</dd>
        </div>
      </div>

      <!-- Amount -->
      <div class="flex items-start space-x-3">
        <div class="flex-shrink-0 w-10 h-10 bg-secondary-100 dark:bg-secondary-900/20 rounded-lg flex items-center justify-center">
          <svg class="w-5 h-5 text-secondary-600 dark:text-secondary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
        </div>
        <div class="flex-1">
          <dt class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Amount</dt>
          <dd class="mt-1 text-xl font-bold text-neutral-900 dark:text-neutral-50">
            {{ formattedAmount }}
          </dd>
        </div>
      </div>

      <!-- Invoice Date -->
      <div class="flex items-start space-x-3">
        <div class="flex-shrink-0 w-10 h-10 bg-success-100 dark:bg-success-900/20 rounded-lg flex items-center justify-center">
          <svg class="w-5 h-5 text-success-600 dark:text-success-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
          </svg>
        </div>
        <div class="flex-1">
          <dt class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Invoice Date</dt>
          <dd class="mt-1 text-base font-semibold text-neutral-900 dark:text-neutral-50">{{ formattedInvoiceDate }}</dd>
        </div>
      </div>

      <!-- Due Date -->
      <div class="flex items-start space-x-3">
        <div :class="dueDateIconClass" class="flex-shrink-0 w-10 h-10 rounded-lg flex items-center justify-center">
          <svg :class="dueDateIconColor" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
        </div>
        <div class="flex-1">
          <dt class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Due Date</dt>
          <dd class="mt-1 text-base font-semibold text-neutral-900 dark:text-neutral-50">
            {{ formattedDueDate }}
            <span v-if="isOverdue" class="ml-2 text-danger-600 dark:text-danger-400 font-medium">(Overdue)</span>
          </dd>
        </div>
      </div>

      <!-- Paid Date -->
      <div v-if="invoice.paid_date" class="sm:col-span-2 flex items-start space-x-3">
        <div class="flex-shrink-0 w-10 h-10 bg-success-100 dark:bg-success-900/20 rounded-lg flex items-center justify-center">
          <svg class="w-5 h-5 text-success-600 dark:text-success-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
        </div>
        <div class="flex-1">
          <dt class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Paid Date</dt>
          <dd class="mt-1 text-base font-semibold text-neutral-900 dark:text-neutral-50">{{ formattedPaidDate }}</dd>
        </div>
      </div>

      <!-- Description -->
      <div v-if="invoice.description" class="sm:col-span-2">
        <dt class="text-sm font-medium text-neutral-600 dark:text-neutral-400 mb-2">Description</dt>
        <dd class="text-sm text-neutral-700 dark:text-neutral-300 bg-neutral-50 dark:bg-dark-700 rounded-lg p-3">{{ invoice.description }}</dd>
      </div>
    </dl>
  </Card>
</template>

<script setup>
import { computed } from 'vue'
import Card from '../ui/Card.vue'

const props = defineProps({
  invoice: {
    type: Object,
    required: true
  }
})

const isOverdue = computed(() => {
  if (props.invoice.is_paid) return false
  const today = new Date()
  today.setHours(0, 0, 0, 0)
  const dueDate = new Date(props.invoice.due_date)
  dueDate.setHours(0, 0, 0, 0)
  return dueDate < today
})

const dueDateIconClass = computed(() => {
  return isOverdue.value
    ? 'bg-danger-100 dark:bg-danger-900/20'
    : 'bg-warning-100 dark:bg-warning-900/20'
})

const dueDateIconColor = computed(() => {
  return isOverdue.value
    ? 'text-danger-600 dark:text-danger-400'
    : 'text-warning-600 dark:text-warning-400'
})

const formattedAmount = computed(() => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: props.invoice.currency || 'EUR'
  }).format(props.invoice.amount)
})

const formatDate = (dateString) => {
  if (!dateString) return ''
  return new Date(dateString).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}

const formattedInvoiceDate = computed(() => formatDate(props.invoice.invoice_date))
const formattedDueDate = computed(() => formatDate(props.invoice.due_date))
const formattedPaidDate = computed(() => formatDate(props.invoice.paid_date))
</script>
