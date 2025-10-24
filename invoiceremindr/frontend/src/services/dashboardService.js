import api from './api'

const dashboardService = {
  async fetchStats() {
    const response = await api.get('/dashboard/stats')
    return response
  },

  async fetchRecentActivity() {
    const response = await api.get('/dashboard/recent-activity')
    return response
  },

  async fetchOverdueInvoices() {
    const response = await api.get('/dashboard/overdue-invoices')
    return response
  }
}

export default dashboardService
