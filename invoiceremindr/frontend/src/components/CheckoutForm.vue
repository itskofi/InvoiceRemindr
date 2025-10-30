<template>
  <div class="bg-white rounded-lg border border-slate-200 p-6">
    <h3 class="text-lg font-semibold text-slate-900 mb-4">Payment Information</h3>

    <form @submit.prevent="handleSubmit">
      <div id="card-element" class="mb-4"></div>
      <div id="card-errors" class="text-danger-600 text-sm mb-4" role="alert"></div>

      <div v-if="loading" class="text-center py-4">
        <div class="inline-block animate-spin rounded-full h-6 w-6 border-b-2 border-primary-600"></div>
        <p class="mt-2 text-sm text-slate-600">Processing...</p>
      </div>

      <div v-if="error" class="mb-4 p-3 bg-danger-50 border border-danger-200 rounded-lg">
        <p class="text-sm text-danger-700">{{ error }}</p>
      </div>

      <div class="flex gap-3">
        <button
          type="submit"
          :disabled="loading || !cardElement"
          class="flex-1 px-4 py-2 bg-primary-600 text-white rounded-lg font-medium hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
        >
          {{ submitText }}
        </button>
        <button
          type="button"
          @click="$emit('cancel')"
          :disabled="loading"
          class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg font-medium hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500 disabled:opacity-50 transition-colors"
        >
          Cancel
        </button>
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
      error.value = 'Stripe is not configured. Please contact support.'
      return
    }

    stripe.value = stripeInstance
    elements.value = stripe.value.elements()

    const card = elements.value.create('card', {
      style: {
        base: {
          fontSize: '16px',
          color: '#424770',
          '::placeholder': {
            color: '#aab7c4',
          },
        },
        invalid: {
          color: '#fa755a',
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
    error.value = 'Failed to initialize payment form: ' + err.message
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


