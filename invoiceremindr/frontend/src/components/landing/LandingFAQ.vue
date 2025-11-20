<template>
  <section class="py-20 px-4 sm:px-6 lg:px-8 bg-white dark:bg-dark-800">
    <div class="max-w-4xl mx-auto">
      <div class="text-center mb-16" data-animate>
        <h2 class="text-3xl lg:text-4xl font-bold text-neutral-900 dark:text-neutral-50 mb-4">
          Frequently Asked Questions
        </h2>
        <p class="text-lg text-neutral-600 dark:text-neutral-400">
          Everything you need to know about InvoiceRemindr
        </p>
      </div>
      
      <div class="space-y-6">
        <!-- FAQ Item 1 -->
        <Card hoverable class="transition-all duration-300" data-animate>
          <details class="group">
            <summary class="flex items-center justify-between cursor-pointer list-none">
              <h3 class="text-lg font-semibold text-neutral-900 dark:text-neutral-50">
                How does email deliverability work?
              </h3>
              <svg class="w-5 h-5 text-neutral-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
              </svg>
            </summary>
            <p class="mt-4 text-neutral-600 dark:text-neutral-400 leading-relaxed">
              InvoiceRemindr uses your own SMTP settings, giving you full control over email delivery. We support all major email providers (Gmail, Outlook, Mailgun, SendGrid) and provide guidance on setting up SPF, DKIM, and DMARC records to ensure your emails reach clients' inboxes, not spam folders.
            </p>
          </details>
        </Card>

        <!-- FAQ Item 2 -->
        <Card hoverable class="transition-all duration-300" data-animate>
          <details class="group">
            <summary class="flex items-center justify-between cursor-pointer list-none">
              <h3 class="text-lg font-semibold text-neutral-900 dark:text-neutral-50">
                Is my data secure?
              </h3>
              <svg class="w-5 h-5 text-neutral-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
              </svg>
            </summary>
            <p class="mt-4 text-neutral-600 dark:text-neutral-400 leading-relaxed">
              Yes. All data is encrypted in transit and at rest. We follow industry-standard security practices and never share your data with third parties. Your invoice information and client details are stored securely and are only accessible by you.
            </p>
          </details>
        </Card>

        <!-- FAQ Item 3 -->
        <Card hoverable class="transition-all duration-300" data-animate>
          <details class="group">
            <summary class="flex items-center justify-between cursor-pointer list-none">
              <h3 class="text-lg font-semibold text-neutral-900 dark:text-neutral-50">
                Can I cancel anytime?
              </h3>
              <svg class="w-5 h-5 text-neutral-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
              </svg>
            </summary>
            <p class="mt-4 text-neutral-600 dark:text-neutral-400 leading-relaxed">
              Absolutely. There are no long-term contracts or cancellation fees. You can cancel your subscription at any time from your account settings, and you'll retain access until the end of your billing period.
            </p>
          </details>
        </Card>

        <!-- FAQ Item 4 -->
        <Card hoverable class="transition-all duration-300" data-animate>
          <details class="group">
            <summary class="flex items-center justify-between cursor-pointer list-none">
              <h3 class="text-lg font-semibold text-neutral-900 dark:text-neutral-50">
                Do you support my currency?
              </h3>
              <svg class="w-5 h-5 text-neutral-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
              </svg>
            </summary>
            <p class="mt-4 text-neutral-600 dark:text-neutral-400 leading-relaxed">
              InvoiceRemindr supports all major currencies including USD, EUR, GBP, CHF, CAD, JPY, and more. You can set a default currency in your preferences and override it per invoice as needed.
            </p>
          </details>
        </Card>

        <!-- FAQ Item 5 -->
        <Card hoverable class="transition-all duration-300" data-animate>
          <details class="group">
            <summary class="flex items-center justify-between cursor-pointer list-none">
              <h3 class="text-lg font-semibold text-neutral-900 dark:text-neutral-50">
                How do reminders get scheduled?
              </h3>
              <svg class="w-5 h-5 text-neutral-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
              </svg>
            </summary>
            <p class="mt-4 text-neutral-600 dark:text-neutral-400 leading-relaxed">
              You create reminder schedules with custom timing (e.g., 7 days before due, on due date, 3 days after). When you add an invoice and assign it a schedule, reminders are automatically queued based on the invoice due date. You can enable/disable reminders per invoice and send manual reminders anytime.
            </p>
          </details>
        </Card>

        <!-- FAQ Item 6 -->
        <Card hoverable class="transition-all duration-300" data-animate>
          <details class="group">
            <summary class="flex items-center justify-between cursor-pointer list-none">
              <h3 class="text-lg font-semibold text-neutral-900 dark:text-neutral-50">
                What happens during the free trial?
              </h3>
              <svg class="w-5 h-5 text-neutral-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
              </svg>
            </summary>
            <p class="mt-4 text-neutral-600 dark:text-neutral-400 leading-relaxed">
              You get full access to all features during your 30-day free trial. No credit card required to start. Import your invoices, set up schedules, and send reminders. If you decide to continue after the trial, simply choose a plan and add payment information.
            </p>
          </details>
        </Card>
      </div>
    </div>
  </section>
</template>

<script setup>
import Card from '@/components/ui/Card.vue'
</script>
