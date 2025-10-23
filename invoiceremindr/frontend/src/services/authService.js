import api from './api'

const authService = {
  async register(userData) {
    const response = await api.post('/register', userData)
    return response
  },

  async login(credentials) {
    const response = await api.post('/login', credentials)
    return response
  },

  async logout() {
    const response = await api.post('/logout')
    return response
  },

  async getUser() {
    const response = await api.get('/user')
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
  }
}

export default authService
