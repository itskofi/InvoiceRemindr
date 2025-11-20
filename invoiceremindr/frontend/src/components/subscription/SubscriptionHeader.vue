<template>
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
</template>

<script setup>
defineProps({
  currentSubscription: {
    type: Object,
    default: null
  }
})
</script>
