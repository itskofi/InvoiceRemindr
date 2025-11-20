<template>
  <nav class="fixed top-0 w-full backdrop-blur-md z-50 transition-all duration-300 bg-white/95 dark:bg-dark-800/95 shadow-soft-lg border-b border-neutral-200 dark:border-dark-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">
        <!-- Logo -->
        <router-link to="/" class="flex items-center space-x-2.5 hover:opacity-90 transition-opacity">
          <div class="w-9 h-9 rounded-lg flex items-center justify-center">
            <img src="/logo-icon.svg?v=5" alt="InvoiceRemindr Logo" class="w-full h-full" />
          </div>
          <span class="text-lg font-bold text-neutral-900 dark:text-neutral-50">InvoiceRemindr</span>
        </router-link>

        <!-- Right Actions -->
        <div class="flex items-center space-x-4">
          <ThemeToggle />
          <router-link to="/register">
            <Button variant="primary" size="md">Start Free Trial</Button>
          </router-link>
        </div>
      </div>
    </div>
  </nav>
</template>

<script setup>
import Button from '@/components/ui/Button.vue'
import ThemeToggle from '@/components/ThemeToggle.vue'
</script>
