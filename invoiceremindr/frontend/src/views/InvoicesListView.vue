<template>
  <AppLayout>
    <!-- Header -->
    <InvoiceListHeader
      @view-change="viewMode = $event"
      @create="handleNewInvoiceClick"
      :view-mode="viewMode"
    />

    <!-- Summary Cards -->
    <InvoiceSummaryStats :stats="summaryStats" currency="USD" />

    <!-- Filters -->
    <InvoiceFilters
      v-model="filters"
      :clients="uniqueClients"
      @apply="applyFilters"
      @reset="clearFilters"
    />

    <!-- Loading State -->
    <Card v-if="invoiceStore.loading" padding="lg">
      <Spinner size="lg" centered label="Loading invoices..." />
    </Card>

    <!-- Empty State -->
    <EmptyState
      v-else-if="invoiceStore.invoices.length === 0"
      :icon="emptyStateIcon"
      title="No invoices found"
      description="Get started by creating your first invoice."
      :action="{
        text: 'Create Invoice',
        variant: 'primary',
        size: 'lg',
        icon: addIcon,
        onClick: handleNewInvoiceClick
      }"
    />

    <!-- List View -->
    <Card v-else-if="viewMode === 'list'" padding="none" class="animate-fade-in">
      <ul class="divide-y divide-neutral-200 dark:divide-dark-700">
        <InvoiceListItem
          v-for="(invoice, index) in invoiceStore.invoices"
          :key="invoice.id"
          :invoice="invoice"
          :animation-delay="index * 30"
          @mark-paid="markAsPaid"
          @delete="deleteInvoice"
        />
      </ul>
    </Card>

    <!-- Grid View -->
    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-fade-in">
      <InvoiceGridCard
        v-for="(invoice, index) in invoiceStore.invoices"
        :key="invoice.id"
        :invoice="invoice"
        :animation-delay="index * 50"
        @mark-paid="markAsPaid"
        @delete="deleteInvoice"
      />
    </div>

    <!-- Pagination -->
    <Pagination
      v-if="invoiceStore.pagination"
      :pagination="invoiceStore.pagination"
      item-label="invoices"
      @previous="previousPage"
      @next="nextPage"
    />
  </AppLayout>

  <!-- Upgrade Limit Modal -->
  <UpgradeLimitModal
    :is-open="showUpgradeModal"
    :invoice-limit="subscriptionStore.invoiceLimit"
    :unpaid-count="unpaidInvoiceCount"
    :current-plan="subscriptionStore.plan?.name || 'Free'"
    @close="closeUpgradeModal"
    @upgrade="goToSubscription"
  />
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useInvoiceStore } from '@/stores/invoices'
import { useSubscriptionStore } from '@/stores/subscription'
import { useNotificationStore } from '@/stores/notifications'
import AppLayout from '@/components/AppLayout.vue'
import Card from '@/components/ui/Card.vue'
import Spinner from '@/components/ui/Spinner.vue'
import UpgradeLimitModal from '@/components/UpgradeLimitModal.vue'
import InvoiceListHeader from '@/components/invoice/InvoiceListHeader.vue'
import InvoiceSummaryStats from '@/components/invoice/InvoiceSummaryStats.vue'
import InvoiceFilters from '@/components/invoice/InvoiceFilters.vue'
import InvoiceListItem from '@/components/invoice/InvoiceListItem.vue'
import InvoiceGridCard from '@/components/invoice/InvoiceGridCard.vue'
import EmptyState from '@/components/common/EmptyState.vue'
import Pagination from '@/components/common/Pagination.vue'

const router = useRouter()
const invoiceStore = useInvoiceStore()
const subscriptionStore = useSubscriptionStore()
const notificationStore = useNotificationStore()

const viewMode = ref('list')
const showUpgradeModal = ref(false)

const filters = ref({
  search: '',
  is_paid: null,
  overdue: false,
  upcoming: false,
  client_id: null,
  due_from: null,
  due_to: null,
  amount_min: null,
  amount_max: null
})

// Icons for EmptyState
const emptyStateIcon = 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'
const addIcon = 'M12 6v6m0 0v6m0-6h6m-6 0H6'

// Unique clients for filter dropdown
const uniqueClients = computed(() => {
  const invoices = invoiceStore.invoices || []
  const clientsMap = new Map()

  invoices.forEach(invoice => {
    if (invoice.client && !clientsMap.has(invoice.client.id)) {
      clientsMap.set(invoice.client.id, invoice.client)
    }
  })

  return Array.from(clientsMap.values()).sort((a, b) => a.name.localeCompare(b.name))
})

// Count unpaid invoices
const unpaidInvoiceCount = computed(() => {
  const invoices = invoiceStore.invoices || []
  return invoices.filter(invoice => !invoice.is_paid).length
})

// Computed summary statistics
const summaryStats = computed(() => {
  const invoices = invoiceStore.invoices || []
  const today = new Date()
  today.setHours(0, 0, 0, 0)
  const oneWeekFromNow = new Date(today.getTime() + 7 * 24 * 60 * 60 * 1000)

  let totalOutstanding = 0
  let overdueCount = 0
  let dueThisWeek = 0

  invoices.forEach(invoice => {
    if (!invoice.is_paid) {
      totalOutstanding += parseFloat(invoice.amount || 0)
      const dueDate = new Date(invoice.due_date)
      dueDate.setHours(0, 0, 0, 0)

      if (dueDate < today) {
        overdueCount++
      }

      if (dueDate >= today && dueDate <= oneWeekFromNow) {
        dueThisWeek++
      }
    }
  })

  return { totalOutstanding, overdueCount, dueThisWeek }
})

const handleNewInvoiceClick = () => {
  if (subscriptionStore.isAtLimit) {
    showUpgradeModal.value = true
  } else {
    router.push('/invoices/new')
  }
}

const closeUpgradeModal = () => {
  showUpgradeModal.value = false
}

const goToSubscription = () => {
  showUpgradeModal.value = false
  router.push('/subscription')
}

const applyFilters = () => {
  invoiceStore.setFilters(filters.value)
  invoiceStore.fetchInvoices(1, filters.value)
}

const clearFilters = () => {
  filters.value = {
    search: '',
    is_paid: null,
    overdue: false,
    upcoming: false,
    client_id: null,
    due_from: null,
    due_to: null,
    amount_min: null,
    amount_max: null
  }
  invoiceStore.clearFilters()
  invoiceStore.fetchInvoices(1, {})
}

const markAsPaid = async (id) => {
  const confirmed = await notificationStore.confirm({
    title: 'Mark as Paid',
    message: 'Mark this invoice as paid?',
    variant: 'info',
    confirmText: 'Mark as Paid',
    cancelText: 'Cancel'
  })

  if (confirmed) {
    try {
      await invoiceStore.markInvoiceAsPaid(id)
      notificationStore.success('Invoice marked as paid successfully!')
    } catch (error) {
      notificationStore.error('Failed to mark invoice as paid')
    }
  }
}

const deleteInvoice = async (id) => {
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
      await invoiceStore.deleteInvoice(id)
      notificationStore.success('Invoice deleted successfully!')
    } catch (error) {
      notificationStore.error('Failed to delete invoice')
    }
  }
}

const previousPage = () => {
  if (invoiceStore.pagination.current_page > 1) {
    invoiceStore.fetchInvoices(invoiceStore.pagination.current_page - 1, filters.value)
  }
}

const nextPage = () => {
  if (invoiceStore.pagination.current_page < invoiceStore.pagination.last_page) {
    invoiceStore.fetchInvoices(invoiceStore.pagination.current_page + 1, filters.value)
  }
}

onMounted(() => {
  invoiceStore.fetchInvoices()
  subscriptionStore.fetchSubscriptionData()
})
</script>
