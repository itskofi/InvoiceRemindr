import api from './api'

const smtpService = {
  getSmtpSettings() {
    return api.get('/smtp-settings')
  },

  updateSmtpSettings(settingsData) {
    return api.put('/smtp-settings', settingsData)
  },

  testSmtpConnection(settingsData) {
    return api.post('/smtp-settings/test', settingsData)
  }
}

export default smtpService
