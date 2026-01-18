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
            <span class="bg-gradient-to-r from-primary-600 via-primary-500 to-secondary-600 bg-clip-text text-transparent">
              Nie wieder unbezahlten<br />Rechnungen hinterherrennen.
            </span>
          </h1>
          <p class="text-xl text-neutral-600 dark:text-neutral-400 mb-12 max-w-3xl mx-auto">
            Automatische Zahlungserinnerungen, die funktionieren. Mehr Zeit fuer Ihre Arbeit, weniger Stress mit saeumigen Zahlern.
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
                "Als Freelancer habe ich selbst erlebt, wie frustrierend es ist, offenen Rechnungen hinterherzulaufen. Statt meine Zeit mit der Arbeit zu verbringen, die ich liebe, sass ich am Telefon und schrieb Erinnerungs-E-Mails. InvoiceRemindr ist die Loesung, die ich mir damals gewuenscht haette."
              </blockquote>
              <div class="flex items-center gap-2">
                <span class="font-semibold text-neutral-900 dark:text-neutral-50">Kofi</span>
                <span class="text-neutral-500 dark:text-neutral-400">- Gruender von InvoiceRemindr</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Benefits Section -->
    <section class="py-16 px-4 sm:px-6 lg:px-8 bg-white dark:bg-dark-800">
      <div class="max-w-6xl mx-auto">
        <h2 class="text-3xl sm:text-4xl font-bold text-neutral-900 dark:text-neutral-50 mb-12 text-center">
          Early Access Vorteile
        </h2>
        <EarlyAccessBenefits />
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
import WaitlistForm from '@/components/waitlist/WaitlistForm.vue'
import WaitlistCounter from '@/components/waitlist/WaitlistCounter.vue'
import WaitlistFeatures from '@/components/waitlist/WaitlistFeatures.vue'
import EarlyAccessBenefits from '@/components/waitlist/EarlyAccessBenefits.vue'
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
