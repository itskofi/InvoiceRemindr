<template>
  <div class="min-h-screen flex overflow-hidden">
    <!-- Left Side - Brand/Illustration -->
    <AuthIllustration :features="features" />
    
    <!-- Right Side - Forgot Password Form -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 lg:p-12 bg-neutral-50 dark:bg-dark-900 relative">
      <!-- Subtle background pattern -->
      <div class="absolute inset-0 opacity-[0.03] dark:opacity-[0.02]">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 1px 1px, rgb(0 0 0) 1px, transparent 0); background-size: 24px 24px;"></div>
      </div>
      
      <div class="w-full max-w-md animate-fade-in-up relative z-10">
        <!-- Top Bar: Logo + Theme Toggle -->
        <div class="flex items-center justify-between mb-12">
          <!-- Mobile Logo -->
          <router-link to="/" class="flex items-center space-x-2.5 hover:opacity-90 transition-opacity cursor-pointer">
            <div class="w-9 h-9 rounded-lg flex items-center justify-center">
              <img src="/logo-icon.svg" alt="InvoiceRemindr Logo" class="w-full h-full" />
            </div>
            <span class="text-lg font-bold text-neutral-900 dark:text-neutral-50">InvoiceRemindr</span>
          </router-link>
          
          <ThemeToggle />
        </div>
        
        <!-- Header -->
        <div class="text-center mb-8">
          <div class="mb-4">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-primary-100 dark:bg-primary-900/30 rounded-full mb-4">
              <svg class="w-8 h-8 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
              </svg>
            </div>
            <h1 class="text-2xl font-bold text-neutral-900 dark:text-neutral-50 mb-2">
              Forgot your password?
            </h1>
          </div>
          
          <p class="text-neutral-600 dark:text-neutral-400">
            No problem! Enter your email address and we'll send you a link to reset your password.
          </p>
        </div>

        <!-- Form Component -->
        <ForgotPasswordForm />
        
        <!-- Back to Login -->
        <div class="mt-6 text-center">
          <router-link 
            to="/login"
            class="inline-flex items-center text-sm font-medium text-neutral-600 dark:text-neutral-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors"
          >
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to login
          </router-link>
        </div>

        <!-- Trust Signals -->
        <div class="mt-8 space-y-4">
          <!-- Security Badge -->
          <div class="flex items-center justify-center space-x-2 text-xs text-neutral-500 dark:text-neutral-400">
            <svg class="w-4 h-4 text-success-600 dark:text-success-400" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
            </svg>
            <span class="font-medium">Secure password reset</span>
          </div>
          
          <!-- Copyright -->
          <p class="text-center text-xs text-neutral-400 dark:text-neutral-500">
            © 2025 InvoiceRemindr. All rights reserved.
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import ThemeToggle from '@/components/ThemeToggle.vue'
import AuthIllustration from '@/components/auth/AuthIllustration.vue'
import ForgotPasswordForm from '@/components/auth/ForgotPasswordForm.vue'

const features = [
  'Quick and secure process',
  'Email sent within seconds',
  'Link valid for 1 hour',
]
</script>
