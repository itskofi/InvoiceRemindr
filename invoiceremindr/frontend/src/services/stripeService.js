import { loadStripe } from '@stripe/stripe-js'

const stripePublishableKey = import.meta.env.VITE_STRIPE_PUBLISHABLE_KEY || ''

let stripePromise = null

/**
 * Initialize Stripe instance
 */
export const getStripe = () => {
  if (!stripePromise && stripePublishableKey) {
    stripePromise = loadStripe(stripePublishableKey)
  }
  return stripePromise
}

/**
 * Create payment method from card element
 */
export const createPaymentMethod = async (stripe, cardElement, customerId = null) => {
  if (!stripe || !cardElement) {
    throw new Error('Stripe or card element not initialized')
  }

  const { error, paymentMethod } = await stripe.createPaymentMethod({
    type: 'card',
    card: cardElement,
    billing_details: customerId ? undefined : {
      // Optional: add billing details if needed
    },
  })

  if (error) {
    throw new Error(error.message)
  }

  return paymentMethod
}

/**
 * Confirm payment intent with payment method
 */
export const confirmPayment = async (stripe, clientSecret, paymentMethodId = null) => {
  if (!stripe || !clientSecret) {
    throw new Error('Stripe or client secret not provided')
  }

  const options = paymentMethodId
    ? { payment_method: paymentMethodId }
    : {}

  const { error, paymentIntent } = await stripe.confirmCardPayment(clientSecret, options)

  if (error) {
    throw new Error(error.message)
  }

  return paymentIntent
}

export default {
  getStripe,
  createPaymentMethod,
  confirmPayment,
}


