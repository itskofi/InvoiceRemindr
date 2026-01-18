<template>
  <section class="py-20 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto">
      <!-- Section Header -->
      <div class="text-center mb-12">
        <h2 class="text-3xl lg:text-4xl font-bold text-neutral-900 dark:text-neutral-50 mb-4">
          Early Adopter Vorteile
        </h2>
        <p class="text-lg text-neutral-600 dark:text-neutral-400 max-w-2xl mx-auto">
          Seien Sie von Anfang an dabei und profitieren Sie von exklusiven Vorteilen.
        </p>
      </div>

      <!-- Benefits List -->
      <div class="space-y-6">
        <!-- Benefit 1: Founder Pricing (HAUPTVORTEIL - hervorgehoben) -->
        <div
          ref="benefit1"
          class="benefit-card group"
          :class="{ 'animate-fade-in-up': isBenefit1Visible }"
        >
          <div class="relative bg-gradient-to-r from-primary-500 to-primary-600 dark:from-primary-600 dark:to-primary-700 rounded-2xl p-8 shadow-glow-lg transform hover:scale-[1.02] transition-all duration-300">
            <!-- Gradient overlay -->
            <div class="absolute inset-0 rounded-2xl bg-gradient-to-br from-white/10 to-transparent pointer-events-none"></div>

            <div class="relative flex items-start gap-6">
              <!-- Checkmark Icon -->
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-white dark:bg-white rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                  <svg class="w-7 h-7 text-primary-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                  </svg>
                </div>
              </div>

              <!-- Content -->
              <div class="flex-1">
                <div class="flex items-center gap-3 mb-2">
                  <h3 class="text-2xl font-bold text-white">
                    Exklusives Founder Pricing
                  </h3>
                  <!-- Highlight Badge -->
                  <span class="px-3 py-1 bg-white/20 backdrop-blur-sm text-white text-xs font-semibold rounded-full border border-white/30">
                    BEGRENZT
                  </span>
                </div>
                <p class="text-white/90 text-lg leading-relaxed">
                  Sichern Sie sich dauerhaft guenstigere Konditionen als Gruendungsmitglied - dieses Angebot gibt es nur einmal
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- Benefit 2: Priority Support -->
        <div
          ref="benefit2"
          class="benefit-card group"
          :class="{ 'animate-fade-in-up': isBenefit2Visible }"
        >
          <div class="relative bg-white dark:bg-dark-800 rounded-xl p-6 border border-neutral-200 dark:border-dark-700 shadow-soft-lg hover:shadow-soft-xl hover:border-success-300 dark:hover:border-success-600 transition-all duration-300">
            <div class="flex items-start gap-5">
              <!-- Checkmark Icon -->
              <div class="flex-shrink-0">
                <div class="w-10 h-10 bg-success-100 dark:bg-success-900/30 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                  <svg class="w-6 h-6 text-success-600 dark:text-success-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                  </svg>
                </div>
              </div>

              <!-- Content -->
              <div class="flex-1">
                <h3 class="text-xl font-bold text-neutral-900 dark:text-neutral-50 mb-2">
                  Priority Support
                </h3>
                <p class="text-neutral-600 dark:text-neutral-400 leading-relaxed">
                  Bevorzugter Support während der Beta-Phase - Ihre Fragen werden vorrangig beantwortet
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- Benefit 3: Einfluss auf die Roadmap -->
        <div
          ref="benefit3"
          class="benefit-card group"
          :class="{ 'animate-fade-in-up': isBenefit3Visible }"
        >
          <div class="relative bg-white dark:bg-dark-800 rounded-xl p-6 border border-neutral-200 dark:border-dark-700 shadow-soft-lg hover:shadow-soft-xl hover:border-secondary-300 dark:hover:border-secondary-600 transition-all duration-300">
            <div class="flex items-start gap-5">
              <!-- Checkmark Icon -->
              <div class="flex-shrink-0">
                <div class="w-10 h-10 bg-success-100 dark:bg-success-900/30 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                  <svg class="w-6 h-6 text-success-600 dark:text-success-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                  </svg>
                </div>
              </div>

              <!-- Content -->
              <div class="flex-1">
                <h3 class="text-xl font-bold text-neutral-900 dark:text-neutral-50 mb-2">
                  Einfluss auf die Roadmap
                </h3>
                <p class="text-neutral-600 dark:text-neutral-400 leading-relaxed">
                  Ihre Wünsche und Feedback fließen direkt in die Entwicklung ein - gestalten Sie die Zukunft von InvoiceRemindr mit
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- Benefit 4: Lifetime Founder Badge -->
        <div
          ref="benefit4"
          class="benefit-card group"
          :class="{ 'animate-fade-in-up': isBenefit4Visible }"
        >
          <div class="relative bg-white dark:bg-dark-800 rounded-xl p-6 border border-neutral-200 dark:border-dark-700 shadow-soft-lg hover:shadow-soft-xl hover:border-warning-300 dark:hover:border-warning-600 transition-all duration-300">
            <div class="flex items-start gap-5">
              <!-- Checkmark Icon -->
              <div class="flex-shrink-0">
                <div class="w-10 h-10 bg-success-100 dark:bg-success-900/30 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                  <svg class="w-6 h-6 text-success-600 dark:text-success-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                  </svg>
                </div>
              </div>

              <!-- Content -->
              <div class="flex-1">
                <div class="flex items-center gap-3 mb-2">
                  <h3 class="text-xl font-bold text-neutral-900 dark:text-neutral-50">
                    Lifetime Founder Badge
                  </h3>
                  <!-- Badge Icon -->
                  <span class="inline-flex items-center px-2.5 py-1 bg-warning-100 dark:bg-warning-900/30 text-warning-700 dark:text-warning-300 text-xs font-semibold rounded-full">
                    <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                    Founder
                  </span>
                </div>
                <p class="text-neutral-600 dark:text-neutral-400 leading-relaxed">
                  Exklusives Abzeichen als Gründungsmitglied - für immer sichtbar in Ihrem Account
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'

// Refs for benefit cards
const benefit1 = ref(null)
const benefit2 = ref(null)
const benefit3 = ref(null)
const benefit4 = ref(null)

// Visibility state
const isBenefit1Visible = ref(false)
const isBenefit2Visible = ref(false)
const isBenefit3Visible = ref(false)
const isBenefit4Visible = ref(false)

let observer = null

onMounted(() => {
  // Create Intersection Observer
  observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          // Determine which benefit card is intersecting
          if (entry.target === benefit1.value) {
            setTimeout(() => {
              isBenefit1Visible.value = true
            }, 100) // Small delay for staggered animation
          } else if (entry.target === benefit2.value) {
            setTimeout(() => {
              isBenefit2Visible.value = true
            }, 200) // Staggered delay
          } else if (entry.target === benefit3.value) {
            setTimeout(() => {
              isBenefit3Visible.value = true
            }, 300) // Staggered delay
          } else if (entry.target === benefit4.value) {
            setTimeout(() => {
              isBenefit4Visible.value = true
            }, 400) // Staggered delay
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

  // Observe all benefit cards
  if (benefit1.value) observer.observe(benefit1.value)
  if (benefit2.value) observer.observe(benefit2.value)
  if (benefit3.value) observer.observe(benefit3.value)
  if (benefit4.value) observer.observe(benefit4.value)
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
.benefit-card {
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

/* Ensure smooth transitions */
.benefit-card {
  transition-property: opacity, transform;
  transition-timing-function: ease-out;
}

/* Glow effect for the main benefit card */
.shadow-glow-lg {
  box-shadow: 0 10px 40px -10px rgba(var(--primary-500), 0.3), 0 0 40px -10px rgba(var(--primary-500), 0.2);
}

.dark .shadow-glow-lg {
  box-shadow: 0 10px 40px -10px rgba(var(--primary-600), 0.4), 0 0 40px -10px rgba(var(--primary-600), 0.3);
}
</style>
