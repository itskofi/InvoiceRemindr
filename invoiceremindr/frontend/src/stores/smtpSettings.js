import { defineStore } from 'pinia'
import smtpService from '@/services/smtpService'

export const useSmtpSettingsStore = defineStore('smtpSettings', {
  state: () => ({
    settings: {
      smtp_host: '',
      smtp_port: 587,
      smtp_username: '',
      smtp_encryption: 'tls',
    },
    loading: false,
    error: null,
    testResult: null,
  }),

  getters: {
    isConfigured: (state) => !!state.settings?.smtp_host,
  },

  actions: {
    async fetchSettings() {
      this.loading = true
      this.error = null
      this.testResult = null
      try {
        const response = await smtpService.getSettings()
        this.settings = response.data
        return response.data
      } catch (error) {
        this.error = error.message || 'Failed to fetch SMTP settings'
      } finally {
        this.loading = false
      }
    },

    async updateSettings(settings) {
      this.loading = true
      this.error = null
      this.testResult = null
      try {
        const response = await smtpService.updateSettings(settings)
        this.settings = response.data
        return response.data
      } catch (error) {
        this.error = error.message || 'Failed to update SMTP settings'
      } finally {
        this.loading = false
      }
    },

    async testSettings(settings) {
      this.loading = true
      this.error = null
      this.testResult = null
      try {
        const response = await smtpService.testConnection(settings)
        this.testResult = response.data
        return response.data
      } catch (error) {
        this.error = error.message || 'Failed to test SMTP connection'
        this.testResult = { 
          success: false, 
          message: error.message 
        }
      } finally {
        this.loading = false
      }
    },

    clearTestResult() {
      this.testResult = null
    }
  }
})
