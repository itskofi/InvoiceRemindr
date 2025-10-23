<template>
  <AppLayout>
    <div class="max-w-5xl mx-auto">
      <!-- Loading State -->
      <div v-if="isLoading" class="bg-white shadow rounded-lg p-8">
        <div class="flex justify-center items-center">
          <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          <span class="ml-3 text-gray-600">Loading invoice...</span>
        </div>
      </div>

      <!-- Invoice Content -->
      <div v-else-if="invoice">
        <!-- Header -->
        <div class="mb-6">
          <div class="flex items-center justify-between">
            <div class="flex items-center">
              <router-link
                to="/invoices"
                class="mr-4 text-gray-400 hover:text-gray-600"
              >
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
              </router-link>
              <div>
                <h1 class="text-2xl font-bold text-gray-900">
                  {{ invoice.invoice_number }}
                </h1>
                <p class="mt-1 text-sm text-gray-500">Invoice Details</p>
              </div>
            </div>
            <div class="flex items-center space-x-3">
              <span
                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium"
                :class="{
                  'bg-green-100 text-green-800': invoice.is_paid,
                  'bg-red-100 text-red-800': !invoice.is_paid && isOverdue,
                  'bg-yellow-100 text-yellow-800': !invoice.is_paid && !isOverdue
                }"
              >
                {{ getStatusText }}
              </span>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="mb-6 flex flex-wrap gap-3">
          <button
            v-if="!invoice.is_paid"
            @click="markAsPaid"
            class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
          >
            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Mark as Paid
          </button>
          <button
            @click="sendReminder"
            :disabled="isSendingReminder"
            class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50"
          >
            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
            {{ isSendingReminder ? 'Sending...' : 'Send Reminder Now' }}
          </button>
          <router-link
            :to="`/invoices/${invoice.id}/edit`"
            class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
          >
            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
            Edit
          </router-link>
          <button
            @click="deleteInvoice"
            class="inline-flex items-center px-4 py-2 border border-red-300 rounded-md shadow-sm text-sm font-medium text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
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
            <div class="bg-white shadow rounded-lg">
              <div class="px-6 py-5 border-b border-gray-200">
                <h3 class="text-lg font-medium leading-6 text-gray-900">Invoice Details</h3>
              </div>
              <div class="px-6 py-5">
                <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                  <div>
                    <dt class="text-sm font-medium text-gray-500">Invoice Number</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ invoice.invoice_number }}</dd>
                  </div>
                  <div>
                    <dt class="text-sm font-medium text-gray-500">Amount</dt>
                    <dd class="mt-1 text-lg font-semibold text-gray-900">
                      {{ formatCurrency(invoice.amount, invoice.currency) }}
                    </dd>
                  </div>
                  <div>
                    <dt class="text-sm font-medium text-gray-500">Invoice Date</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ formatDate(invoice.invoice_date) }}</dd>
                  </div>
                  <div>
                    <dt class="text-sm font-medium text-gray-500">Due Date</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                      {{ formatDate(invoice.due_date) }}
                      <span v-if="isOverdue" class="ml-2 text-red-600">(Overdue)</span>
                    </dd>
                  </div>
                  <div v-if="invoice.paid_date" class="sm:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Paid Date</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ formatDate(invoice.paid_date) }}</dd>
                  </div>
                  <div v-if="invoice.description" class="sm:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Description</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ invoice.description }}</dd>
                  </div>
                </dl>
              </div>
            </div>

            <!-- Client Information -->
            <div v-if="invoice.client" class="bg-white shadow rounded-lg">
              <div class="px-6 py-5 border-b border-gray-200">
                <h3 class="text-lg font-medium leading-6 text-gray-900">Client Information</h3>
              </div>
              <div class="px-6 py-5">
                <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                  <div class="sm:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Name</dt>
                    <dd class="mt-1 text-sm text-gray-900 font-medium">{{ invoice.client.name }}</dd>
                  </div>
                  <div>
                    <dt class="text-sm font-medium text-gray-500">Email</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                      <a :href="`mailto:${invoice.client.email}`" class="text-indigo-600 hover:text-indigo-900">
                        {{ invoice.client.email }}
                      </a>
                    </dd>
                  </div>
                  <div v-if="invoice.client.phone">
                    <dt class="text-sm font-medium text-gray-500">Phone</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                      <a :href="`tel:${invoice.client.phone}`" class="text-indigo-600 hover:text-indigo-900">
                        {{ invoice.client.phone }}
                      </a>
                    </dd>
                  </div>
                  <div v-if="invoice.client.company" class="sm:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Company</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ invoice.client.company }}</dd>
                  </div>
                  <div v-if="invoice.client.address" class="sm:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Address</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ formatAddress(invoice.client) }}</dd>
                  </div>
                </dl>
              </div>
            </div>

            <!-- Reminder History -->
            <div class="bg-white shadow rounded-lg">
              <div class="px-6 py-5 border-b border-gray-200">
                <h3 class="text-lg font-medium leading-6 text-gray-900">Reminder History</h3>
              </div>
              <div class="px-6 py-5">
                <div v-if="!reminderHistory || reminderHistory.length === 0" class="text-center py-6">
                  <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                  </svg>
                  <p class="mt-2 text-sm text-gray-500">No reminders sent yet</p>
                </div>
                <div v-else class="flow-root">
                  <ul class="-mb-8">
                    <li v-for="(reminder, index) in reminderHistory" :key="reminder.id" class="relative pb-8">
                      <div v-if="index !== reminderHistory.length - 1" class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200"></div>
                      <div class="relative flex space-x-3">
                        <div>
                          <span class="h-8 w-8 rounded-full bg-indigo-500 flex items-center justify-center ring-8 ring-white">
                            <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                              <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                              <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                            </svg>
                          </span>
                        </div>
                        <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                          <div>
                            <p class="text-sm text-gray-900">
                              Reminder sent
                              <span v-if="reminder.status === 'sent'" class="text-green-600 font-medium">successfully</span>
                              <span v-else-if="reminder.status === 'failed'" class="text-red-600 font-medium">failed</span>
                            </p>
                            <p class="mt-0.5 text-xs text-gray-500">{{ reminder.type }}</p>
                          </div>
                          <div class="text-right text-sm whitespace-nowrap text-gray-500">
                            {{ formatDateTime(reminder.sent_at) }}
                          </div>
                        </div>
                      </div>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>

          <!-- Sidebar -->
          <div class="space-y-6">
            <!-- Quick Stats -->
            <div class="bg-white shadow rounded-lg p-6">
              <h3 class="text-sm font-medium text-gray-900 mb-4">Quick Stats</h3>
              <dl class="space-y-3">
                <div class="flex justify-between items-center">
                  <dt class="text-sm text-gray-500">Days Since Invoice</dt>
                  <dd class="text-sm font-medium text-gray-900">{{ daysSinceInvoice }}</dd>
                </div>
                <div class="flex justify-between items-center">
                  <dt class="text-sm text-gray-500">Days Until Due</dt>
                  <dd class="text-sm font-medium" :class="daysUntilDue < 0 ? 'text-red-600' : 'text-gray-900'">
                    {{ daysUntilDue }}
                  </dd>
                </div>
                <div class="flex justify-between items-center">
                  <dt class="text-sm text-gray-500">Reminders Sent</dt>
                  <dd class="text-sm font-medium text-gray-900">{{ reminderHistory?.length || 0 }}</dd>
                </div>
              </dl>
            </div>

            <!-- Reminder Settings -->
            <div v-if="invoice.reminder_schedule" class="bg-white shadow rounded-lg p-6">
              <h3 class="text-sm font-medium text-gray-900 mb-4">Reminder Schedule</h3>
              <div class="space-y-2">
                <p class="text-sm text-gray-600">{{ invoice.reminder_schedule.name }}</p>
                <div class="flex items-center text-xs text-gray-500">
                  <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
      <div v-else class="bg-white shadow rounded-lg p-8 text-center">
        <svg class="mx-auto h-12 w-12 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <h3 class="mt-4 text-lg font-medium text-gray-900">Invoice not found</h3>
        <p class="mt-2 text-sm text-gray-500">The invoice you're looking for doesn't exist or has been deleted.</p>
        <div class="mt-6">
          <router-link
            to="/invoices"
            class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700"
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

const route = useRoute()
const router = useRouter()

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
      // TODO: Implement API call
      console.log('Marking invoice as paid')
      invoice.value.is_paid = true
      invoice.value.paid_date = new Date().toISOString().split('T')[0]
    } catch (error) {
      console.error('Failed to mark invoice as paid:', error)
      alert('Failed to mark invoice as paid')
    }
  }
}

const sendReminder = async () => {
  isSendingReminder.value = true
  try {
    // TODO: Implement API call
    console.log('Sending reminder email')
    await new Promise(resolve => setTimeout(resolve, 1000))
    alert('Reminder sent successfully!')
    
    // Reload reminder history
    // TODO: Fetch from API
  } catch (error) {
    console.error('Failed to send reminder:', error)
    alert('Failed to send reminder')
  } finally {
    isSendingReminder.value = false
  }
}

const deleteInvoice = async () => {
  if (confirm('Are you sure you want to delete this invoice? This action cannot be undone.')) {
    try {
      // TODO: Implement API call
      console.log('Deleting invoice')
      router.push('/invoices')
    } catch (error) {
      console.error('Failed to delete invoice:', error)
      alert('Failed to delete invoice')
    }
  }
}

onMounted(async () => {
  const invoiceId = route.params.id
  
  try {
    // TODO: Fetch invoice data from API
    // Simulating API response
    setTimeout(() => {
      invoice.value = {
        id: invoiceId,
        invoice_number: 'INV-2024-001',
        invoice_date: '2024-01-15',
        due_date: '2024-02-15',
        amount: 1500.00,
        currency: 'EUR',
        description: 'Web development services for Q1 2024',
        is_paid: false,
        paid_date: null,
        reminders_enabled: true,
        client: {
          id: 1,
          name: 'John Doe',
          email: 'john@example.com',
          phone: '+1 234 567 890',
          company: 'Acme Corp',
          address: '123 Main St',
          city: 'New York',
          state: 'NY',
          zip: '10001',
          country: 'USA'
        },
        reminder_schedule: {
          id: 1,
          name: 'Standard Schedule'
        }
      }
      
      reminderHistory.value = [
        {
          id: 1,
          type: '7 days before due date',
          sent_at: '2024-02-08T10:00:00Z',
          status: 'sent'
        },
        {
          id: 2,
          type: 'On due date',
          sent_at: '2024-02-15T10:00:00Z',
          status: 'sent'
        }
      ]
      
      isLoading.value = false
    }, 1000)
  } catch (error) {
    console.error('Failed to load invoice:', error)
    isLoading.value = false
  }
})
</script>
