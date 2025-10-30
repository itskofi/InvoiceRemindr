<template>
  <div class="bg-white rounded-lg border border-slate-200 p-6">
    <h3 class="text-lg font-semibold text-slate-900 mb-4">Subscription Details</h3>

    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-primary-600"></div>
      <p class="mt-2 text-sm text-slate-600">Loading subscription...</p>
    </div>

    <div v-else-if="!subscription" class="text-center py-8">
      <p class="text-slate-600 mb-4">You don't have an active subscription.</p>
      <p class="text-sm text-slate-500 mb-6">
        Invoice Limit: {{ invoiceLimit }} (Free tier)
      </p>
      <p class="text-sm text-slate-500">
        Remaining Slots: {{ remainingSlots }}
      </p>
      <button
        @click="$emit('upgrade')"
        class="mt-4 px-4 py-2 bg-primary-600 text-white rounded-lg font-medium hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-colors"
      >
        Upgrade Plan
      </button>
    </div>

    <div v-else class="space-y-4">
      <div>
        <p class="text-sm text-slate-600">Current Plan</p>
        <p class="text-xl font-semibold text-slate-900">{{ plan?.name || 'N/A' }}</p>
      </div>

      <div>
        <p class="text-sm text-slate-600">Status</p>
        <span
          class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium mt-1"
          :class="statusBadgeClass"
        >
          {{ statusText }}
        </span>
      </div>

      <div>
        <p class="text-sm text-slate-600">Invoice Limit</p>
        <p class="text-lg font-semibold text-slate-900">
          {{ invoiceLimit === Infinity ? 'Unlimited' : invoiceLimit }}
        </p>
        <p class="text-xs text-slate-500 mt-1">
          Remaining: {{ remainingSlots === Infinity ? 'Unlimited' : remainingSlots }}
        </p>
      </div>

      <div v-if="subscription.ends_at">
        <p class="text-sm text-slate-600">Ends At</p>
        <p class="text-slate-900">{{ formatDate(subscription.ends_at) }}</p>
      </div>

      <div v-if="subscription.trial_ends_at">
        <p class="text-sm text-slate-600">Trial Ends</p>
        <p class="text-slate-900">{{ formatDate(subscription.trial_ends_at) }}</p>
      </div>

      <div class="pt-4 border-t border-slate-200 flex gap-3">
        <button
          v-if="subscription.status === 'canceled' || subscription.ends_at"
          @click="$emit('resume')"
          class="px-4 py-2 bg-success-600 text-white rounded-lg font-medium hover:bg-success-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-success-500 transition-colors"
        >
          Resume Subscription
        </button>
        <button
          v-if="subscription.status === 'active' && !subscription.ends_at"
          @click="$emit('cancel')"
          class="px-4 py-2 bg-danger-600 text-white rounded-lg font-medium hover:bg-danger-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-danger-500 transition-colors"
        >
          Cancel Subscription
        </button>
        <button
          @click="$emit('change-plan')"
          class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg font-medium hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500 transition-colors"
        >
          Change Plan
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  subscription: {
    type: Object,
    default: null,
  },
  plan: {
    type: Object,
    default: null,
  },
  invoiceLimit: {
    type: Number,
    default: 5,
  },
  remainingSlots: {
    type: Number,
    default: 0,
  },
  loading: {
    type: Boolean,
    default: false,
  },
})

const emit = defineEmits(['upgrade', 'cancel', 'resume', 'change-plan'])

const statusText = computed(() => {
  if (!props.subscription) return 'None'
  const status = props.subscription.status
  const statusMap = {
    active: 'Active',
    canceled: 'Canceled',
    past_due: 'Past Due',
    trialing: 'Trial',
    incomplete: 'Incomplete',
  }
  return statusMap[status] || status
})

const statusBadgeClass = computed(() => {
  if (!props.subscription) return ''
  const status = props.subscription.status
  if (status === 'active' || status === 'trialing') {
    return 'bg-success-100 text-success-700'
  }
  if (status === 'canceled') {
    return 'bg-slate-100 text-slate-700'
  }
  if (status === 'past_due') {
    return 'bg-danger-100 text-danger-700'
  }
  return 'bg-warning-100 text-warning-700'
})

const formatDate = (dateString) => {
  if (!dateString) return 'N/A'
  return new Date(dateString).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  })
}
</script>


