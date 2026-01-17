<template>
  <section class="py-20 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
      <!-- Section Header -->
      <div class="text-center mb-16">
        <h2 class="text-3xl lg:text-4xl font-bold text-neutral-900 dark:text-neutral-50 mb-4">
          Warum InvoiceRemindr?
        </h2>
        <p class="text-lg text-neutral-600 dark:text-neutral-400 max-w-2xl mx-auto">
          Automatisieren Sie Ihre Zahlungserinnerungen und sparen Sie wertvolle Zeit.
        </p>
      </div>

      <!-- Features Grid -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-12">
        <!-- Feature 1: Automatische Erinnerungen -->
        <div
          ref="feature1"
          class="feature-card group"
          :class="{ 'animate-fade-in-up': isFeature1Visible }"
        >
          <div class="relative bg-white dark:bg-dark-800 rounded-xl p-8 h-full border border-neutral-200 dark:border-dark-700 shadow-soft-lg hover:shadow-soft-xl transition-all duration-300 hover:scale-105 hover:border-primary-300 dark:hover:border-primary-600">
            <!-- Icon -->
            <div class="mb-6">
              <div class="w-16 h-16 bg-gradient-to-br from-primary-100 to-primary-200 dark:from-primary-900/30 dark:to-primary-800/30 rounded-2xl flex items-center justify-center text-4xl group-hover:scale-110 transition-transform duration-300">
                🔔
              </div>
            </div>

            <!-- Title -->
            <h3 class="text-2xl font-bold text-neutral-900 dark:text-neutral-50 mb-4">
              Automatische Erinnerungen
            </h3>

            <!-- Description -->
            <p class="text-neutral-600 dark:text-neutral-400 leading-relaxed">
              Setzen Sie zeitzonenbasierte Reminder und lehnen Sie sich zurück. Ihre Kunden werden automatisch zur richtigen Zeit erinnert.
            </p>

            <!-- Gradient Border Effect -->
            <div class="absolute inset-0 rounded-xl bg-gradient-to-br from-primary-500/0 to-primary-500/0 group-hover:from-primary-500/10 group-hover:to-secondary-500/10 transition-all duration-300 pointer-events-none"></div>
          </div>
        </div>

        <!-- Feature 2: CSV Import -->
        <div
          ref="feature2"
          class="feature-card group"
          :class="{ 'animate-fade-in-up': isFeature2Visible }"
        >
          <div class="relative bg-white dark:bg-dark-800 rounded-xl p-8 h-full border border-neutral-200 dark:border-dark-700 shadow-soft-lg hover:shadow-soft-xl transition-all duration-300 hover:scale-105 hover:border-secondary-300 dark:hover:border-secondary-600">
            <!-- Icon -->
            <div class="mb-6">
              <div class="w-16 h-16 bg-gradient-to-br from-secondary-100 to-secondary-200 dark:from-secondary-900/30 dark:to-secondary-800/30 rounded-2xl flex items-center justify-center text-4xl group-hover:scale-110 transition-transform duration-300">
                📄
              </div>
            </div>

            <!-- Title -->
            <h3 class="text-2xl font-bold text-neutral-900 dark:text-neutral-50 mb-4">
              Blitzschneller CSV Import
            </h3>

            <!-- Description -->
            <p class="text-neutral-600 dark:text-neutral-400 leading-relaxed">
              Migrieren Sie hunderte Rechnungen in Sekunden. Einfach CSV hochladen und fertig.
            </p>

            <!-- Gradient Border Effect -->
            <div class="absolute inset-0 rounded-xl bg-gradient-to-br from-secondary-500/0 to-secondary-500/0 group-hover:from-secondary-500/10 group-hover:to-success-500/10 transition-all duration-300 pointer-events-none"></div>
          </div>
        </div>

        <!-- Feature 3: Eigener SMTP Server -->
        <div
          ref="feature3"
          class="feature-card group"
          :class="{ 'animate-fade-in-up': isFeature3Visible }"
        >
          <div class="relative bg-white dark:bg-dark-800 rounded-xl p-8 h-full border border-neutral-200 dark:border-dark-700 shadow-soft-lg hover:shadow-soft-xl transition-all duration-300 hover:scale-105 hover:border-success-300 dark:hover:border-success-600">
            <!-- Icon -->
            <div class="mb-6">
              <div class="w-16 h-16 bg-gradient-to-br from-success-100 to-success-200 dark:from-success-900/30 dark:to-success-800/30 rounded-2xl flex items-center justify-center text-4xl group-hover:scale-110 transition-transform duration-300">
                ✉️
              </div>
            </div>

            <!-- Title -->
            <h3 class="text-2xl font-bold text-neutral-900 dark:text-neutral-50 mb-4">
              Ihre E-Mails, Ihre Marke
            </h3>

            <!-- Description -->
            <p class="text-neutral-600 dark:text-neutral-400 leading-relaxed">
              Senden Sie E-Mails über Ihre eigene Domain. Volle Kontrolle, professioneller Auftritt.
            </p>

            <!-- Gradient Border Effect -->
            <div class="absolute inset-0 rounded-xl bg-gradient-to-br from-success-500/0 to-success-500/0 group-hover:from-success-500/10 group-hover:to-primary-500/10 transition-all duration-300 pointer-events-none"></div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'

// Refs for feature cards
const feature1 = ref(null)
const feature2 = ref(null)
const feature3 = ref(null)

// Visibility state
const isFeature1Visible = ref(false)
const isFeature2Visible = ref(false)
const isFeature3Visible = ref(false)

let observer = null

onMounted(() => {
  // Create Intersection Observer
  observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          // Determine which feature card is intersecting
          if (entry.target === feature1.value) {
            setTimeout(() => {
              isFeature1Visible.value = true
            }, 100) // Small delay for staggered animation
          } else if (entry.target === feature2.value) {
            setTimeout(() => {
              isFeature2Visible.value = true
            }, 200) // Staggered delay
          } else if (entry.target === feature3.value) {
            setTimeout(() => {
              isFeature3Visible.value = true
            }, 300) // Staggered delay
          }

          // Stop observing once visible
          observer.unobserve(entry.target)
        }
      })
    },
    {
      threshold: 0.1, // Trigger when 10% of the element is visible
      rootMargin: '0px 0px -50px 0px' // Start animation slightly before element enters viewport
    }
  )

  // Observe all feature cards
  if (feature1.value) observer.observe(feature1.value)
  if (feature2.value) observer.observe(feature2.value)
  if (feature3.value) observer.observe(feature3.value)
})

onUnmounted(() => {
  // Cleanup observer
  if (observer) {
    observer.disconnect()
  }
})
</script>

<style scoped>
/* Fade-in-up animation */
.feature-card {
  opacity: 0;
  transform: translateY(30px);
}

.animate-fade-in-up {
  animation: fadeInUp 0.6s ease-out forwards;
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Dark mode gradient backgrounds */
.dark .bg-gradient-to-br {
  background-image: linear-gradient(to bottom right, var(--tw-gradient-stops));
}

/* Ensure smooth transitions */
.feature-card {
  transition-property: opacity, transform;
  transition-timing-function: ease-out;
}
</style>
