import { defineStore } from 'pinia'
import { clientService } from '@/services/clientService'

export const useClientStore = defineStore('clients', {
  state: () => ({
    clients: [],
    currentClient: null,
    pagination: null,
    isLoading: false,
  }),

  actions: {
    async fetchClients(params = {}) {
      this.isLoading = true
      try {
        const response = await clientService.getClients(params)
        this.clients = response.data
        this.pagination = {
          current_page: response.current_page,
          last_page: response.last_page,
          per_page: response.per_page,
          total: response.total,
        }
        return response
      } catch (error) {
        throw error
      } finally {
        this.isLoading = false
      }
    },

    async fetchClient(id) {
      this.isLoading = true
      try {
        const client = await clientService.getClient(id)
        this.currentClient = client
        return client
      } catch (error) {
        throw error
      } finally {
        this.isLoading = false
      }
    },

    async createClient(clientData) {
      this.isLoading = true
      try {
        const client = await clientService.createClient(clientData)
        this.clients.unshift(client)
        return client
      } catch (error) {
        throw error
      } finally {
        this.isLoading = false
      }
    },

    async updateClient(id, clientData) {
      this.isLoading = true
      try {
        const client = await clientService.updateClient(id, clientData)
        const index = this.clients.findIndex(c => c.id === id)
        if (index !== -1) {
          this.clients[index] = client
        }
        if (this.currentClient?.id === id) {
          this.currentClient = client
        }
        return client
      } catch (error) {
        throw error
      } finally {
        this.isLoading = false
      }
    },

    async deleteClient(id) {
      this.isLoading = true
      try {
        await clientService.deleteClient(id)
        this.clients = this.clients.filter(c => c.id !== id)
        if (this.currentClient?.id === id) {
          this.currentClient = null
        }
      } catch (error) {
        throw error
      } finally {
        this.isLoading = false
      }
    }
  }
})
