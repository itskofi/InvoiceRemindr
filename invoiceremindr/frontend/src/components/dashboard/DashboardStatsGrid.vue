<template>
  <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
    <!-- Total Open Card -->
    <Card hoverable class="relative overflow-hidden group animate-fade-in-up">
      <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-primary-500/10 to-transparent rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
      <div class="relative">
        <div class="mb-4">
          <div class="w-12 h-12 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl flex items-center justify-center shadow-glow-sm group-hover:scale-110 transition-transform duration-300">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
          </div>
        </div>
        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400 mb-1">Total Open</p>
        <p class="text-3xl font-bold text-neutral-900 dark:text-neutral-50">{{ stats.totalOpen || 0 }}</p>
      </div>
    </Card>

    <!-- Overdue Card -->
    <Card hoverable class="relative overflow-hidden group animate-fade-in-up animation-delay-100">
      <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-danger-500/10 to-transparent rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
      <div class="relative">
        <!-- Urgent Badge - Positioned Absolutely -->
        <Badge v-if="stats.overdue > 0" variant="danger" pulse class="absolute top-0 right-0">Urgent</Badge>

        <div class="mb-4">
          <div class="w-12 h-12 bg-gradient-to-br from-danger-500 to-danger-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
            </svg>
          </div>
        </div>
        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400 mb-1">Overdue</p>
        <p class="text-3xl font-bold text-neutral-900 dark:text-neutral-50">{{ stats.overdue || 0 }}</p>
      </div>
    </Card>

    <!-- Paid This Month Card -->
    <Card hoverable class="relative overflow-hidden group animate-fade-in-up animation-delay-200">
      <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-success-500/10 to-transparent rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
      <div class="relative">
        <div class="mb-4">
          <div class="w-12 h-12 bg-gradient-to-br from-success-500 to-success-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
        </div>
        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400 mb-1">Paid This Month</p>
        <p class="text-3xl font-bold text-neutral-900 dark:text-neutral-50">{{ stats.paidThisMonth || 0 }}</p>
      </div>
    </Card>

    <!-- Due in 7 Days Card -->
    <Card hoverable class="relative overflow-hidden group animate-fade-in-up animation-delay-300">
      <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-secondary-500/10 to-transparent rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
      <div class="relative">
        <div class="mb-4">
          <div class="w-12 h-12 bg-gradient-to-br from-secondary-500 to-secondary-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
        </div>
        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400 mb-1">Due in 7 Days</p>
        <p class="text-3xl font-bold text-neutral-900 dark:text-neutral-50">{{ stats.upcoming || 0 }}</p>
      </div>
    </Card>
  </div>
</template>

<script setup>
import Card from '../ui/Card.vue'
import Badge from '../ui/Badge.vue'

defineProps({
  stats: {
    type: Object,
    required: true,
    default: () => ({
      totalOpen: 0,
      overdue: 0,
      paidThisMonth: 0,
      upcoming: 0
    })
  }
})
</script>

<style scoped>
.animation-delay-100 {
  animation-delay: 100ms;
}

.animation-delay-200 {
  animation-delay: 200ms;
}

.animation-delay-300 {
  animation-delay: 300ms;
}
</style>
