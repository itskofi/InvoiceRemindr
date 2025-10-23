import api from './api'

const emailTemplateService = {
  fetchTemplates(language = null) {
    let url = '/email-templates'
    if (language) {
      url += `?language=${language}`
    }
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

  previewTemplate(id, data) {
    return api.post(`/email-templates/${id}/preview`, data)
  }
}

export default emailTemplateService
