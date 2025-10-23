import { defineStore } from 'pinia'
import clientService from '@/services/clientService'

export const useClientStore = defineStore('clients', {
  state: () => ({
    clients: [],
    currentClient: null,
    pagination: {},
    loading: false,
    error: null,
  }),

  getters: {
    isLoading: (state) => state.loading,
  },

  actions: {
    async fetchClients(page = 1, search = null) {
      this.loading = true
      this.error = null
      try {
        const response = await clientService.fetchClients(page, search)
        const data = response.data.data || response.data
        this.clients = Array.isArray(data) ? data : []
        this.pagination = {
          current_page: response.data.current_page,
          last_page: response.data.last_page,
          per_page: response.data.per_page,
          total: response.data.total,
        }
        return response
      } catch (error) {
        this.error = error.message || 'An error occurred'
      } finally {
        this.loading = false
      }
    },

    async fetchClient(id) {
      this.loading = true
      this.error = null
      try {
        const response = await clientService.getClient(id)
        this.currentClient = response.data
        return response.data
      } catch (error) {
        this.error = error.message || 'An error occurred'
        throw error
      } finally {
        this.loading = false
      }
    },

    async createClient(clientData) {
      this.loading = true
      this.error = null
      try {
        const response = await clientService.createClient(clientData)
        this.clients.unshift(response.data)
        return response.data
      } catch (error) {
        this.error = error.message || 'An error occurred'
        throw error
      } finally {
        this.loading = false
      }
    },

    async updateClient(id, clientData) {
      this.loading = true
      this.error = null
      try {
        const response = await clientService.updateClient(id, clientData)
        const index = this.clients.findIndex(c => c.id === id)
        if (index !== -1) {
          this.clients[index] = response.data
        }
        if (this.currentClient?.id === id) {
          this.currentClient = response.data
        }
        return response.data
      } catch (error) {
        this.error = error.message || 'An error occurred'
        throw error
      } finally {
        this.loading = false
      }
    },

    async deleteClient(id) {
      this.loading = true
      this.error = null
      try {
        await clientService.deleteClient(id)
        this.clients = this.clients.filter(c => c.id !== id)
        if (this.currentClient?.id === id) {
          this.currentClient = null
        }
      } catch (error) {
        this.error = error.message || 'An error occurred'
        throw error
      } finally {
        this.loading = false
      }
    }
  }
})
