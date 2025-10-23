import { defineStore } from 'pinia'
import { invoiceService } from '@/services/invoiceService'

export const useInvoiceStore = defineStore('invoices', {
  state: () => ({
    invoices: [],
    currentInvoice: null,
    pagination: null,
    filters: {
      is_paid: null,
      overdue: false,
      upcoming: false,
      search: '',
    },
    isLoading: false,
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
    async fetchInvoices(params = {}) {
      this.isLoading = true
      try {
        const queryParams = { ...this.filters, ...params }
        const response = await invoiceService.getInvoices(queryParams)
        this.invoices = response.data
        this.pagination = {
          current_page: response.current_page,
          last_page: response.last_page,
          per_page: response.per_page,
          total: response.total,
        }
        return response
      } catch (error) {
        throw error
      } finally {
        this.isLoading = false
      }
    },

    async fetchInvoice(id) {
      this.isLoading = true
      try {
        const invoice = await invoiceService.getInvoice(id)
        this.currentInvoice = invoice
        return invoice
      } catch (error) {
        throw error
      } finally {
        this.isLoading = false
      }
    },

    async createInvoice(invoiceData) {
      this.isLoading = true
      try {
        const invoice = await invoiceService.createInvoice(invoiceData)
        this.invoices.unshift(invoice)
        return invoice
      } catch (error) {
        throw error
      } finally {
        this.isLoading = false
      }
    },

    async updateInvoice(id, invoiceData) {
      this.isLoading = true
      try {
        const invoice = await invoiceService.updateInvoice(id, invoiceData)
        const index = this.invoices.findIndex(i => i.id === id)
        if (index !== -1) {
          this.invoices[index] = invoice
        }
        if (this.currentInvoice?.id === id) {
          this.currentInvoice = invoice
        }
        return invoice
      } catch (error) {
        throw error
      } finally {
        this.isLoading = false
      }
    },

    async deleteInvoice(id) {
      this.isLoading = true
      try {
        await invoiceService.deleteInvoice(id)
        this.invoices = this.invoices.filter(i => i.id !== id)
        if (this.currentInvoice?.id === id) {
          this.currentInvoice = null
        }
      } catch (error) {
        throw error
      } finally {
        this.isLoading = false
      }
    },

    async markPaid(id) {
      this.isLoading = true
      try {
        const invoice = await invoiceService.markPaid(id)
        const index = this.invoices.findIndex(i => i.id === id)
        if (index !== -1) {
          this.invoices[index] = invoice
        }
        if (this.currentInvoice?.id === id) {
          this.currentInvoice = invoice
        }
        return invoice
      } catch (error) {
        throw error
      } finally {
        this.isLoading = false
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
