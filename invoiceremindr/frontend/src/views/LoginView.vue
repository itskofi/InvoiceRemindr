<template>
  <div class="min-h-screen flex overflow-hidden">
    <!-- Left Side - Auth Illustration -->
    <AuthIllustration
      title="Never forget a"
      titleHighlight="payment again"
      subtitle="Automate your invoice reminders and get paid faster. Simple, efficient, and powerful."
      :benefits="features"
      gradientFrom="from-primary-500"
      gradientVia="via-primary-600"
      gradientTo="to-secondary-600"
    />
    
    <!-- Right Side - Login Form -->
    <div class="w-full lg:w-[55%] flex items-center justify-center p-8 lg:p-12 bg-neutral-50 dark:bg-dark-900 relative">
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
              <img src="/logo-icon.svg?v=5" alt="InvoiceRemindr Logo" class="w-full h-full" />
            </div>
            <span class="text-lg font-bold text-neutral-900 dark:text-neutral-50">InvoiceRemindr</span>
          </router-link>
          
          <ThemeToggle />
        </div>
        
        <!-- Login Form Component -->
        <LoginForm
          :form="form"
          :error="error"
          :show-verification-notice="showVerificationNotice"
          :is-loading="authStore.isLoading"
          @update:form="form = $event"
          @submit="handleLogin"
        />
        
        <!-- Trust Signals -->
        <div class="mt-8 space-y-4">
          <!-- Security Badge -->
          <div class="flex items-center justify-center space-x-2 text-xs text-neutral-500 dark:text-neutral-400">
            <svg class="w-4 h-4 text-success-600 dark:text-success-400" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
            </svg>
            <span class="font-medium">Secure & encrypted login</span>
          </div>
          
          <!-- Footer Links -->
          <div class="flex items-center justify-center space-x-4 text-xs">
            <router-link to="/privacy-policy" class="text-neutral-600 dark:text-neutral-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors font-medium">
              Privacy Policy
            </router-link>
            <span class="text-neutral-300 dark:text-neutral-700">•</span>
            <router-link to="/terms-of-service" class="text-neutral-600 dark:text-neutral-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors font-medium">
              Terms of Service
            </router-link>
            <span class="text-neutral-300 dark:text-neutral-700">•</span>
            <a href="mailto:support@invoiceremindr.com" class="text-neutral-600 dark:text-neutral-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors font-medium">
              Support
            </a>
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
import { ref, computed, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import ThemeToggle from '@/components/ThemeToggle.vue'
import AuthIllustration from '@/components/auth/AuthIllustration.vue'
import LoginForm from '@/components/auth/LoginForm.vue'

const router = useRouter()
const route = useRoute()
const authStore = useAuthStore()

const form = ref({
  email: '',
  password: ''
})

const error = ref('')

// Show verification notice if user was redirected from registration
const showVerificationNotice = computed(() => {
  return route.query.verified === 'pending' && route.query.email
})

// Pre-fill email if available from query
onMounted(() => {
  if (route.query.email) {
    form.value.email = route.query.email
  }
})

const features = [
  'Automated payment reminders',
  'Customizable email templates',
  'Track invoice status in real-time',
]

const handleLogin = async () => {
  error.value = ''
  
  try {
    await authStore.login(form.value)
    router.push('/dashboard')
  } catch (err) {
    error.value = err.response?.data?.message || 'Login failed. Please try again.'
  }
}
</script>
