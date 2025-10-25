<template>
  <AppLayout>
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
      <div>
        <h1 class="text-3xl font-bold text-neutral-900 dark:text-neutral-50 mb-2">Invoices</h1>
        <p class="text-neutral-600 dark:text-neutral-400">
          Manage your invoices and payment reminders
        </p>
      </div>
      <div class="flex items-center space-x-3">
        <!-- View Toggle -->
        <div class="hidden sm:flex items-center bg-neutral-100 dark:bg-dark-700 rounded-lg p-1">
          <button
            @click="viewMode = 'list'"
            :class="viewMode === 'list' ? 'bg-white dark:bg-dark-600 shadow-soft' : 'text-neutral-600 dark:text-neutral-400'"
            class="p-2 rounded-lg transition-all duration-200"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
            </svg>
          </button>
          <button
            @click="viewMode = 'grid'"
            :class="viewMode === 'grid' ? 'bg-white dark:bg-dark-600 shadow-soft' : 'text-neutral-600 dark:text-neutral-400'"
            class="p-2 rounded-lg transition-all duration-200"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
            </svg>
          </button>
        </div>
        
        <router-link to="/invoices/new">
          <Button variant="primary" size="lg">
            <template #icon>
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
              </svg>
            </template>
            New Invoice
          </Button>
        </router-link>
      </div>
    </div>

    <!-- Filters -->
    <Card class="mb-6 animate-fade-in-down">
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-4">
        <Input
          v-model="filters.search"
          type="text"
          label="Search"
          placeholder="Invoice number or client"
        >
          <template #icon>
            <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
          </template>
        </Input>
        
        <div>
          <label for="status" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Status</label>
          <select
            id="status"
            v-model="filters.is_paid"
            class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all"
          >
            <option :value="null">All Invoices</option>
            <option :value="false">Unpaid</option>
            <option :value="true">Paid</option>
          </select>
        </div>
        
        <div class="flex items-end">
          <label class="flex items-center cursor-pointer">
            <input
              v-model="filters.overdue"
              type="checkbox"
              class="rounded border-neutral-300 dark:border-dark-600 text-primary-600 focus:ring-primary-500 transition-colors"
            />
            <span class="ml-2 text-sm text-neutral-700 dark:text-neutral-300">Overdue only</span>
          </label>
        </div>
        
            <div class="flex items-end gap-3">
              <Button @click="applyFilters" variant="primary" class="flex-1">
                <template #icon>
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                  </svg>
                </template>
                Apply
              </Button>
              <button
                @click="clearFilters"
                class="group px-4 py-2.5 rounded-lg border-2 border-neutral-200 dark:border-dark-600 bg-white dark:bg-dark-700 text-neutral-700 dark:text-neutral-300 hover:border-danger-400 dark:hover:border-danger-500 hover:bg-danger-50 dark:hover:bg-danger-900/20 hover:text-danger-600 dark:hover:text-danger-400 transition-all duration-200 flex items-center gap-2 font-medium text-sm focus:outline-none focus:ring-2 focus:ring-danger-500 focus:ring-offset-2 dark:focus:ring-offset-dark-800"
                title="Clear all filters"
              >
                <svg class="w-4 h-4 transition-transform duration-200 group-hover:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                <span>Reset</span>
              </button>
            </div>
      </div>
    </Card>

    <!-- Invoices Content -->
    <Card v-if="invoiceStore.isLoading" padding="lg">
      <Spinner size="lg" centered label="Loading invoices..." />
    </Card>

    <Card v-else-if="invoiceStore.invoices.length === 0" padding="lg">
      <div class="text-center py-12">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-primary-100 to-secondary-100 dark:from-primary-900/20 dark:to-secondary-900/20 rounded-2xl mb-6">
          <svg class="w-10 h-10 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
          </svg>
        </div>
        <h3 class="text-xl font-semibold text-neutral-900 dark:text-neutral-50 mb-2">No invoices found</h3>
        <p class="text-neutral-600 dark:text-neutral-400 mb-6">Get started by creating your first invoice.</p>
        <router-link to="/invoices/new">
          <Button variant="primary" size="lg">
            <template #icon>
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
              </svg>
            </template>
            Create Invoice
          </Button>
        </router-link>
      </div>
    </Card>

    <!-- List View -->
    <Card v-else-if="viewMode === 'list'" padding="none" class="animate-fade-in">
      <ul class="divide-y divide-neutral-200 dark:divide-dark-700">
        <li v-for="(invoice, index) in invoiceStore.invoices" :key="invoice.id" class="px-6 py-5 hover:bg-neutral-50 dark:hover:bg-dark-700/50 transition-all duration-200 animate-fade-in-up" :style="{ animationDelay: `${index * 30}ms` }">
          <div class="flex items-center justify-between">
            <div class="flex-1 min-w-0">
              <div class="flex items-center space-x-3 mb-2">
                <router-link :to="`/invoices/${invoice.id}`" class="text-base font-semibold text-neutral-900 dark:text-neutral-50 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                  {{ invoice.invoice_number }}
                </router-link>
                <Badge
                  :variant="invoice.is_paid ? 'success' : (!invoice.is_paid && new Date(invoice.due_date) < new Date() ? 'danger' : 'warning')"
                  :pulse="!invoice.is_paid && new Date(invoice.due_date) < new Date()"
                >
                  {{ getStatusText(invoice) }}
                </Badge>
              </div>
              <div class="flex items-center space-x-3 text-sm text-neutral-600 dark:text-neutral-400">
                <div class="flex items-center space-x-1.5">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                  </svg>
                  <span>{{ invoice.client?.name }}</span>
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
            </div>
            <div class="flex items-center space-x-2">
              <router-link :to="`/invoices/${invoice.id}`">
                <Button variant="ghost" size="sm">View</Button>
              </router-link>
              <Button
                v-if="!invoice.is_paid"
                @click="markAsPaid(invoice.id)"
                variant="success"
                size="sm"
              >
                Mark Paid
              </Button>
              <Button
                @click="deleteInvoice(invoice.id)"
                variant="danger"
                size="sm"
              >
                Delete
              </Button>
            </div>
          </div>
        </li>
      </ul>
    </Card>

    <!-- Grid View -->
    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-fade-in">
      <Card
        v-for="(invoice, index) in invoiceStore.invoices"
        :key="invoice.id"
        hoverable
        class="animate-fade-in-up"
        :style="{ animationDelay: `${index * 50}ms` }"
      >
        <div class="space-y-4">
          <div class="flex items-start justify-between">
            <div>
              <router-link :to="`/invoices/${invoice.id}`" class="text-lg font-semibold text-neutral-900 dark:text-neutral-50 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                {{ invoice.invoice_number }}
              </router-link>
              <p class="text-sm text-neutral-600 dark:text-neutral-400 mt-1">{{ invoice.client?.name }}</p>
            </div>
            <Badge
              :variant="invoice.is_paid ? 'success' : (!invoice.is_paid && new Date(invoice.due_date) < new Date() ? 'danger' : 'warning')"
              :pulse="!invoice.is_paid && new Date(invoice.due_date) < new Date()"
            >
              {{ getStatusText(invoice) }}
            </Badge>
          </div>
          
          <div class="space-y-2">
            <div class="flex items-center justify-between text-sm">
              <span class="text-neutral-600 dark:text-neutral-400">Amount</span>
              <span class="font-semibold text-neutral-900 dark:text-neutral-50">{{ formatCurrency(invoice.amount, invoice.currency) }}</span>
            </div>
            <div class="flex items-center justify-between text-sm">
              <span class="text-neutral-600 dark:text-neutral-400">Due Date</span>
              <span class="text-neutral-900 dark:text-neutral-50">{{ formatDate(invoice.due_date) }}</span>
            </div>
          </div>
          
          <div class="flex items-center space-x-2 pt-4 border-t border-neutral-200 dark:border-dark-700">
            <router-link :to="`/invoices/${invoice.id}`" class="flex-1">
              <Button variant="ghost" size="sm" full-width>View</Button>
            </router-link>
            <Button
              v-if="!invoice.is_paid"
              @click="markAsPaid(invoice.id)"
              variant="success"
              size="sm"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
              </svg>
            </Button>
            <Button
              @click="deleteInvoice(invoice.id)"
              variant="danger"
              size="sm"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
              </svg>
            </Button>
          </div>
        </div>
      </Card>
    </div>

    <!-- Pagination -->
    <Card v-if="invoiceStore.pagination && invoiceStore.pagination.last_page > 1" class="mt-6">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm text-neutral-600 dark:text-neutral-400">
            Showing
            <span class="font-semibold text-neutral-900 dark:text-neutral-50">{{ (invoiceStore.pagination.current_page - 1) * invoiceStore.pagination.per_page + 1 }}</span>
            to
            <span class="font-semibold text-neutral-900 dark:text-neutral-50">{{ Math.min(invoiceStore.pagination.current_page * invoiceStore.pagination.per_page, invoiceStore.pagination.total) }}</span>
            of
            <span class="font-semibold text-neutral-900 dark:text-neutral-50">{{ invoiceStore.pagination.total }}</span>
            invoices
          </p>
        </div>
        <div class="flex items-center space-x-2">
          <Button
            @click="previousPage"
            :disabled="invoiceStore.pagination.current_page === 1"
            variant="ghost"
            size="sm"
          >
            <template #icon>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
              </svg>
            </template>
            Previous
          </Button>
          <Button
            @click="nextPage"
            :disabled="invoiceStore.pagination.current_page === invoiceStore.pagination.last_page"
            variant="ghost"
            size="sm"
          >
            Next
            <template #iconRight>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
              </svg>
            </template>
          </Button>
        </div>
      </div>
    </Card>
  </AppLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useInvoiceStore } from '@/stores/invoices'
import { useNotificationStore } from '@/stores/notifications'
import AppLayout from '@/components/AppLayout.vue'
import Card from '@/components/ui/Card.vue'
import Badge from '@/components/ui/Badge.vue'
import Button from '@/components/ui/Button.vue'
import Input from '@/components/ui/Input.vue'
import Spinner from '@/components/ui/Spinner.vue'

const invoiceStore = useInvoiceStore()
const notificationStore = useNotificationStore()

const viewMode = ref('list') // 'list' or 'grid'

const filters = ref({
  search: '',
  is_paid: null,
  overdue: false,
  upcoming: false
})

const getStatusText = (invoice) => {
  if (invoice.is_paid) return 'Paid'
  if (new Date(invoice.due_date) < new Date()) return 'Overdue'
  return 'Pending'
}

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString()
}

const formatCurrency = (amount, currency) => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: currency || 'EUR'
  }).format(amount)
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
    upcoming: false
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
    invoiceStore.fetchInvoices({ page: invoiceStore.pagination.current_page - 1 })
  }
}

const nextPage = () => {
  if (invoiceStore.pagination.current_page < invoiceStore.pagination.last_page) {
    invoiceStore.fetchInvoices({ page: invoiceStore.pagination.current_page + 1 })
  }
}

onMounted(() => {
  invoiceStore.fetchInvoices()
})
</script>
