import api from './api'

const emailTemplateService = {
  fetchTemplates(language = null) {
    // Fetch all templates without language filtering
    // This ensures templates are independent of user language preference
    const url = '/email-templates'
    return api.get(url)
  },

  getTemplate(id) {
    return api.get(`/email-templates/${id}`)
  },

  createTemplate(templateData) {
    return api.post('/email-templates', templateData)
  },

  updateTemplate(id, templateData) {
    return api.put(`/email-templates/${id}`, templateData)
  },

  deleteTemplate(id) {
    return api.delete(`/email-templates/${id}`)
  },

  previewTemplate(data) {
    return api.post('/email-templates/preview', data)
  },

  sendTestEmail(data) {
    return api.post('/email-templates/send-test', data)
  }
}

export default emailTemplateService
