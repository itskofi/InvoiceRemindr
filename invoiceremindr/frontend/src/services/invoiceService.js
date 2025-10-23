import api from './api'

export const invoiceService = {
  async getInvoices(params = {}) {
    const response = await api.get('/invoices', { params })
    return response.data
  },

  async getInvoice(id) {
    const response = await api.get(`/invoices/${id}`)
    return response.data
  },

  async createInvoice(invoiceData) {
    const response = await api.post('/invoices', invoiceData)
    return response.data
  },

  async updateInvoice(id, invoiceData) {
    const response = await api.put(`/invoices/${id}`, invoiceData)
    return response.data
  },

  async deleteInvoice(id) {
    const response = await api.delete(`/invoices/${id}`)
    return response.data
  },

  async markPaid(id) {
    const response = await api.post(`/invoices/${id}/mark-paid`)
    return response.data
  }
}
