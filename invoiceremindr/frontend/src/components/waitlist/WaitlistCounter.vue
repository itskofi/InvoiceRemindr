<template>
  <div class="text-center py-8" data-counter>
    <div v-if="loading" class="text-center">
      <div class="flex items-center justify-center gap-2 mb-3">
        <svg class="w-6 h-6 text-primary-600 dark:text-primary-400 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
        <div class="text-4xl lg:text-5xl font-bold text-neutral-400 dark:text-neutral-500">
          ---
        </div>
      </div>
      <div class="text-base text-neutral-500 dark:text-neutral-400">
        Warteliste wird geladen...
      </div>
    </div>

    <div v-else-if="error" class="text-center">
      <div class="flex items-center justify-center gap-2 mb-3">
        <svg class="w-6 h-6 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
        <div class="text-4xl lg:text-5xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent">
          100+
        </div>
      </div>
      <div class="text-base text-neutral-600 dark:text-neutral-400">
        Freelancer warten bereits auf den Start
      </div>
      <div class="mt-2 inline-flex items-center gap-1 px-3 py-1 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 rounded-full text-xs font-medium">
        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
        </svg>
        Frueher Zugang sichern
      </div>
    </div>

    <div v-else class="group cursor-default" data-animate>
      <div class="flex items-center justify-center gap-2 mb-3">
        <svg class="w-6 h-6 text-primary-600 dark:text-primary-400 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
        <div class="text-4xl lg:text-5xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent transform group-hover:scale-110 transition-transform duration-300">
          {{ displayCount.toLocaleString() }}
        </div>
      </div>
      <div class="text-base text-neutral-600 dark:text-neutral-400">
        {{ displayCount === 1 ? 'Person bereits' : 'Personen bereits' }} auf der Warteliste
      </div>
      <div class="mt-2 inline-flex items-center gap-1 px-3 py-1 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 rounded-full text-xs font-medium">
        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
        </svg>
        Früher Zugang sichern
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '@/services/api'

const loading = ref(true)
const error = ref(false)
const actualCount = ref(0)
const displayCount = ref(0)

const animateCounter = (targetValue, duration = 2000) => {
  const start = 0
  const end = targetValue
  const startTime = performance.now()

  const update = (currentTime) => {
    const elapsed = currentTime - startTime
    const progress = Math.min(elapsed / duration, 1)

    // Easing function (easeOutQuart) - same as LandingStats
    const ease = 1 - Math.pow(1 - progress, 4)

    displayCount.value = Math.floor(start + (end - start) * ease)

    if (progress < 1) {
      requestAnimationFrame(update)
    } else {
      displayCount.value = targetValue
    }
  }

  requestAnimationFrame(update)
}

const fetchCount = async () => {
  try {
    loading.value = true
    error.value = false
    const response = await api.get('/early-access/count')
    actualCount.value = response.data.count || 0
  } catch (err) {
    console.error('Failed to fetch waitlist count:', err)
    error.value = true
    // Fallback to a placeholder count if API fails
    actualCount.value = 0
  } finally {
    loading.value = false
  }
}

onMounted(async () => {
  await fetchCount()

  // Only animate if we have a count and no error
  if (!error.value && actualCount.value > 0) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          animateCounter(actualCount.value)
          observer.disconnect()
        }
      })
    }, { threshold: 0.5 })

    const counterElement = document.querySelector('[data-counter]')
    if (counterElement) {
      observer.observe(counterElement)
    }
  } else {
    displayCount.value = actualCount.value
  }
})
</script>
