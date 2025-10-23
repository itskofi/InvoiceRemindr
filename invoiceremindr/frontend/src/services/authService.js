import api from './api'

export const authService = {
  async register(userData) {
    const response = await api.post('/auth/register', userData)
    return response.data
  },

  async login(credentials) {
    const response = await api.post('/auth/login', credentials)
    return response.data
  },

  async logout() {
    const response = await api.post('/auth/logout')
    return response.data
  },

  async getUser() {
    const response = await api.get('/auth/user')
    return response.data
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
  }
}
