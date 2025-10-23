<template>
  <AppLayout>
    <div class="max-w-4xl mx-auto">
      <!-- Header -->
      <div class="mb-6">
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
              {{ isEdit ? 'Edit Invoice' : 'Create Invoice' }}
            </h1>
            <p class="mt-1 text-sm text-gray-500">
              {{ isEdit ? 'Update invoice information' : 'Add a new invoice manually' }}
            </p>
          </div>
        </div>
      </div>

      <!-- Form -->
      <form @submit.prevent="handleSubmit" class="space-y-6">
        <div class="bg-white shadow rounded-lg">
          <!-- Invoice Information -->
          <div class="px-6 py-5 border-b border-gray-200">
            <h3 class="text-lg font-medium leading-6 text-gray-900">Invoice Information</h3>
            <p class="mt-1 text-sm text-gray-500">Basic invoice details</p>
          </div>
          
          <div class="px-6 py-5 space-y-6">
            <!-- Client Selection -->
            <div>
              <label for="client_id" class="block text-sm font-medium text-gray-700">
                Client <span class="text-red-500">*</span>
              </label>
              <div class="mt-1 flex rounded-md shadow-sm">
                <select
                  id="client_id"
                  v-model="form.client_id"
                  required
                  class="flex-1 block w-full border border-gray-300 rounded-l-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                >
                  <option value="">Select a client</option>
                  <option v-for="client in clients" :key="client.id" :value="client.id">
                    {{ client.name }} ({{ client.email }})
                  </option>
                </select>
                <router-link
                  to="/clients/new"
                  class="inline-flex items-center px-4 py-2 border border-l-0 border-gray-300 rounded-r-md bg-gray-50 text-sm font-medium text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500"
                >
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                  </svg>
                </router-link>
              </div>
              <p v-if="errors.client_id" class="mt-1 text-sm text-red-600">{{ errors.client_id }}</p>
            </div>

            <!-- Invoice Number and Date -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
              <div>
                <label for="invoice_number" class="block text-sm font-medium text-gray-700">
                  Invoice Number <span class="text-red-500">*</span>
                </label>
                <input
                  id="invoice_number"
                  v-model="form.invoice_number"
                  type="text"
                  required
                  class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                  placeholder="INV-2024-001"
                />
                <p v-if="errors.invoice_number" class="mt-1 text-sm text-red-600">{{ errors.invoice_number }}</p>
              </div>

              <div>
                <label for="invoice_date" class="block text-sm font-medium text-gray-700">
                  Invoice Date <span class="text-red-500">*</span>
                </label>
                <input
                  id="invoice_date"
                  v-model="form.invoice_date"
                  type="date"
                  required
                  class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                />
                <p v-if="errors.invoice_date" class="mt-1 text-sm text-red-600">{{ errors.invoice_date }}</p>
              </div>
            </div>

            <!-- Due Date -->
            <div>
              <label for="due_date" class="block text-sm font-medium text-gray-700">
                Due Date <span class="text-red-500">*</span>
              </label>
              <input
                id="due_date"
                v-model="form.due_date"
                type="date"
                required
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              />
              <p v-if="errors.due_date" class="mt-1 text-sm text-red-600">{{ errors.due_date }}</p>
            </div>

            <!-- Amount and Currency -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
              <div class="sm:col-span-2">
                <label for="amount" class="block text-sm font-medium text-gray-700">
                  Amount <span class="text-red-500">*</span>
                </label>
                <div class="mt-1 relative rounded-md shadow-sm">
                  <input
                    id="amount"
                    v-model="form.amount"
                    type="number"
                    step="0.01"
                    min="0"
                    max="999999999.99"
                    required
                    class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 pr-12 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                    placeholder="0.00"
                  />
                  <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                    <span class="text-gray-500 sm:text-sm">{{ form.currency }}</span>
                  </div>
                </div>
                <p class="mt-1 text-xs text-gray-500">Maximum: 999,999,999.99</p>
                <p v-if="errors.amount" class="mt-1 text-sm text-red-600">{{ errors.amount }}</p>
              </div>

              <div>
                <label for="currency" class="block text-sm font-medium text-gray-700">
                  Currency
                </label>
                <select
                  id="currency"
                  v-model="form.currency"
                  class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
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
              <label for="description" class="block text-sm font-medium text-gray-700">
                Description
              </label>
              <textarea
                id="description"
                v-model="form.description"
                rows="3"
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                placeholder="Invoice description or notes..."
              ></textarea>
            </div>

            <!-- Payment Status -->
            <div v-if="isEdit" class="flex items-start">
              <div class="flex items-center h-5">
                <input
                  id="is_paid"
                  v-model="form.is_paid"
                  type="checkbox"
                  class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                />
              </div>
              <div class="ml-3 text-sm">
                <label for="is_paid" class="font-medium text-gray-700">Mark as Paid</label>
                <p class="text-gray-500">Check this if the invoice has been paid</p>
              </div>
            </div>

            <!-- Paid Date (if paid) -->
            <div v-if="form.is_paid">
              <label for="paid_date" class="block text-sm font-medium text-gray-700">
                Paid Date
              </label>
              <input
                id="paid_date"
                v-model="form.paid_date"
                type="date"
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              />
            </div>
          </div>
        </div>

        <!-- Reminder Settings -->
        <div class="bg-white shadow rounded-lg">
          <div class="px-6 py-5 border-b border-gray-200">
            <h3 class="text-lg font-medium leading-6 text-gray-900">Reminder Settings</h3>
            <p class="mt-1 text-sm text-gray-500">Configure automatic payment reminders</p>
          </div>
          
          <div class="px-6 py-5 space-y-6">
            <!-- Reminder Schedule -->
            <div>
              <label for="reminder_schedule_id" class="block text-sm font-medium text-gray-700">
                Reminder Schedule
              </label>
              <select
                id="reminder_schedule_id"
                v-model="form.reminder_schedule_id"
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              >
                <option :value="null">No automatic reminders</option>
                <option v-for="schedule in reminderSchedules" :key="schedule.id" :value="schedule.id">
                  {{ schedule.name }}
                </option>
              </select>
              <p class="mt-1 text-sm text-gray-500">
                Select a reminder schedule to automatically send payment reminders
              </p>
            </div>

            <!-- Enable Reminders Toggle -->
            <div class="flex items-start">
              <div class="flex items-center h-5">
                <input
                  id="reminders_enabled"
                  v-model="form.reminders_enabled"
                  type="checkbox"
                  class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                />
              </div>
              <div class="ml-3 text-sm">
                <label for="reminders_enabled" class="font-medium text-gray-700">Enable Reminders</label>
                <p class="text-gray-500">Send automatic payment reminders for this invoice</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Form Actions -->
        <div class="flex justify-end space-x-3">
          <router-link
            to="/invoices"
            class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
          >
            Cancel
          </router-link>
          <button
            type="submit"
            :disabled="isSubmitting"
            class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <svg v-if="isSubmitting" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            {{ isSubmitting ? 'Saving...' : (isEdit ? 'Update Invoice' : 'Create Invoice') }}
          </button>
        </div>

        <!-- Error Alert -->
        <div v-if="formError" class="rounded-md bg-red-50 p-4">
          <div class="flex">
            <div class="flex-shrink-0">
              <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
              </svg>
            </div>
            <div class="ml-3">
              <h3 class="text-sm font-medium text-red-800">{{ formError }}</h3>
            </div>
          </div>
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
import AppLayout from '@/components/AppLayout.vue'

const route = useRoute()
const router = useRouter()

const invoiceStore = useInvoiceStore()
const clientStore = useClientStore()
const reminderScheduleStore = useReminderScheduleStore()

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
  reminder_schedule_id: null,
  reminders_enabled: true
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
    } else {
      await invoiceStore.createInvoice(invoiceData)
    }
    
    // Redirect to invoices list
    router.push('/invoices')
  } catch (error) {
    console.error('Failed to save invoice:', error)
    formError.value = error.response?.data?.message || 'Failed to save invoice. Please try again.'
    
    if (error.response?.data?.errors) {
      errors.value = error.response.data.errors
    }
  } finally {
    isSubmitting.value = false
  }
}

onMounted(async () => {
  const invoiceId = route.params.id
  
  // Load clients
  try {
    await clientStore.fetchClients(1, null)
    clients.value = clientStore.clients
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
      form.value = {
        client_id: invoice.client_id,
        invoice_number: invoice.invoice_number,
        invoice_date: invoice.invoice_date,
        due_date: invoice.due_date,
        amount: invoice.amount,
        currency: invoice.currency,
        description: invoice.description || '',
        is_paid: invoice.is_paid,
        paid_date: invoice.paid_at ? invoice.paid_at.split('T')[0] : null,
        reminder_schedule_id: invoice.reminder_schedule_id,
        reminders_enabled: invoice.reminders_enabled !== false
      }
    } catch (error) {
      console.error('Failed to load invoice:', error)
      formError.value = 'Failed to load invoice data'
    }
  }
})
</script>
