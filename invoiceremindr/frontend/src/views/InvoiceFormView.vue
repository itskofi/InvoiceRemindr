<template>
  <AppLayout>
    <div class="max-w-4xl mx-auto">
      <!-- Header -->
      <InvoiceFormHeader :is-edit="isEdit" />

      <!-- Form -->
      <form @submit.prevent="handleSubmit" class="space-y-6">
        <!-- Invoice Information -->
        <InvoiceGeneralInfo
          v-model:form="form"
          :clients="clients"
          :errors="errors"
          :is-edit="isEdit"
        />

        <!-- Reminder Settings -->
        <InvoiceReminderSettings
          v-model="form.reminder_schedule_id"
          :reminder-schedules="reminderSchedules"
        />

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
        <InvoiceFormActions
          :is-submitting="isSubmitting"
          :is-edit="isEdit"
        />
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

// Import new components
import InvoiceFormHeader from '@/components/invoice/InvoiceFormHeader.vue'
import InvoiceGeneralInfo from '@/components/invoice/InvoiceGeneralInfo.vue'
import InvoiceReminderSettings from '@/components/invoice/InvoiceReminderSettings.vue'
import InvoiceFormActions from '@/components/invoice/InvoiceFormActions.vue'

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
  currency: 'USD',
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
