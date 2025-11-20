<template>
  <AppLayout>
    <div class="max-w-7xl mx-auto space-y-8">
      <!-- Header Section -->
      <SubscriptionHeader :current-subscription="currentSubscription" />

      <!-- Loading State -->
      <div v-if="loading" class="py-12">
        <Spinner size="lg" centered label="Loading subscription information..." />
      </div>

      <!-- Error State -->
      <Card v-else-if="error" padding="normal" class="border-danger-200 dark:border-danger-800 bg-danger-50 dark:bg-danger-900/20 animate-fade-in">
        <div class="flex items-start">
          <div class="flex-shrink-0">
            <svg class="h-6 w-6 text-danger-600 dark:text-danger-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <div class="ml-3 flex-1">
            <h3 class="text-sm font-semibold text-danger-800 dark:text-danger-300">Error loading subscription</h3>
            <p class="mt-1 text-sm text-danger-700 dark:text-danger-400">{{ error }}</p>
            <button
              @click="loadData"
              class="mt-3 px-4 py-2 text-sm font-medium text-white bg-danger-600 rounded-lg hover:bg-danger-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-danger-500 transition-colors"
            >
              Try Again
            </button>
          </div>
        </div>
      </Card>

      <!-- Main Content -->
      <div v-else class="space-y-8 animate-fade-in">
        <!-- Usage Statistics -->
        <SubscriptionUsageStats
          :invoice-limit="invoiceLimit"
          :remaining-slots="remainingSlots"
          :current-plan="currentPlan"
        />

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
          <!-- Left Column: Subscription Details & Available Plans -->
          <div class="lg:col-span-2 space-y-6">
            <!-- Subscription Status Card -->
            <div class="animate-fade-in-up">
              <SubscriptionStatus
                :subscription="currentSubscription"
                :plan="currentPlan"
                :invoice-limit="invoiceLimit"
                :remaining-slots="remainingSlots"
                :loading="false"
                @upgrade="handleUpgrade"
                @cancel="handleCancel"
                @resume="handleResume"
                @change-plan="handleChangePlan"
              />
            </div>
          </div>

          <!-- Right Column: Billing Information -->
          <div class="lg:col-span-1">
            <SubscriptionBillingInfo :current-subscription="currentSubscription" />
          </div>
        </div>
      </div>
    </div>

    <!-- Plans Modal -->
    <SubscriptionPlansModal
      :is-open="showPlansModal"
      :plans="plans"
      :current-subscription="currentSubscription"
      @close="closePlansModal"
      @select-plan="handleSelectPlan"
    />

    <!-- Downgrade Confirmation Modal -->
    <ConfirmDowngradeModal
      :is-open="showDowngradeModal"
      @close="closeDowngradeModal"
      @confirm="handleConfirmDowngrade"
    />

    <!-- Downgrade Success Modal -->
    <DowngradeSuccessModal
      :is-open="showDowngradeSuccessModal"
      @close="closeDowngradeSuccessModal"
    />

    <!-- Cancel Confirmation Modal -->
    <ConfirmCancelModal
      :is-open="showCancelModal"
      @close="closeCancelModal"
      @confirm="handleConfirmCancel"
    />
  </AppLayout>
</template>

<script setup lang="ts">
import { onMounted, ref, onActivated } from 'vue'
import { useRouter } from 'vue-router'
import AppLayout from '../components/AppLayout.vue'
import Card from '../components/ui/Card.vue'
import Spinner from '../components/ui/Spinner.vue'
import subscriptionService from '../services/subscriptionService'
import SubscriptionStatus from '../components/SubscriptionStatus.vue'
import SubscriptionPlans from '../components/SubscriptionPlans.vue'
import SubscriptionPlansModal from '../components/SubscriptionPlansModal.vue'
import ConfirmDowngradeModal from '../components/ConfirmDowngradeModal.vue'
import DowngradeSuccessModal from '../components/DowngradeSuccessModal.vue'
import ConfirmCancelModal from '../components/ConfirmCancelModal.vue'
import { useNotificationStore } from '../stores/notifications'

// Import new components
import SubscriptionHeader from '../components/subscription/SubscriptionHeader.vue'
import SubscriptionUsageStats from '../components/subscription/SubscriptionUsageStats.vue'
import SubscriptionBillingInfo from '../components/subscription/SubscriptionBillingInfo.vue'

const router = useRouter()
const notificationStore = useNotificationStore()

const loading = ref(false)
const error = ref(null)
const plans = ref([])
const currentSubscription = ref(null)
const currentPlan = ref(null)
const invoiceLimit = ref(0)
const remainingSlots = ref(0)
const showPlansModal = ref(false)
const showDowngradeModal = ref(false)
const showDowngradeSuccessModal = ref(false)
const showCancelModal = ref(false)

onMounted(async () => {
  await loadData()
})

const loadData = async () => {
  loading.value = true
  error.value = null
  try {
    const [plansResponse, subscriptionResponse] = await Promise.all([
      subscriptionService.getPlans(),
      subscriptionService.getCurrentSubscription(),
    ])

    plans.value = plansResponse.data || plansResponse
    currentSubscription.value = subscriptionResponse.subscription
    currentPlan.value = subscriptionResponse.plan
    invoiceLimit.value = subscriptionResponse.invoice_limit ?? 0
    remainingSlots.value = subscriptionResponse.remaining_slots ?? 0
  } catch (err) {
    console.error('Failed to load subscription data:', err)
    error.value = err.response?.data?.message || err.message || 'Failed to load subscription data. Please try again.'
  } finally {
    loading.value = false
  }
}

const formatDate = (dateString) => {
  if (!dateString) return 'N/A'
  return new Date(dateString).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  })
}

const handleSelectPlan = (plan) => {
  // Helper to check if amount is zero
  const normalizeAmount = (amount) => {
    if (amount === null || amount === undefined) return 0
    return typeof amount === 'string' ? parseFloat(amount) || 0 : amount
  }
  
  const isAmountZero = (amount) => {
    const numAmount = normalizeAmount(amount)
    return numAmount === 0 || !numAmount
  }
  
  // Check if user is downgrading to free plan
  const isDowngradeToFree = currentSubscription.value && isAmountZero(plan.amount)
  
  if (isDowngradeToFree) {
    // Show confirmation modal
    showDowngradeModal.value = true
  } else {
    // Navigate to checkout for paid plans
    closePlansModal()
    router.push({
      name: 'checkout',
      query: { planId: plan.id },
    })
  }
}

const handleUpgrade = () => {
  showPlansModal.value = true
}

const handleCancel = () => {
  showCancelModal.value = true
}

const handleConfirmCancel = async () => {
  try {
    const response = await subscriptionService.cancelSubscription(false)
    
    // Update local state with response data
    if (response.subscription) {
      currentSubscription.value = response.subscription
      currentPlan.value = response.plan
      invoiceLimit.value = response.invoice_limit ?? 0
      remainingSlots.value = response.remaining_slots ?? 0
    }
    
    showCancelModal.value = false
    
    notificationStore.success(
      'Your subscription will be cancelled at the end of the billing period.',
      'Subscription Cancelled'
    )
  } catch (error) {
    console.error('Failed to cancel subscription:', error)
    notificationStore.error(
      'Failed to cancel subscription. Please try again.',
      'Cancellation Failed'
    )
  }
}

const closeCancelModal = () => {
  showCancelModal.value = false
}

const handleResume = async () => {
  try {
    const response = await subscriptionService.resumeSubscription()
    
    // Update local state with response data
    if (response.subscription) {
      currentSubscription.value = response.subscription
      currentPlan.value = response.plan
      invoiceLimit.value = response.invoice_limit ?? 0
      remainingSlots.value = response.remaining_slots ?? 0
    }
    
    notificationStore.success(
      'Your subscription has been successfully resumed.',
      'Subscription Resumed'
    )
  } catch (error) {
    console.error('Failed to resume subscription:', error)
    notificationStore.error(
      'Failed to resume subscription. Please try again.',
      'Resume Failed'
    )
  }
}

const handleChangePlan = () => {
  showPlansModal.value = true
}

const closePlansModal = () => {
  showPlansModal.value = false
}

const handleConfirmDowngrade = async () => {
  try {
    const response = await subscriptionService.cancelSubscription(false)
    
    // Update local state with response data
    if (response.subscription) {
      currentSubscription.value = response.subscription
      currentPlan.value = response.plan
      invoiceLimit.value = response.invoice_limit ?? 0
      remainingSlots.value = response.remaining_slots ?? 0
    }
    
    showDowngradeModal.value = false
    closePlansModal()
    showDowngradeSuccessModal.value = true
  } catch (error) {
    console.error('Failed to downgrade to free plan:', error)
    notificationStore.error(
      'Failed to cancel subscription. Please try again.',
      'Downgrade Failed'
    )
    throw error
  }
}

const closeDowngradeModal = () => {
  showDowngradeModal.value = false
}

const closeDowngradeSuccessModal = () => {
  showDowngradeSuccessModal.value = false
}
</script>

