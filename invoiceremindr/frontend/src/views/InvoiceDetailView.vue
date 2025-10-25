<template>
  <AppLayout>
    <div class="max-w-5xl mx-auto">
      <!-- Loading State -->
      <div v-if="isLoading" class="bg-white rounded-lg border border-slate-200 p-12">
        <div class="flex justify-center items-center">
          <div class="animate-spin rounded-full h-10 w-10 border-2 border-primary border-t-transparent"></div>
          <span class="ml-3 text-slate-600">Loading invoice...</span>
        </div>
      </div>

      <!-- Invoice Content -->
      <div v-else-if="invoice">
        <!-- Header -->
        <div class="mb-8">
          <div class="flex items-center justify-between">
            <div class="flex items-center">
              <router-link
                to="/invoices"
                class="mr-4 text-slate-400 hover:text-slate-600 transition-colors"
              >
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
              </router-link>
              <div>
                <h1 class="text-2xl font-semibold text-slate-900">
                  {{ invoice.invoice_number }}
                </h1>
                <p class="mt-1 text-sm text-slate-600">Invoice Details</p>
              </div>
            </div>
            <div class="flex items-center">
              <span
                class="inline-flex items-center px-3 py-1 rounded-lg text-sm font-medium"
                :class="{
                  'bg-success-100 text-success-700': invoice.is_paid,
                  'bg-danger-100 text-danger-700': !invoice.is_paid && isOverdue,
                  'bg-warning-100 text-warning-700': !invoice.is_paid && !isOverdue
                }"
              >
                {{ getStatusText }}
              </span>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="mb-6 flex flex-wrap gap-2">
          <button
            v-if="!invoice.is_paid"
            @click="markAsPaid"
            class="inline-flex items-center px-4 py-2.5 border border-transparent rounded-lg text-sm font-medium text-white bg-success-600 hover:bg-success-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-success-500 transition-colors"
          >
            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Mark as Paid
          </button>
          <button
            @click="sendReminder"
            :disabled="isSendingReminder"
            class="inline-flex items-center px-4 py-2.5 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
          >
            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
            {{ isSendingReminder ? 'Sending...' : 'Send Reminder Now' }}
          </button>
          <router-link
            :to="`/invoices/${invoice.id}/edit`"
            class="inline-flex items-center px-4 py-2.5 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors"
          >
            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
            Edit
          </router-link>
          <button
            @click="deleteInvoice"
            class="inline-flex items-center px-4 py-2.5 border border-danger-300 rounded-lg text-sm font-medium text-danger-700 bg-white hover:bg-danger-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-danger-500 transition-colors"
          >
            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
            </svg>
            Delete
          </button>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
          <!-- Main Content -->
          <div class="lg:col-span-2 space-y-6">
            <!-- Invoice Details -->
            <div class="bg-white rounded-lg border border-slate-200">
              <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="text-base font-semibold text-slate-900">Invoice Details</h3>
              </div>
              <div class="px-6 py-5">
                <dl class="grid grid-cols-1 gap-x-4 gap-y-5 sm:grid-cols-2">
                  <div>
                    <dt class="text-sm font-medium text-slate-600">Invoice Number</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ invoice.invoice_number }}</dd>
                  </div>
                  <div>
                    <dt class="text-sm font-medium text-slate-600">Amount</dt>
                    <dd class="mt-1 text-lg font-semibold text-slate-900">
                      {{ formatCurrency(invoice.amount, invoice.currency) }}
                    </dd>
                  </div>
                  <div>
                    <dt class="text-sm font-medium text-slate-600">Invoice Date</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ formatDate(invoice.invoice_date) }}</dd>
                  </div>
                  <div>
                    <dt class="text-sm font-medium text-slate-600">Due Date</dt>
                    <dd class="mt-1 text-sm text-slate-900">
                      {{ formatDate(invoice.due_date) }}
                      <span v-if="isOverdue" class="ml-2 text-danger-600 font-medium">(Overdue)</span>
                    </dd>
                  </div>
                  <div v-if="invoice.paid_date" class="sm:col-span-2">
                    <dt class="text-sm font-medium text-slate-600">Paid Date</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ formatDate(invoice.paid_date) }}</dd>
                  </div>
                  <div v-if="invoice.description" class="sm:col-span-2">
                    <dt class="text-sm font-medium text-slate-600">Description</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ invoice.description }}</dd>
                  </div>
                </dl>
              </div>
            </div>

            <!-- Client Information -->
            <div v-if="invoice.client" class="bg-white rounded-lg border border-slate-200">
              <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="text-base font-semibold text-slate-900">Client Information</h3>
              </div>
              <div class="px-6 py-5">
                <dl class="grid grid-cols-1 gap-x-4 gap-y-5 sm:grid-cols-2">
                  <div class="sm:col-span-2">
                    <dt class="text-sm font-medium text-slate-600">Name</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-900">{{ invoice.client.name }}</dd>
                  </div>
                  <div>
                    <dt class="text-sm font-medium text-slate-600">Email</dt>
                    <dd class="mt-1 text-sm text-slate-900">
                      <a :href="`mailto:${invoice.client.email}`" class="text-primary hover:text-primary-700 transition-colors">
                        {{ invoice.client.email }}
                      </a>
                    </dd>
                  </div>
                  <div v-if="invoice.client.phone">
                    <dt class="text-sm font-medium text-slate-600">Phone</dt>
                    <dd class="mt-1 text-sm text-slate-900">
                      <a :href="`tel:${invoice.client.phone}`" class="text-primary hover:text-primary-700 transition-colors">
                        {{ invoice.client.phone }}
                      </a>
                    </dd>
                  </div>
                  <div v-if="invoice.client.company" class="sm:col-span-2">
                    <dt class="text-sm font-medium text-slate-600">Company</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ invoice.client.company }}</dd>
                  </div>
                  <div v-if="invoice.client.address" class="sm:col-span-2">
                    <dt class="text-sm font-medium text-slate-600">Address</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ formatAddress(invoice.client) }}</dd>
                  </div>
                </dl>
              </div>
            </div>

            <!-- Reminder History -->
            <div class="bg-white rounded-lg border border-slate-200">
              <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="text-base font-semibold text-slate-900">Reminder History</h3>
              </div>
              <div class="px-6 py-5">
                <div v-if="!reminderHistory || reminderHistory.length === 0" class="text-center py-8">
                  <div class="inline-flex items-center justify-center w-12 h-12 bg-slate-100 rounded-xl mb-3">
                    <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                  </div>
                  <p class="text-sm text-slate-500">No reminders sent yet</p>
                </div>
                <div v-else class="space-y-4">
                  <div v-for="(reminder, index) in reminderHistory" :key="reminder.id" class="flex items-start space-x-3">
                    <div class="flex-shrink-0">
                      <div class="w-10 h-10 rounded-lg bg-primary-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-primary-600" fill="currentColor" viewBox="0 0 20 20">
                          <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                          <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                        </svg>
                      </div>
                    </div>
                    <div class="flex-1 min-w-0">
                      <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-900">
                          Reminder sent
                          <span v-if="reminder.status === 'sent'" class="text-success-600">successfully</span>
                          <span v-else-if="reminder.status === 'failed'" class="text-danger-600">failed</span>
                        </p>
                        <span class="text-xs text-slate-500">{{ formatDateTime(reminder.sent_at) }}</span>
                      </div>
                      <p class="mt-0.5 text-xs text-slate-600">{{ reminder.type }}</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Sidebar -->
          <div class="space-y-6">
            <!-- Quick Stats -->
            <div class="bg-white rounded-lg border border-slate-200 p-6">
              <h3 class="text-sm font-semibold text-slate-900 mb-4">Quick Stats</h3>
              <dl class="space-y-4">
                <div>
                  <dt class="text-xs font-medium text-slate-600 mb-1">Days Since Invoice</dt>
                  <dd class="text-2xl font-semibold text-slate-900">{{ daysSinceInvoice }}</dd>
                </div>
                <div>
                  <dt class="text-xs font-medium text-slate-600 mb-1">Days Until Due</dt>
                  <dd class="text-2xl font-semibold" :class="daysUntilDue < 0 ? 'text-danger-600' : 'text-slate-900'">
                    {{ daysUntilDue }}
                  </dd>
                </div>
                <div>
                  <dt class="text-xs font-medium text-slate-600 mb-1">Reminders Sent</dt>
                  <dd class="text-2xl font-semibold text-slate-900">{{ reminderHistory?.length || 0 }}</dd>
                </div>
              </dl>
            </div>

            <!-- Reminder Settings -->
            <div v-if="invoice.reminder_schedule" class="bg-white rounded-lg border border-slate-200 p-6">
              <h3 class="text-sm font-semibold text-slate-900 mb-4">Reminder Schedule</h3>
              <div class="space-y-2">
                <p class="text-sm text-slate-700 font-medium">{{ invoice.reminder_schedule.name }}</p>
                <div class="flex items-center text-xs text-slate-600">
                  <svg class="h-4 w-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                  {{ invoice.reminders_enabled ? 'Enabled' : 'Disabled' }}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Error State -->
      <div v-else class="bg-white rounded-lg border border-slate-200 p-12 text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-danger-100 rounded-xl mb-4">
          <svg class="w-8 h-8 text-danger-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
        </div>
        <h3 class="text-lg font-semibold text-slate-900">Invoice not found</h3>
        <p class="mt-2 text-sm text-slate-600">The invoice you're looking for doesn't exist or has been deleted.</p>
        <div class="mt-6">
          <router-link
            to="/invoices"
            class="inline-flex items-center px-4 py-2.5 border border-transparent rounded-lg text-sm font-medium text-white bg-primary hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors"
          >
            Back to Invoices
          </router-link>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import AppLayout from '@/components/AppLayout.vue'
import { useInvoiceStore } from '@/stores/invoices'

const route = useRoute()
const router = useRouter()
const invoiceStore = useInvoiceStore()

const invoice = ref(null)
const reminderHistory = ref([])
const isLoading = ref(true)
const isSendingReminder = ref(false)

const isOverdue = computed(() => {
  if (!invoice.value || invoice.value.is_paid) return false
  return new Date(invoice.value.due_date) < new Date()
})

const getStatusText = computed(() => {
  if (!invoice.value) return ''
  if (invoice.value.is_paid) return 'Paid'
  if (isOverdue.value) return 'Overdue'
  return 'Pending'
})

const daysSinceInvoice = computed(() => {
  if (!invoice.value) return 0
  const diffTime = Math.abs(new Date() - new Date(invoice.value.invoice_date))
  return Math.ceil(diffTime / (1000 * 60 * 60 * 24))
})

const daysUntilDue = computed(() => {
  if (!invoice.value) return 0
  const diffTime = new Date(invoice.value.due_date) - new Date()
  return Math.ceil(diffTime / (1000 * 60 * 60 * 24))
})

const formatDate = (dateString) => {
  if (!dateString) return ''
  return new Date(dateString).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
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

const formatCurrency = (amount, currency) => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: currency || 'EUR'
  }).format(amount)
}

const formatAddress = (client) => {
  const parts = [
    client.address,
    client.city,
    client.state,
    client.zip,
    client.country
  ].filter(Boolean)
  return parts.join(', ')
}

const markAsPaid = async () => {
  if (confirm('Mark this invoice as paid?')) {
    try {
      await invoiceStore.markInvoiceAsPaid(invoice.value.id)
      invoice.value = invoiceStore.currentInvoice
      alert('Invoice marked as paid successfully!')
    } catch (error) {
      console.error('Failed to mark invoice as paid:', error)
      alert(error.response?.data?.message || 'Failed to mark invoice as paid')
    }
  }
}

const sendReminder = async () => {
  isSendingReminder.value = true
  try {
    await invoiceStore.sendReminder(invoice.value.id)
    alert('Reminder sent successfully!')
    
    // Reload reminder history
    await fetchReminderHistory()
  } catch (error) {
    console.error('Failed to send reminder:', error)
    alert(error.response?.data?.message || 'Failed to send reminder')
  } finally {
    isSendingReminder.value = false
  }
}

const deleteInvoice = async () => {
  if (confirm('Are you sure you want to delete this invoice? This action cannot be undone.')) {
    try {
      await invoiceStore.deleteInvoice(invoice.value.id)
      router.push('/invoices')
    } catch (error) {
      console.error('Failed to delete invoice:', error)
      alert(error.response?.data?.message || 'Failed to delete invoice')
    }
  }
}

const fetchReminderHistory = async () => {
  try {
    const response = await invoiceStore.getReminders(invoice.value.id)
    reminderHistory.value = response.data || response
  } catch (error) {
    console.error('Failed to fetch reminder history:', error)
  }
}

onMounted(async () => {
  const invoiceId = route.params.id
  
  try {
    await invoiceStore.fetchInvoice(invoiceId)
    invoice.value = invoiceStore.currentInvoice
    
    // Fetch reminder history if invoice is loaded
    if (invoice.value) {
      await fetchReminderHistory()
    }
    
    isLoading.value = false
  } catch (error) {
    console.error('Failed to load invoice:', error)
    invoice.value = null
    isLoading.value = false
  }
})
</script>
