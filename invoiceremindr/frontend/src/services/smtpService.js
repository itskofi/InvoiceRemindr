import api from './api'

const smtpService = {
  getSettings() {
    return api.get('/smtp-settings')
  },

  updateSettings(settingsData) {
    return api.put('/smtp-settings', settingsData)
  },

  testConnection(settingsData) {
    return api.post('/smtp-settings/test', settingsData)
  }
}

export default smtpService
