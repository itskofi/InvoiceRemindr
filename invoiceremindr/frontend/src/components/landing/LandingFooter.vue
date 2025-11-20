<template>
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
          <h4 class="text-white font-semibold mb-4">Account</h4>
          <ul class="space-y-2">
            <li><router-link to="/login" class="hover:text-primary-400 transition-colors">Sign In</router-link></li>
            <li><router-link to="/register" class="hover:text-primary-400 transition-colors">Sign Up</router-link></li>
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
</template>

<script setup>
// Static content
</script>
