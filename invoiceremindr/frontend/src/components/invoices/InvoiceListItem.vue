<template>
  <Card hoverable v-bind="$attrs" class="transition-colors group">
    <div class="flex items-center justify-between">
      <div class="flex-1 min-w-0">
        <div class="flex items-center space-x-2 mb-1">
          <router-link
            :to="`/invoices/${invoice.id}`"
            class="text-base font-semibold text-neutral-900 dark:text-neutral-50 hover:text-primary-600 dark:hover:text-primary-400 transition-colors"
            @click="emitView"
          >
            {{ invoice.invoice_number }}
          </router-link>
          <Badge :variant="invoice.is_paid ? 'success' : (isOverdue ? 'danger' : 'warning')" :pulse="isOverdue">
            {{ getStatusText }}
          </Badge>
        </div>

        <div class="flex items-center space-x-2 text-sm text-neutral-600 dark:text-neutral-400">
          <div class="flex items-center space-x-1.5">
            <div class="transition-transform duration-300 group-hover:scale-110">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
              </svg>
            </div>
            <span>{{ invoice.client?.name || '—' }}</span>
          </div>
          <span class="text-neutral-300 dark:text-neutral-600">•</span>
          <div class="flex items-center space-x-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            <span>Due {{ formatDate(invoice.due_date) }}</span>
          </div>
          <span class="text-neutral-300 dark:text-neutral-600">•</span>
          <div class="flex items-center space-x-1.5 font-semibold text-neutral-900 dark:text-neutral-50">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>{{ formatCurrency(invoice.amount, invoice.currency) }}</span>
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
        <div v-else-if="!invoice.is_paid" class="flex items-center space-x-1 text-xs text-neutral-500 dark:text-neutral-400 mt-1">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
          </svg>
          <span>No reminder schedule</span>
        </div>
      </div>

      <div class="flex items-center space-x-2">
        <router-link :to="`/invoices/${invoice.id}`" @click="emitView">
          <Button variant="ghost" size="sm">View</Button>
        </router-link>
        <Button v-if="!invoice.is_paid" @click="emitMarkPaid" variant="success" size="sm">Mark Paid</Button>
        <Button @click="emitDelete" variant="danger" size="sm">Delete</Button>
      </div>
    </div>

    <!-- Extra slot for details -->
    <div class="mt-2 text-sm text-neutral-600 dark:text-neutral-400">
      <slot />
    </div>
  </Card>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import Card from '@/components/ui/Card.vue'
import Badge from '@/components/ui/Badge.vue'
import Button from '@/components/ui/Button.vue'

interface Client {
  id: number | string
  name?: string
}

interface Invoice {
  id: number | string
  invoice_number: string
  amount?: number
  currency?: string
  is_paid?: boolean
  due_date?: string | null
  client?: Client | null
}

const props = defineProps<{
  invoice: Invoice
  showActions?: boolean
}>()

const emit = defineEmits<{
  (e: 'delete', id: Invoice['id']): void
  (e: 'mark-paid', id: Invoice['id']): void
  (e: 'view', id: Invoice['id']): void
}>()

const showActions = props.showActions ?? true

const isOverdue = computed(() => {
  if (!props.invoice || props.invoice.is_paid) return false
  if (!props.invoice.due_date) return false
  const today = new Date(); today.setHours(0,0,0,0)
  const due = new Date(props.invoice.due_date); due.setHours(0,0,0,0)
  return due < today
})

const formatDate = (dateString?: string | null) => {
  if (!dateString) return '—'
  try {
    return new Date(dateString).toLocaleDateString()
  } catch (e) {
    return dateString
  }
}

const formatCurrency = (amount?: number, currency?: string) => {
  const value = Number(amount || 0)
  try {
    return new Intl.NumberFormat('en-US', { style: 'currency', currency: currency || 'EUR' }).format(value)
  } catch (e) {
    return `${value.toFixed(2)} ${currency || ''}`
  }
}

const getStatusText = computed(() => {
  if (props.invoice.is_paid) return 'Paid'
  if (isOverdue.value) return 'Overdue'
  return 'Pending'
})

const emitDelete = () => emit('delete', props.invoice.id)
const emitMarkPaid = () => emit('mark-paid', props.invoice.id)
const emitView = () => emit('view', props.invoice.id)
</script>

<style scoped></style>
