<template>
  <div class="min-h-screen bg-neutral-50 dark:bg-dark-900 relative">
    <!-- Sticky Mobile CTA -->
    <transition name="slide-up">
      <div
        v-if="showStickyMobileCTA"
        class="fixed bottom-0 left-0 right-0 z-50 bg-white dark:bg-dark-800 border-t border-neutral-200 dark:border-dark-700 shadow-2xl p-4 md:hidden"
      >
        <button
          @click="scrollToForm"
          class="w-full bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white font-bold py-4 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 active:scale-95"
        >
          Jetzt frühen Zugang sichern 🚀
        </button>
      </div>
    </transition>

    <!-- Urgency Banner -->
    <UrgencyBanner />

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 px-4 sm:px-6 lg:px-8 overflow-hidden">
      <!-- Animated Background -->
      <div class="absolute inset-0 opacity-30 dark:opacity-20">
        <div class="absolute top-20 left-10 w-96 h-96 bg-primary-400 rounded-full mix-blend-multiply filter blur-3xl blob-1"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-secondary-400 rounded-full mix-blend-multiply filter blur-3xl blob-2"></div>
      </div>

      <div class="relative max-w-4xl mx-auto">
        <div class="text-center animate-fade-in-up">
          <!-- Trust Badge über Headline -->
          <div class="inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-dark-800 rounded-full shadow-soft-lg mb-6 border border-neutral-200 dark:border-dark-700">
            <svg class="w-5 h-5 text-success-500" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
            <span class="text-sm font-medium text-neutral-700 dark:text-neutral-300">
              Bereits über <span class="font-bold text-primary-600">{{ waitlistCount }}</span> Freelancer warten
            </span>
          </div>

          <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-neutral-900 dark:text-neutral-50 mb-6 leading-tight">
            <span class="bg-gradient-to-r from-primary-600 via-primary-500 to-secondary-600 bg-clip-text text-transparent">
              Nie wieder unbezahlten<br />Rechnungen hinterherrennen
            </span>
          </h1>

          <!-- Erweiterte Subheadline -->
          <p class="text-xl text-neutral-600 dark:text-neutral-400 mb-8 max-w-3xl mx-auto">
            Automatische Zahlungserinnerungen, die funktionieren.
            <span class="font-semibold text-neutral-700 dark:text-neutral-300">
              Sparen Sie bis zu 5 Stunden pro Woche
            </span>
            und erhöhen Sie Ihre Zahlungsquote um durchschnittlich 30%.
          </p>

          <!-- Problem/Solution Cards -->
          <div class="max-w-2xl mx-auto mb-12 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Problem -->
            <div class="bg-danger-50 dark:bg-danger-900/20 rounded-xl p-4 border border-danger-200 dark:border-danger-800">
              <div class="flex items-start gap-3">
                <div class="flex-shrink-0 mt-1">
                  <svg class="w-5 h-5 text-danger-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </div>
                <div class="text-left">
                  <div class="font-semibold text-danger-900 dark:text-danger-100 mb-1">Vorher</div>
                  <div class="text-sm text-danger-700 dark:text-danger-300">
                    Manuell E-Mails schreiben, Termine vergessen, säumige Zahler übersehen
                  </div>
                </div>
              </div>
            </div>

            <!-- Solution -->
            <div class="bg-success-50 dark:bg-success-900/20 rounded-xl p-4 border border-success-200 dark:border-success-800">
              <div class="flex items-start gap-3">
                <div class="flex-shrink-0 mt-1">
                  <svg class="w-5 h-5 text-success-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                </div>
                <div class="text-left">
                  <div class="font-semibold text-success-900 dark:text-success-100 mb-1">Nachher</div>
                  <div class="text-sm text-success-700 dark:text-success-300">
                    100% automatisiert, zeitzonenbasiert, professionell - mehr Zeit für Ihre Arbeit
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Waitlist Form - Prominent -->
          <div class="max-w-md mx-auto">
            <WaitlistForm />
          </div>

          <!-- Trust Indicators unter dem Formular -->
          <div class="flex flex-wrap items-center justify-center gap-6 mt-8 text-sm text-neutral-600 dark:text-neutral-400">
            <div class="flex items-center gap-2">
              <svg class="w-5 h-5 text-success-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
              </svg>
              <span>Keine Kreditkarte erforderlich</span>
            </div>
            <div class="flex items-center gap-2">
              <svg class="w-5 h-5 text-success-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
              </svg>
              <span>Exklusive Founder Vorteile</span>
            </div>
            <div class="flex items-center gap-2">
              <svg class="w-5 h-5 text-success-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
              </svg>
              <span>Jederzeit kündbar</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Social Proof Bar -->
    <SocialProofBar />

    <!-- Founder Story Section -->
    <section class="py-12 px-4 sm:px-6 lg:px-8">
      <div class="max-w-3xl mx-auto">
        <div class="bg-white dark:bg-dark-800 rounded-2xl p-8 shadow-soft-lg border border-neutral-200 dark:border-dark-700">
          <div class="flex flex-col sm:flex-row items-start gap-6">
            <!-- Founder Avatar Placeholder -->
            <div class="flex-shrink-0">
              <div class="w-16 h-16 bg-gradient-to-br from-primary-500 to-secondary-500 rounded-full flex items-center justify-center text-white text-2xl font-bold shadow-lg">
                K
              </div>
            </div>
            <!-- Story Content -->
            <div class="flex-1">
              <blockquote class="text-lg text-neutral-700 dark:text-neutral-300 leading-relaxed italic mb-4">
                "Als Freelancer habe ich selbst erlebt, wie frustrierend es ist, offenen Rechnungen hinterherzulaufen. Statt meine Zeit mit der Arbeit zu verbringen, die ich liebe, saß ich am Telefon und schrieb Erinnerungs-E-Mails. InvoiceRemindr ist die Lösung, die ich mir damals gewünscht hätte."
              </blockquote>
              <div class="flex items-center gap-2">
                <!-- <span class="font-semibold text-neutral-900 dark:text-neutral-50">Kofi</span> -->
                <span class="text-neutral-500 dark:text-neutral-400">Gründer von InvoiceRemindr</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Counter Section
    <section class="py-12 px-4 sm:px-6 lg:px-8">
      <div class="max-w-4xl mx-auto">
        <WaitlistCounter />
      </div>
    </section>
    -->

    <!-- How It Works Section -->
    <HowItWorks />

    <!-- Features Section 
    <section class="py-16 px-4 sm:px-6 lg:px-8">
      <div class="max-w-6xl mx-auto">
        <h2 class="text-3xl sm:text-4xl font-bold text-neutral-900 dark:text-neutral-50 mb-12 text-center">
          Was Sie erwarten können
        </h2>
        <WaitlistFeatures />
      </div>
    </section>
    -->
    <!-- Testimonials Section -->
    <BetaTesterTestimonials />

    <!-- Benefits Section 
    <section class="py-16 px-4 sm:px-6 lg:px-8 bg-white dark:bg-dark-800">
      <div class="max-w-6xl mx-auto">
        <h2 class="text-3xl sm:text-4xl font-bold text-neutral-900 dark:text-neutral-50 mb-12 text-center">
          Early Access Vorteile
        </h2>
        <EarlyAccessBenefits />
      </div>
    </section>
    -->

    <!-- FAQ Section -->
    <FrequentlyAskedQuestions />

    <!-- Final CTA Section -->
    <FinalCTA />

    <!-- Footer -->
    <footer class="py-12 px-4 sm:px-6 lg:px-8 bg-white dark:bg-dark-800 border-t border-neutral-200 dark:border-dark-700">
      <div class="max-w-6xl mx-auto">
        <!-- Footer Links -->
        <div class="flex flex-wrap justify-center gap-6 mb-8">
          <router-link
            to="/privacy-policy"
            class="text-neutral-600 dark:text-neutral-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors"
          >
            Privacy Policy
          </router-link>
          <router-link
            to="/terms-of-service"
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
import { ref, onMounted, onUnmounted, defineAsyncComponent } from 'vue'
// Eager loaded (above-fold)
import WaitlistForm from '@/components/waitlist/WaitlistForm.vue'
import WaitlistCounter from '@/components/waitlist/WaitlistCounter.vue'
import api from '@/services/api'

// Lazy loaded (below-fold)
const UrgencyBanner = defineAsyncComponent(() => import('@/components/waitlist/UrgencyBanner.vue'))
const SocialProofBar = defineAsyncComponent(() => import('@/components/waitlist/SocialProofBar.vue'))
const HowItWorks = defineAsyncComponent(() => import('@/components/waitlist/HowItWorks.vue'))
const WaitlistFeatures = defineAsyncComponent(() => import('@/components/waitlist/WaitlistFeatures.vue'))
const BetaTesterTestimonials = defineAsyncComponent(() => import('@/components/waitlist/BetaTesterTestimonials.vue'))
const EarlyAccessBenefits = defineAsyncComponent(() => import('@/components/waitlist/EarlyAccessBenefits.vue'))
const FrequentlyAskedQuestions = defineAsyncComponent(() => import('@/components/waitlist/FrequentlyAskedQuestions.vue'))
const FinalCTA = defineAsyncComponent(() => import('@/components/waitlist/FinalCTA.vue'))

const showStickyMobileCTA = ref(false)
const waitlistCount = ref(0)

const handleScroll = () => {
  // Zeige Sticky CTA wenn User mehr als 300px gescrollt hat
  showStickyMobileCTA.value = window.scrollY > 300
}

const scrollToForm = () => {
  const formElement = document.querySelector('[data-waitlist-form]')
  if (formElement) {
    formElement.scrollIntoView({ behavior: 'smooth', block: 'center' })
  }
}

onMounted(async () => {
  window.addEventListener('scroll', handleScroll, { passive: true })

  // Fetch waitlist count for Hero Section
  try {
    const response = await api.get('/early-access/count')
    waitlistCount.value = response.data.count || 100
  } catch (err) {
    waitlistCount.value = 100
  }
})

onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll)
})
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

/* Slide-up animation for sticky mobile CTA */
.slide-up-enter-active,
.slide-up-leave-active {
  transition: transform 0.3s ease-out;
}

.slide-up-enter-from,
.slide-up-leave-to {
  transform: translateY(100%);
}
</style>
