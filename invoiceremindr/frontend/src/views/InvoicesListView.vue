<template>
  <AppLayout>
    <div class="space-y-6">
      <!-- Header -->
      <div class="sm:flex sm:items-center sm:justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Invoices</h1>
          <p class="mt-1 text-sm text-gray-500">
            Manage your invoices and payment reminders
          </p>
        </div>
        <div class="mt-4 sm:mt-0">
          <router-link
            to="/invoices/new"
            class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary hover:bg-primary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary"
          >
            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            New Invoice
          </router-link>
        </div>
      </div>

      <!-- Filters -->
      <div class="bg-white shadow rounded-lg p-4">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-4">
          <div>
            <label for="search" class="block text-sm font-medium text-gray-700">Search</label>
            <input
              id="search"
              v-model="filters.search"
              type="text"
              placeholder="Invoice number or client name"
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
            />
          </div>
          <div>
            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
            <select
              id="status"
              v-model="filters.is_paid"
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
            >
              <option :value="null">All</option>
              <option :value="false">Unpaid</option>
              <option :value="true">Paid</option>
            </select>
          </div>
          <div class="flex items-end">
            <label class="flex items-center">
              <input
                v-model="filters.overdue"
                type="checkbox"
                class="rounded border-gray-300 text-primary shadow-sm focus:border-primary focus:ring-primary"
              />
              <span class="ml-2 text-sm text-gray-700">Overdue only</span>
            </label>
          </div>
          <div class="flex items-end gap-2">
            <button
              @click="applyFilters"
              class="flex-1 inline-flex justify-center items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary hover:bg-primary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary"
            >
              Apply Filters
            </button>
            <button
              @click="clearFilters"
              class="inline-flex justify-center items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary"
            >
              Clear
            </button>
          </div>
        </div>
      </div>

      <!-- Invoices Table -->
      <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <div v-if="invoiceStore.isLoading" class="p-6 text-center">
          <div class="inline-flex items-center">
            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Loading invoices...
          </div>
        </div>
        <div v-else-if="invoiceStore.invoices.length === 0" class="p-6 text-center">
          <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
          </svg>
          <h3 class="mt-2 text-sm font-medium text-gray-900">No invoices</h3>
          <p class="mt-1 text-sm text-gray-500">Get started by creating a new invoice.</p>
          <div class="mt-6">
            <router-link
              to="/invoices/new"
              class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary hover:bg-primary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary"
            >
              <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
              </svg>
              New Invoice
            </router-link>
          </div>
        </div>
        <ul v-else class="divide-y divide-gray-200">
          <li v-for="invoice in invoiceStore.invoices" :key="invoice.id" class="px-6 py-4">
            <div class="flex items-center justify-between">
              <div class="flex-1 min-w-0">
                <div class="flex items-center space-x-3">
                  <p class="text-sm font-medium text-gray-900 truncate">
                    {{ invoice.invoice_number }}
                  </p>
                  <span
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                    :class="{
                      'bg-green-100 text-green-800': invoice.is_paid,
                      'bg-red-100 text-red-800': !invoice.is_paid && new Date(invoice.due_date) < new Date(),
                      'bg-yellow-100 text-yellow-800': !invoice.is_paid && new Date(invoice.due_date) >= new Date()
                    }"
                  >
                    {{ getStatusText(invoice) }}
                  </span>
                </div>
                <div class="mt-1 flex items-center space-x-2 text-sm text-gray-500">
                  <p>{{ invoice.client?.name }}</p>
                  <span>•</span>
                  <p>Due {{ formatDate(invoice.due_date) }}</p>
                  <span>•</span>
                  <p>{{ formatCurrency(invoice.amount, invoice.currency) }}</p>
                </div>
              </div>
              <div class="flex items-center space-x-2">
                <router-link
                  :to="`/invoices/${invoice.id}`"
                  class="text-primary hover:text-primary text-sm font-medium"
                >
                  View
                </router-link>
                <button
                  v-if="!invoice.is_paid"
                  @click="markAsPaid(invoice.id)"
                  class="text-green-600 hover:text-green-500 text-sm font-medium"
                >
                  Mark Paid
                </button>
                <button
                  @click="deleteInvoice(invoice.id)"
                  class="text-red-600 hover:text-red-500 text-sm font-medium"
                >
                  Delete
                </button>
              </div>
            </div>
          </li>
        </ul>
      </div>

      <!-- Pagination -->
      <div v-if="invoiceStore.pagination && invoiceStore.pagination.last_page > 1" class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
        <div class="flex-1 flex justify-between sm:hidden">
          <button
            @click="previousPage"
            :disabled="invoiceStore.pagination.current_page === 1"
            class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50"
          >
            Previous
          </button>
          <button
            @click="nextPage"
            :disabled="invoiceStore.pagination.current_page === invoiceStore.pagination.last_page"
            class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50"
          >
            Next
          </button>
        </div>
        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
          <div>
            <p class="text-sm text-gray-700">
              Showing
              <span class="font-medium">{{ (invoiceStore.pagination.current_page - 1) * invoiceStore.pagination.per_page + 1 }}</span>
              to
              <span class="font-medium">{{ Math.min(invoiceStore.pagination.current_page * invoiceStore.pagination.per_page, invoiceStore.pagination.total) }}</span>
              of
              <span class="font-medium">{{ invoiceStore.pagination.total }}</span>
              results
            </p>
          </div>
          <div>
            <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
              <button
                @click="previousPage"
                :disabled="invoiceStore.pagination.current_page === 1"
                class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50"
              >
                Previous
              </button>
              <button
                @click="nextPage"
                :disabled="invoiceStore.pagination.current_page === invoiceStore.pagination.last_page"
                class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50"
              >
                Next
              </button>
            </nav>
          </div>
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
