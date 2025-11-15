<template>
  <AppLayout>
    <div class="max-w-7xl mx-auto space-y-8">
      <!-- Header Section -->
      <div class="animate-fade-in">
        <div class="flex items-center justify-between mb-4">
          <div>
            <h1 class="text-3xl lg:text-4xl font-bold text-neutral-900 dark:text-neutral-50 mb-2">
              Subscription & <span class="bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent">Billing</span>
            </h1>
            <p class="text-lg text-neutral-600 dark:text-neutral-400">
              Manage your subscription, payment methods, and billing preferences
            </p>
          </div>
          <div class="hidden lg:block">
            <div class="flex items-center space-x-2 px-4 py-2 bg-gradient-to-r from-primary-50 to-secondary-50 dark:from-primary-900/20 dark:to-secondary-900/20 rounded-lg border border-primary-200 dark:border-primary-800">
              <svg class="w-5 h-5 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <span class="text-sm font-medium text-primary-700 dark:text-primary-300">
                {{ currentSubscription ? 'Active Subscription' : 'Free Plan' }}
              </span>
            </div>
          </div>
        </div>
      </div>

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
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <Card padding="normal" hoverable class="animate-fade-in-up">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400 mb-1">Invoice Limit</p>
                <p class="text-3xl font-bold text-neutral-900 dark:text-neutral-50">
                  {{ invoiceLimit === Infinity || invoiceLimit === Number.MAX_SAFE_INTEGER ? '∞' : invoiceLimit }}
                </p>
              </div>
              <div class="p-3 bg-primary-100 dark:bg-primary-900/30 rounded-lg">
                <svg class="w-6 h-6 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
              </div>
            </div>
          </Card>

          <Card padding="normal" hoverable class="animate-fade-in-up" style="animation-delay: 0.1s">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400 mb-1">Remaining Slots</p>
                <p class="text-3xl font-bold text-neutral-900 dark:text-neutral-50">
                  {{ remainingSlots === Infinity || remainingSlots === Number.MAX_SAFE_INTEGER ? '∞' : remainingSlots }}
                </p>
              </div>
              <div class="p-3 bg-success-100 dark:bg-success-900/30 rounded-lg">
                <svg class="w-6 h-6 text-success-600 dark:text-success-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
            </div>
            <div class="mt-4">
              <div class="flex items-center text-xs text-neutral-500 dark:text-neutral-400">
                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                </svg>
                <span>Invoices remaining before limit</span>
              </div>
            </div>
          </Card>

          <Card padding="normal" hoverable class="animate-fade-in-up" style="animation-delay: 0.2s">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400 mb-1">Current Plan</p>
                <p class="text-2xl font-bold text-neutral-900 dark:text-neutral-50">
                  {{ currentPlan?.name || 'Free' }}
                </p>
              </div>
              <div class="p-3 bg-secondary-100 dark:bg-secondary-900/30 rounded-lg">
                <svg class="w-6 h-6 text-secondary-600 dark:text-secondary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
              </div>
            </div>
          </Card>
        </div>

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
            <div class="sticky top-8 space-y-6">
              <!-- Additional Information -->
              <Card
                v-if="currentSubscription"
                title="Billing Information"
                padding="normal"
                shadow="soft-lg"
                class="animate-fade-in-up"
                style="animation-delay: 0.2s"
              >
                <div class="space-y-4">
                  <div v-if="currentSubscription.trial_ends_at" class="flex items-center justify-between p-3 bg-primary-50 dark:bg-primary-900/20 rounded-lg border border-primary-200 dark:border-primary-800">
                    <div>
                      <p class="text-sm font-medium text-primary-900 dark:text-primary-300">Trial Period</p>
                      <p class="text-xs text-primary-700 dark:text-primary-400 mt-1">
                        Ends {{ formatDate(currentSubscription.trial_ends_at) }}
                      </p>
                    </div>
                    <svg class="w-5 h-5 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                  </div>
                  
                  <div v-if="currentSubscription.ends_at" class="flex items-center justify-between p-3 bg-warning-50 dark:bg-warning-900/20 rounded-lg border border-warning-200 dark:border-warning-800">
                    <div>
                      <p class="text-sm font-medium text-warning-900 dark:text-warning-300">Subscription Ends</p>
                      <p class="text-xs text-warning-700 dark:text-warning-400 mt-1">
                        {{ formatDate(currentSubscription.ends_at) }}
                      </p>
                    </div>
                    <svg class="w-5 h-5 text-warning-600 dark:text-warning-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                  </div>
                </div>
              </Card>

              <!-- Quick Stats Card (if no subscription) -->
              <Card
                v-else
                title="Quick Info"
                padding="normal"
                shadow="soft-lg"
                class="animate-fade-in-up"
                style="animation-delay: 0.2s"
              >
                <div class="space-y-4">
                  <div class="p-3 bg-neutral-50 dark:bg-dark-700 rounded-lg">
                    <p class="text-xs font-medium text-neutral-600 dark:text-neutral-400 mb-1">Current Tier</p>
                    <p class="text-lg font-bold text-neutral-900 dark:text-neutral-50">Free</p>
                  </div>
                  <div class="p-3 bg-primary-50 dark:bg-primary-900/20 rounded-lg border border-primary-200 dark:border-primary-800">
                    <p class="text-xs font-medium text-primary-900 dark:text-primary-300 mb-1">Upgrade to unlock</p>
                    <ul class="text-xs text-primary-700 dark:text-primary-400 space-y-1 mt-2">
                      <li class="flex items-center">
                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        More invoice slots
                      </li>
                      <li class="flex items-center">
                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        Priority support
                      </li>
                      <li class="flex items-center">
                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        Advanced features
                      </li>
                    </ul>
                  </div>
                </div>
              </Card>
            </div>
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


