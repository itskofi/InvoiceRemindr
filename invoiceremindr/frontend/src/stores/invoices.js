import { defineStore } from 'pinia'
import invoiceService from '@/services/invoiceService'
import { useCrudStore } from '@/composables/useCrudStore'

export const useInvoiceStore = defineStore('invoices', {
  ...useCrudStore(invoiceService, {
    itemsKey: 'invoices',
    currentItemKey: 'currentInvoice',
    fetchMethodName: 'fetchInvoices',
    getMethodName: 'getInvoice',
    createMethodName: 'createInvoice',
    updateMethodName: 'updateInvoice',
    deleteMethodName: 'deleteInvoice',
    prependOnCreate: true,
  }),

  state: () => ({
    invoices: [],
    currentInvoice: null,
    pagination: {},
    filters: {
      is_paid: null,
      overdue: false,
      upcoming: false,
      search: '',
    },
    loading: false,
    error: null,
  }),

  getters: {
    isLoading: (state) => state.loading,
    hasError: (state) => !!state.error,
    unpaidInvoices: (state) => state.invoices.filter(invoice => !invoice.is_paid),
    overdueInvoices: (state) => state.invoices.filter(invoice =>
      !invoice.is_paid && new Date(invoice.due_date) < new Date()
    ),
    upcomingInvoices: (state) => state.invoices.filter(invoice =>
      !invoice.is_paid &&
      new Date(invoice.due_date) >= new Date() &&
      new Date(invoice.due_date) <= new Date(Date.now() + 7 * 24 * 60 * 60 * 1000)
    ),
  },

  actions: {
    async markInvoiceAsPaid(id) {
      this.loading = true
      this.error = null
      try {
        const response = await invoiceService.markPaid(id)
        const index = this.invoices.findIndex(i => i.id === id)
        if (index !== -1) {
          this.invoices[index] = response.data
        }
        if (this.currentInvoice?.id === id) {
          this.currentInvoice = response.data
        }
        return response.data
      } catch (error) {
        this.error = error.message || 'An error occurred'
        throw error
      } finally {
        this.loading = false
      }
    },

    async sendReminder(id, options = {}) {
      this.loading = true
      this.error = null
      try {
        const response = await invoiceService.sendReminder(id, options)
        return response.data
      } catch (error) {
        this.error = error.message || 'An error occurred'
        throw error
      } finally {
        this.loading = false
      }
    },

    async sendTestReminder(id) {
      this.loading = true
      this.error = null
      try {
        const response = await invoiceService.sendTestReminder(id)
        return response.data
      } catch (error) {
        this.error = error.message || 'An error occurred'
        throw error
      } finally {
        this.loading = false
      }
    },

    async getEmailPreview(id) {
      this.loading = true
      this.error = null
      try {
        const response = await invoiceService.getEmailPreview(id)
        return response.data
      } catch (error) {
        this.error = error.message || 'An error occurred'
        throw error
      } finally {
        this.loading = false
      }
    },

    async getReminders(id) {
      this.loading = true
      this.error = null
      try {
        const response = await invoiceService.getReminders(id)
        return response.data
      } catch (error) {
        this.error = error.message || 'An error occurred'
        throw error
      } finally {
        this.loading = false
      }
    },

    setFilters(filters) {
      this.filters = { ...this.filters, ...filters }
    },

    clearFilters() {
      this.filters = {
        is_paid: null,
        overdue: false,
        upcoming: false,
        search: '',
      }
    }
  }
})
