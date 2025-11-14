import { defineStore } from 'pinia'
import subscriptionService from '@/services/subscriptionService'

export const useSubscriptionStore = defineStore('subscription', {
  state: () => ({
    subscription: null,
    plan: null,
    invoiceLimit: 0,
    remainingSlots: 0,
    loading: false,
    error: null,
  }),

  getters: {
    hasActiveSubscription: (state) => !!state.subscription,
    canCreateInvoice: (state) => state.remainingSlots > 0,
    isAtLimit: (state) => state.remainingSlots <= 0,
  },

  actions: {
    async fetchSubscriptionData() {
      this.loading = true
      this.error = null
      try {
        const response = await subscriptionService.getCurrentSubscription()
        this.subscription = response.subscription
        this.plan = response.plan
        this.invoiceLimit = response.invoice_limit ?? 0
        this.remainingSlots = response.remaining_slots ?? 0
        return response
      } catch (error) {
        this.error = error.message || 'Failed to fetch subscription data'
        throw error
      } finally {
        this.loading = false
      }
    },

    decrementRemainingSlots() {
      if (this.remainingSlots > 0) {
        this.remainingSlots--
      }
    },

    incrementRemainingSlots() {
      this.remainingSlots++
    },
  },
})
