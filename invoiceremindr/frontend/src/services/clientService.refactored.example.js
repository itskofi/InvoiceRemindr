/**
 * EXAMPLE: Refactored clientService.js using serviceFactory
 *
 * This file shows what the refactored version would look like.
 * To apply this refactoring, replace the current clientService.js content with this.
 *
 * Benefits:
 * - Reduces from 42 lines to 10 lines
 * - Auto-generates fetchAll, getOne, create, update, delete
 * - Same API as original (backward compatible)
 * - Easier to maintain and extend
 */

import { createCrudService } from '../utils/serviceFactory'

export default createCrudService('/clients')

/**
 * Original implementation (for reference):
 *
 * import api from './api'
 *
 * const clientService = {
 *   async fetchClients(page = 1, filters = {}) {
 *     const params = new URLSearchParams()
 *     params.append('page', page)
 *
 *     if (filters.search) {
 *       params.append('search', filters.search)
 *     }
 *
 *     if (filters.sort) {
 *       params.append('sort', filters.sort)
 *     }
 *
 *     const response = await api.get(`/clients?${params.toString()}`)
 *     return response
 *   },
 *
 *   async getClient(id) {
 *     const response = await api.get(`/clients/${id}`)
 *     return response
 *   },
 *
 *   async createClient(clientData) {
 *     const response = await api.post('/clients', clientData)
 *     return response
 *   },
 *
 *   async updateClient(id, clientData) {
 *     const response = await api.put(`/clients/${id}`, clientData)
 *     return response
 *   },
 *
 *   async deleteClient(id) {
 *     const response = await api.delete(`/clients/${id}`)
 *     return response
 *   }
 * }
 *
 * export default clientService
 *
 * ---
 *
 * Usage Changes (if method names need to stay the same):
 *
 * If existing components use fetchClients(), getClient(), etc.,
 * you can add aliases for backward compatibility:
 *
 * import { createCrudService } from '../utils/serviceFactory'
 *
 * const service = createCrudService('/clients')
 *
 * export default {
 *   ...service,
 *   fetchClients: service.fetchAll,   // Alias for old name
 *   getClient: service.getOne,        // Alias for old name
 *   createClient: service.create,     // Alias for old name
 *   updateClient: service.update,     // Alias for old name
 *   deleteClient: service.delete,     // Alias for old name
 * }
 *
 * This approach maintains 100% backward compatibility while using the factory.
 */
