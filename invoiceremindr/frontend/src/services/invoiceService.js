import api from './api'

const invoiceService = {
  async fetchInvoices(page = 1, filters = {}) {
    let query = `page=${page}`
    if (filters.is_paid !== undefined) query += `&is_paid=${filters.is_paid}`
    if (filters.overdue !== undefined) query += `&overdue=${filters.overdue}`
    
    // Add trailing & if no filters
    if (Object.keys(filters).length === 0 || (!filters.hasOwnProperty('is_paid') && !filters.hasOwnProperty('overdue'))) {
      query += '&'
    }
    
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
  }
}

export default invoiceService
