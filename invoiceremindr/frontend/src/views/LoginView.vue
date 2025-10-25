<template>
  <div class="min-h-screen flex overflow-hidden">
    <!-- Left Side - Brand/Illustration -->
    <div class="hidden lg:flex lg:w-1/2 relative bg-gradient-to-br from-primary-500 via-primary-600 to-secondary-600 p-12 flex-col justify-between overflow-hidden">
      <!-- Animated Background -->
      <div class="absolute inset-0 opacity-10">
        <div class="absolute top-20 left-20 w-72 h-72 bg-white rounded-full mix-blend-multiply filter blur-xl animate-pulse-subtle"></div>
        <div class="absolute bottom-20 right-20 w-96 h-96 bg-secondary-300 rounded-full mix-blend-multiply filter blur-xl animate-pulse-subtle animation-delay-2000"></div>
      </div>
      
      <div class="relative z-10">
        <!-- Logo -->
        <router-link to="/" class="flex items-center space-x-3 animate-fade-in-down hover:opacity-90 transition-opacity cursor-pointer">
          <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center shadow-glow">
            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
          <span class="text-2xl font-bold text-white">InvoiceRemindr</span>
        </router-link>
      </div>
      
      <div class="relative z-10 space-y-6 animate-fade-in-up">
        <h1 class="text-4xl lg:text-5xl font-bold text-white leading-tight">
          Never miss a <br />
          <span class="text-secondary-200">payment reminder</span>
        </h1>
        <p class="text-xl text-white/90 max-w-md">
          Automate your invoice reminders and get paid faster. Simple, efficient, and powerful.
        </p>
        
        <!-- Features -->
        <div class="space-y-4 pt-8">
          <div class="flex items-center space-x-3 text-white/90" v-for="feature in features" :key="feature">
            <div class="flex-shrink-0 w-6 h-6 bg-white/20 rounded-full flex items-center justify-center">
              <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
              </svg>
            </div>
            <span>{{ feature }}</span>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Right Side - Login Form -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 lg:p-12 bg-neutral-50 dark:bg-dark-900 relative">
      <!-- Subtle background pattern -->
      <div class="absolute inset-0 opacity-[0.03] dark:opacity-[0.02]">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 1px 1px, rgb(0 0 0) 1px, transparent 0); background-size: 24px 24px;"></div>
      </div>
      
      <div class="w-full max-w-md animate-fade-in-up relative z-10">
        <!-- Top Bar: Logo + Theme Toggle -->
        <div class="flex items-center justify-between mb-12">
          <!-- Mobile Logo (visible on right side) -->
          <router-link to="/" class="flex items-center space-x-2.5 hover:opacity-90 transition-opacity cursor-pointer">
            <div class="w-9 h-9 bg-gradient-to-br from-primary-500 to-secondary-600 rounded-lg flex items-center justify-center shadow-sm">
              <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
            </div>
            <span class="text-lg font-bold text-neutral-900 dark:text-neutral-50">InvoiceRemindr</span>
          </router-link>
          
          <ThemeToggle />
        </div>
        
        <!-- Header with Value Proposition -->
        <div class="text-center mb-8">
          <!-- Value Proposition -->
          <div class="mb-4">
            <div class="inline-block mb-3">
              <p class="text-sm font-bold bg-gradient-to-r from-primary-600 via-secondary-500 to-primary-600 bg-clip-text text-transparent tracking-wider uppercase animate-gradient-x">
                ✨ Smart Payment Automation
              </p>
              <div class="h-0.5 w-full bg-gradient-to-r from-transparent via-primary-500 to-transparent mt-2"></div>
            </div>
            <h1 class="text-2xl font-bold text-neutral-900 dark:text-neutral-50 mb-1">
              Never forget a payment again
            </h1>
          </div>
          
          <h2 class="text-xl font-semibold text-neutral-700 dark:text-neutral-300 mb-3">
            Welcome back
          </h2>
          <p class="text-neutral-600 dark:text-neutral-400">
            New to InvoiceRemindr?
            <router-link to="/register" class="font-semibold text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300 transition-colors underline decoration-2 underline-offset-2">
              Create a free account
            </router-link>
          </p>
        </div>

        <!-- Login Form -->
        <Card :shadow="'soft-lg'" :padding="'lg'" class="backdrop-blur-sm border border-neutral-200 dark:border-neutral-800">
          <form class="space-y-5" @submit.prevent="handleLogin">
            <!-- Email Input -->
            <Input
              v-model="form.email"
              type="email"
              label="Email address"
              placeholder="you@example.com"
              autocomplete="email"
              required
              :error="errors.email"
            >
              <template #icon>
                <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                </svg>
              </template>
            </Input>

            <!-- Password Input -->
            <Input
              v-model="form.password"
              type="password"
              label="Password"
              placeholder="••••••••"
              autocomplete="current-password"
              required
              :error="errors.password"
            >
              <template #icon>
                <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
              </template>
            </Input>

            <!-- Error Message -->
            <div v-if="error" class="rounded-lg bg-danger-50 dark:bg-danger-900/20 border border-danger-200 dark:border-danger-800 p-4 animate-shake">
              <div class="flex items-center">
                <svg class="w-5 h-5 text-danger-600 dark:text-danger-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-sm text-danger-700 dark:text-danger-300">{{ error }}</p>
              </div>
            </div>

            <!-- Submit Button -->
            <Button
              type="submit"
              variant="primary"
              size="lg"
              :loading="authStore.isLoading"
              :disabled="authStore.isLoading"
              full-width
              class="!py-3 font-semibold shadow-lg hover:shadow-xl transition-all duration-200"
            >
              {{ authStore.isLoading ? 'Signing in...' : 'Sign in to your account' }}
            </Button>
            
            <!-- Divider -->
            <div class="relative py-2">
              <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-neutral-200 dark:border-neutral-800"></div>
              </div>
              <div class="relative flex justify-center text-xs uppercase">
                <span class="bg-white dark:bg-dark-800 px-3 text-neutral-500 dark:text-neutral-400 font-medium">
                  Or
                </span>
              </div>
            </div>
            
            <!-- Secondary CTA -->
            <div class="text-center">
              <router-link 
                to="/register"
                class="inline-flex items-center justify-center w-full px-6 py-3 text-sm font-semibold text-primary-600 dark:text-primary-400 bg-primary-50 dark:bg-primary-900/20 hover:bg-primary-100 dark:hover:bg-primary-900/30 rounded-lg transition-colors duration-200 border border-primary-200 dark:border-primary-800"
              >
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                Create a free account
              </router-link>
            </div>
          </form>
        </Card>
        
        <!-- Trust Signals -->
        <div class="mt-8 space-y-4">
          <!-- Security Badge -->
          <div class="flex items-center justify-center space-x-2 text-xs text-neutral-500 dark:text-neutral-400">
            <svg class="w-4 h-4 text-success-600 dark:text-success-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
            <span class="font-medium">Secure & encrypted login</span>
          </div>
          
          <!-- Footer Links -->
          <div class="flex items-center justify-center space-x-4 text-xs">
            <a href="#" class="text-neutral-600 dark:text-neutral-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors font-medium">
              Privacy Policy
            </a>
            <span class="text-neutral-300 dark:text-neutral-700">•</span>
            <a href="#" class="text-neutral-600 dark:text-neutral-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors font-medium">
              Terms of Service
            </a>
            <span class="text-neutral-300 dark:text-neutral-700">•</span>
            <a href="#" class="text-neutral-600 dark:text-neutral-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors font-medium">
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
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import Button from '@/components/ui/Button.vue'
import Input from '@/components/ui/Input.vue'
import Card from '@/components/ui/Card.vue'
import ThemeToggle from '@/components/ThemeToggle.vue'

const router = useRouter()
const authStore = useAuthStore()

const form = ref({
  email: '',
  password: ''
})

const errors = ref({
  email: '',
  password: ''
})

const error = ref('')

const features = [
  'Automated payment reminders',
  'Customizable email templates',
  'Track invoice status in real-time',
  'CSV import for bulk invoices'
]

const handleLogin = async () => {
  error.value = ''
  errors.value = { email: '', password: '' }
  
  try {
    await authStore.login(form.value)
    router.push('/dashboard')
  } catch (err) {
    error.value = err.response?.data?.message || 'Login failed. Please try again.'
  }
}
</script>

<style scoped>
.animation-delay-2000 {
  animation-delay: 2s;
}
</style>
