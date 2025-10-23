import { defineStore } from 'pinia'
import authService from '@/services/authService'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    token: null,
    loading: false,
    error: null,
  }),

  getters: {
    isAuthenticated: (state) => !!state.token,
    isLoading: (state) => state.loading,
    userName: (state) => state.user?.name || '',
    userEmail: (state) => state.user?.email || '',
  },

  actions: {
    async login(credentials) {
      this.loading = true
      this.error = null
      try {
        const response = await authService.login(credentials)
        this.setAuth(response.data.user, response.data.token)
        return response.data
      } catch (error) {
        this.error = error.message || 'Login failed'
        throw error
      } finally {
        this.loading = false
      }
    },

    async register(userData) {
      this.loading = true
      this.error = null
      try {
        const response = await authService.register(userData)
        this.setAuth(response.data.user, response.data.token)
        return response.data
      } catch (error) {
        this.error = error.message || 'Registration failed'
        throw error
      } finally {
        this.loading = false
      }
    },

    async logout() {
      this.loading = true
      this.error = null
      try {
        await authService.logout()
      } catch (error) {
        console.error('Logout error:', error)
      } finally {
        this.clearAuth()
        this.loading = false
      }
    },

    async fetchUser() {
      this.loading = true
      this.error = null
      try {
        const response = await authService.getUser()
        this.user = response.data
        return response.data
      } catch (error) {
        this.clearAuth()
        this.error = error.message || 'Failed to fetch user'
        throw error
      } finally {
        this.loading = false
      }
    },

    setAuth(user, token) {
      this.user = user
      this.token = token
      authService.setUser(user)
      authService.setToken(token)
    },

    clearAuth() {
      this.user = null
      this.token = null
      authService.removeUser()
      authService.removeToken()
    },

    initializeAuth() {
      const token = authService.getToken()
      const user = authService.getUserFromStorage()
      
      if (token && user) {
        this.token = token
        this.user = user
      }
    }
  }
})
