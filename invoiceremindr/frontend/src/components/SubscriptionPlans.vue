<template>
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <div
      v-for="plan in plans"
      :key="plan.id"
      class="bg-white rounded-lg border-2 transition-all duration-200"
      :class="[
        isCurrentPlan(plan.id) ? 'border-primary-500 shadow-lg' : 'border-slate-200 hover:border-slate-300',
        isAmountZero(plan.amount) ? 'opacity-90' : ''
      ]"
    >
      <div class="p-6">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-xl font-semibold text-slate-900">{{ plan.name }}</h3>
          <span
            v-if="isCurrentPlan(plan.id)"
            class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-primary-100 text-primary-700"
          >
            Current
          </span>
        </div>

        <div class="mb-4">
          <div class="text-3xl font-bold text-slate-900">
            {{ formatPrice(plan.amount, plan.currency) }}
          </div>
          <div class="text-sm text-slate-600 mt-1">
            {{ plan.interval === 'monthly' ? 'per month' : 'per year' }}
          </div>
        </div>

        <ul class="space-y-2 mb-6">
          <li
            v-for="(feature, index) in plan.features"
            :key="index"
            class="flex items-start text-sm text-slate-600"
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

        <button
          v-if="!isCurrentPlan(plan.id)"
          @click="$emit('select-plan', plan)"
          :disabled="isAmountZero(plan.amount) && currentSubscription"
          class="w-full px-4 py-2 rounded-lg font-medium transition-colors"
          :class="
            isAmountZero(plan.amount) && currentSubscription
              ? 'bg-slate-100 text-slate-400 cursor-not-allowed'
              : 'bg-primary-600 text-white hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500'
          "
        >
          {{ isAmountZero(plan.amount) ? 'Free Plan' : 'Select Plan' }}
        </button>
        <div
          v-else
          class="w-full px-4 py-2 text-center text-sm text-slate-600 bg-slate-50 rounded-lg"
        >
          Your Current Plan
        </div>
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

const isCurrentPlan = (planId) => {
  return props.currentSubscription?.plan_id === planId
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

const formatPrice = (amount, currency) => {
  const numAmount = normalizeAmount(amount)
  
  if (isAmountZero(amount)) return 'Free'
  const symbol = currency === 'USD' ? '$' : currency === 'EUR' ? '€' : `${currency} `
  return `${symbol}${numAmount.toFixed(2)}`
}
</script>


