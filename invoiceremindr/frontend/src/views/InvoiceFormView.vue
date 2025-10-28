<template>
  <AppLayout>
    <div class="max-w-4xl mx-auto">
      <!-- Header -->
      <div class="mb-8">
        <div class="flex items-center">
          <router-link
            to="/invoices"
            class="mr-4 p-2 rounded-lg text-neutral-400 hover:text-neutral-600 dark:hover:text-neutral-300 hover:bg-neutral-100 dark:hover:bg-dark-700 transition-all"
          >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
          </router-link>
          <div>
            <h1 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50">
              {{ isEdit ? 'Edit Invoice' : 'Create Invoice' }}
            </h1>
            <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">
              {{ isEdit ? 'Update invoice information' : 'Add a new invoice manually' }}
            </p>
          </div>
        </div>
      </div>

      <!-- Form -->
      <form @submit.prevent="handleSubmit" class="space-y-6">
        <!-- Invoice Information -->
        <div class="bg-white dark:bg-dark-800 rounded-lg border border-neutral-200 dark:border-dark-700">
          <div class="px-6 py-4 border-b border-neutral-200 dark:border-dark-700">
            <h3 class="text-base font-semibold text-neutral-900 dark:text-neutral-50">Invoice Information</h3>
            <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">Basic invoice details</p>
          </div>
          
          <div class="px-6 py-6 space-y-5">
            <!-- Client Selection -->
            <div>
              <label for="client_id" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">
                Client <span class="text-danger-500 dark:text-danger-400">*</span>
              </label>
              <div class="flex rounded-lg">
                <select
                  id="client_id"
                  v-model="form.client_id"
                  required
                  class="flex-1 block w-full px-3 py-2.5 bg-white dark:bg-dark-900 border border-neutral-300 dark:border-dark-600 text-neutral-900 dark:text-neutral-50 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent sm:text-sm transition-shadow"
                >
                  <option value="">Select a client</option>
                  <option v-for="client in clients" :key="client.id" :value="client.id">
                    {{ client.name }} ({{ client.email }})
                  </option>
                </select>
                <router-link
                  to="/clients/new"
                  class="inline-flex items-center px-3 border border-l-0 border-neutral-300 dark:border-dark-600 rounded-r-lg bg-neutral-50 dark:bg-dark-700 text-neutral-700 dark:text-neutral-300 hover:bg-neutral-100 dark:hover:bg-dark-600 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-0 transition-colors"
                >
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                  </svg>
                </router-link>
              </div>
              <p v-if="errors.client_id" class="mt-1.5 text-sm text-danger-600 dark:text-danger-400">{{ errors.client_id }}</p>
            </div>

            <!-- Invoice Number and Date -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
              <div>
                <label for="invoice_number" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">
                  Invoice Number <span class="text-danger-500 dark:text-danger-400">*</span>
                </label>
                <input
                  id="invoice_number"
                  v-model="form.invoice_number"
                  type="text"
                  required
                  class="block w-full px-3 py-2.5 bg-white dark:bg-dark-900 border border-neutral-300 dark:border-dark-600 rounded-lg text-neutral-900 dark:text-neutral-50 placeholder-neutral-400 dark:placeholder-neutral-500 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent sm:text-sm transition-shadow"
                  placeholder="INV-2024-001"
                />
                <p v-if="errors.invoice_number" class="mt-1.5 text-sm text-danger-600 dark:text-danger-400">{{ errors.invoice_number }}</p>
              </div>

              <div>
                <label for="invoice_date" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">
                  Invoice Date <span class="text-danger-500 dark:text-danger-400">*</span>
                </label>
                <input
                  id="invoice_date"
                  v-model="form.invoice_date"
                  type="date"
                  required
                  class="block w-full px-3 py-2.5 bg-white dark:bg-dark-900 border border-neutral-300 dark:border-dark-600 rounded-lg text-neutral-900 dark:text-neutral-50 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent sm:text-sm transition-shadow dark:[color-scheme:dark]"
                />
                <p v-if="errors.invoice_date" class="mt-1.5 text-sm text-danger-600 dark:text-danger-400">{{ errors.invoice_date }}</p>
              </div>
            </div>

            <!-- Due Date -->
            <div>
              <label for="due_date" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">
                Due Date <span class="text-danger-500 dark:text-danger-400">*</span>
              </label>
              <input
                id="due_date"
                v-model="form.due_date"
                type="date"
                required
                class="block w-full px-3 py-2.5 bg-white dark:bg-dark-900 border border-neutral-300 dark:border-dark-600 rounded-lg text-neutral-900 dark:text-neutral-50 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent sm:text-sm transition-shadow dark:[color-scheme:dark]"
              />
              <p v-if="errors.due_date" class="mt-1.5 text-sm text-danger-600 dark:text-danger-400">{{ errors.due_date }}</p>
            </div>

            <!-- Amount and Currency -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
              <div class="sm:col-span-2">
                <label for="amount" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">
                  Amount <span class="text-danger-500 dark:text-danger-400">*</span>
                </label>
                <div class="relative">
                  <input
                    id="amount"
                    v-model="form.amount"
                    type="number"
                    step="0.01"
                    min="0"
                    max="999999999.99"
                    required
                    class="block w-full px-3 py-2.5 pr-16 bg-white dark:bg-dark-900 border border-neutral-300 dark:border-dark-600 rounded-lg text-neutral-900 dark:text-neutral-50 placeholder-neutral-400 dark:placeholder-neutral-500 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent sm:text-sm transition-shadow"
                    placeholder="0.00"
                  />
                  <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                    <span class="text-neutral-500 dark:text-neutral-400 sm:text-sm">{{ form.currency }}</span>
                  </div>
                </div>
                <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">Maximum: 999,999,999.99</p>
                <p v-if="errors.amount" class="mt-1.5 text-sm text-danger-600 dark:text-danger-400">{{ errors.amount }}</p>
              </div>

              <div>
                <label for="currency" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">
                  Currency
                </label>
                <select
                  id="currency"
                  v-model="form.currency"
                  class="block w-full px-3 py-2.5 bg-white dark:bg-dark-900 border border-neutral-300 dark:border-dark-600 text-neutral-900 dark:text-neutral-50 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent sm:text-sm transition-shadow"
                >
                  <option value="USD">USD</option>
                  <option value="EUR">EUR</option>
                  <option value="GBP">GBP</option>
                  <option value="CHF">CHF</option>
                  <option value="CAD">CAD</option>
                </select>
              </div>
            </div>

            <!-- Description -->
            <div>
              <label for="description" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">
                Description
              </label>
              <textarea
                id="description"
                v-model="form.description"
                rows="3"
                class="block w-full px-3 py-2.5 bg-white dark:bg-dark-900 border border-neutral-300 dark:border-dark-600 rounded-lg text-neutral-900 dark:text-neutral-50 placeholder-neutral-400 dark:placeholder-neutral-500 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent sm:text-sm transition-shadow"
                placeholder="Invoice description or notes..."
              ></textarea>
            </div>

            <!-- Payment Status (Edit Mode Only) -->
            <div v-if="isEdit" class="flex items-start">
              <div class="flex items-center h-5">
                <input
                  id="is_paid"
                  v-model="form.is_paid"
                  type="checkbox"
                  class="h-4 w-4 text-primary focus:ring-primary border-neutral-300 dark:border-dark-600 rounded"
                />
              </div>
              <div class="ml-3">
                <label for="is_paid" class="text-sm font-medium text-neutral-700 dark:text-neutral-300">Mark as Paid</label>
                <p class="text-sm text-neutral-600 dark:text-neutral-400">Check this if the invoice has been paid</p>
              </div>
            </div>

            <!-- Paid Date (if paid) -->
            <div v-if="form.is_paid">
              <label for="paid_date" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">
                Paid Date
              </label>
              <input
                id="paid_date"
                v-model="form.paid_date"
                type="date"
                class="block w-full px-3 py-2.5 bg-white dark:bg-dark-900 border border-neutral-300 dark:border-dark-600 rounded-lg text-neutral-900 dark:text-neutral-50 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent sm:text-sm transition-shadow dark:[color-scheme:dark]"
              />
            </div>
          </div>
        </div>

        <!-- Reminder Settings -->
        <div class="bg-white dark:bg-dark-800 rounded-lg border border-neutral-200 dark:border-dark-700">
          <div class="px-6 py-4 border-b border-neutral-200 dark:border-dark-700">
            <h3 class="text-base font-semibold text-neutral-900 dark:text-neutral-50">Reminder Settings</h3>
            <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">Configure automatic payment reminders</p>
          </div>
          
          <div class="px-6 py-6 space-y-5">
            <!-- Reminder Schedule -->
            <div>
              <label for="reminder_schedule_id" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">
                Reminder Schedule
              </label>
              <select
                id="reminder_schedule_id"
                v-model="form.reminder_schedule_id"
                class="block w-full px-3 py-2.5 bg-white dark:bg-dark-900 border border-neutral-300 dark:border-dark-600 text-neutral-900 dark:text-neutral-50 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent sm:text-sm transition-shadow"
              >
                <option :value="null">No automatic reminders</option>
                <option v-for="schedule in reminderSchedules" :key="schedule.id" :value="schedule.id">
                  {{ schedule.name }}
                </option>
              </select>
              <p class="mt-1.5 text-sm text-neutral-600 dark:text-neutral-400">
                Select a reminder schedule to automatically send payment reminders
              </p>
            </div>
          </div>
        </div>

        <!-- Error Alert -->
        <div v-if="formError" class="rounded-lg bg-danger-50 dark:bg-danger-900/20 border border-danger-200 dark:border-danger-800 p-4">
          <div class="flex">
            <div class="flex-shrink-0">
              <svg class="h-5 w-5 text-danger-500 dark:text-danger-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
              </svg>
            </div>
            <div class="ml-3">
              <h3 class="text-sm font-medium text-danger-800 dark:text-danger-300">{{ formError }}</h3>
            </div>
          </div>
        </div>

        <!-- Form Actions -->
        <div class="flex justify-end space-x-3">
          <router-link
            to="/invoices"
            class="inline-flex items-center px-4 py-2.5 border border-neutral-300 dark:border-dark-600 rounded-lg text-sm font-medium text-neutral-700 dark:text-neutral-300 bg-white dark:bg-dark-700 hover:bg-neutral-50 dark:hover:bg-dark-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors"
          >
            Cancel
          </router-link>
          <button
            type="submit"
            :disabled="isSubmitting"
            class="inline-flex items-center px-4 py-2.5 border border-transparent rounded-lg text-sm font-medium text-white bg-primary hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
          >
            <svg v-if="isSubmitting" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            {{ isSubmitting ? 'Saving...' : (isEdit ? 'Update Invoice' : 'Create Invoice') }}
          </button>
        </div>
      </form>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useInvoiceStore } from '@/stores/invoices'
import { useClientStore } from '@/stores/clients'
import { useReminderScheduleStore } from '@/stores/reminderSchedules'
import { useNotificationStore } from '@/stores/notifications'
import AppLayout from '@/components/AppLayout.vue'

const route = useRoute()
const router = useRouter()

const invoiceStore = useInvoiceStore()
const clientStore = useClientStore()
const reminderScheduleStore = useReminderScheduleStore()
const notificationStore = useNotificationStore()

const isEdit = ref(false)
const isSubmitting = ref(false)
const formError = ref('')
const errors = ref({})

const clients = ref([])
const reminderSchedules = ref([])

const form = ref({
  client_id: '',
  invoice_number: '',
  invoice_date: new Date().toISOString().split('T')[0],
  due_date: '',
  amount: '',
  currency: 'EUR',
  description: '',
  is_paid: false,
  paid_date: null,
  reminder_schedule_id: null
})

const handleSubmit = async () => {
  isSubmitting.value = true
  formError.value = ''
  errors.value = {}

  try {
    // Prepare the data for submission
    const invoiceData = {
      client_id: form.value.client_id,
      invoice_number: form.value.invoice_number,
      invoice_date: form.value.invoice_date,
      due_date: form.value.due_date,
      amount: parseFloat(form.value.amount),
      currency: form.value.currency,
      description: form.value.description,
      reminder_schedule_id: form.value.reminder_schedule_id || null,
    }

    // Add is_paid and paid_date only for edit mode
    if (isEdit.value) {
      invoiceData.is_paid = form.value.is_paid
      if (form.value.is_paid && form.value.paid_date) {
        invoiceData.paid_at = form.value.paid_date
      }
    }

    if (isEdit.value) {
      await invoiceStore.updateInvoice(route.params.id, invoiceData)
      notificationStore.success('Invoice updated successfully!')
    } else {
      await invoiceStore.createInvoice(invoiceData)
      notificationStore.success('Invoice created successfully!')
    }
    
    // Redirect to invoices list
    router.push('/invoices')
  } catch (error) {
    console.error('Failed to save invoice:', error)
    formError.value = error.response?.data?.message || 'Failed to save invoice. Please try again.'
    notificationStore.error(error.response?.data?.message || 'Failed to save invoice. Please try again.')
    
    if (error.response?.data?.errors) {
      errors.value = error.response.data.errors
    }
  } finally {
    isSubmitting.value = false
  }
}

onMounted(async () => {
  const invoiceId = route.params.id
  
  // Load all clients for the dropdown (without pagination limits)
  try {
    // Load clients - we'll load multiple pages to get all clients
    let allClients = []
    let currentPage = 1
    let hasMorePages = true
    
    while (hasMorePages) {
      await clientStore.fetchClients(currentPage, null)
      allClients = [...allClients, ...clientStore.clients]
      
      // Check if there are more pages
      if (clientStore.pagination.current_page < clientStore.pagination.last_page) {
        currentPage++
      } else {
        hasMorePages = false
      }
    }
    
    clients.value = allClients
  } catch (error) {
    console.error('Failed to load clients:', error)
  }

  // Load reminder schedules
  try {
    await reminderScheduleStore.fetchSchedules()
    reminderSchedules.value = reminderScheduleStore.schedules
  } catch (error) {
    console.error('Failed to load reminder schedules:', error)
  }
  
  if (invoiceId && invoiceId !== 'new') {
    isEdit.value = true
    
    try {
      const invoice = await invoiceStore.fetchInvoice(invoiceId)
      
      // If the invoice's client is not in the loaded clients list, fetch it separately
      if (invoice.client_id && !clients.value.find(c => c.id === invoice.client_id)) {
        try {
          const client = await clientStore.fetchClient(invoice.client_id)
          clients.value.push(client)
        } catch (error) {
          console.error('Failed to load invoice client:', error)
        }
      }
      
      form.value = {
        client_id: invoice.client_id,
        invoice_number: invoice.invoice_number,
        invoice_date: invoice.invoice_date ? invoice.invoice_date.split('T')[0] : '',
        due_date: invoice.due_date ? invoice.due_date.split('T')[0] : '',
        amount: invoice.amount,
        currency: invoice.currency,
        description: invoice.description || '',
        is_paid: invoice.is_paid,
        paid_date: invoice.paid_at ? invoice.paid_at.split('T')[0] : null,
        reminder_schedule_id: invoice.reminder_schedule_id
      }
    } catch (error) {
      console.error('Failed to load invoice:', error)
      formError.value = 'Failed to load invoice data'
    }
  }
})
</script>
