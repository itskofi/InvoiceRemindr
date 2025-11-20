<template>
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div
      v-for="plan in filteredPlans"
      :key="plan.id"
      class="bg-white dark:bg-dark-800 rounded-lg border-2 transition-all duration-200 relative"
      :class="[
        isCurrentPlan(plan.id, plan.amount) 
          ? 'border-primary-500 dark:border-primary-400 shadow-lg ring-2 ring-primary-200 dark:ring-primary-800 bg-gradient-to-br from-primary-50/50 to-white dark:from-primary-900/20 dark:to-dark-800' 
          : 'border-slate-200 dark:border-dark-700 hover:border-slate-300 dark:hover:border-dark-600',
        isAmountZero(plan.amount) ? 'opacity-90' : ''
      ]"
    >
      <div class="p-6">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-xl font-semibold text-slate-900 dark:text-neutral-50">{{ plan.name }}</h3>
          <span
            v-if="isCurrentPlan(plan.id, plan.amount)"
            class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-primary-100 dark:bg-primary-900/50 text-primary-700 dark:text-primary-300 border border-primary-200 dark:border-primary-700"
          >
            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
            Current Plan
          </span>
        </div>

        <div class="mb-4">
          <template v-if="!isComingSoon(plan)">
            <div class="text-3xl font-bold text-slate-900 dark:text-neutral-50">
              {{ getPlanPriceLabel(plan) }}
            </div>
            <div class="text-sm text-slate-600 dark:text-neutral-400 mt-1">
              {{ getPlanIntervalLabel(plan) }}
            </div>
          </template>
          <template v-else>
            <div class="text-2xl font-bold text-slate-900 dark:text-neutral-50">{{ getPlanPriceLabel(plan) }}</div>
            <div class="text-sm text-slate-600 dark:text-neutral-400 mt-1">{{ getPlanIntervalLabel(plan) }}</div>
          </template>
        </div>

        <ul class="space-y-2 mb-6">
          <li
            v-for="(feature, index) in getPlanFeatures(plan)"
            :key="index"
            class="flex items-start text-sm text-slate-600 dark:text-neutral-400"
          >
            <svg
              class="w-5 h-5 text-success-500 mr-2 flex-shrink-0 mt-0.5"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M5 13l4 4L19 7"
              />
            </svg>
            {{ feature }}
          </li>
        </ul>

        <!-- If this plan is Coming Soon, show disabled CTA -->
        <template v-if="isComingSoon(plan)">
          <button disabled aria-disabled="true" class="w-full px-4 py-2 rounded-lg font-medium bg-neutral-200 dark:bg-dark-700 text-neutral-500 dark:text-neutral-400 cursor-not-allowed">
            Coming Soon
          </button>
        </template>
        <!-- Otherwise, show select/downgrade or current-plan button as before -->
        <template v-else>
          <button
            v-if="!isCurrentPlan(plan.id, plan.amount)"
            @click="$emit('select-plan', plan)"
            :disabled="false"
            class="w-full px-4 py-2 rounded-lg font-medium transition-colors"
            :class="
              isAmountZero(plan.amount) && currentSubscription
                ? 'bg-warning-600 text-white hover:bg-warning-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-warning-500'
                : 'bg-primary-600 text-white hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500'
            "
          >
            {{ isAmountZero(plan.amount) && currentSubscription ? 'Downgrade to Free' : (isAmountZero(plan.amount) ? 'Free Plan' : 'Select Plan') }}
          </button>
          <button
            v-else
            disabled
            class="w-full px-4 py-2 text-center text-sm font-medium text-primary-700 dark:text-primary-300 bg-primary-100 dark:bg-primary-900/50 rounded-lg border border-primary-200 dark:border-primary-700 cursor-not-allowed"
          >
            <svg class="w-4 h-4 inline-block mr-1 -mt-0.5" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
            Your Current Plan
          </button>
        </template>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  plans: {
    type: Array,
    required: true,
    default: () => [],
  },
  currentSubscription: {
    type: Object,
    default: null,
  },
})

const emit = defineEmits(['select-plan'])

// Only show the plans that are displayed on the landing page.
// Use substring matching to be resilient to slight name differences from the API.
const allowedPlanNames = ['free', 'starter', 'pro']

// Canonical plan details copied from the landing page so the modal matches exactly.
const canonicalPlanDetails = {
  free: {
    priceLabel: 'Free',
    intervalLabel: 'forever',
    features: [
      'Up to 2 invoices per month',
      '1 reminder schedule',
      'Basic email templates',
    ],
  },
  starter: {
    priceLabel: 'Coming Soon',
    intervalLabel: "We're launching this plan shortly",
    features: [
      'Up to 5 invoices per month',
      '5 reminder schedules',
      'Custom email templates',
      'Email support',
    ],
  },
  pro: {
    priceLabel: 'Coming Soon',
    intervalLabel: "We're launching this plan shortly",
    features: [
      'Unlimited invoices',
      'Unlimited schedules',
      'Custom email templates',
      'Priority support',
      'CSV import',
      'Analytics dashboard',
    ],
  },
}

const getPlanKey = (p) => {
  const name = p?.name ? String(p.name).trim().toLowerCase() : ''
  for (const allowed of allowedPlanNames) {
    if (name.includes(allowed)) return allowed
  }
  return null
}

const filteredPlans = computed(() => {
  return (props.plans || []).filter((p) => !!getPlanKey(p))
})

const getPlanFeatures = (p) => {
  const key = getPlanKey(p)
  if (!key) return p.features || []
  return canonicalPlanDetails[key]?.features || p.features || []
}

const getPlanPriceLabel = (p) => {
  const key = getPlanKey(p)
  if (!key) return formatPrice(p.amount, p.currency)
  return canonicalPlanDetails[key]?.priceLabel || formatPrice(p.amount, p.currency)
}

const getPlanIntervalLabel = (p) => {
  const key = getPlanKey(p)
  if (!key) return p.interval === 'monthly' ? 'per month' : 'per year'
  return canonicalPlanDetails[key]?.intervalLabel || (p.interval === 'monthly' ? 'per month' : 'per year')
}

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

const isCurrentPlan = (planId, planAmount) => {
  // If user has a subscription, check if plan_id matches
  if (props.currentSubscription?.plan_id) {
    return props.currentSubscription.plan_id === planId
  }
  // If user has no subscription, they're on the free plan (amount = 0)
  return !props.currentSubscription && isAmountZero(planAmount)
}

const formatPrice = (amount, currency) => {
  const numAmount = normalizeAmount(amount)
  
  if (isAmountZero(amount)) return 'Free'
  const symbol = currency === 'USD' ? '$' : currency === 'EUR' ? '€' : `${currency} `
  return `${symbol}${numAmount.toFixed(2)}`
}

const isComingSoon = (plan) => {
  const key = getPlanKey(plan)
  // Treat everything except the canonical 'free' plan as Coming Soon
  return key && key !== 'free'
}
</script>


