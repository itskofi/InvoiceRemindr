<template>
  <div class="min-h-screen flex overflow-hidden">
    <!-- Left Side - Brand/Illustration -->
    <div class="hidden lg:flex lg:w-1/2 relative bg-gradient-to-br from-secondary-500 via-secondary-600 to-primary-600 p-12 flex-col justify-between overflow-hidden animate-gradient-shift">
      <!-- Animated Background with Enhanced Gradient -->
      <div class="absolute inset-0 opacity-20">
        <div class="absolute top-20 right-20 w-72 h-72 bg-white rounded-full mix-blend-multiply filter blur-xl blob-float-1"></div>
        <div class="absolute bottom-20 left-20 w-96 h-96 bg-primary-300 rounded-full mix-blend-multiply filter blur-xl blob-float-2"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-secondary-300 rounded-full mix-blend-multiply filter blur-2xl blob-float-3"></div>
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
        <!-- Animated Invoice Icon -->
        <div class="absolute -left-16 top-0 opacity-20 animate-float-slow">
          <svg class="w-48 h-48 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
        </div>
        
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
          <h2 class="text-3xl lg:text-4xl font-bold text-neutral-900 dark:text-neutral-50 mb-3">
            Create your free account
          </h2>
          <p class="text-lg text-neutral-600 dark:text-neutral-400 mb-6">
            Start automating payment reminders in 2 minutes
          </p>
          
          <!-- Trust Badges -->
          <div class="flex items-center justify-center space-x-6 mb-6 text-sm text-neutral-600 dark:text-neutral-400">
            <div class="flex items-center space-x-2">
              <svg class="w-5 h-5 text-success-600 dark:text-success-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
              </svg>
              <span>Free 30-day trial</span>
            </div>
            <div class="flex items-center space-x-2">
              <svg class="w-5 h-5 text-success-600 dark:text-success-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
              </svg>
              <span>No credit card required</span>
            </div>
          </div>
          
          <p class="text-neutral-600 dark:text-neutral-400">
            Already have an account?
            <router-link to="/login" class="font-semibold text-secondary-600 hover:text-secondary-700 dark:text-secondary-400 dark:hover:text-secondary-300 transition-colors">
              Sign in
            </router-link>
          </p>
        </div>

        <!-- Registration Form -->
        <Card :shadow="'elevated'" :padding="'lg'" class="backdrop-blur-sm bg-white/95 dark:bg-dark-800/95 border border-neutral-200 dark:border-dark-700">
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

            <!-- Terms & Privacy -->
            <div class="flex items-start space-x-3">
              <input
                id="terms"
                v-model="form.terms_accepted"
                type="checkbox"
                required
                class="mt-1 w-4 h-4 text-secondary-600 bg-white dark:bg-dark-700 border-neutral-300 dark:border-dark-600 rounded focus:ring-secondary-500 focus:ring-2"
              />
              <label for="terms" class="text-sm text-neutral-600 dark:text-neutral-400">
                I agree to the
                <a href="/terms" target="_blank" class="text-secondary-600 hover:text-secondary-700 dark:text-secondary-400 dark:hover:text-secondary-300 underline">Terms of Service</a>
                and
                <a href="/privacy" target="_blank" class="text-secondary-600 hover:text-secondary-700 dark:text-secondary-400 dark:hover:text-secondary-300 underline">Privacy Policy</a>
              </label>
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
              class="!bg-gradient-to-r !from-secondary-600 !to-primary-600 hover:!from-secondary-700 hover:!to-primary-700 !text-white font-semibold shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-[1.02]"
            >
              <span class="flex items-center justify-center space-x-2">
                <span>{{ authStore.isLoading ? 'Creating account...' : 'Create your free account' }}</span>
                <svg v-if="!authStore.isLoading" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
              </span>
            </Button>
            
            <!-- Integration Trust Icons -->
            <div class="pt-4 border-t border-neutral-200 dark:border-dark-700">
              <p class="text-xs text-center text-neutral-500 dark:text-neutral-400 mb-3">Integrates seamlessly with</p>
              <div class="flex items-center justify-center space-x-6 opacity-60">
                <!-- Gmail Icon -->
                <div class="flex items-center space-x-1.5 text-neutral-600 dark:text-neutral-400">
                  <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M24 5.457v13.909c0 .904-.732 1.636-1.636 1.636h-3.819V11.73L12 16.64l-6.545-4.91v9.273H1.636A1.636 1.636 0 0 1 0 19.366V5.457c0-2.023 2.309-3.178 3.927-1.964L12 9.545l8.073-6.052C21.69 2.28 24 3.434 24 5.457z"/>
                  </svg>
                  <span class="text-xs font-medium">Gmail</span>
                </div>
                
                <!-- SMTP Icon -->
                <div class="flex items-center space-x-1.5 text-neutral-600 dark:text-neutral-400">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                  </svg>
                  <span class="text-xs font-medium">SMTP</span>
                </div>
                
                <!-- CSV Icon -->
                <div class="flex items-center space-x-1.5 text-neutral-600 dark:text-neutral-400">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                  </svg>
                  <span class="text-xs font-medium">CSV Import</span>
                </div>
              </div>
            </div>
          </form>
        </Card>
        
        <!-- Mobile Logo -->
        <router-link to="/" class="lg:hidden flex items-center justify-center space-x-3 mt-8 text-neutral-600 dark:text-neutral-400 hover:opacity-90 transition-opacity cursor-pointer">
          <div class="w-8 h-8 bg-gradient-to-br from-secondary-500 to-primary-600 rounded-lg flex items-center justify-center">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
          <span class="text-lg font-semibold">InvoiceRemindr</span>
        </router-link>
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
  language: 'en',
  terms_accepted: false
})

const error = ref('')

const benefits = [
  'Automated payment reminders',
  'Customizable email templates',
  'CSV import for bulk invoices',
  'Real-time payment tracking'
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

/* Enhanced gradient background animation */
@keyframes gradient-shift {
  0% {
    background-position: 0% 50%;
  }
  50% {
    background-position: 100% 50%;
  }
  100% {
    background-position: 0% 50%;
  }
}

.animate-gradient-shift {
  background-size: 200% 200%;
  animation: gradient-shift 15s ease infinite;
}

/* Floating blob animations */
@keyframes blob-float-1 {
  0%, 100% {
    transform: translate(0, 0) scale(1);
  }
  33% {
    transform: translate(-30px, 30px) scale(1.1);
  }
  66% {
    transform: translate(20px, -20px) scale(0.9);
  }
}

@keyframes blob-float-2 {
  0%, 100% {
    transform: translate(0, 0) scale(1);
  }
  33% {
    transform: translate(40px, -30px) scale(0.95);
  }
  66% {
    transform: translate(-25px, 25px) scale(1.05);
  }
}

@keyframes blob-float-3 {
  0%, 100% {
    transform: translate(-50%, -50%) scale(1);
  }
  50% {
    transform: translate(-50%, -50%) scale(1.2);
  }
}

.blob-float-1 {
  animation: blob-float-1 22s ease-in-out infinite;
}

.blob-float-2 {
  animation: blob-float-2 28s ease-in-out infinite;
}

.blob-float-3 {
  animation: blob-float-3 20s ease-in-out infinite;
}

/* Slow floating animation for invoice icon */
@keyframes float-slow {
  0%, 100% {
    transform: translateY(0px) rotate(0deg);
  }
  50% {
    transform: translateY(-20px) rotate(-5deg);
  }
}

.animate-float-slow {
  animation: float-slow 8s ease-in-out infinite;
}
</style>
