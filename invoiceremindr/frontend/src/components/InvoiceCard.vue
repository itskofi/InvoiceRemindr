<template>
  <div class="invoice-card" :class="statusClass">
    <div class="invoice-header">
      <h3 class="invoice-number">{{ invoice.invoice_number }}</h3>
      <span class="invoice-status" :class="statusClass" data-testid="status-badge">
        {{ statusText }}
      </span>
    </div>
    
    <div class="invoice-details">
      <p class="client-name">{{ clientName }}</p>
      <p class="invoice-amount">{{ formattedAmount }}</p>
      <p class="invoice-date">{{ formattedDueDate }}</p>
    </div>
    
    <div class="invoice-actions">
      <button 
        v-if="!invoice.is_paid" 
        @click="$emit('mark-paid', invoice.id)"
        class="btn-primary"
        data-testid="mark-paid-button"
      >
        Mark as Paid
      </button>
      <button 
        @click="$emit('edit', invoice.id)"
        class="btn-secondary"
        data-testid="edit-button"
      >
        Edit
      </button>
      <button 
        @click="$emit('delete', invoice.id)"
        class="btn-danger"
        data-testid="delete-button"
      >
        Delete
      </button>
      <button 
        @click="$emit('view', invoice.id)"
        class="btn-secondary"
        data-testid="view-button"
      >
        View Details
      </button>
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

const statusClass = computed(() => {
  if (props.invoice.is_paid) return 'status-paid'
  if (isOverdue.value) return 'status-overdue'
  if (isUpcoming.value) return 'status-upcoming'
  return 'status-pending'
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
  
  // Format: "1,500.00 EUR" (number with comma separator, space, then currency code)
  const formatted = new Intl.NumberFormat('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  }).format(amount)
  
  return `${formatted} ${currency}`
})

const formattedDueDate = computed(() => {
  return props.invoice.due_date
})
</script>

