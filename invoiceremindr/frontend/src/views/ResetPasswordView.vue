<template>
  <div class="min-h-screen flex overflow-hidden">
    <!-- Left Side - Brand/Illustration -->
    <div class="hidden lg:flex lg:w-1/2 relative bg-gradient-to-br from-primary-500 via-primary-600 to-secondary-600 p-12 flex-col justify-between overflow-hidden animate-gradient-shift">
      <!-- Animated Background -->
      <div class="absolute inset-0 opacity-20">
        <div class="absolute top-20 left-20 w-72 h-72 bg-white rounded-full mix-blend-multiply filter blur-xl blob-float-1"></div>
        <div class="absolute bottom-20 right-20 w-96 h-96 bg-secondary-300 rounded-full mix-blend-multiply filter blur-xl blob-float-2"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-primary-300 rounded-full mix-blend-multiply filter blur-2xl blob-float-3"></div>
      </div>
      
      <div class="relative z-10">
        <!-- Logo -->
        <router-link to="/" class="flex items-center space-x-3 animate-fade-in-down hover:opacity-90 transition-opacity cursor-pointer">
          <div class="w-12 h-12 rounded-xl flex items-center justify-center">
            <img src="/logo-icon.svg" alt="InvoiceRemindr Logo" class="w-full h-full" />
          </div>
          <span class="text-2xl font-bold text-white">InvoiceRemindr</span>
        </router-link>
      </div>
      
      <div class="relative z-10 space-y-6 animate-fade-in-up">
        <!-- Animated Lock Icon -->
        <div class="absolute -right-16 top-0 opacity-20 animate-float-slow">
          <svg class="w-48 h-48 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.5" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
          </svg>
        </div>
        
        <h1 class="text-4xl lg:text-5xl font-bold text-white leading-tight">
          Create a new <br />
          <span class="text-secondary-200">secure password</span>
        </h1>
        <p class="text-xl text-white/90 max-w-md">
          Choose a strong password to keep your account secure and your invoices protected.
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
    
    <!-- Right Side - Reset Password Form -->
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
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
              </svg>
            </div>
            <h1 class="text-2xl font-bold text-neutral-900 dark:text-neutral-50 mb-2">
              Reset your password
            </h1>
          </div>
          
          <p class="text-neutral-600 dark:text-neutral-400">
            Enter a new password for your account.
          </p>
        </div>

        <!-- Success Message -->
        <div v-if="passwordReset" class="mb-6">
          <Card padding="normal" class="bg-success-50 dark:bg-success-900/20 border-success-200 dark:border-success-800">
            <div class="flex items-start">
              <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-success-600 dark:text-success-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
              <div class="ml-3">
                <h3 class="text-sm font-semibold text-success-800 dark:text-success-300">
                  Password reset successful!
                </h3>
                <p class="mt-1 text-sm text-success-700 dark:text-success-400">
                  Your password has been reset successfully. You can now log in with your new password.
                </p>
                <div class="mt-4">
                  <Button
                    variant="primary"
                    size="sm"
                    @click="router.push('/login')"
                  >
                    Go to login
                  </Button>
                </div>
              </div>
            </div>
          </Card>
        </div>

        <!-- Form -->
        <Card v-if="!passwordReset" :shadow="'soft-lg'" :padding="'lg'" class="backdrop-blur-sm border border-neutral-200 dark:border-neutral-800">
          <form class="space-y-5" @submit.prevent="handleSubmit">
            <!-- Password Input -->
            <Input
              v-model="form.password"
              type="password"
              label="New Password"
              placeholder="••••••••"
              autocomplete="new-password"
              required
              :error="errors.password"
            >
              <template #icon>
                <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
              </template>
            </Input>

            <!-- Password Confirmation Input -->
            <Input
              v-model="form.password_confirmation"
              type="password"
              label="Confirm New Password"
              placeholder="••••••••"
              autocomplete="new-password"
              required
              :error="errors.password_confirmation"
            >
              <template #icon>
                <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </template>
            </Input>

            <!-- Password Requirements -->
            <div class="rounded-lg bg-neutral-100 dark:bg-neutral-800 p-4">
              <p class="text-xs font-semibold text-neutral-700 dark:text-neutral-300 mb-2">Password requirements:</p>
              <ul class="text-xs text-neutral-600 dark:text-neutral-400 space-y-1">
                <li class="flex items-center">
                  <svg class="w-3 h-3 mr-2" :class="form.password.length >= 8 ? 'text-success-600' : 'text-neutral-400'" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                  </svg>
                  At least 8 characters
                </li>
              </ul>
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
              variant="primary"
              size="lg"
              :loading="loading"
              :disabled="loading"
              full-width
              class="!py-3 font-semibold shadow-lg hover:shadow-xl transition-all duration-200"
            >
              {{ loading ? 'Resetting password...' : 'Reset password' }}
            </Button>
          </form>
        </Card>
        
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
            <span class="font-medium">Secure & encrypted</span>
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

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import api from '@/services/api'
import Button from '@/components/ui/Button.vue'
import Input from '@/components/ui/Input.vue'
import Card from '@/components/ui/Card.vue'
import ThemeToggle from '@/components/ThemeToggle.vue'

const router = useRouter()
const route = useRoute()

const form = ref({
  password: '',
  password_confirmation: '',
  email: '',
  token: ''
})

const errors = ref<{ password: string; password_confirmation: string }>({
  password: '',
  password_confirmation: ''
})

const error = ref('')
const loading = ref(false)
const passwordReset = ref(false)

const features = [
  'Minimum 8 characters required',
  'Encrypted and secure storage',
  'Instant account access',
]

onMounted(() => {
  // Get token and email from URL query params
  form.value.token = route.query.token as string || ''
  form.value.email = route.query.email as string || ''
  
  if (!form.value.token || !form.value.email) {
    error.value = 'Invalid reset link. Please request a new password reset.'
  }
})

const handleSubmit = async () => {
  error.value = ''
  errors.value = { password: '', password_confirmation: '' }
  loading.value = true
  
  try {
    await api.post('/password/reset', {
      token: form.value.token,
      email: form.value.email,
      password: form.value.password,
      password_confirmation: form.value.password_confirmation
    })
    
    passwordReset.value = true
  } catch (err: unknown) {
    const axiosError = err as { response?: { data?: { errors?: { password?: string; password_confirmation?: string }; message?: string } } }
    if (axiosError.response?.data?.errors) {
      if (axiosError.response.data.errors.password) {
        errors.value.password = axiosError.response.data.errors.password
      }
      if (axiosError.response.data.errors.password_confirmation) {
        errors.value.password_confirmation = axiosError.response.data.errors.password_confirmation
      }
    } else {
      error.value = axiosError.response?.data?.message || 'Failed to reset password. Please try again.'
    }
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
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

/* Slow floating animation */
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
