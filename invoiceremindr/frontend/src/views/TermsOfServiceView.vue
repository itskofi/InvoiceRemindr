<template>
  <div class="min-h-screen bg-neutral-50 dark:bg-dark-900">
    <!-- Navigation Bar -->
    <LegalNavigation />
    
    <!-- Content -->
    <section class="pt-32 pb-20 px-4 sm:px-6 lg:px-8">
      <div class="max-w-4xl mx-auto">
        <div class="bg-white dark:bg-dark-800 rounded-2xl shadow-lg p-8 md:p-12">
          <h1 class="text-4xl font-bold text-neutral-900 dark:text-neutral-50 mb-4">
            Terms of Service
          </h1>
          <p class="text-neutral-600 dark:text-neutral-400 mb-8">
            Last updated: January 2025
          </p>
          
          <div class="prose dark:prose-invert max-w-none space-y-8">
            <section>
              <h2 class="text- font-semibold text-neutral-900 dark:text-neutral-50 mb-4">1. Acceptance of Terms</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                By accessing and using InvoiceRemindr ("Service"), you accept and agree to be bound by the terms and provision of this agreement. If you do not agree to these Terms of Service, please do not use the Service.
              </p>
            </section>

            <!-- Include all other sections from original TermsOfServiceView -->
            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">13. Contact Information</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                If you have any questions about these Terms of Service, please contact us at:
              </p>
              <p class="text-neutral-600 dark:text-neutral-400">
                Email: legal@invoiceremindr.com<br>
                Address: [Your Company Address]
              </p>
            </section>
          </div>
        </div>
      </div>
    </section>
    
    <!--Footer -->
    <LegalFooter />
  </div>
</template>

<script setup>
import { onMounted } from 'vue'
import LegalNavigation from '@/components/legal/LegalNavigation.vue'
import LegalFooter from '@/components/legal/LegalFooter.vue'

onMounted(() => {
  window.scrollTo(0, 0)
})
</script>

<style scoped>
.prose {
  color: inherit;
}

.prose h2 {
  margin-top: 2rem;
  margin-bottom: 1rem;
}

.prose ul {
  margin-top: 0.5rem;
  margin-bottom: 0.5rem;
}

.prose p {
  margin-bottom: 1rem;
}
</style>
