import api from './api'

const authService = {
  async register(userData) {
    const response = await api.post('/auth/register', userData)
    return response
  },

  async login(credentials) {
    const response = await api.post('/auth/login', credentials)
    return response
  },

  async logout() {
    const response = await api.post('/auth/logout')
    return response
  },

  async getUser() {
    const response = await api.get('/auth/user')
    return response
  },

  async deleteAccount(password) {
    const response = await api.delete('/auth/account', { data: { password } })
    return response
  },

  setToken(token) {
    localStorage.setItem('auth_token', token)
  },

  getToken() {
    return localStorage.getItem('auth_token')
  },

  removeToken() {
    localStorage.removeItem('auth_token')
  },

  setUser(user) {
    localStorage.setItem('user', JSON.stringify(user))
  },

  getUserFromStorage() {
    const user = localStorage.getItem('user')
    return user ? JSON.parse(user) : null
  },

  removeUser() {
    localStorage.removeItem('user')
  },

  isAuthenticated() {
    return !!this.getToken()
  },

  async resendVerificationEmail(email) {
    const response = await api.post('/email/verification-notification', { email })
    return response
  },

  async getVerificationStatus() {
    const response = await api.get('/email/verification-status')
    return response
  }
}

export default authService
