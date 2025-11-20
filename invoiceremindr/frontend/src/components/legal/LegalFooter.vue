<template>
  <footer class="bg-white dark:bg-dark-800 border-t border-neutral-200 dark:border-dark-700 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
        <!-- Logo & Copyright -->
        <div class="flex items-center space-x-2">
          <div class="w-8 h-8 rounded-lg flex items-center justify-center">
            <img src="/logo-icon.svg?v=5" alt="InvoiceRemindr" class="w-full h-full" />
          </div>
          <span class="text-sm text-neutral-600 dark:text-neutral-400">
            © 2025 InvoiceRemindr. All rights reserved.
          </span>
        </div>

        <!-- Links -->
        <div class="flex items-center space-x-6 text-sm">
          <router-link to="/privacy-policy" class="text-neutral-600 dark:text-neutral-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
            Privacy Policy
          </router-link>
          <router-link to="/terms-of-service" class="text-neutral-600 dark:text-neutral-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
            Terms of Service
          </router-link>
          <router-link to="/imprint" class="text-neutral-600 dark:text-neutral-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
            Imprint
          </router-link>
          <a href="mailto:support@invoiceremindr.com" class="text-neutral-600 dark:text-neutral-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
            Support
          </a>
        </div>
      </div>
    </div>
  </footer>
</template>

<script setup>
</script>
