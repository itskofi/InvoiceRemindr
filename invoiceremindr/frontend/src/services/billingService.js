import api from './api'

export const billingService = {
  /**
   * Get payment history
   */
  async getHistory(limit = 10) {
    const response = await api.get('/billing/history', {
      params: { limit },
    })
    return response.data.data || response.data
  },

  /**
   * Get upcoming invoice
   */
  async getUpcoming() {
    const response = await api.get('/billing/upcoming')
    return response.data.invoice
  },

  /**
   * Get customer portal URL
   */
  async getPortalUrl(returnUrl) {
    const response = await api.post('/billing/portal', {
      return_url: returnUrl,
    })
    return response.data.url
  },
}

export default billingService


