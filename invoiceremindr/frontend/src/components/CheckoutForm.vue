<template>
  <div>
    <form @submit.prevent="handleSubmit">
      <div v-if="error && !cardElement" class="mb-6 p-4 bg-warning-50 dark:bg-warning-900/20 border border-warning-200 dark:border-warning-800 rounded-lg">
        <div class="flex items-start">
          <div class="flex-shrink-0">
            <svg class="h-5 w-5 text-warning-600 dark:text-warning-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
            </svg>
          </div>
          <div class="ml-3 flex-1">
            <h3 class="text-sm font-medium text-warning-800 dark:text-warning-300">Payment Configuration Required</h3>
            <p class="mt-1 text-sm text-warning-700 dark:text-warning-400">{{ error }}</p>
            <p class="mt-2 text-xs text-warning-600 dark:text-warning-500">
              This feature requires Stripe to be configured. Please contact your administrator or check your environment configuration.
            </p>
          </div>
        </div>
      </div>

      <div v-else>
        <div id="card-element" class="mb-4 p-3 border border-neutral-200 dark:border-dark-700 rounded-lg bg-white dark:bg-dark-800"></div>
        <div id="card-errors" class="text-danger-600 dark:text-danger-400 text-sm mb-4 min-h-[20px]" role="alert"></div>

        <div v-if="loading" class="text-center py-4">
          <div class="inline-block animate-spin rounded-full h-6 w-6 border-b-2 border-primary-600"></div>
          <p class="mt-2 text-sm text-neutral-600 dark:text-neutral-400">Processing...</p>
        </div>

        <div v-if="error && cardElement" class="mb-4 p-3 bg-danger-50 dark:bg-danger-900/20 border border-danger-200 dark:border-danger-800 rounded-lg">
          <p class="text-sm text-danger-700 dark:text-danger-400">{{ error }}</p>
        </div>

        <div class="flex gap-3">
          <button
            type="submit"
            :disabled="loading || !cardElement"
            class="flex-1 px-4 py-2 bg-primary-600 text-white rounded-lg font-medium hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors dark:bg-primary-500 dark:hover:bg-primary-600"
          >
            {{ submitText }}
          </button>
          <button
            type="button"
            @click="$emit('cancel')"
            :disabled="loading"
            class="px-4 py-2 bg-neutral-100 dark:bg-dark-700 text-neutral-700 dark:text-neutral-300 rounded-lg font-medium hover:bg-neutral-200 dark:hover:bg-dark-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 disabled:opacity-50 transition-colors"
          >
            Cancel
          </button>
        </div>
      </div>
    </form>
  </div>
</template>

<script setup>
import { onMounted, onUnmounted, ref, watch } from 'vue'
import { getStripe, createPaymentMethod } from '../services/stripeService'

const props = defineProps({
  clientSecret: {
    type: String,
    default: null,
  },
  submitText: {
    type: String,
    default: 'Subscribe',
  },
})

const emit = defineEmits(['success', 'cancel', 'error'])

const stripe = ref(null)
const cardElement = ref(null)
const elements = ref(null)
const loading = ref(false)
const error = ref(null)

onMounted(async () => {
  try {
    const stripeInstance = await getStripe()
    if (!stripeInstance) {
      const stripePublishableKey = import.meta.env.VITE_STRIPE_PUBLISHABLE_KEY
      if (!stripePublishableKey) {
        error.value = 'Payment processing is not configured. Please configure Stripe keys in your environment settings.'
        emit('error', new Error('Stripe publishable key not found'))
      } else {
        error.value = 'Failed to initialize payment form. Please try refreshing the page or contact support if the problem persists.'
        emit('error', new Error('Stripe initialization failed'))
      }
      return
    }

    stripe.value = stripeInstance
    elements.value = stripe.value.elements()

    // Check if dark mode is active
    const isDarkMode = document.documentElement.classList.contains('dark')
    
    const card = elements.value.create('card', {
      style: {
        base: {
          fontSize: '16px',
          color: isDarkMode ? '#f3f4f6' : '#424770',
          fontFamily: 'system-ui, -apple-system, sans-serif',
          '::placeholder': {
            color: isDarkMode ? '#9ca3af' : '#aab7c4',
          },
        },
        invalid: {
          color: '#ef4444',
          iconColor: '#ef4444',
        },
      },
    })

    card.mount('#card-element')
    cardElement.value = card

    card.on('change', (event) => {
      const displayError = document.getElementById('card-errors')
      if (event.error) {
        displayError.textContent = event.error.message
      } else {
        displayError.textContent = ''
      }
    })
  } catch (err) {
    error.value = 'Failed to initialize payment form: ' + (err.message || 'Unknown error')
    emit('error', err)
  }
})

onUnmounted(() => {
  if (cardElement.value) {
    cardElement.value.unmount()
  }
})

const handleSubmit = async () => {
  if (!stripe.value || !cardElement.value) {
    error.value = 'Payment form is not ready'
    return
  }

  loading.value = true
  error.value = null

  try {
    const { paymentMethod, error: pmError } = await stripe.value.createPaymentMethod({
      type: 'card',
      card: cardElement.value,
    })

    if (pmError) {
      error.value = pmError.message
      emit('error', pmError)
      loading.value = false
      return
    }

    emit('success', paymentMethod.id)
  } catch (err) {
    error.value = err.message || 'An error occurred while processing payment'
    emit('error', err)
  } finally {
    loading.value = false
  }
}
</script>


