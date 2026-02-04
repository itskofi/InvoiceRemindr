<template>
  <section class="py-8 px-4 sm:px-6 lg:px-8 bg-gradient-to-r from-primary-50 to-secondary-50 dark:from-dark-800 dark:to-dark-800 border-y border-neutral-200 dark:border-dark-700">
    <div class="max-w-4xl mx-auto">
      <div class="flex flex-col sm:flex-row items-center justify-center gap-6 sm:gap-12">
        <!-- Stat 1: Waitlist Size -->
        <div class="text-center">
          <div class="text-3xl sm:text-4xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent mb-1">
            {{ waitlistCount }}+
          </div>
          <div class="text-sm text-neutral-600 dark:text-neutral-400 font-medium">
            Frühe Unterstützer
          </div>
        </div>

        <!-- Separator -->
        <div class="hidden sm:block w-px h-12 bg-neutral-300 dark:bg-dark-600"></div>

        <!-- Stat 2: Launch Countdown -->
        <div class="text-center">
          <div class="text-3xl sm:text-4xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent mb-1">
            Q2 2026
          </div>
          <div class="text-sm text-neutral-600 dark:text-neutral-400 font-medium">
            Geplanter Launch
          </div>
        </div>

        <!-- Separator -->
        <div class="hidden sm:block w-px h-12 bg-neutral-300 dark:bg-dark-600"></div>

        <!-- Stat 3: Feature Highlight -->
        <div class="text-center">
          <div class="text-3xl sm:text-4xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent mb-1">
            100%
          </div>
          <div class="text-sm text-neutral-600 dark:text-neutral-400 font-medium">
            Automatisiert
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '@/services/api'

const waitlistCount = ref(0)

onMounted(async () => {
  try {
    const response = await api.get('/early-access/count')
    waitlistCount.value = response.data.count || 0
  } catch (err) {
    console.error('Failed to fetch waitlist count:', err)
    waitlistCount.value = 100 // Fallback
  }
})
</script>
