import api from './api'

const smtpService = {
  async getSettings() {
    const response = await api.get('/smtp-settings')
    return response
  },

  // Alias for backwards compatibility with tests
  fetchSettings() {
    return this.getSettings()
  },

  async updateSettings(data) {
    const response = await api.post('/smtp-settings', data)
    return response
  },

  async testSettings(data) {
    const response = await api.post('/smtp-settings/test', data)
    return response
  },

  // Alias for backwards compatibility
  async testConnection(data) {
    return this.testSettings(data)
  }
}

export default smtpService
