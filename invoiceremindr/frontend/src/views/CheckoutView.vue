<template>
  <AppLayout>
    <div class="max-w-3xl mx-auto space-y-8">
      <!-- Header -->
      <div class="animate-fade-in">
        <div class="flex items-center mb-4">
          <router-link
            to="/subscription"
            class="mr-4 p-2 rounded-lg text-neutral-400 hover:text-neutral-600 dark:hover:text-neutral-300 hover:bg-neutral-100 dark:hover:bg-dark-700 transition-all"
          >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
          </router-link>
          <div>
            <h1 class="text-3xl font-bold text-neutral-900 dark:text-neutral-50 mb-2">Complete Your Subscription</h1>
            <p class="text-neutral-600 dark:text-neutral-400">Enter your payment information to subscribe</p>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading && !selectedPlan" class="py-12">
        <Spinner size="lg" centered label="Loading plan details..." />
      </div>

      <!-- Plan Summary Card -->
      <Card
        v-if="selectedPlan"
        title="Plan Summary"
        padding="normal"
        shadow="soft-lg"
        class="animate-fade-in-up"
      >
        <div class="flex items-center justify-between">
          <div>
            <h2 class="text-xl font-bold text-neutral-900 dark:text-neutral-50 mb-2">{{ selectedPlan.name }}</h2>
            <div class="flex items-baseline">
              <p class="text-3xl font-bold text-neutral-900 dark:text-neutral-50">
                {{ formatPrice(selectedPlan.amount, selectedPlan.currency) }}
              </p>
              <span class="ml-2 text-base font-normal text-neutral-600 dark:text-neutral-400">
                / {{ selectedPlan.interval === 'monthly' ? 'month' : 'year' }}
              </span>
            </div>
          </div>
          <div class="p-4 bg-primary-100 dark:bg-primary-900/30 rounded-lg">
            <svg class="w-8 h-8 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
            </svg>
          </div>
        </div>
        <div v-if="selectedPlan.features && selectedPlan.features.length > 0" class="mt-6 pt-6 border-t border-neutral-200 dark:border-dark-700">
          <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400 mb-3">Features included:</p>
          <ul class="space-y-2">
            <li
              v-for="(feature, index) in selectedPlan.features"
              :key="index"
              class="flex items-start text-sm text-neutral-700 dark:text-neutral-300"
            >
              <svg class="w-5 h-5 text-success-500 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
              {{ feature }}
            </li>
          </ul>
        </div>
      </Card>

      <!-- Error State -->
      <Card
        v-if="error"
        padding="normal"
        class="border-danger-200 dark:border-danger-800 bg-danger-50 dark:bg-danger-900/20 animate-fade-in"
      >
        <div class="flex items-start">
          <div class="flex-shrink-0">
            <svg class="h-6 w-6 text-danger-600 dark:text-danger-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <div class="ml-3 flex-1">
            <h3 class="text-sm font-semibold text-danger-800 dark:text-danger-300">Error</h3>
            <p class="mt-1 text-sm text-danger-700 dark:text-danger-400">{{ error }}</p>
          </div>
        </div>
      </Card>

      <!-- Checkout Form -->
      <Card
        v-if="selectedPlan"
        title="Payment Information"
        padding="normal"
        shadow="soft-lg"
        class="animate-fade-in-up"
        style="animation-delay: 0.1s"
      >
        <CheckoutForm
          :submit-text="isAmountZero(selectedPlan.amount) ? 'Start Free Plan' : 'Subscribe Now'"
          @success="handlePaymentMethodCreated"
          @cancel="handleCancel"
          @error="handleError"
        />
      </Card>
    </div>
  </AppLayout>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import AppLayout from '../components/AppLayout.vue'
import Card from '../components/ui/Card.vue'
import Spinner from '../components/ui/Spinner.vue'
import subscriptionService from '../services/subscriptionService'
import CheckoutForm from '../components/CheckoutForm.vue'

const router = useRouter()
const route = useRoute()

const selectedPlan = ref(null)
const loading = ref(false)
const error = ref(null)

// Helper to normalize amount (handles both string and number)
const normalizeAmount = (amount) => {
  if (amount === null || amount === undefined) return 0
  return typeof amount === 'string' ? parseFloat(amount) || 0 : amount
}

// Helper to check if amount is zero (handles both string and number)
const isAmountZero = (amount) => {
  const numAmount = normalizeAmount(amount)
  return numAmount === 0 || !numAmount
}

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
  // Convert amount to number if it's a string
  const numAmount = typeof amount === 'string' ? parseFloat(amount) : amount
  
  if (!numAmount || numAmount === 0) return 'Free'
  const symbol = currency === 'USD' ? '$' : currency === 'EUR' ? '€' : `${currency} `
  return `${symbol}${numAmount.toFixed(2)}`
}
</script>


