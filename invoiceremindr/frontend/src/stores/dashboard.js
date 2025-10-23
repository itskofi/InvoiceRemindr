import { defineStore } from 'pinia'
import dashboardService from '@/services/dashboardService'

export const useDashboardStore = defineStore('dashboard', {
  state: () => ({
    stats: {
      total_open: 0,
      total_overdue: 0,
      total_paid_this_month: 0,
      total_upcoming: 0,
    },
    recentActivity: [],
    overdueInvoices: [],
    loading: false,
    error: null,
  }),

  actions: {
    async fetchDashboardData() {
      this.loading = true
      this.error = null
      try {
        const response = await dashboardService.fetchDashboardSummary()
        const data = response.data
        
        // Update stats
        this.stats = {
          total_open: data.total_open || 0,
          total_overdue: data.total_overdue || 0,
          total_paid_this_month: data.total_paid_this_month || 0,
          total_upcoming: data.total_upcoming || 0,
        }
        
        // Update recent activity and overdue invoices
        this.recentActivity = data.recent_activity || []
        this.overdueInvoices = data.overdue_invoices || []
        
        return data
      } catch (error) {
        this.error = error.message || 'Failed to fetch dashboard data'
        throw error
      } finally {
        this.loading = false
      }
    },

    async fetchStats() {
      this.loading = true
      this.error = null
      try {
        const response = await dashboardService.fetchDashboardSummary()
        const data = response.data
        
        this.stats = {
          total_open: data.total_open || 0,
          total_overdue: data.total_overdue || 0,
          total_paid_this_month: data.total_paid_this_month || 0,
          total_upcoming: data.total_upcoming || 0,
        }
        
        return this.stats
      } catch (error) {
        this.error = error.message || 'Failed to fetch stats'
        throw error
      } finally {
        this.loading = false
      }
    },

    async fetchRecentActivity() {
      this.loading = true
      this.error = null
      try {
        const response = await dashboardService.fetchDashboardSummary()
        this.recentActivity = response.data.recent_activity || []
        return this.recentActivity
      } catch (error) {
        this.error = error.message || 'Failed to fetch recent activity'
        throw error
      } finally {
        this.loading = false
      }
    },

    async fetchOverdueInvoices() {
      this.loading = true
      this.error = null
      try {
        const response = await dashboardService.fetchDashboardSummary()
        this.overdueInvoices = response.data.overdue_invoices || []
        return this.overdueInvoices
      } catch (error) {
        this.error = error.message || 'Failed to fetch overdue invoices'
        throw error
      } finally {
        this.loading = false
      }
    },

    clearDashboard() {
      this.stats = {
        total_open: 0,
        total_overdue: 0,
        total_paid_this_month: 0,
        total_upcoming: 0,
      }
      this.recentActivity = []
      this.overdueInvoices = []
      this.error = null
    }
  }
})
