import api from './api'

export const settingsApi = {
  // Profile
  getProfile() {
    return api.get('/settings/profile')
  },
  
  updateProfile(data) {
    return api.put('/settings/profile', data)
  },

  // Password
  updatePassword(data) {
    return api.put('/settings/password', data)
  },

  // Company
  updateCompany(data) {
    return api.put('/settings/company', data)
  },

  // SMTP
  getSmtpSettings() {
    return api.get('/settings/smtp')
  },

  updateSmtpSettings(data) {
    return api.put('/settings/smtp', data)
  },

  testSmtpConnection(data) {
    return api.post('/settings/smtp/test', data)
  },
}

export default settingsApi
