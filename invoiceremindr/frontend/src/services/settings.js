import api from './api'

export const settingsApi = {
  // Get all settings (combined endpoint)
  async getSettings() {
    try {
      const [profileResponse, smtpResponse] = await Promise.all([
        api.get('/settings/profile'),
        api.get('/settings/smtp')
      ])
      
      return {
        data: {
          user: profileResponse.data,
          smtp: smtpResponse.data,
          preferences: {
            date_format: profileResponse.data.date_format || 'Y-m-d',
            currency: profileResponse.data.currency || 'EUR'
          }
        }
      }
    } catch (error) {
      console.error('Error fetching settings:', error)
      throw error
    }
  },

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

  // SMTP
  getSmtpSettings() {
    return api.get('/settings/smtp')
  },

  updateSmtp(data) {
    return api.put('/settings/smtp', {
      smtp_host: data.host,
      smtp_port: data.port,
      smtp_username: data.username,
      smtp_password: data.password,
      smtp_encryption: data.encryption,
      smtp_from_address: data.from_email,
      smtp_from_name: data.from_name
    })
  },

  updateSmtpSettings(data) {
    return api.put('/settings/smtp', data)
  },

  testSmtp() {
    return api.post('/settings/smtp/test', {})
  },

  testSmtpConnection(data) {
    return api.post('/settings/smtp/test', data)
  },

  // Preferences
  updatePreferences(data) {
    // For now, preferences are stored with the user profile
    return api.put('/settings/profile', data)
  },

  // Company
  updateCompany(data) {
    return api.put('/settings/company', data)
  },
}

export default settingsApi
