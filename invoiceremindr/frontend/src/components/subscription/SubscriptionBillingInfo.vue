<template>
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
</template>

<script setup>
import Card from '@/components/ui/Card.vue'

defineProps({
  currentSubscription: {
    type: Object,
    default: null
  }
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
