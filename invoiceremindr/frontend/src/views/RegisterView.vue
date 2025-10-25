<template>
  <div class="min-h-screen flex overflow-hidden">
    <!-- Left Side - Brand/Illustration -->
    <div class="hidden lg:flex lg:w-1/2 relative bg-gradient-to-br from-secondary-500 via-secondary-600 to-primary-600 p-12 flex-col justify-between overflow-hidden">
      <!-- Animated Background -->
      <div class="absolute inset-0 opacity-10">
        <div class="absolute top-20 right-20 w-72 h-72 bg-white rounded-full mix-blend-multiply filter blur-xl animate-pulse-subtle animation-delay-1000"></div>
        <div class="absolute bottom-20 left-20 w-96 h-96 bg-primary-300 rounded-full mix-blend-multiply filter blur-xl animate-pulse-subtle animation-delay-3000"></div>
      </div>
      
      <div class="relative z-10">
        <!-- Logo -->
        <div class="flex items-center space-x-3 animate-fade-in-down">
          <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center shadow-glow">
            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
          <span class="text-2xl font-bold text-white">InvoiceRemindr</span>
        </div>
      </div>
      
      <div class="relative z-10 space-y-6 animate-fade-in-up">
        <h1 class="text-4xl lg:text-5xl font-bold text-white leading-tight">
          Start managing <br />
          <span class="text-primary-200">invoices smarter</span>
        </h1>
        <p class="text-xl text-white/90 max-w-md">
          Join thousands of businesses automating their payment reminders.
        </p>
        
        <!-- Benefits -->
        <div class="space-y-4 pt-8">
          <div class="flex items-center space-x-3 text-white/90" v-for="benefit in benefits" :key="benefit">
            <div class="flex-shrink-0 w-6 h-6 bg-white/20 rounded-full flex items-center justify-center">
              <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
              </svg>
            </div>
            <span>{{ benefit }}</span>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Right Side - Registration Form -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 lg:p-12 bg-neutral-50 dark:bg-dark-900 overflow-y-auto">
      <div class="w-full max-w-md animate-fade-in-up">
        <!-- Dark Mode Toggle (Top Right) -->
        <div class="flex justify-end mb-8">
          <ThemeToggle />
        </div>
        
        <!-- Header -->
        <div class="text-center mb-8">
          <h2 class="text-3xl lg:text-4xl font-bold text-neutral-900 dark:text-neutral-50 mb-2">
            Create your account
          </h2>
          <p class="text-neutral-600 dark:text-neutral-400">
            Already have an account?
            <router-link to="/login" class="font-semibold text-secondary-600 hover:text-secondary-700 dark:text-secondary-400 dark:hover:text-secondary-300 transition-colors">
              Sign in
            </router-link>
          </p>
        </div>

        <!-- Registration Form -->
        <Card :shadow="'soft-lg'" :padding="'lg'" class="backdrop-blur-sm">
          <form class="space-y-5" @submit.prevent="handleRegister">
            <!-- Name Input -->
            <Input
              v-model="form.name"
              type="text"
              label="Full Name"
              placeholder="Your full name"
              required
            >
              <template #icon>
                <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
              </template>
            </Input>

            <!-- Email Input -->
            <Input
              v-model="form.email"
              type="email"
              label="Email address"
              placeholder="you@example.com"
              autocomplete="email"
              required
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
              required
            >
              <template #icon>
                <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
              </template>
            </Input>

            <!-- Confirm Password Input -->
            <Input
              v-model="form.password_confirmation"
              type="password"
              label="Confirm Password"
              placeholder="••••••••"
              required
            >
              <template #icon>
                <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </template>
            </Input>

            <!-- Timezone & Language -->
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label for="timezone" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">
                  Timezone
                </label>
                <select
                  id="timezone"
                  v-model="form.timezone"
                  class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-500 transition-all"
                >
                  <option value="UTC">UTC</option>
                  <option value="Europe/Berlin">Europe/Berlin</option>
                  <option value="America/New_York">America/New_York</option>
                  <option value="America/Los_Angeles">America/Los_Angeles</option>
                </select>
              </div>

              <div>
                <label for="language" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">
                  Language
                </label>
                <select
                  id="language"
                  v-model="form.language"
                  class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-500 transition-all"
                >
                  <option value="en">English</option>
                  <option value="de">Deutsch</option>
                </select>
              </div>
            </div>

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
              variant="secondary"
              size="lg"
              :loading="authStore.isLoading"
              :disabled="authStore.isLoading"
              full-width
            >
              {{ authStore.isLoading ? 'Creating account...' : 'Create account' }}
            </Button>
          </form>
        </Card>
        
        <!-- Mobile Logo -->
        <div class="lg:hidden flex items-center justify-center space-x-3 mt-8 text-neutral-600 dark:text-neutral-400">
          <div class="w-8 h-8 bg-gradient-to-br from-secondary-500 to-primary-600 rounded-lg flex items-center justify-center">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
          <span class="text-lg font-semibold">InvoiceRemindr</span>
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
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
  timezone: 'UTC',
  language: 'en'
})

const error = ref('')

const benefits = [
  'Free 30-day trial, no credit card required',
  'Unlimited invoices and clients',
  'Customizable reminder schedules',
  'Email support included'
]

const handleRegister = async () => {
  error.value = ''
  
  try {
    await authStore.register(form.value)
    router.push('/dashboard')
  } catch (err) {
    error.value = err.response?.data?.message || 'Registration failed. Please try again.'
  }
}
</script>

<style scoped>
.animation-delay-1000 {
  animation-delay: 1s;
}

.animation-delay-3000 {
  animation-delay: 3s;
}
</style>
