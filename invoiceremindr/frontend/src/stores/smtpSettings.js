import { defineStore } from 'pinia'
import smtpService from '@/services/smtpService'

export const useSmtpSettingsStore = defineStore('smtpSettings', {
  state: () => ({
    settings: null,
    loading: false,
    error: null,
    testResult: null,
  }),

  actions: {
    async fetchSettings() {
      this.loading = true
      this.error = null
      try {
        const response = await smtpService.getSmtpSettings()
        this.settings = response.data
        return response.data
      } catch (error) {
        this.error = error.message || 'Failed to fetch SMTP settings'
        throw error
      } finally {
        this.loading = false
      }
    },

    async updateSettings(settingsData) {
      this.loading = true
      this.error = null
      try {
        const response = await smtpService.updateSmtpSettings(settingsData)
        this.settings = response.data
        return response.data
      } catch (error) {
        this.error = error.message || 'Failed to update SMTP settings'
        throw error
      } finally {
        this.loading = false
      }
    },

    async testConnection(settingsData) {
      this.loading = true
      this.error = null
      this.testResult = null
      try {
        const response = await smtpService.testSmtpConnection(settingsData)
        this.testResult = response.data
        return response.data
      } catch (error) {
        this.error = error.message || 'SMTP connection test failed'
        this.testResult = { success: false, message: error.message }
        throw error
      } finally {
        this.loading = false
      }
    },

    clearTestResult() {
      this.testResult = null
    }
  }
})
