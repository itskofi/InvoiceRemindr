import { defineStore } from 'pinia'
import { authService } from '@/services/authService'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    token: null,
    isLoading: false,
  }),

  getters: {
    isAuthenticated: (state) => !!state.token,
    userName: (state) => state.user?.name || '',
    userEmail: (state) => state.user?.email || '',
  },

  actions: {
    async login(credentials) {
      this.isLoading = true
      try {
        const response = await authService.login(credentials)
        this.setAuth(response.user, response.token)
        return response
      } catch (error) {
        throw error
      } finally {
        this.isLoading = false
      }
    },

    async register(userData) {
      this.isLoading = true
      try {
        const response = await authService.register(userData)
        this.setAuth(response.user, response.token)
        return response
      } catch (error) {
        throw error
      } finally {
        this.isLoading = false
      }
    },

    async logout() {
      this.isLoading = true
      try {
        await authService.logout()
      } catch (error) {
        console.error('Logout error:', error)
      } finally {
        this.clearAuth()
        this.isLoading = false
      }
    },

    async fetchUser() {
      this.isLoading = true
      try {
        const user = await authService.getUser()
        this.user = user
        return user
      } catch (error) {
        this.clearAuth()
        throw error
      } finally {
        this.isLoading = false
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
