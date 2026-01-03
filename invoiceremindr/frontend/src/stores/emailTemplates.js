import { defineStore } from 'pinia'
import emailTemplateService from '@/services/emailTemplateService'
import { useCrudStore } from '@/composables/useCrudStore'

export const useEmailTemplateStore = defineStore('emailTemplates', {
  ...useCrudStore(emailTemplateService, {
    itemsKey: 'templates',
    currentItemKey: 'currentTemplate',
    fetchMethodName: 'fetchTemplates',
    getMethodName: 'getTemplate',
    createMethodName: 'createTemplate',
    updateMethodName: 'updateTemplate',
    deleteMethodName: 'deleteTemplate',
    prependOnCreate: false,
  }),

  state: () => ({
    templates: [],
    currentTemplate: null,
    pagination: {},
    loading: false,
    error: null,
  }),

  getters: {
    isLoading: (state) => state.loading,
    hasError: (state) => !!state.error,
  },

  actions: {
    async previewTemplate(data) {
      this.loading = true
      this.error = null
      try {
        const response = await emailTemplateService.previewTemplate(data)
        return response.data
      } catch (error) {
        this.error = error.message || 'Failed to preview template'
        throw error
      } finally {
        this.loading = false
      }
    },

    async sendTestEmail(data) {
      this.loading = true
      this.error = null
      try {
        const response = await emailTemplateService.sendTestEmail(data)
        return response.data
      } catch (error) {
        this.error = error.message || 'Failed to send test email'
        throw error
      } finally {
        this.loading = false
      }
    }
  }
})
