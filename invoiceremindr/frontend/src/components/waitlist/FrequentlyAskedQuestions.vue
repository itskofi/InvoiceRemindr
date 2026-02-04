<template>
  <section class="py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto">
      <h2 class="text-3xl sm:text-4xl font-bold text-neutral-900 dark:text-neutral-50 mb-12 text-center">
        Häufig gestellte Fragen
      </h2>

      <div class="space-y-4">
        <!-- FAQ Item 1 -->
        <div class="bg-white dark:bg-dark-800 rounded-xl shadow-soft-lg border border-neutral-200 dark:border-dark-700 overflow-hidden">
          <button
            @click="toggleFaq(0)"
            class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-neutral-50 dark:hover:bg-dark-700 transition-colors"
          >
            <span class="font-semibold text-lg text-neutral-900 dark:text-neutral-50">
              Wann geht InvoiceRemindr live?
            </span>
            <svg
              class="w-5 h-5 text-neutral-500 transition-transform"
              :class="{ 'rotate-180': openFaqs.includes(0) }"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <transition name="expand">
            <div v-if="openFaqs.includes(0)" class="px-6 pb-5">
              <p class="text-neutral-600 dark:text-neutral-400 leading-relaxed">
                Wir planen den offiziellen Launch für <strong>Q2 2026</strong>. Early-Access-Mitglieder erhalten etwa 4 Wochen vor dem öffentlichen Start Zugang zur Beta-Version und können alle Features ausgiebig testen.
              </p>
            </div>
          </transition>
        </div>

        <!-- FAQ Item 2 -->
        <div class="bg-white dark:bg-dark-800 rounded-xl shadow-soft-lg border border-neutral-200 dark:border-dark-700 overflow-hidden">
          <button
            @click="toggleFaq(1)"
            class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-neutral-50 dark:hover:bg-dark-700 transition-colors"
          >
            <span class="font-semibold text-lg text-neutral-900 dark:text-neutral-50">
              Was kostet InvoiceRemindr?
            </span>
            <svg
              class="w-5 h-5 text-neutral-500 transition-transform"
              :class="{ 'rotate-180': openFaqs.includes(1) }"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <transition name="expand">
            <div v-if="openFaqs.includes(1)" class="px-6 pb-5">
              <p class="text-neutral-600 dark:text-neutral-400 leading-relaxed mb-3">
                Die regulären Preise werden zwischen <strong>€9-29/Monat</strong> liegen, abhängig von der Anzahl der Rechnungen und Features.
              </p>
              <p class="text-neutral-600 dark:text-neutral-400 leading-relaxed">
                Als Early-Access-Mitglied sichern Sie sich jedoch <strong>exklusives Founder Pricing</strong> - dauerhaft 30-40% günstiger als der reguläre Preis. Dieses Angebot ist nur für die ersten 500 Mitglieder verfügbar und endet mit dem Launch.
              </p>
            </div>
          </transition>
        </div>

        <!-- FAQ Item 3 -->
        <div class="bg-white dark:bg-dark-800 rounded-xl shadow-soft-lg border border-neutral-200 dark:border-dark-700 overflow-hidden">
          <button
            @click="toggleFaq(2)"
            class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-neutral-50 dark:hover:bg-dark-700 transition-colors"
          >
            <span class="font-semibold text-lg text-neutral-900 dark:text-neutral-50">
              Brauche ich technisches Know-how?
            </span>
            <svg
              class="w-5 h-5 text-neutral-500 transition-transform"
              :class="{ 'rotate-180': openFaqs.includes(2) }"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <transition name="expand">
            <div v-if="openFaqs.includes(2)" class="px-6 pb-5">
              <p class="text-neutral-600 dark:text-neutral-400 leading-relaxed">
                <strong>Absolut nicht!</strong> InvoiceRemindr ist so konzipiert, dass es jeder ohne technische Vorkenntnisse nutzen kann. Einfach CSV hochladen oder manuell Rechnungen eintragen, Reminder-Zeitplan festlegen, fertig. Der Rest läuft vollautomatisch.
              </p>
            </div>
          </transition>
        </div>

        <!-- FAQ Item 4 -->
        <div class="bg-white dark:bg-dark-800 rounded-xl shadow-soft-lg border border-neutral-200 dark:border-dark-700 overflow-hidden">
          <button
            @click="toggleFaq(3)"
            class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-neutral-50 dark:hover:bg-dark-700 transition-colors"
          >
            <span class="font-semibold text-lg text-neutral-900 dark:text-neutral-50">
              Kann ich meine bestehenden Rechnungen importieren?
            </span>
            <svg
              class="w-5 h-5 text-neutral-500 transition-transform"
              :class="{ 'rotate-180': openFaqs.includes(3) }"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <transition name="expand">
            <div v-if="openFaqs.includes(3)" class="px-6 pb-5">
              <p class="text-neutral-600 dark:text-neutral-400 leading-relaxed">
                <strong>Ja, definitiv!</strong> Unser CSV-Import ermöglicht es Ihnen, hunderte oder sogar tausende Rechnungen in wenigen Sekunden zu importieren. Die Migration von Ihrem bisherigen System ist kinderleicht.
              </p>
            </div>
          </transition>
        </div>

        <!-- FAQ Item 5 -->
        <div class="bg-white dark:bg-dark-800 rounded-xl shadow-soft-lg border border-neutral-200 dark:border-dark-700 overflow-hidden">
          <button
            @click="toggleFaq(4)"
            class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-neutral-50 dark:hover:bg-dark-700 transition-colors"
          >
            <span class="font-semibold text-lg text-neutral-900 dark:text-neutral-50">
              Wie unterscheidet sich InvoiceRemindr von anderen Tools?
            </span>
            <svg
              class="w-5 h-5 text-neutral-500 transition-transform"
              :class="{ 'rotate-180': openFaqs.includes(4) }"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <transition name="expand">
            <div v-if="openFaqs.includes(4)" class="px-6 pb-5">
              <p class="text-neutral-600 dark:text-neutral-400 leading-relaxed mb-3">
                Die meisten Rechnungstools sind <strong>vollständige Buchhaltungslösungen</strong>, die viel zu komplex und teuer für Freelancer sind.
              </p>
              <p class="text-neutral-600 dark:text-neutral-400 leading-relaxed">
                InvoiceRemindr konzentriert sich <strong>ausschließlich auf Zahlungserinnerungen</strong> - ein Problem, ein Werkzeug, perfekt gelöst. Keine Buchhaltung, keine Rechnungserstellung, nur automatisierte Erinnerungen. Dadurch sind wir günstiger, einfacher und fokussierter.
              </p>
            </div>
          </transition>
        </div>

        <!-- FAQ Item 6 -->
        <div class="bg-white dark:bg-dark-800 rounded-xl shadow-soft-lg border border-neutral-200 dark:border-dark-700 overflow-hidden">
          <button
            @click="toggleFaq(5)"
            class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-neutral-50 dark:hover:bg-dark-700 transition-colors"
          >
            <span class="font-semibold text-lg text-neutral-900 dark:text-neutral-50">
              Was passiert nach meiner Anmeldung?
            </span>
            <svg
              class="w-5 h-5 text-neutral-500 transition-transform"
              :class="{ 'rotate-180': openFaqs.includes(5) }"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <transition name="expand">
            <div v-if="openFaqs.includes(5)" class="px-6 pb-5">
              <p class="text-neutral-600 dark:text-neutral-400 leading-relaxed">
                Sie erhalten regelmäßige Updates zum Entwicklungsfortschritt und werden <strong>4 Wochen vor dem Launch</strong> per E-Mail benachrichtigt. Als Early-Access-Mitglied können Sie dann sofort loslegen und von exklusiven Gründervorteilen profitieren - ohne weitere Verpflichtungen.
              </p>
            </div>
          </transition>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref } from 'vue'

const openFaqs = ref([])

const toggleFaq = (index) => {
  const position = openFaqs.value.indexOf(index)
  if (position > -1) {
    openFaqs.value.splice(position, 1)
  } else {
    openFaqs.value.push(index)
  }
}
</script>

<style scoped>
.expand-enter-active,
.expand-leave-active {
  transition: all 0.3s ease-out;
  overflow: hidden;
}

.expand-enter-from,
.expand-leave-to {
  opacity: 0;
  max-height: 0;
}

.expand-enter-to,
.expand-leave-from {
  opacity: 1;
  max-height: 500px;
}
</style>
