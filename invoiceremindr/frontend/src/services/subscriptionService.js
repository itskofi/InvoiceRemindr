import api from './api'

export const subscriptionService = {
  /**
   * Get all available plans
   */
  async getPlans() {
    const response = await api.get('/subscriptions/plans')
    return response.data.data || response.data
  },

  /**
   * Get current user's subscription
   */
  async getCurrentSubscription() {
    const response = await api.get('/subscriptions/current')
    return response.data
  },

  /**
   * Create a new subscription
   */
  async createSubscription(planId, paymentMethodId) {
    const response = await api.post('/subscriptions/create', {
      plan_id: planId,
      payment_method_id: paymentMethodId,
    })
    return response.data
  },

  /**
   * Update subscription plan
   */
  async updateSubscription(planId) {
    const response = await api.post('/subscriptions/update', {
      plan_id: planId,
    })
    return response.data
  },

  /**
   * Cancel subscription
   */
  async cancelSubscription(immediately = false) {
    const response = await api.post('/subscriptions/cancel', {
      immediately,
    })
    return response.data
  },

  /**
   * Resume cancelled subscription
   */
  async resumeSubscription() {
    const response = await api.post('/subscriptions/resume')
    return response.data
  },
}

export default subscriptionService


