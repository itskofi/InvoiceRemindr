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
  },

  async fetchUpcomingReminders() {
    const response = await api.get('/dashboard/upcoming-reminders')
    return response
  },

  async fetchReminderEffectiveness() {
    const response = await api.get('/dashboard/reminder-effectiveness')
    return response
  },

  async fetchRevenueTrends(months = 6) {
    const response = await api.get(`/dashboard/revenue-trends?months=${months}`)
    return response
  }
}

export default dashboardService
