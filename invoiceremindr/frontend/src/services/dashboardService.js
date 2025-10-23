import api from './api'

export const dashboardService = {
  async getStats() {
    const response = await api.get('/dashboard/stats')
    return response.data
  },

  async getRecentActivity() {
    const response = await api.get('/dashboard/recent-activity')
    return response.data
  },

  async getOverdueInvoices() {
    const response = await api.get('/dashboard/overdue-invoices')
    return response.data
  }
}
