import api from './api'

const clientService = {
  async fetchClients(page = 1, filters = {}) {
    const params = new URLSearchParams()
    params.append('page', page)
    
    if (filters.search) {
      params.append('search', filters.search)
    }
    
    if (filters.sort) {
      params.append('sort', filters.sort)
    }
    
    const response = await api.get(`/clients?${params.toString()}`)
    return response
  },

  async getClient(id) {
    const response = await api.get(`/clients/${id}`)
    return response
  },

  async createClient(clientData) {
    const response = await api.post('/clients', clientData)
    return response
  },

  async updateClient(id, clientData) {
    const response = await api.put(`/clients/${id}`, clientData)
    return response
  },

  async deleteClient(id) {
    const response = await api.delete(`/clients/${id}`)
    return response
  }
}

export default clientService
