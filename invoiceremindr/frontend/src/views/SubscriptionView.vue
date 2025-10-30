<template>
  <div class="min-h-screen bg-slate-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900">Subscription & Billing</h1>
        <p class="mt-2 text-slate-600">Manage your subscription and payment methods</p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Subscription Status -->
        <div class="lg:col-span-1">
          <SubscriptionStatus
            :subscription="currentSubscription"
            :plan="currentPlan"
            :invoice-limit="invoiceLimit"
            :remaining-slots="remainingSlots"
            :loading="loading"
            @upgrade="handleUpgrade"
            @cancel="handleCancel"
            @resume="handleResume"
            @change-plan="handleChangePlan"
          />
        </div>

        <!-- Available Plans -->
        <div class="lg:col-span-2">
          <div class="mb-6">
            <h2 class="text-xl font-semibold text-slate-900 mb-2">Available Plans</h2>
            <p class="text-slate-600">Choose a plan that fits your needs</p>
          </div>

          <SubscriptionPlans
            :plans="plans"
            :current-subscription="currentSubscription"
            @select-plan="handleSelectPlan"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import subscriptionService from '../services/subscriptionService'
import SubscriptionStatus from '../components/SubscriptionStatus.vue'
import SubscriptionPlans from '../components/SubscriptionPlans.vue'

const router = useRouter()

const loading = ref(false)
const plans = ref([])
const currentSubscription = ref(null)
const currentPlan = ref(null)
const invoiceLimit = ref(5)
const remainingSlots = ref(5)

onMounted(async () => {
  await loadData()
})

const loadData = async () => {
  loading.value = true
  try {
    const [plansResponse, subscriptionResponse] = await Promise.all([
      subscriptionService.getPlans(),
      subscriptionService.getCurrentSubscription(),
    ])

    plans.value = plansResponse.data || plansResponse
    currentSubscription.value = subscriptionResponse.subscription
    currentPlan.value = subscriptionResponse.plan
    invoiceLimit.value = subscriptionResponse.invoice_limit || 5
    remainingSlots.value = subscriptionResponse.remaining_slots || 5
  } catch (error) {
    console.error('Failed to load subscription data:', error)
  } finally {
    loading.value = false
  }
}

const handleSelectPlan = (plan) => {
  router.push({
    name: 'checkout',
    query: { planId: plan.id },
  })
}

const handleUpgrade = () => {
  router.push({ name: 'subscription' })
}

const handleCancel = async () => {
  if (!confirm('Are you sure you want to cancel your subscription?')) {
    return
  }

  try {
    await subscriptionService.cancelSubscription(false)
    await loadData()
    alert('Your subscription will be cancelled at the end of the billing period.')
  } catch (error) {
    console.error('Failed to cancel subscription:', error)
    alert('Failed to cancel subscription. Please try again.')
  }
}

const handleResume = async () => {
  try {
    await subscriptionService.resumeSubscription()
    await loadData()
    alert('Subscription resumed successfully.')
  } catch (error) {
    console.error('Failed to resume subscription:', error)
    alert('Failed to resume subscription. Please try again.')
  }
}

const handleChangePlan = () => {
  router.push({ name: 'subscription' })
}
</script>


