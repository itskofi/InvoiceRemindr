import api from './api'

const auditLogService = {
  fetchAuditLogs(page = 1, filters = {}) {
    let query = `/audit-logs?page=${page}`
    
    if (filters.user_id) {
      query += `&user_id=${filters.user_id}`
    }
    if (filters.action) {
      query += `&action=${filters.action}`
    }
    if (filters.loggable_type) {
      query += `&loggable_type=${filters.loggable_type}`
    }
    if (filters.date_from) {
      query += `&date_from=${filters.date_from}`
    }
    if (filters.date_to) {
      query += `&date_to=${filters.date_to}`
    }
    
    // Add trailing & only if no filters were added
    if (Object.keys(filters).length === 0 || !Object.values(filters).some(v => v)) {
      query += '&'
    }
    
    return api.get(query)
  },

  getAuditLog(id) {
    return api.get(`/audit-logs/${id}`)
  }
}

export default auditLogService
