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

            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">4. How We Share Your Information</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                We do not sell your personal information. We may share your information in the following circumstances:
              </p>
              <ul class="list-disc list-inside text-neutral-600 dark:text-neutral-400 space-y-2 ml-4">
                <li><strong>Email Delivery:</strong> We send emails through your configured SMTP server or our email service provider</li>
                <li><strong>Service Providers:</strong> Third-party companies that perform services on our behalf (hosting, analytics, payment processing)</li>
                <li><strong>Legal Requirements:</strong> When required by law or to protect our rights</li>
                <li><strong>Business Transfers:</strong> In connection with a merger, acquisition, or sale of assets</li>
                <li><strong>With Your Consent:</strong> When you explicitly authorize us to share information</li>
              </ul>
            </section>

            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">5. Data Security</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                We implement appropriate technical and organizational measures to protect your personal information:
              </p>
              <ul class="list-disc list-inside text-neutral-600 dark:text-neutral-400 space-y-2 ml-4">
                <li>Encryption of data in transit using SSL/TLS</li>
                <li>Encryption of data at rest using industry-standard methods</li>
                <li>Regular security assessments and updates</li>
                <li>Access controls and authentication procedures</li>
                <li>Secure data backups</li>
                <li>Employee training on data protection</li>
              </ul>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4 mt-4">
                However, no method of transmission over the Internet or electronic storage is 100% secure. While we strive to use commercially acceptable means to protect your information, we cannot guarantee absolute security.
              </p>
            </section>

            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">6. Data Retention</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                We retain your personal information for as long as necessary to:
              </p>
              <ul class="list-disc list-inside text-neutral-600 dark:text-neutral-400 space-y-2 ml-4">
                <li>Provide you with our Service</li>
                <li>Comply with legal obligations</li>
                <li>Resolve disputes and enforce our agreements</li>
              </ul>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4 mt-4">
                When you delete your account, we will delete or anonymize your personal information, except where we are required to retain it by law or for legitimate business purposes.
              </p>
            </section>

            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">7. Your Rights</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                Depending on your location, you may have the following rights regarding your personal information:
              </p>
              <ul class="list-disc list-inside text-neutral-600 dark:text-neutral-400 space-y-2 ml-4">
                <li><strong>Access:</strong> Request a copy of your personal data</li>
                <li><strong>Correction:</strong> Request correction of inaccurate information</li>
                <li><strong>Deletion:</strong> Request deletion of your personal data</li>
                <li><strong>Portability:</strong> Request a copy of your data in a structured format</li>
                <li><strong>Objection:</strong> Object to processing of your personal data</li>
                <li><strong>Restriction:</strong> Request restriction of processing</li>
                <li><strong>Withdraw Consent:</strong> Withdraw consent for data processing</li>
              </ul>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4 mt-4">
                To exercise these rights, please contact us at privacy@invoiceremindr.com.
              </p>
            </section>

            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">8. Cookies and Tracking Technologies</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                We use cookies and similar tracking technologies to:
              </p>
              <ul class="list-disc list-inside text-neutral-600 dark:text-neutral-400 space-y-2 ml-4">
                <li>Remember your preferences and settings</li>
                <li>Authenticate your account</li>
                <li>Analyze usage patterns and improve our Service</li>
                <li>Provide personalized experiences</li>
              </ul>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4 mt-4">
                You can control cookies through your browser settings. However, disabling cookies may limit your ability to use certain features of our Service.
              </p>
            </section>

            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">9. Children's Privacy</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                Our Service is not intended for children under the age of 18. We do not knowingly collect personal information from children. If you become aware that a child has provided us with personal information, please contact us immediately.
              </p>
            </section>

            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">10. International Data Transfers</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                Your information may be transferred to and processed in countries other than your country of residence. These countries may have different data protection laws. We take appropriate safeguards to ensure that your information receives an adequate level of protection.
              </p>
            </section>

            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">11. Changes to This Privacy Policy</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                We may update this Privacy Policy from time to time. We will notify you of any material changes by:
              </p>
              <ul class="list-disc list-inside text-neutral-600 dark:text-neutral-400 space-y-2 ml-4">
                <li>Posting the new Privacy Policy on this page</li>
                <li>Sending you an email notification</li>
                <li>Displaying a prominent notice in our Service</li>
              </ul>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4 mt-4">
                Your continued use of the Service after such changes constitutes your acceptance of the updated Privacy Policy.
              </p>
            </section>

            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">12. California Privacy Rights</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                If you are a California resident, you have specific privacy rights under the California Consumer Privacy Act (CCPA), including the right to know what personal information we collect and how it's used, the right to delete personal information, and the right to opt-out of the sale of personal information. We do not sell personal information.
              </p>
            </section>

            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">13. GDPR Compliance</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                If you are located in the European Economic Area (EEA), you have additional rights under the General Data Protection Regulation (GDPR). We process your personal data based on:
              </p>
              <ul class="list-disc list-inside text-neutral-600 dark:text-neutral-400 space-y-2 ml-4">
                <li>Contractual necessity (to provide our Service)</li>
                <li>Legitimate interests (to improve our Service)</li>
                <li>Your consent (for marketing communications)</li>
                <li>Legal obligations</li>
              </ul>
            </section>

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

