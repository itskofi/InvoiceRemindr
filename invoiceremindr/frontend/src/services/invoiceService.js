import api from './api'

const invoiceService = {
  async fetchInvoices(page = 1, filters = {}) {
    let query = `page=${page}`
    if (filters.is_paid !== undefined && filters.is_paid !== null) query += `&is_paid=${filters.is_paid}`
    if (filters.overdue !== undefined && filters.overdue !== false) query += `&overdue=${filters.overdue}`
    if (filters.search !== undefined && filters.search !== '') query += `&search=${encodeURIComponent(filters.search)}`
    
    const response = await api.get(`/invoices?${query}`)
    return response
  },

  async getInvoice(id) {
    const response = await api.get(`/invoices/${id}`)
    return response
  },

  async createInvoice(invoiceData) {
    const response = await api.post('/invoices', invoiceData)
    return response
  },

  async updateInvoice(id, invoiceData) {
    const response = await api.put(`/invoices/${id}`, invoiceData)
    return response
  },

  async deleteInvoice(id) {
    const response = await api.delete(`/invoices/${id}`)
    return response
  },

  async markPaid(id) {
    const response = await api.patch(`/invoices/${id}/mark-paid`)
    return response
  },

  async sendReminder(id) {
    const response = await api.post(`/invoices/${id}/send-reminder`)
    return response
  },

  async sendTestReminder(id) {
    const response = await api.post(`/invoices/${id}/send-test-reminder`)
    return response
  },

  async getEmailPreview(id) {
    const response = await api.get(`/invoices/${id}/email-preview`)
    return response
  },

  async getReminders(id) {
    const response = await api.get(`/invoices/${id}/reminders`)
    return response
  }
}

export default invoiceService
