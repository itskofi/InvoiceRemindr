<template>
  <AppLayout>
    <!-- Header -->
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
      <div>
        <h1 class="text-2xl font-semibold text-slate-900">Invoices</h1>
        <p class="mt-1 text-sm text-slate-600">
          Manage your invoices and payment reminders
        </p>
      </div>
      <div class="mt-4 sm:mt-0">
        <router-link
          to="/invoices/new"
          class="inline-flex items-center px-4 py-2.5 border border-transparent rounded-lg text-sm font-medium text-white bg-primary hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors"
        >
          <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
          </svg>
          New Invoice
        </router-link>
      </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg border border-slate-200 p-5 mb-6">
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-4">
        <div>
          <label for="search" class="block text-sm font-medium text-slate-700 mb-1.5">Search</label>
          <input
            id="search"
            v-model="filters.search"
            type="text"
            placeholder="Invoice number or client"
            class="block w-full px-3 py-2 border border-slate-300 rounded-lg text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent sm:text-sm transition-shadow"
          />
        </div>
        <div>
          <label for="status" class="block text-sm font-medium text-slate-700 mb-1.5">Status</label>
          <select
            id="status"
            v-model="filters.is_paid"
            class="block w-full px-3 py-2 border border-slate-300 bg-white rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent sm:text-sm transition-shadow"
          >
            <option :value="null">All Invoices</option>
            <option :value="false">Unpaid</option>
            <option :value="true">Paid</option>
          </select>
        </div>
        <div class="flex items-end">
          <label class="flex items-center">
            <input
              v-model="filters.overdue"
              type="checkbox"
              class="rounded border-slate-300 text-primary focus:ring-primary"
            />
            <span class="ml-2 text-sm text-slate-700">Overdue only</span>
          </label>
        </div>
        <div class="flex items-end gap-2">
          <button
            @click="applyFilters"
            class="flex-1 inline-flex justify-center items-center px-4 py-2 border border-transparent rounded-lg text-sm font-medium text-white bg-primary hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors"
          >
            Apply
          </button>
          <button
            @click="clearFilters"
            class="inline-flex justify-center items-center px-4 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors"
          >
            Clear
          </button>
        </div>
      </div>
    </div>

    <!-- Invoices Table -->
    <div class="bg-white rounded-lg border border-slate-200 overflow-hidden">
      <div v-if="invoiceStore.isLoading" class="p-12 text-center">
        <div class="inline-flex items-center">
          <div class="animate-spin rounded-full h-8 w-8 border-2 border-primary border-t-transparent"></div>
          <span class="ml-3 text-slate-600">Loading invoices...</span>
        </div>
      </div>

      <div v-else-if="invoiceStore.invoices.length === 0" class="p-12 text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-slate-100 rounded-xl mb-4">
          <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
          </svg>
        </div>
        <h3 class="text-base font-medium text-slate-900">No invoices found</h3>
        <p class="mt-1 text-sm text-slate-500">Get started by creating your first invoice.</p>
        <div class="mt-6">
          <router-link
            to="/invoices/new"
            class="inline-flex items-center px-4 py-2.5 border border-transparent rounded-lg text-sm font-medium text-white bg-primary hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors"
          >
            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Create Invoice
          </router-link>
        </div>
      </div>

      <ul v-else class="divide-y divide-slate-200">
        <li v-for="invoice in invoiceStore.invoices" :key="invoice.id" class="px-6 py-4 hover:bg-slate-50 transition-colors">
          <div class="flex items-center justify-between">
            <div class="flex-1 min-w-0">
              <div class="flex items-center space-x-3 mb-1">
                <p class="text-sm font-medium text-slate-900">
                  {{ invoice.invoice_number }}
                </p>
                <span
                  class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium"
                  :class="{
                    'bg-success-100 text-success-700': invoice.is_paid,
                    'bg-danger-100 text-danger-700': !invoice.is_paid && new Date(invoice.due_date) < new Date(),
                    'bg-warning-100 text-warning-700': !invoice.is_paid && new Date(invoice.due_date) >= new Date()
                  }"
                >
                  {{ getStatusText(invoice) }}
                </span>
              </div>
              <div class="flex items-center space-x-2 text-sm text-slate-600">
                <p>{{ invoice.client?.name }}</p>
                <span>•</span>
                <p>Due {{ formatDate(invoice.due_date) }}</p>
                <span>•</span>
                <p class="font-medium">{{ formatCurrency(invoice.amount, invoice.currency) }}</p>
              </div>
            </div>
            <div class="flex items-center space-x-3">
              <router-link
                :to="`/invoices/${invoice.id}`"
                class="text-primary hover:text-primary-700 text-sm font-medium transition-colors"
              >
                View
              </router-link>
              <button
                v-if="!invoice.is_paid"
                @click="markAsPaid(invoice.id)"
                class="text-success-600 hover:text-success-700 text-sm font-medium transition-colors"
              >
                Mark Paid
              </button>
              <button
                @click="deleteInvoice(invoice.id)"
                class="text-danger-600 hover:text-danger-700 text-sm font-medium transition-colors"
              >
                Delete
              </button>
            </div>
          </div>
        </li>
      </ul>
    </div>

    <!-- Pagination -->
    <div v-if="invoiceStore.pagination && invoiceStore.pagination.last_page > 1" class="mt-6 bg-white rounded-lg border border-slate-200 px-6 py-4">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm text-slate-600">
            Showing
            <span class="font-medium text-slate-900">{{ (invoiceStore.pagination.current_page - 1) * invoiceStore.pagination.per_page + 1 }}</span>
            to
            <span class="font-medium text-slate-900">{{ Math.min(invoiceStore.pagination.current_page * invoiceStore.pagination.per_page, invoiceStore.pagination.total) }}</span>
            of
            <span class="font-medium text-slate-900">{{ invoiceStore.pagination.total }}</span>
            invoices
          </p>
        </div>
        <div class="flex items-center space-x-2">
          <button
            @click="previousPage"
            :disabled="invoiceStore.pagination.current_page === 1"
            class="inline-flex items-center px-3 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
          >
            Previous
          </button>
          <button
            @click="nextPage"
            :disabled="invoiceStore.pagination.current_page === invoiceStore.pagination.last_page"
            class="inline-flex items-center px-3 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
          >
            Next
          </button>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useInvoiceStore } from '@/stores/invoices'
import AppLayout from '@/components/AppLayout.vue'

const invoiceStore = useInvoiceStore()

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
  if (confirm('Mark this invoice as paid?')) {
    try {
      await invoiceStore.markInvoiceAsPaid(id)
    } catch (error) {
      alert('Failed to mark invoice as paid')
    }
  }
}

const deleteInvoice = async (id) => {
  if (confirm('Are you sure you want to delete this invoice?')) {
    try {
      await invoiceStore.deleteInvoice(id)
    } catch (error) {
      alert('Failed to delete invoice')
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
