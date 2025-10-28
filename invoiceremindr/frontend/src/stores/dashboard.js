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
    reminderEffectiveness: {
      success_rates: {
        first_reminder: 0,
        second_reminder: 0,
        third_plus_reminder: 0,
      },
      totals: {
        first_reminder: 0,
        second_reminder: 0,
        third_plus_reminder: 0,
      },
      reminders_by_type: {
        before_due: 0,
        on_due: 0,
        overdue: 0,
      }
    },
    revenueTrends: [],
    revenueCurrency: 'EUR',
    loading: false,
    error: null,
  }),

  actions: {
    async fetchDashboardData() {
      this.loading = true
      this.error = null
      try {
        // Fetch all dashboard data in parallel
        const [statsResponse, activityResponse, overdueResponse, remindersResponse, effectivenessResponse, trendsResponse] = await Promise.all([
          dashboardService.fetchStats(),
          dashboardService.fetchRecentActivity(),
          dashboardService.fetchOverdueInvoices(),
          dashboardService.fetchUpcomingReminders(),
          dashboardService.fetchReminderEffectiveness(),
          dashboardService.fetchRevenueTrends(6)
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
        
        // Update reminder effectiveness
        this.reminderEffectiveness = effectivenessResponse.data || {
          success_rates: {
            first_reminder: 0,
            second_reminder: 0,
            third_plus_reminder: 0,
          },
          totals: {
            first_reminder: 0,
            second_reminder: 0,
            third_plus_reminder: 0,
          },
          reminders_by_type: {
            before_due: 0,
            on_due: 0,
            overdue: 0,
          }
        }
        
        // Update revenue trends
        this.revenueTrends = trendsResponse.data.data || []
        this.revenueCurrency = trendsResponse.data.currency || 'EUR'
        
        return {
          stats: this.stats,
          recentActivity: this.recentActivity,
          overdueInvoices: this.overdueInvoices,
          upcomingReminders: this.upcomingReminders,
          reminderEffectiveness: this.reminderEffectiveness,
          revenueTrends: this.revenueTrends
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

    async fetchReminderEffectiveness() {
      this.loading = true
      this.error = null
      try {
        const response = await dashboardService.fetchReminderEffectiveness()
        this.reminderEffectiveness = response.data || {
          success_rates: {
            first_reminder: 0,
            second_reminder: 0,
            third_plus_reminder: 0,
          },
          totals: {
            first_reminder: 0,
            second_reminder: 0,
            third_plus_reminder: 0,
          },
          reminders_by_type: {
            before_due: 0,
            on_due: 0,
            overdue: 0,
          }
        }
        return this.reminderEffectiveness
      } catch (error) {
        this.error = error.message || 'Failed to fetch reminder effectiveness'
        throw error
      } finally {
        this.loading = false
      }
    },

    async fetchRevenueTrends(months = 6) {
      this.loading = true
      this.error = null
      try {
        const response = await dashboardService.fetchRevenueTrends(months)
        this.revenueTrends = response.data.data || []
        this.revenueCurrency = response.data.currency || 'EUR'
        return this.revenueTrends
      } catch (error) {
        this.error = error.message || 'Failed to fetch revenue trends'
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
      this.reminderEffectiveness = {
        success_rates: {
          first_reminder: 0,
          second_reminder: 0,
          third_plus_reminder: 0,
        },
        totals: {
          first_reminder: 0,
          second_reminder: 0,
          third_plus_reminder: 0,
        },
        reminders_by_type: {
          before_due: 0,
          on_due: 0,
          overdue: 0,
        }
      }
      this.revenueTrends = []
      this.revenueCurrency = 'EUR'
      this.error = null
    }
  }
})
