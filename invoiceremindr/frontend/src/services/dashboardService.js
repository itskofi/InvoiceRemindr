import api from './api'

const dashboardService = {
  async fetchDashboardSummary() {
    const response = await api.get('/dashboard-summary')
    return response
  }
}

export default dashboardService
