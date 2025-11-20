<template>
  <section class="py-12 px-4 sm:px-6 lg:px-8 bg-white dark:bg-dark-800 border-y border-neutral-200 dark:border-dark-700" data-stats>
    <div class="max-w-7xl mx-auto">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
        <div class="text-center group cursor-default" data-animate>
          <div class="text-3xl lg:text-4xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent mb-2 transform group-hover:scale-110 transition-transform duration-300">
            {{ stats.invoices.current.toLocaleString() }}{{ stats.invoices.suffix }}
          </div>
          <div class="text-sm text-neutral-600 dark:text-neutral-400">Invoices Processed</div>
        </div>
        <div class="text-center group cursor-default" data-animate>
          <div class="text-3xl lg:text-4xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent mb-2 transform group-hover:scale-110 transition-transform duration-300">
            {{ stats.payments.current }}{{ stats.payments.suffix }}
          </div>
          <div class="text-sm text-neutral-600 dark:text-neutral-400">On-Time Payments</div>
        </div>
        <div class="text-center group cursor-default" data-animate>
          <div class="text-3xl lg:text-4xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent mb-2 transform group-hover:scale-110 transition-transform duration-300">
            {{ stats.users.current.toLocaleString() }}{{ stats.users.suffix }}
          </div>
          <div class="text-sm text-neutral-600 dark:text-neutral-400">Active Users</div>
        </div>
        <div class="text-center group cursor-default" data-animate>
          <div class="text-3xl lg:text-4xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent mb-2 transform group-hover:scale-110 transition-transform duration-300">
            {{ stats.faster.current }}{{ stats.faster.suffix }}
          </div>
          <div class="text-sm text-neutral-600 dark:text-neutral-400">Faster Payments</div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const stats = ref({
  invoices: { current: 0, target: 10000, suffix: '+' },
  payments: { current: 0, target: 98, suffix: '%' },
  users: { current: 0, target: 5000, suffix: '+' },
  faster: { current: 0, target: 3, suffix: 'x' }
})

const animateCounter = (stat, duration = 2000) => {
  const start = 0
  const end = stat.target
  const startTime = performance.now()

  const update = (currentTime) => {
    const elapsed = currentTime - startTime
    const progress = Math.min(elapsed / duration, 1)
    
    // Easing function (easeOutQuart)
    const ease = 1 - Math.pow(1 - progress, 4)
    
    stat.current = Math.floor(start + (end - start) * ease)

    if (progress < 1) {
      requestAnimationFrame(update)
    }
  }

  requestAnimationFrame(update)
}

onMounted(() => {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        Object.values(stats.value).forEach(stat => animateCounter(stat))
        observer.disconnect()
      }
    })
  }, { threshold: 0.5 })

  const statsSection = document.querySelector('[data-stats]')
  if (statsSection) {
    observer.observe(statsSection)
  }
})
</script>
