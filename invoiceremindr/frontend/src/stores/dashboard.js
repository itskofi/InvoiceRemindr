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
    upcomingReminders: [],
    loading: false,
    error: null,
  }),

  actions: {
    async fetchDashboardData() {
      this.loading = true
      this.error = null
      try {
        // Fetch all dashboard data in parallel
        const [statsResponse, activityResponse, overdueResponse, remindersResponse] = await Promise.all([
          dashboardService.fetchStats(),
          dashboardService.fetchRecentActivity(),
          dashboardService.fetchOverdueInvoices(),
          dashboardService.fetchUpcomingReminders()
        ])
        
        // Update stats - map from backend field names
        this.stats = {
          total_open: statsResponse.data.unpaid_invoices || 0,
          total_overdue: statsResponse.data.overdue_invoices || 0,
          total_paid_this_month: statsResponse.data.paid_invoices || 0,
          total_upcoming: statsResponse.data.upcoming_invoices || 0,
        }
        
        // Update recent activity
        this.recentActivity = activityResponse.data.data || []
        
        // Update overdue invoices
        this.overdueInvoices = overdueResponse.data.data || []
        
        // Update upcoming reminders
        this.upcomingReminders = remindersResponse.data.data || []
        
        return {
          stats: this.stats,
          recentActivity: this.recentActivity,
          overdueInvoices: this.overdueInvoices,
          upcomingReminders: this.upcomingReminders
        }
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
        const response = await dashboardService.fetchStats()
        const data = response.data
        
        this.stats = {
          total_open: data.unpaid_invoices || 0,
          total_overdue: data.overdue_invoices || 0,
          total_paid_this_month: data.paid_invoices || 0,
          total_upcoming: data.upcoming_invoices || 0,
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
        const response = await dashboardService.fetchRecentActivity()
        this.recentActivity = response.data.data || []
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
        const response = await dashboardService.fetchOverdueInvoices()
        this.overdueInvoices = response.data.data || []
        return this.overdueInvoices
      } catch (error) {
        this.error = error.message || 'Failed to fetch overdue invoices'
        throw error
      } finally {
        this.loading = false
      }
    },

    async fetchUpcomingReminders() {
      this.loading = true
      this.error = null
      try {
        const response = await dashboardService.fetchUpcomingReminders()
        this.upcomingReminders = response.data.data || []
        return this.upcomingReminders
      } catch (error) {
        this.error = error.message || 'Failed to fetch upcoming reminders'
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
      this.upcomingReminders = []
      this.error = null
    }
  }
})
