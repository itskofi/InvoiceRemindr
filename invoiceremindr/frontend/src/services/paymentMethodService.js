import api from './api'

export const paymentMethodService = {
  /**
   * Get user's payment methods
   */
  async getPaymentMethods() {
    const response = await api.get('/payment-methods')
    return response.data.data || response.data
  },

  /**
   * Set default payment method
   */
  async setDefault(paymentMethodId) {
    const response = await api.post(`/payment-methods/${paymentMethodId}/default`)
    return response.data
  },

  /**
   * Remove payment method
   */
  async remove(paymentMethodId) {
    const response = await api.delete(`/payment-methods/${paymentMethodId}`)
    return response.data
  },
}

export default paymentMethodService


