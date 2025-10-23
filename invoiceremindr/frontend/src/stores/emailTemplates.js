import { defineStore } from 'pinia'
import emailTemplateService from '@/services/emailTemplateService'

export const useEmailTemplateStore = defineStore('emailTemplates', {
  state: () => ({
    templates: [],
    currentTemplate: null,
    pagination: {},
    loading: false,
    error: null,
  }),

  actions: {
    async fetchTemplates() {
      this.loading = true
      this.error = null
      try {
        const response = await emailTemplateService.fetchEmailTemplates()
        this.templates = response.data
        return response.data
      } catch (error) {
        this.error = error.message || 'Failed to fetch templates'
        throw error
      } finally {
        this.loading = false
      }
    },

    async fetchTemplate(id) {
      this.loading = true
      this.error = null
      try {
        const response = await emailTemplateService.getEmailTemplate(id)
        this.currentTemplate = response.data
        return response.data
      } catch (error) {
        this.error = error.message || 'Failed to fetch template'
        throw error
      } finally {
        this.loading = false
      }
    },

    async createTemplate(templateData) {
      this.loading = true
      this.error = null
      try {
        const response = await emailTemplateService.createEmailTemplate(templateData)
        this.templates.push(response.data)
        return response.data
      } catch (error) {
        this.error = error.message || 'Failed to create template'
        throw error
      } finally {
        this.loading = false
      }
    },

    async updateTemplate(id, templateData) {
      this.loading = true
      this.error = null
      try {
        const response = await emailTemplateService.updateEmailTemplate(id, templateData)
        const index = this.templates.findIndex(t => t.id === id)
        if (index !== -1) {
          this.templates[index] = response.data
        }
        if (this.currentTemplate?.id === id) {
          this.currentTemplate = response.data
        }
        return response.data
      } catch (error) {
        this.error = error.message || 'Failed to update template'
        throw error
      } finally {
        this.loading = false
      }
    },

    async deleteTemplate(id) {
      this.loading = true
      this.error = null
      try {
        await emailTemplateService.deleteEmailTemplate(id)
        this.templates = this.templates.filter(t => t.id !== id)
        if (this.currentTemplate?.id === id) {
          this.currentTemplate = null
        }
      } catch (error) {
        this.error = error.message || 'Failed to delete template'
        throw error
      } finally {
        this.loading = false
      }
    },

    async previewTemplate(id, data) {
      this.loading = true
      this.error = null
      try {
        const response = await emailTemplateService.previewEmailTemplate(id, data)
        return response.data
      } catch (error) {
        this.error = error.message || 'Failed to preview template'
        throw error
      } finally {
        this.loading = false
      }
    }
  }
})
