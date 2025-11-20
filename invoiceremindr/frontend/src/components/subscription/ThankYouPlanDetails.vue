<template>
  <div class="bg-white rounded-lg shadow-lg overflow-hidden">
    <div class="bg-gradient-to-r from-purple-600 to-blue-600 px-6 py-8 text-white">
      <h2 class="text-2xl font-bold mb-2">{{ subscription?.plan?.name }} Plan</h2>
      <p class="text-3xl font-bold">
        ${{ subscription?.plan?.amount }}
        <span class="text-lg font-normal opacity-90">
          / {{ subscription?.plan?.interval === 'monthly' ? 'month' : 'year' }}
        </span>
      </p>
    </div>

    <div class="p-6">
      <!-- Confirmation Message -->
      <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
        <p class="text-green-800 text-center">
          <strong>✓ Your subscription is now active!</strong><br />
          A confirmation email has been sent to
          <strong>{{ userEmail }}</strong>
        </p>
      </div>

      <!-- Features List -->
      <div class="mb-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
          What's Included:
        </h3>
        <ul class="space-y-3">
          <li class="flex items-start">
            <svg
              class="w-6 h-6 text-green-500 mr-3 flex-shrink-0"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M5 13l4 4L19 7"
              ></path>
            </svg>
            <span class="text-gray-700">
              Track up to
              <strong>{{
                subscription?.plan?.invoice_limit || 'unlimited'
              }}</strong>
              unpaid invoices
            </span>
          </li>
          <li
            v-for="(feature, index) in displayFeatures"
            :key="index"
            class="flex items-start"
          >
            <svg
              class="w-6 h-6 text-green-500 mr-3 flex-shrink-0"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M5 13l4 4L19 7"
              ></path>
            </svg>
            <span class="text-gray-700">{{ feature }}</span>
          </li>
        </ul>
      </div>

      <!-- Billing Information -->
      <div class="border-t pt-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
          Billing Information
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
          <div>
            <p class="text-gray-600">Subscription Started</p>
            <p class="font-semibold text-gray-900">
              {{ formatDate(subscription?.created_at) }}
            </p>
          </div>
          <div v-if="subscription?.current_period_end">
            <p class="text-gray-600">Next Billing Date</p>
            <p class="font-semibold text-gray-900">
              {{ formatDate(subscription?.current_period_end) }}
            </p>
          </div>
          <div>
            <p class="text-gray-600">Billing Cycle</p>
            <p class="font-semibold text-gray-900">
              {{
                subscription?.plan?.interval === 'monthly'
                  ? 'Monthly'
                  : 'Annually'
              }}
            </p>
          </div>
          <div>
            <p class="text-gray-600">Status</p>
            <p class="font-semibold text-green-600">Active</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  subscription: {
    type: Object,
    default: null
  },
  userEmail: {
    type: String,
    default: ''
  }
})

const defaultFeatures = [
  'Unlimited email reminders',
  'CSV import functionality',
  'Advanced dashboard analytics',
  'Priority email support',
  'Customizable reminder schedules',
  'Email template customization',
  'Automated reminder workflows'
]

const displayFeatures = computed(() => {
  if (props.subscription?.plan?.features && props.subscription.plan.features.length > 0) {
    return props.subscription.plan.features
  }
  return defaultFeatures
})

const formatDate = (dateString) => {
  if (!dateString) return 'N/A'
  const date = new Date(dateString)
  return date.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}
</script>
