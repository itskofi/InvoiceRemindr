<template>
  <div class="min-h-screen bg-slate-50 py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900">Complete Your Subscription</h1>
        <p class="mt-2 text-slate-600">Enter your payment information to subscribe</p>
      </div>

      <div v-if="selectedPlan" class="mb-6 bg-white rounded-lg border border-slate-200 p-6">
        <h2 class="text-xl font-semibold text-slate-900 mb-2">{{ selectedPlan.name }}</h2>
        <p class="text-2xl font-bold text-slate-900">
          {{ formatPrice(selectedPlan.amount, selectedPlan.currency) }}
          <span class="text-base font-normal text-slate-600">
            / {{ selectedPlan.interval === 'monthly' ? 'month' : 'year' }}
          </span>
        </p>
      </div>

      <CheckoutForm
        :submit-text="selectedPlan?.amount === 0 ? 'Start Free Plan' : 'Subscribe Now'"
        @success="handlePaymentMethodCreated"
        @cancel="handleCancel"
        @error="handleError"
      />

      <div v-if="error" class="mt-6 p-4 bg-danger-50 border border-danger-200 rounded-lg">
        <p class="text-sm text-danger-700">{{ error }}</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import subscriptionService from '../services/subscriptionService'
import CheckoutForm from '../components/CheckoutForm.vue'

const router = useRouter()
const route = useRoute()

const selectedPlan = ref(null)
const loading = ref(false)
const error = ref(null)

onMounted(async () => {
  const planId = route.query.planId
  if (!planId) {
    router.push({ name: 'subscription' })
    return
  }

  try {
    const plans = await subscriptionService.getPlans()
    const plan = (plans.data || plans).find((p) => p.id === parseInt(planId))
    if (!plan) {
      error.value = 'Plan not found'
      return
    }
    selectedPlan.value = plan
  } catch (err) {
    error.value = 'Failed to load plan details'
    console.error(err)
  }
})

const handlePaymentMethodCreated = async (paymentMethodId) => {
  if (!selectedPlan.value) {
    error.value = 'Plan not selected'
    return
  }

  loading.value = true
  error.value = null

  try {
    const result = await subscriptionService.createSubscription(
      selectedPlan.value.id,
      paymentMethodId
    )

    if (result.requires_action && result.client_secret) {
      // Handle 3D Secure authentication if needed
      const stripe = await (await import('../services/stripeService')).getStripe()
      if (stripe) {
        const { error: confirmError } = await stripe.confirmCardPayment(result.client_secret)
        if (confirmError) {
          error.value = confirmError.message
          loading.value = false
          return
        }
      }
    }

    // Redirect to subscription page on success
    router.push({
      name: 'subscription',
      query: { success: 'true' },
    })
  } catch (err) {
    error.value = err.response?.data?.message || err.message || 'Failed to create subscription'
    console.error('Subscription creation error:', err)
    loading.value = false
  }
}

const handleCancel = () => {
  router.push({ name: 'subscription' })
}

const handleError = (err) => {
  error.value = err.message || 'An error occurred'
}

const formatPrice = (amount, currency) => {
  if (amount === 0) return 'Free'
  const symbol = currency === 'USD' ? '$' : currency === 'EUR' ? '€' : `${currency} `
  return `${symbol}${amount.toFixed(2)}`
}
</script>


