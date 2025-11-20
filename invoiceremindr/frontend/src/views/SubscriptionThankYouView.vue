<template>
  <div class="min-h-screen bg-gradient-to-br from-purple-50 to-blue-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
      <!-- Success Header -->
      <ThankYouHeader :subscription="subscription" />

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
        <ThankYouPlanDetails :subscription="subscription" :user-email="user?.email" />

        <!-- Next Steps Card -->
        <ThankYouNextSteps />

        <!-- Support Card -->
        <ThankYouSupport />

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

// Import new components
import ThankYouHeader from '@/components/subscription/ThankYouHeader.vue'
import ThankYouPlanDetails from '@/components/subscription/ThankYouPlanDetails.vue'
import ThankYouNextSteps from '@/components/subscription/ThankYouNextSteps.vue'
import ThankYouSupport from '@/components/subscription/ThankYouSupport.vue'

const authStore = useAuthStore()
const user = computed(() => authStore.user)

const subscription = ref<any>(null)
const loading = ref(true)
const error = ref<string | null>(null)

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
