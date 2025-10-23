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
    if (filters.model_type) {
      query += `&model_type=${filters.model_type}`
    }
    if (filters.date_from) {
      query += `&date_from=${filters.date_from}`
    }
    if (filters.date_to) {
      query += `&date_to=${filters.date_to}`
    }
    
    return api.get(query)
  },

  getAuditLog(id) {
    return api.get(`/audit-logs/${id}`)
  }
}

export default auditLogService
