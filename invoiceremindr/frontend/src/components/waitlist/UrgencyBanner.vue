<template>
  <section class="py-4 px-4 sm:px-6 lg:px-8 bg-gradient-to-r from-primary-600 to-secondary-600">
    <div class="max-w-4xl mx-auto">
      <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4 text-white">
        <!-- Icon -->
        <div class="flex-shrink-0">
          <svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>

        <!-- Message -->
        <div class="text-center sm:text-left">
          <span class="font-semibold">
            Founder Pricing endet mit dem Launch!
          </span>
          <span class="hidden sm:inline ml-2 opacity-90">
            Sichern Sie sich jetzt dauerhaft günstigere Konditionen
          </span>
        </div>

        <!-- Countdown or Action -->
        <div class="flex-shrink-0">
          <span class="inline-flex items-center px-3 py-1 bg-white/20 rounded-full text-sm font-medium backdrop-blur-sm">
            {{ remainingSpots }} Plätze verfügbar
          </span>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '@/services/api'

const remainingSpots = ref(500)

onMounted(async () => {
  try {
    const response = await api.get('/early-access/count')
    const currentCount = response.data.count || 0
    const maxSpots = 500
    remainingSpots.value = Math.max(0, maxSpots - currentCount)
  } catch (err) {
    console.error('Failed to fetch waitlist count:', err)
  }
})
</script>
