<template>
  <div class="min-h-screen flex overflow-hidden">
    <!-- Left Side - Brand/Illustration -->
    <div class="hidden lg:flex lg:w-1/2 relative bg-gradient-to-br from-primary-500 via-primary-600 to-secondary-600 p-12 flex-col justify-between overflow-hidden animate-gradient-shift">
      <!-- Animated Background with Enhanced Gradient -->
      <div class="absolute inset-0 opacity-20">
        <div class="absolute top-20 left-20 w-72 h-72 bg-white rounded-full mix-blend-multiply filter blur-xl blob-float-1"></div>
        <div class="absolute bottom-20 right-20 w-96 h-96 bg-secondary-300 rounded-full mix-blend-multiply filter blur-xl blob-float-2"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-primary-300 rounded-full mix-blend-multiply filter blur-2xl blob-float-3"></div>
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
        <!-- Animated Email Icon -->
        <div class="absolute -right-16 top-0 opacity-20 animate-float-slow">
          <svg class="w-48 h-48 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
          </svg>
        </div>
        
        <h1 class="text-4xl lg:text-5xl font-bold text-white leading-tight">
          Never forget a <br />
          <span class="text-secondary-200">payment again</span>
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

        <!-- Email Verification Pending Notice -->
        <div v-if="showVerificationNotice" class="mb-6">
          <Card padding="normal" class="bg-info-50 dark:bg-info-900/20 border-info-200 dark:border-info-800">
            <div class="flex items-start">
              <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-info-600 dark:text-info-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
              </div>
              <div class="ml-3">
                <h3 class="text-sm font-semibold text-info-800 dark:text-info-300">
                  Please verify your email address
                </h3>
                <p class="mt-1 text-sm text-info-700 dark:text-info-400">
                  We've sent a verification email to <strong>{{ route.query.email }}</strong>. 
                  Please click the link in the email to verify your account before logging in.
                </p>
              </div>
            </div>
          </Card>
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
          <!-- Security Badge with Lock Icon -->
          <div class="flex items-center justify-center space-x-2 text-xs text-neutral-500 dark:text-neutral-400">
            <svg class="w-4 h-4 text-success-600 dark:text-success-400" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
            </svg>
            <span class="font-medium">Secure & encrypted login</span>
          </div>
          
          <!-- Integration Logos -->
          <div class="flex items-center justify-center space-x-3 py-3">
            <span class="text-xs text-neutral-400 dark:text-neutral-500 font-medium">Integrates with:</span>
            <div class="flex items-center space-x-4">
              <!-- Google Icon -->
              <div class="group relative" title="Gmail / Google SMTP">
                <svg class="w-5 h-5 text-neutral-400 dark:text-neutral-500 group-hover:text-neutral-600 dark:group-hover:text-neutral-300 transition-colors" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M24 5.457v13.909c0 .904-.732 1.636-1.636 1.636h-3.819V11.73L12 16.64l-6.545-4.91v9.273H1.636A1.636 1.636 0 0 1 0 19.366V5.457c0-2.023 2.309-3.178 3.927-1.964L5.455 4.64 12 9.548l6.545-4.91 1.528-1.145C21.69 2.28 24 3.434 24 5.457z"/>
                </svg>
              </div>
              
              <!-- Mailgun Icon -->
              <div class="group relative" title="Mailgun">
                <svg class="w-5 h-5 text-neutral-400 dark:text-neutral-500 group-hover:text-neutral-600 dark:group-hover:text-neutral-300 transition-colors" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm6.5 8.5l-7 7-3.5-3.5 1.4-1.4 2.1 2.1 5.6-5.6 1.4 1.4z"/>
                </svg>
              </div>
              
              <!-- SendGrid / SMTP Icon -->
              <div class="group relative" title="SendGrid & Custom SMTP">
                <svg class="w-5 h-5 text-neutral-400 dark:text-neutral-500 group-hover:text-neutral-600 dark:group-hover:text-neutral-300 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
              </div>
            </div>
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
import { ref, computed, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import Button from '@/components/ui/Button.vue'
import Input from '@/components/ui/Input.vue'
import Card from '@/components/ui/Card.vue'
import ThemeToggle from '@/components/ThemeToggle.vue'

const router = useRouter()
const route = useRoute()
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
    transform: translate(30px, -30px) scale(1.1);
  }
  66% {
    transform: translate(-20px, 20px) scale(0.9);
  }
}

@keyframes blob-float-2 {
  0%, 100% {
    transform: translate(0, 0) scale(1);
  }
  33% {
    transform: translate(-40px, 30px) scale(0.95);
  }
  66% {
    transform: translate(25px, -25px) scale(1.05);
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
  animation: blob-float-1 20s ease-in-out infinite;
}

.blob-float-2 {
  animation: blob-float-2 25s ease-in-out infinite;
}

.blob-float-3 {
  animation: blob-float-3 18s ease-in-out infinite;
}

/* Slow floating animation for email icon */
@keyframes float-slow {
  0%, 100% {
    transform: translateY(0px) rotate(0deg);
  }
  50% {
    transform: translateY(-20px) rotate(5deg);
  }
}

.animate-float-slow {
  animation: float-slow 8s ease-in-out infinite;
}
</style>
