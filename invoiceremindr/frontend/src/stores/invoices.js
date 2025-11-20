import { defineStore } from 'pinia'
import invoiceService from '@/services/invoiceService'

export const useInvoiceStore = defineStore('invoices', {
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
    async fetchInvoices(page = 1, filters = {}) {
      this.loading = true
      this.error = null
      try {
        const response = await invoiceService.fetchInvoices(page, filters)
        const data = response.data.data || response.data
        this.invoices = Array.isArray(data) ? data : []
        this.pagination = {
          current_page: response.data.current_page,
          last_page: response.data.last_page,
          per_page: response.data.per_page,
          total: response.data.total,
        }
        return response
      } catch (error) {
        this.error = error.message || 'An error occurred'
      } finally {
        this.loading = false
      }
    },

    async fetchInvoice(id) {
      this.loading = true
      this.error = null
      try {
        const response = await invoiceService.getInvoice(id)
        this.currentInvoice = response.data
        return response.data
      } catch (error) {
        this.error = error.message || 'An error occurred'
        throw error
      } finally {
        this.loading = false
      }
    },

    async createInvoice(invoiceData) {
      this.loading = true
      this.error = null
      try {
        const response = await invoiceService.createInvoice(invoiceData)
        this.invoices.unshift(response.data)
        return response.data
      } catch (error) {
        this.error = error.message || 'An error occurred'
        throw error
      } finally {
        this.loading = false
      }
    },

    async updateInvoice(id, invoiceData) {
      this.loading = true
      this.error = null
      try {
        const response = await invoiceService.updateInvoice(id, invoiceData)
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

    async deleteInvoice(id) {
      this.loading = true
      this.error = null
      try {
        await invoiceService.deleteInvoice(id)
        this.invoices = this.invoices.filter(i => i.id !== id)
        if (this.currentInvoice?.id === id) {
          this.currentInvoice = null
        }
      } catch (error) {
        this.error = error.message || 'An error occurred'
        throw error
      } finally {
        this.loading = false
      }
    },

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
