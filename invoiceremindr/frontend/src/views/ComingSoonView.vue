<template>
  <div class="min-h-screen bg-neutral-50 dark:bg-dark-900">
    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 px-4 sm:px-6 lg:px-8 overflow-hidden">
      <!-- Animated Background -->
      <div class="absolute inset-0 opacity-30 dark:opacity-20">
        <div class="absolute top-20 left-10 w-96 h-96 bg-primary-400 rounded-full mix-blend-multiply filter blur-3xl blob-1"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-secondary-400 rounded-full mix-blend-multiply filter blur-3xl blob-2"></div>
      </div>

      <div class="relative max-w-4xl mx-auto">
        <div class="text-center animate-fade-in-up">
          <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-neutral-900 dark:text-neutral-50 mb-6 leading-tight">
            Bald verfügbar: Die automatische<br />
            <span class="bg-gradient-to-r from-primary-600 via-primary-500 to-secondary-600 bg-clip-text text-transparent">
              Rechnungs-Reminder Lösung
            </span>
          </h1>
          <p class="text-xl text-neutral-600 dark:text-neutral-400 mb-12 max-w-3xl mx-auto">
            Nie wieder unbezahlte Rechnungen. Automatisieren Sie Ihre Zahlungserinnerungen.
          </p>

          <!-- Waitlist Form - Prominent -->
          <div class="max-w-md mx-auto">
            <WaitlistForm />
          </div>
        </div>
      </div>
    </section>

    <!-- Counter Section -->
    <section class="py-12 px-4 sm:px-6 lg:px-8">
      <div class="max-w-4xl mx-auto">
        <WaitlistCounter />
      </div>
    </section>

    <!-- Benefits Section -->
    <section class="py-16 px-4 sm:px-6 lg:px-8 bg-white dark:bg-dark-800">
      <div class="max-w-6xl mx-auto">
        <h2 class="text-3xl sm:text-4xl font-bold text-neutral-900 dark:text-neutral-50 mb-12 text-center">
          Early Access Vorteile
        </h2>
        <EarlyAccessBenefits v-if="hasEarlyAccessBenefits" />
        <div v-else class="grid md:grid-cols-3 gap-8">
          <!-- Fallback benefits if component doesn't exist -->
          <div class="text-center p-6 rounded-lg bg-neutral-50 dark:bg-dark-700">
            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
              <svg class="w-8 h-8 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <h3 class="text-xl font-semibold text-neutral-900 dark:text-neutral-50 mb-2">
              Exklusiver Rabatt
            </h3>
            <p class="text-neutral-600 dark:text-neutral-400">
              50% Rabatt für die ersten 6 Monate als Early Adopter
            </p>
          </div>

          <div class="text-center p-6 rounded-lg bg-neutral-50 dark:bg-dark-700">
            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-secondary-100 dark:bg-secondary-900/30 flex items-center justify-center">
              <svg class="w-8 h-8 text-secondary-600 dark:text-secondary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
              </svg>
            </div>
            <h3 class="text-xl font-semibold text-neutral-900 dark:text-neutral-50 mb-2">
              Prioritärer Support
            </h3>
            <p class="text-neutral-600 dark:text-neutral-400">
              Direkter Zugang zum Entwicklerteam und bevorzugter Support
            </p>
          </div>

          <div class="text-center p-6 rounded-lg bg-neutral-50 dark:bg-dark-700">
            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-accent-100 dark:bg-accent-900/30 flex items-center justify-center">
              <svg class="w-8 h-8 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
              </svg>
            </div>
            <h3 class="text-xl font-semibold text-neutral-900 dark:text-neutral-50 mb-2">
              Mitgestaltung
            </h3>
            <p class="text-neutral-600 dark:text-neutral-400">
              Beeinflussen Sie die Produktentwicklung mit Ihrem Feedback
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 px-4 sm:px-6 lg:px-8">
      <div class="max-w-6xl mx-auto">
        <h2 class="text-3xl sm:text-4xl font-bold text-neutral-900 dark:text-neutral-50 mb-12 text-center">
          Was Sie erwarten können
        </h2>
        <WaitlistFeatures />
      </div>
    </section>

    <!-- Footer -->
    <footer class="py-12 px-4 sm:px-6 lg:px-8 bg-white dark:bg-dark-800 border-t border-neutral-200 dark:border-dark-700">
      <div class="max-w-6xl mx-auto">
        <!-- Footer Links -->
        <div class="flex flex-wrap justify-center gap-6 mb-8">
          <router-link
            to="/privacy"
            class="text-neutral-600 dark:text-neutral-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors"
          >
            Privacy Policy
          </router-link>
          <router-link
            to="/terms"
            class="text-neutral-600 dark:text-neutral-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors"
          >
            Terms of Service
          </router-link>
          <router-link
            to="/imprint"
            class="text-neutral-600 dark:text-neutral-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors"
          >
            Imprint
          </router-link>
        </div>

        <!-- Copyright -->
        <div class="text-center text-neutral-600 dark:text-neutral-400">
          <p>&copy; 2024 InvoiceRemindr. Alle Rechte vorbehalten.</p>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import WaitlistForm from '@/components/waitlist/WaitlistForm.vue'
import WaitlistCounter from '@/components/waitlist/WaitlistCounter.vue'
import WaitlistFeatures from '@/components/waitlist/WaitlistFeatures.vue'

// Conditional import for EarlyAccessBenefits
// If the component exists, import it. Otherwise, use fallback.
let EarlyAccessBenefits = null
try {
  EarlyAccessBenefits = await import('@/components/waitlist/EarlyAccessBenefits.vue')
    .then(module => module.default)
    .catch(() => null)
} catch (e) {
  // Component doesn't exist, use fallback
}

const hasEarlyAccessBenefits = computed(() => EarlyAccessBenefits !== null)
</script>

<style scoped>
.blob-1 {
  animation: blob 7s infinite;
}
.blob-2 {
  animation: blob 7s infinite reverse;
}

@keyframes blob {
  0% { transform: translate(0px, 0px) scale(1); }
  33% { transform: translate(30px, -50px) scale(1.1); }
  66% { transform: translate(-20px, 20px) scale(0.9); }
  100% { transform: translate(0px, 0px) scale(1); }
}

.animate-fade-in-up {
  animation: fadeInUp 0.8s ease-out;
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>
