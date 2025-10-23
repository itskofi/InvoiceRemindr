import api from './api'

const emailTemplateService = {
  fetchEmailTemplates() {
    return api.get('/email-templates')
  },

  getEmailTemplate(id) {
    return api.get(`/email-templates/${id}`)
  },

  createEmailTemplate(templateData) {
    return api.post('/email-templates', templateData)
  },

  updateEmailTemplate(id, templateData) {
    return api.put(`/email-templates/${id}`, templateData)
  },

  deleteEmailTemplate(id) {
    return api.delete(`/email-templates/${id}`)
  },

  previewEmailTemplate(id, data) {
    return api.post(`/email-templates/${id}/preview`, data)
  }
}

export default emailTemplateService
