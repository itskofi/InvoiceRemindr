<template>
  <div class="min-h-screen bg-neutral-50 dark:bg-dark-900">
    <!-- Navigation Bar -->
    <LegalNavigation />
    
    <!-- Content -->
    <section class="pt-32 pb-20 px-4 sm:px-6 lg:px-8">
      <div class="max-w-4xl mx-auto">
        <div class="bg-white dark:bg-dark-800 rounded-2xl shadow-lg p-8 md:p-12">
          <h1 class="text-4xl font-bold text-neutral-900 dark:text-neutral-50 mb-4">
            Privacy Policy
          </h1>
          <p class="text-neutral-600 dark:text-neutral-400 mb-8">
            Last updated: January 2025
          </p>
          
          <div class="prose dark:prose-invert max-w-none space-y-8">
            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">1. Introduction</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                InvoiceRemindr ("we," "our," or "us") is committed to protecting your privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use our Service.
              </p>
            </section>

            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">2. Information We Collect</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                We collect information that you provide directly to us:
              </p>
              <ul class="list-disc list-inside text-neutral-600 dark:text-neutral-400 space-y-2 ml-4">
                <li><strong>Account Information:</strong> Name, email address, password, and company details</li>
                <li><strong>Invoice Data:</strong> Invoice numbers, amounts, due dates, client information, and payment status</li>
                <li><strong>Client Information:</strong> Names, email addresses, and contact details</li>
                <li><strong>Payment Information:</strong> Billing address and payment method details (processed securely through third-party providers)</li>
                <li><strong>Usage Data:</strong> How you interact with our Service, including features used and settings preferences</li>
                <li><strong>Communication Data:</strong> Customer support communications and feedback</li>
              </ul>
            </section>

            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">3. How We Use Your Information</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                We use the collected information for the following purposes:
              </p>
              <ul class="list-disc list-inside text-neutral-600 dark:text-neutral-400 space-y-2 ml-4">
                <li>To provide, maintain, and improve our Service</li>
                <li>To process your transactions and manage your subscription</li>
                <li>To send automated invoice reminders on your behalf</li>
                <li>To notify you about changes to our Service</li>
                <li>To provide customer support and respond to your inquiries</li>
                <li>To monitor and analyze usage patterns and trends</li>
                <li>To detect, prevent, and address technical issues</li>
                <li>To send you marketing communications (with your consent)</li>
                <li>To comply with legal obligations</li>
              </ul>
            </section>

            <!-- Additional sections truncated for brevity - include all sections from original -->
            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">14. Contact Us</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                If you have any questions or concerns about this Privacy Policy or our data practices, please contact us at:
              </p>
              <p class="text-neutral-600 dark:text-neutral-400">
                Email: privacy@invoiceremindr.com<br>
                Address: [Your Company Address]
              </p>
            </section>
          </div>
        </div>
      </div>
    </section>
    
    <!-- Footer -->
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
