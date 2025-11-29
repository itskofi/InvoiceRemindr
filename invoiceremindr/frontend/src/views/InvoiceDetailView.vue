<template>
  <AppLayout>
    <div class="max-w-7xl mx-auto">
      <!-- Loading State -->
      <div v-if="isLoading">
        <Spinner size="lg" centered label="Loading invoice..." />
      </div>

      <!-- Invoice Content -->
      <div v-else-if="invoice" class="animate-fade-in">
        <!-- Header -->
        <div class="mb-8">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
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
                <h1 class="text-3xl font-bold text-neutral-900 dark:text-neutral-50 flex items-center gap-3">
                  {{ invoice.invoice_number }}
                </h1>
                <p class="mt-1 text-neutral-600 dark:text-neutral-400">Invoice Details</p>
              </div>
            </div>
            <Badge
              :variant="invoice.is_paid ? 'success' : (isOverdue ? 'danger' : 'warning')"
              :pulse="!invoice.is_paid && isOverdue"
              class="text-base px-4 py-2"
            >
              {{ getStatusText }}
            </Badge>
          </div>
        </div>

        <!-- Action Buttons -->
        <InvoiceActionButtons
          :invoice-id="invoice.id"
          :is-paid="invoice.is_paid"
          :is-sending-reminder="isSendingReminder"
          @mark-paid="markAsPaid"
          @preview-email="showPreviewModalHandler"
          @send-reminder="sendReminder"
          @delete="deleteInvoice"
        />

        <!-- Smart Suggestion Banner -->
        <SmartSuggestionBanner
          :is-paid="invoice.is_paid"
          :days-overdue="daysOverdue"
          :client-name="invoice.client?.name || ''"
          :min-days-overdue="3"
          @send-reminder="sendReminderWithTone"
          @preview-email="showPreviewModalHandler"
        />

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
          <!-- Main Content -->
          <div class="lg:col-span-2 space-y-6">
            <!-- Invoice Details -->
            <InvoiceDetailsCard :invoice="invoice" />

            <!-- Client Information -->
            <ClientInfoCard :client="invoice.client" />

            <!-- Reminder History -->
            <ReminderHistoryList :reminder-history="reminderHistory" />
          </div>

          <!-- Sidebar -->
          <div class="space-y-6">
            <!-- Quick Stats -->
            <InvoiceQuickStats
              :invoice-date="invoice.invoice_date"
              :due-date="invoice.due_date"
              :is-paid="invoice.is_paid"
              :reminder-history="reminderHistory"
              :next-reminder="nextReminder"
            />

            <!-- Reminder Settings -->
            <Card v-if="invoice.reminder_schedule" title="Reminder Schedule" class="animate-fade-in-up animation-delay-100">
              <div class="space-y-4">
                <div class="flex items-start space-x-3 p-3 rounded-lg bg-neutral-50 dark:bg-dark-700">
                  <svg class="w-5 h-5 text-secondary-600 dark:text-secondary-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                  <div class="flex-1">
                    <p class="text-sm font-semibold text-neutral-900 dark:text-neutral-50">{{ invoice.reminder_schedule.name }}</p>
                    <p v-if="invoice.reminder_schedule.description" class="mt-1 text-xs text-neutral-600 dark:text-neutral-400">{{ invoice.reminder_schedule.description }}</p>
                    <div class="flex items-center gap-2 mt-2 flex-wrap">
                      <Badge :variant="invoice.reminder_schedule.is_active ? 'success' : 'warning'" class="text-xs">
                        {{ invoice.reminder_schedule.is_active ? 'Active' : 'Inactive' }}
                      </Badge>
                      <Badge v-if="invoice.reminder_schedule.skip_weekends" variant="secondary" class="text-xs">
                        Skips Weekends
                      </Badge>
                      <Badge v-if="invoice.reminder_schedule.offsets && invoice.reminder_schedule.offsets.length" variant="primary" class="text-xs">
                        {{ invoice.reminder_schedule.offsets.length }} Reminder{{ invoice.reminder_schedule.offsets.length !== 1 ? 's' : '' }}
                      </Badge>
                    </div>
                    <div v-if="invoice.reminder_schedule.default_send_time" class="mt-2 flex items-center text-xs text-neutral-600 dark:text-neutral-400">
                      <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                      </svg>
                      Default send time: {{ invoice.reminder_schedule.default_send_time.substring(0, 5) }}
                    </div>
                  </div>
                </div>
              </div>
            </Card>
          </div>
        </div>
      </div>

      <!-- Error State -->
      <EmptyState
        v-else
        icon="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
        title="Invoice not found"
        description="The invoice you're looking for doesn't exist or has been deleted."
        variant="neutral"
        :action="{
          text: 'Back to Invoices',
          variant: 'primary',
          size: 'lg',
          icon: 'M15 19l-7-7 7-7',
          onClick: () => router.push('/invoices')
        }"
      />
    </div>

    <!-- Email Preview Modal -->
    <EmailPreviewModal
      :show="showEmailPreview"
      :email-data="emailPreviewData"
      :recipient-email="invoice?.client?.email || ''"
      :is-loading="isLoadingPreview"
      :is-sending="isSendingReminder"
      :is-sending-test="isSendingTest"
      @close="closePreview"
      @send="sendReminderFromPreview"
      @send-test="sendTestFromPreview"
    />
  </AppLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import AppLayout from '@/components/AppLayout.vue'
import Card from '@/components/ui/Card.vue'
import Badge from '@/components/ui/Badge.vue'
import Spinner from '@/components/ui/Spinner.vue'
import InvoiceActionButtons from '@/components/invoice/InvoiceActionButtons.vue'
import SmartSuggestionBanner from '@/components/invoice/SmartSuggestionBanner.vue'
import InvoiceDetailsCard from '@/components/invoice/InvoiceDetailsCard.vue'
import ClientInfoCard from '@/components/invoice/ClientInfoCard.vue'
import ReminderHistoryList from '@/components/invoice/ReminderHistoryList.vue'
import InvoiceQuickStats from '@/components/invoice/InvoiceQuickStats.vue'
import EmailPreviewModal from '@/components/invoice/EmailPreviewModal.vue'
import EmptyState from '@/components/common/EmptyState.vue'
import { useInvoiceStore } from '@/stores/invoices'
import { useNotificationStore } from '@/stores/notifications'

const route = useRoute()
const router = useRouter()
const invoiceStore = useInvoiceStore()
const notificationStore = useNotificationStore()

const invoice = ref(null)
const reminderHistory = ref([])
const isLoading = ref(true)
const isSendingReminder = ref(false)
const isSendingTest = ref(false)
const showEmailPreview = ref(false)
const isLoadingPreview = ref(false)
const emailPreviewData = ref(null)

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

const daysOverdue = computed(() => {
  if (!isOverdue.value) return 0
  return Math.abs(daysUntilDue.value)
})

const suggestedTone = computed(() => {
  if (daysOverdue.value <= 7) return 'friendly'
  if (daysOverdue.value <= 14) return 'polite'
  if (daysOverdue.value <= 30) return 'firm'
  return 'urgent'
})

const nextReminder = computed(() => {
  if (!invoice.value || !invoice.value.reminder_schedule) return null
  return null
})

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}

const formatCurrency = (amount, currency) => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: currency || 'USD'
  }).format(amount)
}

const formatDateTime = (dateString) => {
  return new Date(dateString).toLocaleString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

const formatAddress = (client) => {
  if (!client) return ''
  const parts = []
  if (client.address) parts.push(client.address)
  if (client.city) parts.push(client.city)
  if (client.postal_code) parts.push(client.postal_code)
  if (client.country) parts.push(client.country)
  return parts.filter(Boolean).join(', ')
}

const markAsPaid = async () => {
  const confirmed = await notificationStore.confirm({
    title: 'Mark as Paid',
    message: 'Mark this invoice as paid?',
    variant: 'info',
    confirmText: 'Mark as Paid',
    cancelText: 'Cancel'
  })

  if (confirmed) {
    try {
      await invoiceStore.markInvoiceAsPaid(invoice.value.id)
      invoice.value.is_paid = true
      invoice.value.paid_date = new Date().toISOString().split('T')[0]
      notificationStore.success('Invoice marked as paid successfully!')
    } catch (error) {
      notificationStore.error('Failed to mark invoice as paid')
    }
  }
}

const sendReminder = async () => {
  isSendingReminder.value = true
  try {
    await invoiceStore.sendReminder(invoice.value.id)
    notificationStore.success('Reminder queued successfully!')
    await fetchReminderHistory()
  } catch (error) {
    notificationStore.error('Failed to send reminder')
  } finally {
    isSendingReminder.value = false
  }
}

const sendReminderWithTone = async (tone) => {
  isSendingReminder.value = true
  try {
    await invoiceStore.sendReminder(invoice.value.id, { tone })
    notificationStore.success(`${tone.charAt(0).toUpperCase() + tone.slice(1)} reminder queued successfully!`)
    await fetchReminderHistory()
  } catch (error) {
    notificationStore.error('Failed to send reminder')
  } finally {
    isSendingReminder.value = false
  }
}

const showPreviewModalHandler = async () => {
  if (!invoice.value?.id) {
    notificationStore.error('Invoice not loaded')
    return
  }

  showEmailPreview.value = true
  isLoadingPreview.value = true

  try {
    const previewData = await invoiceStore.getEmailPreview(invoice.value.id)
    emailPreviewData.value = previewData
  } catch (error) {
    console.error('Preview error:', error)
    notificationStore.error('Failed to load email preview')
    closePreview()
  } finally {
    isLoadingPreview.value = false
  }
}

const closePreview = () => {
  showEmailPreview.value = false
  emailPreviewData.value = null
}

const sendReminderFromPreview = async () => {
  await sendReminder()
  closePreview()
}

const sendTestFromPreview = async () => {
  isSendingTest.value = true
  try {
    await invoiceStore.sendTestReminder(invoice.value.id)
    notificationStore.success('Test reminder queued successfully!')
  } catch (error) {
    notificationStore.error('Failed to send test reminder')
  } finally {
    isSendingTest.value = false
  }
}

const deleteInvoice = async () => {
  const confirmed = await notificationStore.confirm({
    title: 'Delete Invoice',
    message: 'Are you sure you want to delete this invoice?',
    description: 'This action cannot be undone.',
    variant: 'danger',
    confirmText: 'Delete',
    cancelText: 'Cancel'
  })

  if (confirmed) {
    try {
      await invoiceStore.deleteInvoice(invoice.value.id)
      notificationStore.success('Invoice deleted successfully!')
      router.push('/invoices')
    } catch (error) {
      notificationStore.error('Failed to delete invoice')
    }
  }
}

const fetchReminderHistory = async () => {
  try {
    const response = await invoiceStore.getReminders(invoice.value.id)
    reminderHistory.value = Array.isArray(response) ? response : (response.data || [])
  } catch (error) {
    console.error('Failed to fetch reminder history:', error)
  }
}

onMounted(async () => {
  const id = route.params.id

  try {
    invoice.value = await invoiceStore.fetchInvoice(id)
    await fetchReminderHistory()
  } catch (error) {
    notificationStore.error('Failed to load invoice')
  } finally {
    isLoading.value = false
  }
})
</script>
