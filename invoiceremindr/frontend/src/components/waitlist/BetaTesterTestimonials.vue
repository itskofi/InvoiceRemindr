<template>
  <section class="py-16 px-4 sm:px-6 lg:px-8 bg-white dark:bg-dark-800">
    <div class="max-w-6xl mx-auto">
      <h2 class="text-3xl sm:text-4xl font-bold text-neutral-900 dark:text-neutral-50 mb-12 text-center">
        Was Beta-Tester sagen
      </h2>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Testimonial 1 -->
        <div
          ref="testimonial1"
          class="testimonial-card"
          :class="{ 'animate-fade-in-up': isTestimonial1Visible }"
        >
          <div class="bg-neutral-50 dark:bg-dark-700 rounded-xl p-6 shadow-soft-lg h-full border border-neutral-200 dark:border-dark-600">
            <!-- Quote Icon -->
            <div class="mb-4">
              <svg class="w-8 h-8 text-primary-400 dark:text-primary-500" fill="currentColor" viewBox="0 0 32 32">
                <path d="M9.352 4C4.456 7.456 1 13.12 1 19.36c0 5.088 3.072 8.064 6.624 8.064 3.36 0 5.856-2.688 5.856-5.856 0-3.168-2.208-5.472-5.088-5.472-.576 0-1.344.096-1.536.192.48-3.264 3.552-7.104 6.624-9.024L9.352 4zm16.512 0c-4.8 3.456-8.256 9.12-8.256 15.36 0 5.088 3.072 8.064 6.624 8.064 3.264 0 5.856-2.688 5.856-5.856 0-3.168-2.304-5.472-5.184-5.472-.576 0-1.248.096-1.44.192.48-3.264 3.456-7.104 6.528-9.024L25.864 4z" />
              </svg>
            </div>

            <!-- Quote -->
            <p class="text-neutral-700 dark:text-neutral-300 mb-6 italic leading-relaxed">
              "Endlich eine Lösung, die mir die lästige Arbeit abnimmt. Das Interface ist intuitiv und die Automatisierung spart mir Stunden pro Woche."
            </p>

            <!-- Author -->
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 bg-gradient-to-br from-primary-400 to-secondary-400 rounded-full flex items-center justify-center text-white font-bold">
                M
              </div>
              <div>
                <div class="font-semibold text-neutral-900 dark:text-neutral-50">
                  Maria S.
                </div>
                <div class="text-sm text-neutral-500 dark:text-neutral-400">
                  Freelance Designerin
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial 2 -->
        <div
          ref="testimonial2"
          class="testimonial-card"
          :class="{ 'animate-fade-in-up': isTestimonial2Visible }"
        >
          <div class="bg-neutral-50 dark:bg-dark-700 rounded-xl p-6 shadow-soft-lg h-full border border-neutral-200 dark:border-dark-600">
            <div class="mb-4">
              <svg class="w-8 h-8 text-primary-400 dark:text-primary-500" fill="currentColor" viewBox="0 0 32 32">
                <path d="M9.352 4C4.456 7.456 1 13.12 1 19.36c0 5.088 3.072 8.064 6.624 8.064 3.36 0 5.856-2.688 5.856-5.856 0-3.168-2.208-5.472-5.088-5.472-.576 0-1.344.096-1.536.192.48-3.264 3.552-7.104 6.624-9.024L9.352 4zm16.512 0c-4.8 3.456-8.256 9.12-8.256 15.36 0 5.088 3.072 8.064 6.624 8.064 3.264 0 5.856-2.688 5.856-5.856 0-3.168-2.304-5.472-5.184-5.472-.576 0-1.248.096-1.44.192.48-3.264 3.456-7.104 6.528-9.024L25.864 4z" />
              </svg>
            </div>
            <p class="text-neutral-700 dark:text-neutral-300 mb-6 italic leading-relaxed">
              "Der CSV-Import hat mir den Umzug von meinem alten System unglaublich einfach gemacht. In 5 Minuten waren alle Rechnungen importiert."
            </p>
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 bg-gradient-to-br from-secondary-400 to-success-400 rounded-full flex items-center justify-center text-white font-bold">
                T
              </div>
              <div>
                <div class="font-semibold text-neutral-900 dark:text-neutral-50">
                  Thomas K.
                </div>
                <div class="text-sm text-neutral-500 dark:text-neutral-400">
                  IT-Berater
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial 3 -->
        <div
          ref="testimonial3"
          class="testimonial-card"
          :class="{ 'animate-fade-in-up': isTestimonial3Visible }"
        >
          <div class="bg-neutral-50 dark:bg-dark-700 rounded-xl p-6 shadow-soft-lg h-full border border-neutral-200 dark:border-dark-600">
            <div class="mb-4">
              <svg class="w-8 h-8 text-primary-400 dark:text-primary-500" fill="currentColor" viewBox="0 0 32 32">
                <path d="M9.352 4C4.456 7.456 1 13.12 1 19.36c0 5.088 3.072 8.064 6.624 8.064 3.36 0 5.856-2.688 5.856-5.856 0-3.168-2.208-5.472-5.088-5.472-.576 0-1.344.096-1.536.192.48-3.264 3.552-7.104 6.624-9.024L9.352 4zm16.512 0c-4.8 3.456-8.256 9.12-8.256 15.36 0 5.088 3.072 8.064 6.624 8.064 3.264 0 5.856-2.688 5.856-5.856 0-3.168-2.304-5.472-5.184-5.472-.576 0-1.248.096-1.44.192.48-3.264 3.456-7.104 6.528-9.024L25.864 4z" />
              </svg>
            </div>
            <p class="text-neutral-700 dark:text-neutral-300 mb-6 italic leading-relaxed">
              "Keine Sorgen mehr wegen vergessener Erinnerungen. Das System läuft im Hintergrund und ich kann mich auf mein Kerngeschäft konzentrieren."
            </p>
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 bg-gradient-to-br from-success-400 to-primary-400 rounded-full flex items-center justify-center text-white font-bold">
                L
              </div>
              <div>
                <div class="font-semibold text-neutral-900 dark:text-neutral-50">
                  Lisa M.
                </div>
                <div class="text-sm text-neutral-500 dark:text-neutral-400">
                  Fotografin
                </div>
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

const testimonial1 = ref(null)
const testimonial2 = ref(null)
const testimonial3 = ref(null)

const isTestimonial1Visible = ref(false)
const isTestimonial2Visible = ref(false)
const isTestimonial3Visible = ref(false)

let observer = null

onMounted(() => {
  observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          if (entry.target === testimonial1.value) {
            setTimeout(() => { isTestimonial1Visible.value = true }, 100)
          } else if (entry.target === testimonial2.value) {
            setTimeout(() => { isTestimonial2Visible.value = true }, 200)
          } else if (entry.target === testimonial3.value) {
            setTimeout(() => { isTestimonial3Visible.value = true }, 300)
          }
          observer.unobserve(entry.target)
        }
      })
    },
    { threshold: 0.1, rootMargin: '0px 0px -50px 0px' }
  )

  if (testimonial1.value) observer.observe(testimonial1.value)
  if (testimonial2.value) observer.observe(testimonial2.value)
  if (testimonial3.value) observer.observe(testimonial3.value)
})

onUnmounted(() => {
  if (observer) observer.disconnect()
})
</script>

<style scoped>
.testimonial-card {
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
</style>
