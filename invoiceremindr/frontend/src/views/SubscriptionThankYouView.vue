<template>
  <div class="min-h-screen bg-gradient-to-br from-purple-50 to-blue-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
      <!-- Success Header -->
      <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-green-100 rounded-full mb-4">
          <svg
            class="w-10 h-10 text-green-600"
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
        </div>
        <h1 class="text-4xl font-bold text-gray-900 mb-2">
          Payment Successful! 🎉
        </h1>
        <p class="text-xl text-gray-600">
          Welcome to {{ subscription?.plan?.name }}
        </p>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="bg-white rounded-lg shadow-lg p-8 text-center">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-purple-600 mx-auto"></div>
        <p class="mt-4 text-gray-600">Loading your subscription details...</p>
      </div>

      <!-- Error State -->
      <div
        v-else-if="error"
        class="bg-red-50 border border-red-200 rounded-lg p-6 text-center"
      >
        <p class="text-red-600">{{ error }}</p>
        <router-link
          to="/subscription"
          class="mt-4 inline-block text-purple-600 hover:text-purple-800"
        >
          View your subscription
        </router-link>
      </div>

      <!-- Success Content -->
      <div v-else-if="subscription" class="space-y-6">
        <!-- Plan Details Card -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
          <div class="bg-gradient-to-r from-purple-600 to-blue-600 px-6 py-8 text-white">
            <h2 class="text-2xl font-bold mb-2">{{ subscription.plan.name }} Plan</h2>
            <p class="text-3xl font-bold">
              ${{ subscription.plan.amount }}
              <span class="text-lg font-normal opacity-90">
                / {{ subscription.plan.interval === 'monthly' ? 'month' : 'year' }}
              </span>
            </p>
          </div>

          <div class="p-6">
            <!-- Confirmation Message -->
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
              <p class="text-green-800 text-center">
                <strong>✓ Your subscription is now active!</strong><br />
                A confirmation email has been sent to
                <strong>{{ user?.email }}</strong>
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
                      subscription.plan.invoice_limit || 'unlimited'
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
                    {{ formatDate(subscription.created_at) }}
                  </p>
                </div>
                <div v-if="subscription.current_period_end">
                  <p class="text-gray-600">Next Billing Date</p>
                  <p class="font-semibold text-gray-900">
                    {{ formatDate(subscription.current_period_end) }}
                  </p>
                </div>
                <div>
                  <p class="text-gray-600">Billing Cycle</p>
                  <p class="font-semibold text-gray-900">
                    {{
                      subscription.plan.interval === 'monthly'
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

        <!-- Next Steps Card -->
        <div class="bg-white rounded-lg shadow-lg p-6">
          <h3 class="text-xl font-semibold text-gray-900 mb-4">
            🚀 Get Started Now
          </h3>
          <p class="text-gray-600 mb-4">
            Here's what you can do next to make the most of your subscription:
          </p>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <router-link
              to="/invoices/new"
              class="flex items-center p-4 border-2 border-gray-200 rounded-lg hover:border-purple-600 hover:bg-purple-50 transition-colors"
            >
              <div
                class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4"
              >
                <svg
                  class="w-6 h-6 text-purple-600"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 4v16m8-8H4"
                  ></path>
                </svg>
              </div>
              <div>
                <h4 class="font-semibold text-gray-900">Create Invoice</h4>
                <p class="text-sm text-gray-600">Add your first invoice</p>
              </div>
            </router-link>

            <router-link
              to="/import"
              class="flex items-center p-4 border-2 border-gray-200 rounded-lg hover:border-purple-600 hover:bg-purple-50 transition-colors"
            >
              <div
                class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4"
              >
                <svg
                  class="w-6 h-6 text-blue-600"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"
                  ></path>
                </svg>
              </div>
              <div>
                <h4 class="font-semibold text-gray-900">Import Invoices</h4>
                <p class="text-sm text-gray-600">Upload CSV file</p>
              </div>
            </router-link>

            <router-link
              to="/reminder-schedules"
              class="flex items-center p-4 border-2 border-gray-200 rounded-lg hover:border-purple-600 hover:bg-purple-50 transition-colors"
            >
              <div
                class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4"
              >
                <svg
                  class="w-6 h-6 text-green-600"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                  ></path>
                </svg>
              </div>
              <div>
                <h4 class="font-semibold text-gray-900">Set Up Reminders</h4>
                <p class="text-sm text-gray-600">Configure schedules</p>
              </div>
            </router-link>

            <router-link
              to="/dashboard"
              class="flex items-center p-4 border-2 border-gray-200 rounded-lg hover:border-purple-600 hover:bg-purple-50 transition-colors"
            >
              <div
                class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mr-4"
              >
                <svg
                  class="w-6 h-6 text-yellow-600"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
                  ></path>
                </svg>
              </div>
              <div>
                <h4 class="font-semibold text-gray-900">View Dashboard</h4>
                <p class="text-sm text-gray-600">Track your metrics</p>
              </div>
            </router-link>
          </div>
        </div>

        <!-- Support Card -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
          <h3 class="text-lg font-semibold text-blue-900 mb-2">
            Need Help?
          </h3>
          <p class="text-blue-800 mb-4">
            We're here to support you! If you have any questions or need
            assistance, feel free to reach out.
          </p>
          <div class="flex flex-wrap gap-4">
            <router-link
              to="/settings"
              class="inline-flex items-center px-4 py-2 bg-white border border-blue-300 rounded-lg text-blue-700 hover:bg-blue-50 transition-colors"
            >
              Manage Subscription
            </router-link>
            <a
              href="mailto:support@invoiceremindr.com"
              class="inline-flex items-center px-4 py-2 bg-white border border-blue-300 rounded-lg text-blue-700 hover:bg-blue-50 transition-colors"
            >
              Contact Support
            </a>
          </div>
        </div>

        <!-- Main CTA -->
        <div class="text-center">
          <router-link
            to="/dashboard"
            class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-purple-600 to-blue-600 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all"
          >
            Go to Dashboard
            <svg
              class="w-5 h-5 ml-2"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M13 7l5 5m0 0l-5 5m5-5H6"
              ></path>
            </svg>
          </router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { subscriptionService } from '@/services/subscriptionService'

const authStore = useAuthStore()
const user = computed(() => authStore.user)

const subscription = ref<any>(null)
const loading = ref(true)
const error = ref<string | null>(null)

// Default features if not provided by the plan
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
  if (subscription.value?.plan?.features && subscription.value.plan.features.length > 0) {
    return subscription.value.plan.features
  }
  return defaultFeatures
})

const formatDate = (dateString: string) => {
  const date = new Date(dateString)
  return date.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}

const loadSubscription = async () => {
  try {
    loading.value = true
    error.value = null
    
    const response = await subscriptionService.getCurrentSubscription()
    
    if (response.subscription) {
      subscription.value = response.subscription
    } else {
      error.value = 'No active subscription found.'
    }
  } catch (err: any) {
    console.error('Error loading subscription:', err)
    error.value = err.message || 'Failed to load subscription details.'
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  loadSubscription()
})
</script>
