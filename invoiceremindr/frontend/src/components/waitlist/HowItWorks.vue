<template>
  <section class="py-20 px-4 sm:px-6 lg:px-8 bg-gradient-to-b from-white to-neutral-50 dark:from-dark-900 dark:to-dark-800">
    <div class="max-w-6xl mx-auto">
      <div class="text-center mb-16">
        <h2 class="text-3xl sm:text-4xl font-bold text-neutral-900 dark:text-neutral-50 mb-4">
          So einfach geht's
        </h2>
        <p class="text-lg text-neutral-600 dark:text-neutral-400 max-w-2xl mx-auto">
          In 3 Schritten zu automatisierten Zahlungserinnerungen
        </p>
      </div>

      <div class="relative">
        <!-- Connection Line (hidden on mobile) -->
        <div class="hidden md:block absolute top-24 left-0 right-0 h-0.5 bg-gradient-to-r from-primary-300 via-secondary-300 to-success-300 dark:from-primary-700 dark:via-secondary-700 dark:to-success-700" style="width: calc(100% - 160px); left: 80px;"></div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 md:gap-8 relative">
          <!-- Step 1 -->
          <div class="text-center">
            <!-- Step Number Circle -->
            <div class="relative inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-primary-500 to-primary-600 dark:from-primary-600 dark:to-primary-700 rounded-full shadow-lg mb-6 mx-auto">
              <span class="text-3xl font-bold text-white">1</span>
              <!-- Glow effect -->
              <div class="absolute inset-0 rounded-full bg-primary-400 opacity-30 blur-xl animate-pulse"></div>
            </div>

            <!-- Icon -->
            <div class="mb-4">
              <div class="inline-flex w-16 h-16 items-center justify-center bg-primary-100 dark:bg-primary-900/30 rounded-2xl text-4xl">
                📤
              </div>
            </div>

            <!-- Content -->
            <h3 class="text-xl font-bold text-neutral-900 dark:text-neutral-50 mb-3">
              Rechnungen importieren
            </h3>
            <p class="text-neutral-600 dark:text-neutral-400 leading-relaxed">
              CSV hochladen oder manuell eingeben - in Sekunden sind hunderte Rechnungen im System
            </p>
          </div>

          <!-- Step 2 -->
          <div class="text-center">
            <div class="relative inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-secondary-500 to-secondary-600 dark:from-secondary-600 dark:to-secondary-700 rounded-full shadow-lg mb-6 mx-auto">
              <span class="text-3xl font-bold text-white">2</span>
              <div class="absolute inset-0 rounded-full bg-secondary-400 opacity-30 blur-xl animate-pulse"></div>
            </div>

            <div class="mb-4">
              <div class="inline-flex w-16 h-16 items-center justify-center bg-secondary-100 dark:bg-secondary-900/30 rounded-2xl text-4xl">
                ⚙️
              </div>
            </div>

            <h3 class="text-xl font-bold text-neutral-900 dark:text-neutral-50 mb-3">
              Zeitplan festlegen
            </h3>
            <p class="text-neutral-600 dark:text-neutral-400 leading-relaxed">
              Definieren Sie wann Erinnerungen gesendet werden - z.B. 7 Tage vor, am und 3 Tage nach Fälligkeit
            </p>
          </div>

          <!-- Step 3 -->
          <div class="text-center">
            <div class="relative inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-success-500 to-success-600 dark:from-success-600 dark:to-success-700 rounded-full shadow-lg mb-6 mx-auto">
              <span class="text-3xl font-bold text-white">3</span>
              <div class="absolute inset-0 rounded-full bg-success-400 opacity-30 blur-xl animate-pulse"></div>
            </div>

            <div class="mb-4">
              <div class="inline-flex w-16 h-16 items-center justify-center bg-success-100 dark:bg-success-900/30 rounded-2xl text-4xl">
                ✨
              </div>
            </div>

            <h3 class="text-xl font-bold text-neutral-900 dark:text-neutral-50 mb-3">
              Zurücklehnen
            </h3>
            <p class="text-neutral-600 dark:text-neutral-400 leading-relaxed">
              InvoiceRemindr sendet automatisch professionelle Erinnerungen - Sie konzentrieren sich auf Ihre Arbeit
            </p>
          </div>
        </div>
      </div>

      <!-- CTA nach How It Works -->
      <div class="text-center mt-16">
        <p class="text-lg text-neutral-700 dark:text-neutral-300 mb-6 font-semibold">
          Klingt gut? Sichern Sie sich jetzt Ihren Platz!
        </p>
        <button
          @click="scrollToForm"
          class="bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white font-bold py-4 px-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 active:scale-95"
        >
          Jetzt zur Warteliste 🚀
        </button>
      </div>
    </div>
  </section>
</template>

<script setup>
const scrollToForm = () => {
  const formElement = document.querySelector('[data-waitlist-form]')
  if (formElement) {
    formElement.scrollIntoView({ behavior: 'smooth', block: 'center' })
  }
}
</script>
