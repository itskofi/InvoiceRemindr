<template>
  <div class="min-h-screen bg-neutral-50 dark:bg-dark-900">
    <!-- Navigation Bar -->
    <nav 
      class="fixed top-0 w-full backdrop-blur-md z-50 transition-all duration-300 bg-white/95 dark:bg-dark-800/95 shadow-soft-lg border-b border-neutral-200 dark:border-dark-700">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <!-- Logo -->
          <router-link to="/" class="flex items-center space-x-3 hover:opacity-90 transition-opacity cursor-pointer">
            <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-secondary-600 rounded-xl flex items-center justify-center shadow-glow-sm">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
              </svg>
            </div>
            <span class="text-xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent">
              InvoiceRemindr
            </span>
          </router-link>
          
          <!-- Navigation Links -->
          <div class="flex items-center space-x-4">
            <ThemeToggle />
            <router-link to="/register">
              <Button variant="primary" size="md">Start Free Trial</Button>
            </router-link>
          </div>
        </div>
      </div>
    </nav>
    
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
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">1. Acceptance of Terms</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                By accessing and using InvoiceRemindr ("Service"), you accept and agree to be bound by the terms and provision of this agreement. If you do not agree to these Terms of Service, please do not use the Service.
              </p>
            </section>

            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">2. Description of Service</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                InvoiceRemindr is a cloud-based invoice reminder automation service that helps businesses manage and automate payment reminders. We provide a platform for users to import, track, and manage invoices along with automated reminder scheduling.
              </p>
            </section>

            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">3. User Accounts</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                To use our Service, you must:
              </p>
              <ul class="list-disc list-inside text-neutral-600 dark:text-neutral-400 space-y-2 ml-4">
                <li>Create an account by providing accurate and complete information</li>
                <li>Maintain the security of your account credentials</li>
                <li>Be responsible for all activities that occur under your account</li>
                <li>Notify us immediately of any unauthorized use</li>
              </ul>
            </section>

            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">4. Subscription and Billing</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                Our Service is offered on a subscription basis:
              </p>
              <ul class="list-disc list-inside text-neutral-600 dark:text-neutral-400 space-y-2 ml-4">
                <li>We offer multiple pricing tiers with different features and usage limits</li>
                <li>Subscriptions are billed in advance on a monthly or annual basis</li>
                <li>You may cancel your subscription at any time</li>
                <li>Refunds are processed according to our refund policy</li>
                <li>We reserve the right to modify pricing with 30 days' notice</li>
              </ul>
            </section>

            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">5. Acceptable Use</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                You agree not to:
              </p>
              <ul class="list-disc list-inside text-neutral-600 dark:text-neutral-400 space-y-2 ml-4">
                <li>Use the Service for any illegal purpose or in violation of any laws</li>
                <li>Send spam, bulk messages, or unsolicited communications</li>
                <li>Attempt to gain unauthorized access to our systems or accounts</li>
                <li>Interfere with or disrupt the Service or servers</li>
                <li>Use the Service to collect or transmit any harmful code</li>
                <li>Violate any third-party rights, including intellectual property rights</li>
              </ul>
            </section>

            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">6. Data and Privacy</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                We take data protection seriously. Please review our Privacy Policy to understand how we collect, use, and protect your information. By using the Service, you consent to the collection and use of information in accordance with our Privacy Policy.
              </p>
            </section>

            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">7. Intellectual Property</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                The Service and its original content, features, and functionality are owned by InvoiceRemindr and are protected by international copyright, trademark, and other intellectual property laws. You may not reproduce, distribute, or create derivative works without our express written permission.
              </p>
            </section>

            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">8. Disclaimer of Warranties</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                The Service is provided "as is" and "as available" without any warranties of any kind, either express or implied. We do not warrant that the Service will be uninterrupted, secure, or error-free.
              </p>
            </section>

            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">9. Limitation of Liability</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                To the fullest extent permitted by law, InvoiceRemindr shall not be liable for any indirect, incidental, special, consequential, or punitive damages, or any loss of profits or revenues, whether incurred directly or indirectly, or any loss of data, use, goodwill, or other intangible losses.
              </p>
            </section>

            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">10. Termination</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                We may terminate or suspend your account and access to the Service immediately, without prior notice, for any reason, including breach of these Terms. Upon termination, your right to use the Service will cease immediately.
              </p>
            </section>

            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">11. Changes to Terms</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                We reserve the right to modify these Terms at any time. We will notify users of any material changes via email or through the Service. Your continued use of the Service after such modifications constitutes your acceptance of the updated Terms.
              </p>
            </section>

            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">12. Governing Law</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                These Terms shall be governed by and construed in accordance with the laws of [Your Jurisdiction], without regard to its conflict of law provisions.
              </p>
            </section>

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
    
    <!-- Footer -->
    <footer class="py-12 px-4 sm:px-6 lg:px-8 bg-neutral-900 dark:bg-dark-950 text-neutral-400">
      <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
          <!-- Brand -->
          <div class="col-span-1 md:col-span-2">
            <router-link to="/" class="flex items-center space-x-3 mb-4 hover:opacity-90 transition-opacity cursor-pointer w-fit">
              <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-secondary-600 rounded-xl flex items-center justify-center shadow-glow-sm">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
              </div>
              <span class="text-xl font-bold text-white">InvoiceRemindr</span>
            </router-link>
            <p class="text-neutral-400 max-w-md">
              Automate your invoice reminders and get paid faster. Focus on growing your business, not chasing payments.
            </p>
          </div>
          
          <!-- Quick Links -->
          <div>
            <h4 class="text-white font-semibold mb-4">Product</h4>
            <ul class="space-y-2">
              <li><a href="#features" class="hover:text-primary-400 transition-colors">Features</a></li>
              <li><a href="#pricing" class="hover:text-primary-400 transition-colors">Pricing</a></li>
            </ul>
          </div>
          
          <!-- Account -->
          <div>
            <h4 class="text-white font-semibold mb-4">Legal</h4>
            <ul class="space-y-2">
              <li><router-link to="/privacy-policy" class="hover:text-primary-400 transition-colors">Privacy Policy</router-link></li>
              <li><router-link to="/terms-of-service" class="hover:text-primary-400 transition-colors">Terms of Service</router-link></li>
            </ul>
          </div>
        </div>
        
        <!-- Bottom Bar -->
        <div class="pt-8 border-t border-neutral-800 flex flex-col md:flex-row justify-between items-center">
          <p class="text-sm text-neutral-500">
            © 2025 InvoiceRemindr. All rights reserved.
          </p>
          <div class="flex space-x-6 mt-4 md:mt-0">
            <router-link to="/privacy-policy" class="text-sm hover:text-primary-400 transition-colors">Privacy Policy</router-link>
            <router-link to="/terms-of-service" class="text-sm hover:text-primary-400 transition-colors">Terms of Service</router-link>
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'
import Button from '@/components/ui/Button.vue'
import ThemeToggle from '@/components/ThemeToggle.vue'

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

