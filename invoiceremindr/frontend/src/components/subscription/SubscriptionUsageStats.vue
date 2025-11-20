<template>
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
</template>

<script setup>
import Card from '@/components/ui/Card.vue'

defineProps({
  invoiceLimit: {
    type: Number,
    required: true
  },
  remainingSlots: {
    type: Number,
    required: true
  },
  currentPlan: {
    type: Object,
    default: null
  }
})
</script>
