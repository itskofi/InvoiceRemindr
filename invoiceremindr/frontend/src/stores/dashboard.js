import { defineStore } from 'pinia'
import dashboardService from '@/services/dashboardService'

export const useDashboardStore = defineStore('dashboard', {
  state: () => ({
    summary: null,
    loading: false,
    error: null,
  }),

  getters: {
    stats: (state) => state.summary?.stats || {},
    recentActivity: (state) => state.summary?.recent_activity || [],
    overdueInvoices: (state) => state.summary?.overdue_invoices || [],
  },

  actions: {
    async fetchDashboardSummary() {
      this.loading = true
      this.error = null
      try {
        const response = await dashboardService.fetchDashboardSummary()
        this.summary = response.data
        return response.data
      } catch (error) {
        this.error = error.message || 'Failed to fetch dashboard summary'
        throw error
      } finally {
        this.loading = false
      }
    },

    clearDashboard() {
      this.summary = null
      this.error = null
    }
  }
})
