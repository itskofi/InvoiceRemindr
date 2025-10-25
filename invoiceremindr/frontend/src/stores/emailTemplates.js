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
    async fetchTemplates(language = null) {
      this.loading = true
      this.error = null
      try {
        const response = await emailTemplateService.fetchTemplates(language)
        const data = response.data.data || response.data
        this.templates = Array.isArray(data) ? data : []
        
        if (response.data.current_page) {
          this.pagination = {
            current_page: response.data.current_page,
            last_page: response.data.last_page,
            per_page: response.data.per_page,
            total: response.data.total,
          }
        }
        
        return response
      } catch (error) {
        this.error = error.message || 'Failed to fetch templates'
      } finally {
        this.loading = false
      }
    },

    async fetchTemplate(id) {
      this.loading = true
      this.error = null
      try {
        const response = await emailTemplateService.getTemplate(id)
        this.currentTemplate = response.data
        return response.data
      } catch (error) {
        this.error = error.message || 'Failed to fetch template'
      } finally {
        this.loading = false
      }
    },

    async createTemplate(templateData) {
      this.loading = true
      this.error = null
      try {
        const response = await emailTemplateService.createTemplate(templateData)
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
        const response = await emailTemplateService.updateTemplate(id, templateData)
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
        await emailTemplateService.deleteTemplate(id)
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
