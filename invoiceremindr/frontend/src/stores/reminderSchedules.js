import { defineStore } from 'pinia'
import reminderScheduleService from '@/services/reminderScheduleService'
import { useCrudStore } from '@/composables/useCrudStore'

export const useReminderScheduleStore = defineStore('reminderSchedules', {
  ...useCrudStore(reminderScheduleService, {
    itemsKey: 'schedules',
    currentItemKey: 'currentSchedule',
    fetchMethodName: 'fetchSchedules',
    getMethodName: 'getSchedule',
    createMethodName: 'createSchedule',
    updateMethodName: 'updateSchedule',
    deleteMethodName: 'deleteSchedule',
    prependOnCreate: false,
  }),

  state: () => ({
    schedules: [],
    currentSchedule: null,
    pagination: {},
    loading: false,
    error: null,
  }),

  getters: {
    isLoading: (state) => state.loading,
    hasError: (state) => !!state.error,
  },

  actions: {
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
