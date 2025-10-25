<template>
  <div class="bg-white rounded-lg border border-slate-200 hover:border-slate-300 transition-all duration-150">
    <div class="p-5">
      <div class="flex items-center justify-between mb-3">
        <h3 class="text-base font-medium text-slate-900">{{ invoice.invoice_number }}</h3>
        <span
          class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium"
          :class="statusBadgeClass"
          data-testid="status-badge"
        >
          {{ statusText }}
        </span>
      </div>
      
      <div class="space-y-2 mb-4">
        <p class="text-sm text-slate-600">{{ clientName }}</p>
        <p class="text-lg font-semibold text-slate-900">{{ formattedAmount }}</p>
        <p class="text-sm text-slate-600">Due: {{ formattedDueDate }}</p>
      </div>
      
      <div class="flex items-center gap-2 pt-4 border-t border-slate-200">
        <button 
          v-if="!invoice.is_paid" 
          @click="$emit('mark-paid', invoice.id)"
          class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-lg text-white bg-success-600 hover:bg-success-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-success-500 transition-colors"
          data-testid="mark-paid-button"
        >
          Mark Paid
        </button>
        <button 
          @click="$emit('view', invoice.id)"
          class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-lg text-slate-700 bg-slate-100 hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors"
          data-testid="view-button"
        >
          View
        </button>
        <button 
          @click="$emit('edit', invoice.id)"
          class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-lg text-slate-700 bg-slate-100 hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors"
          data-testid="edit-button"
        >
          Edit
        </button>
        <button 
          @click="$emit('delete', invoice.id)"
          class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-lg text-danger-700 bg-danger-50 hover:bg-danger-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-danger-500 transition-colors"
          data-testid="delete-button"
        >
          Delete
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  invoice: {
    type: Object,
    required: true
  }
})

const emit = defineEmits(['mark-paid', 'view', 'edit', 'delete'])

const clientName = computed(() => {
  return props.invoice.client?.name || props.invoice.client_name || 'Unknown Client'
})

const statusBadgeClass = computed(() => {
  if (props.invoice.is_paid) return 'bg-success-100 text-success-700'
  if (isOverdue.value) return 'bg-danger-100 text-danger-700'
  if (isUpcoming.value) return 'bg-warning-100 text-warning-700'
  return 'bg-slate-100 text-slate-700'
})

const statusText = computed(() => {
  if (props.invoice.is_paid) return 'Paid'
  if (isOverdue.value) return 'Overdue'
  if (isUpcoming.value) return 'Upcoming'
  return 'Unpaid'
})

const isOverdue = computed(() => {
  if (props.invoice.is_paid) return false
  return new Date(props.invoice.due_date) < new Date()
})

const isUpcoming = computed(() => {
  if (props.invoice.is_paid) return false
  const dueDate = new Date(props.invoice.due_date)
  const now = new Date()
  const sevenDaysFromNow = new Date(now.getTime() + 7 * 24 * 60 * 60 * 1000)
  return dueDate >= now && dueDate <= sevenDaysFromNow
})

const formattedAmount = computed(() => {
  const amount = parseFloat(props.invoice.amount)
  const currency = props.invoice.currency || 'USD'
  
  const formatted = new Intl.NumberFormat('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  }).format(amount)
  
  return `${formatted} ${currency}`
})

const formattedDueDate = computed(() => {
  return new Date(props.invoice.due_date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  })
})
</script>
