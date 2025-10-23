import { defineStore } from 'pinia'
import reminderScheduleService from '@/services/reminderScheduleService'

export const useReminderScheduleStore = defineStore('reminderSchedules', {
  state: () => ({
    schedules: [],
    currentSchedule: null,
    pagination: {},
    loading: false,
    error: null,
  }),

  actions: {
    async fetchSchedules() {
      this.loading = true
      this.error = null
      try {
        const response = await reminderScheduleService.fetchSchedules()
        this.schedules = response.data.data || response.data
        if (response.data.current_page) {
          this.pagination = {
            current_page: response.data.current_page,
            last_page: response.data.last_page,
            per_page: response.data.per_page,
            total: response.data.total,
          }
        }
        return response.data
      } catch (error) {
        this.error = error.message || 'Failed to fetch schedules'
        throw error
      } finally {
        this.loading = false
      }
    },

    async fetchSchedule(id) {
      this.loading = true
      this.error = null
      try {
        const response = await reminderScheduleService.getSchedule(id)
        this.currentSchedule = response.data
        return response.data
      } catch (error) {
        this.error = error.message || 'Failed to fetch schedule'
        throw error
      } finally {
        this.loading = false
      }
    },

    async createSchedule(scheduleData) {
      this.loading = true
      this.error = null
      try {
        const response = await reminderScheduleService.createSchedule(scheduleData)
        this.schedules.push(response.data)
        return response.data
      } catch (error) {
        this.error = error.message || 'Failed to create schedule'
        throw error
      } finally {
        this.loading = false
      }
    },

    async updateSchedule(id, scheduleData) {
      this.loading = true
      this.error = null
      try {
        const response = await reminderScheduleService.updateSchedule(id, scheduleData)
        const index = this.schedules.findIndex(s => s.id === id)
        if (index !== -1) {
          this.schedules[index] = response.data
        }
        if (this.currentSchedule?.id === id) {
          this.currentSchedule = response.data
        }
        return response.data
      } catch (error) {
        this.error = error.message || 'Failed to update schedule'
        throw error
      } finally {
        this.loading = false
      }
    },

    async deleteSchedule(id) {
      this.loading = true
      this.error = null
      try {
        await reminderScheduleService.deleteSchedule(id)
        this.schedules = this.schedules.filter(s => s.id !== id)
        if (this.currentSchedule?.id === id) {
          this.currentSchedule = null
        }
      } catch (error) {
        this.error = error.message || 'Failed to delete schedule'
        throw error
      } finally {
        this.loading = false
      }
    },

    async toggleSchedule(id) {
      this.loading = true
      this.error = null
      try {
        const response = await reminderScheduleService.toggleSchedule(id)
        const index = this.schedules.findIndex(s => s.id === id)
        if (index !== -1) {
          this.schedules[index] = response.data
        }
        if (this.currentSchedule?.id === id) {
          this.currentSchedule = response.data
        }
        return response.data
      } catch (error) {
        this.error = error.message || 'Failed to toggle schedule'
        throw error
      } finally {
        this.loading = false
      }
    }
  }
})
