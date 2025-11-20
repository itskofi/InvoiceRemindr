<template>
  <section id="pricing" class="py-20 px-4 sm:px-6 lg:px-8 bg-neutral-100 dark:bg-dark-950">
    <div class="max-w-7xl mx-auto">
      <div class="text-center mb-16" data-animate>
        <h2 class="text-3xl lg:text-4xl font-bold text-neutral-900 dark:text-neutral-50 mb-4">
          Simple, transparent pricing
        </h2>
        <p class="text-lg text-neutral-600 dark:text-neutral-400 max-w-2xl mx-auto">
          Choose the plan that's right for your business. All plans include a 30-day free trial.
        </p>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
        <!-- Free Plan -->
        <div class="bg-white dark:bg-dark-800 rounded-lg border-2 border-slate-200 dark:border-dark-700 hover:border-slate-300 dark:hover:border-dark-600 transition-all duration-200" data-animate>
          <div class="p-6">
            <div class="flex items-center justify-between mb-4">
              <h3 class="text-xl font-semibold text-slate-900 dark:text-neutral-50">Free</h3>
            </div>

            <div class="mb-4">
              <div class="text-3xl font-bold text-slate-900 dark:text-neutral-50">
                Free
              </div>
              <div class="text-sm text-slate-600 dark:text-neutral-400 mt-1">
                forever
              </div>
            </div>

            <ul class="space-y-2 mb-6">
              <li class="flex items-start text-sm text-slate-600 dark:text-neutral-400">
                <svg class="w-5 h-5 text-success-500 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Up to 2 invoices per month
              </li>
              <li class="flex items-start text-sm text-slate-600 dark:text-neutral-400">
                <svg class="w-5 h-5 text-success-500 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                1 reminder schedule
              </li>
              <li class="flex items-start text-sm text-slate-600 dark:text-neutral-400">
                <svg class="w-5 h-5 text-success-500 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Basic email templates
              </li>
            </ul>

            <router-link to="/register">
              <button class="w-full px-4 py-2 rounded-lg font-medium transition-colors bg-primary-600 text-white hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                Get Started
              </button>
            </router-link>
          </div>
        </div>

        <!-- Starter Plan -->
        <div class="bg-white dark:bg-dark-800 rounded-lg border-2 border-slate-200 dark:border-dark-700 hover:border-slate-300 dark:hover:border-dark-600 transition-all duration-200" data-animate>
          <div class="p-6">
            <div class="flex items-center justify-between mb-4">
              <h3 class="text-xl font-semibold text-slate-900 dark:text-neutral-50">Starter</h3>
            </div>

            <div class="mb-4">
              <div class="text-2xl font-bold text-slate-900 dark:text-neutral-50">
                Coming Soon
              </div>
              <div class="text-sm text-slate-600 dark:text-neutral-400 mt-1">
                We're launching this plan shortly
              </div>
            </div>

            <ul class="space-y-2 mb-6">
              <li class="flex items-start text-sm text-slate-600 dark:text-neutral-400">
                <svg class="w-5 h-5 text-success-500 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Up to 5&nbsp;invoices per month
              </li>
              <li class="flex items-start text-sm text-slate-600 dark:text-neutral-400">
                <svg class="w-5 h-5 text-success-500 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                5 reminder schedules
              </li>
              <li class="flex items-start text-sm text-slate-600 dark:text-neutral-400">
                <svg class="w-5 h-5 text-success-500 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Custom email templates
              </li>
              <li class="flex items-start text-sm text-slate-600 dark:text-neutral-400">
                <svg class="w-5 h-5 text-success-500 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Email support
              </li>
            </ul>

            <div>
              <button aria-disabled="true" disabled class="w-full px-4 py-2 rounded-lg font-medium bg-neutral-200 dark:bg-dark-700 text-neutral-500 dark:text-neutral-400 cursor-not-allowed">
                Coming Soon
              </button>
            </div>
          </div>
        </div>
        
        <!-- Pro Plan (Popular) -->
        <div class="bg-white dark:bg-dark-800 rounded-lg border-2 border-primary-500 dark:border-primary-400 shadow-lg ring-2 ring-primary-200 dark:ring-primary-800 bg-gradient-to-br from-primary-50/50 to-white dark:from-primary-900/20 dark:to-dark-800 transition-all duration-200 relative" data-animate>
          <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-primary-600 text-white">
              Best Offer
            </span>
          </div>
          
          <div class="p-6 pt-8">
            <div class="flex items-center justify-between mb-4">
              <h3 class="text-xl font-semibold text-slate-900 dark:text-neutral-50">Pro</h3>
            </div>

            <div class="mb-4">
              <div class="text-2xl font-bold text-slate-900 dark:text-neutral-50">
                Coming Soon
              </div>
              <div class="text-sm text-slate-600 dark:text-neutral-400 mt-1">
                We're launching this plan shortly
              </div>
            </div>

            <ul class="space-y-2 mb-6">
              <li class="flex items-start text-sm text-slate-600 dark:text-neutral-400">
                <svg class="w-5 h-5 text-success-500 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <strong>Unlimited</strong>&nbsp;invoices
              </li>
              <li class="flex items-start text-sm text-slate-600 dark:text-neutral-400">
                <svg class="w-5 h-5 text-success-500 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <strong>Unlimited</strong>&nbsp;schedules
              </li>
              <li class="flex items-start text-sm text-slate-600 dark:text-neutral-400">
                <svg class="w-5 h-5 text-success-500 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Custom email templates
              </li>
              <li class="flex items-start text-sm text-slate-600 dark:text-neutral-400">
                <svg class="w-5 h-5 text-success-500 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Priority support
              </li>
              <li class="flex items-start text-sm text-slate-600 dark:text-neutral-400">
                <svg class="w-5 h-5 text-success-500 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                CSV import
              </li>
              <li class="flex items-start text-sm text-slate-600 dark:text-neutral-400">
                <svg class="w-5 h-5 text-success-500 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Analytics dashboard
              </li>
            </ul>

            <div>
              <button aria-disabled="true" disabled class="w-full px-4 py-2 rounded-lg font-medium bg-neutral-200 dark:bg-dark-700 text-neutral-500 dark:text-neutral-400 cursor-not-allowed">
                Coming Soon
              </button>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
</template>

<script setup>
// Static content
</script>
