import api from '../services/api'

/**
 * Factory function to create CRUD services with minimal boilerplate
 *
 * Automatically generates standard methods:
 * - fetchAll(page = 1, filters = {}) - GET with pagination and filters
 * - getOne(id) - GET single record
 * - create(data) - POST new record
 * - update(id, data) - PUT record
 * - delete(id) - DELETE record
 *
 * @param {string} basePath - API endpoint path (e.g., '/invoices', '/clients')
 * @param {Object} customMethods - Custom methods to add or override defaults
 * @returns {Object} Service object with CRUD methods
 *
 * @example
 * // Basic usage
 * export default createCrudService('/invoices')
 *
 * @example
 * // With custom methods
 * export default createCrudService('/invoices', {
 *   markPaid: (id) => api.patch(`/invoices/${id}/mark-paid`),
 *   sendReminder: (id, options = {}) => api.post(`/invoices/${id}/send-reminder`, options),
 * })
 */
export function createCrudService(basePath, customMethods = {}) {
  if (!basePath || typeof basePath !== 'string') {
    throw new Error('basePath must be a non-empty string')
  }

  // Ensure basePath starts with /
  const normalizedPath = basePath.startsWith('/') ? basePath : `/${basePath}`

  // Standard CRUD methods
  const defaultMethods = {
    /**
     * Fetch paginated list with optional filters
     * @param {number} page - Page number (default: 1)
     * @param {Object} filters - Query filters to include in request
     * @returns {Promise} API response with paginated data
     */
    async fetchAll(page = 1, filters = {}) {
      const params = new URLSearchParams()
      params.append('page', page)

      // Add filters to query string, skipping empty/null values
      Object.entries(filters).forEach(([key, value]) => {
        if (value !== undefined && value !== null && value !== '') {
          params.append(key, value)
        }
      })

      const queryString = params.toString()
      const url = queryString ? `${normalizedPath}?${queryString}` : normalizedPath
      return api.get(url)
    },

    /**
     * Fetch single record by ID
     * @param {number|string} id - Resource ID
     * @returns {Promise} API response with single record
     */
    async getOne(id) {
      if (!id) {
        throw new Error('ID is required')
      }
      return api.get(`${normalizedPath}/${id}`)
    },

    /**
     * Create new record
     * @param {Object} data - Record data
     * @returns {Promise} API response with created record
     */
    async create(data) {
      if (!data || typeof data !== 'object') {
        throw new Error('Data object is required')
      }
      return api.post(normalizedPath, data)
    },

    /**
     * Update existing record
     * @param {number|string} id - Resource ID
     * @param {Object} data - Updated record data
     * @returns {Promise} API response with updated record
     */
    async update(id, data) {
      if (!id) {
        throw new Error('ID is required')
      }
      if (!data || typeof data !== 'object') {
        throw new Error('Data object is required')
      }
      return api.put(`${normalizedPath}/${id}`, data)
    },

    /**
     * Delete record
     * @param {number|string} id - Resource ID
     * @returns {Promise} API response
     */
    async delete(id) {
      if (!id) {
        throw new Error('ID is required')
      }
      return api.delete(`${normalizedPath}/${id}`)
    },
  }

  // Merge default methods with custom methods (custom methods take precedence)
  return {
    ...defaultMethods,
    ...customMethods,
  }
}

export default createCrudService
