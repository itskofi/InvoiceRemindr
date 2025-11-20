<template>
  <div class="min-h-screen bg-neutral-50 dark:bg-dark-900">
    <!-- Navigation Bar -->
    <LegalNavigation />
    
    <!-- Content -->
    <section class="pt-32 pb-20 px-4 sm:px-6 lg:px-8">
      <div class="max-w-4xl mx-auto">
        <div class="bg-white dark:bg-dark-800 rounded-2xl shadow-lg p-8 md:p-12">
          <h1 class="text-4xl font-bold text-neutral-900 dark:text-neutral-50 mb-4">
            Imprint
          </h1>
          <p class="text-neutral-600 dark:text-neutral-400 mb-8">
            Legal Information (Impressum)
          </p>
          
          <div class="prose dark:prose-invert max-w-none space-y-8">
            <!-- Company Information -->
            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">Company Information</h2>
              <p class="text-neutral-600 dark:text-neutral-400">
                <strong>Company Name:</strong> InvoiceRemindr GmbH<br>
                <strong>Legal Form:</strong> Limited Liability Company (GmbH)<br>
                <strong>Registration Number:</strong> HRB 12345<br>
                <strong>Register Court:</strong> Amtsgericht [City]<br>
                <strong>VAT ID:</strong> DE123456789
              </p>
            </section>

            <!-- Address -->
            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">Address</h2>
              <p class="text-neutral-600 dark:text-neutral-400">
                InvoiceRemindr GmbH<br>
                [Street Name] [Number]<br>
                [Postal Code] [City]<br>
                Germany
              </p>
            </section>

            <!-- Contact Information -->
            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">Contact</h2>
              <p class="text-neutral-600 dark:text-neutral-400">
                <strong>Email:</strong> <a href="mailto:legal@invoiceremindr.com" class="text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300">legal@invoiceremindr.com</a><br>
                <strong>Phone:</strong> +49 (0) XXX XXXXXXX<br>
                <strong>Website:</strong> <a href="https://invoiceremindr.com" class="text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300">invoiceremindr.com</a>
              </p>
            </section>

            <!-- Managing Directors -->
            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">Managing Directors</h2>
              <p class="text-neutral-600 dark:text-neutral-400">
                [Managing Director Name(s)]
              </p>
            </section>

            <!-- Responsible for Content -->
            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">Responsible for Content</h2>
              <p class="text-neutral-600 dark:text-neutral-400">
                According to § 55 Abs. 2 RStV:<br>
                [Responsible Person Name]<br>
                [Address]
              </p>
            </section>

            <!-- Dispute Resolution -->
            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">Dispute Resolution</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                The European Commission provides a platform for online dispute resolution (ODR): 
                <a href="https://ec.europa.eu/consumers/odr" target="_blank" rel="noopener noreferrer" class="text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300">
                  https://ec.europa.eu/consumers/odr
                </a>
              </p>
              <p class="text-neutral-600 dark:text-neutral-400">
                We are not willing or obliged to participate in dispute resolution proceedings before a consumer arbitration board.
              </p>
            </section>

            <!-- Liability for Content -->
            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">Liability for Content</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                As a service provider, we are responsible for our own content on these pages in accordance with general legislation pursuant to Section 7(1) of the German Telemedia Act (TMG). However, according to Sections 8 to 10 TMG, we are not obligated as a service provider to monitor transmitted or stored third-party information or to investigate circumstances that indicate illegal activity.
              </p>
              <p class="text-neutral-600 dark:text-neutral-400">
                Obligations to remove or block the use of information in accordance with general legislation remain unaffected. However, liability in this regard is only possible from the time of knowledge of a specific legal violation. Upon becoming aware of corresponding legal violations, we will remove this content immediately.
              </p>
            </section>

            <!-- Liability for Links -->
            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">Liability for Links</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                Our website contains links to external third-party websites over whose content we have no influence. Therefore, we cannot assume any liability for this third-party content. The respective provider or operator of the pages is always responsible for the content of the linked pages.
              </p>
              <p class="text-neutral-600 dark:text-neutral-400">
                The linked pages were checked for possible legal violations at the time of linking. Illegal content was not recognizable at the time of linking. However, permanent monitoring of the content of the linked pages is not reasonable without concrete evidence of a legal violation. Upon becoming aware of legal violations, we will remove such links immediately.
              </p>
            </section>

            <!-- Copyright -->
            <section>
              <h2 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50 mb-4">Copyright</h2>
              <p class="text-neutral-600 dark:text-neutral-400 mb-4">
                The content and works created by the site operators on these pages are subject to German copyright law. The reproduction, editing, distribution, and any kind of exploitation outside the limits of copyright require the written consent of the respective author or creator.
              </p>
              <p class="text-neutral-600 dark:text-neutral-400">
                Downloads and copies of this page are only permitted for private, non-commercial use. Insofar as the content on this page was not created by the operator, the copyrights of third parties are respected. In particular, third-party content is marked as such. Should you nevertheless become aware of a copyright infringement, we ask that you notify us accordingly. Upon becoming aware of legal violations, we will remove such content immediately.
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

.prose a {
  text-decoration: underline;
}

.prose p {
  margin-bottom: 1rem;
}
</style>
