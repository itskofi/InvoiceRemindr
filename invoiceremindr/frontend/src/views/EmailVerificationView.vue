<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-neutral-50 via-neutral-100 to-neutral-50 dark:from-dark-900 dark:via-dark-800 dark:to-dark-900 p-6 relative overflow-hidden">
    <!-- Animated Background -->
    <div class="absolute inset-0 opacity-30 dark:opacity-20">
      <div class="absolute top-20 right-20 w-72 h-72 bg-primary-300 rounded-full mix-blend-multiply dark:mix-blend-soft-light filter blur-3xl animate-blob"></div>
      <div class="absolute bottom-20 left-20 w-96 h-96 bg-secondary-300 rounded-full mix-blend-multiply dark:mix-blend-soft-light filter blur-3xl animate-blob animation-delay-2000"></div>
      <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-primary-200 rounded-full mix-blend-multiply dark:mix-blend-soft-light filter blur-3xl animate-blob animation-delay-4000"></div>
    </div>

    <div class="w-full max-w-lg relative z-10">
      <!-- Logo -->
      <div class="text-center mb-8 animate-fade-in-down">
        <router-link to="/" class="inline-flex items-center justify-center space-x-3 hover:opacity-90 transition-opacity">
          <div class="w-12 h-12 bg-gradient-to-br from-primary-500 to-secondary-600 rounded-xl flex items-center justify-center shadow-lg">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
          </div>
          <span class="text-2xl font-bold text-neutral-900 dark:text-neutral-50">InvoiceRemindr</span>
        </router-link>
      </div>

      <Card :shadow="'elevated'" :padding="'xl'" class="text-center backdrop-blur-sm bg-white/95 dark:bg-dark-800/95 border border-neutral-200 dark:border-dark-700 animate-fade-in-up">
        <!-- Loading State -->
        <div v-if="status === 'verifying'" class="space-y-6 py-8">
          <div class="flex justify-center">
            <div class="relative">
              <div class="animate-spin rounded-full h-20 w-20 border-4 border-neutral-200 dark:border-dark-600"></div>
              <div class="animate-spin rounded-full h-20 w-20 border-4 border-secondary-600 border-t-transparent absolute top-0 left-0"></div>
            </div>
          </div>
          <div>
            <h2 class="text-3xl font-bold text-neutral-900 dark:text-neutral-50 mb-3">
              Verifying your email...
            </h2>
            <p class="text-lg text-neutral-600 dark:text-neutral-400">
              Please wait while we verify your email address.
            </p>
          </div>
        </div>

        <!-- Success State -->
        <div v-else-if="status === 'success'" class="space-y-8 py-8">
          <div class="flex justify-center">
            <div class="relative">
              <div class="w-24 h-24 bg-gradient-to-br from-success-400 to-success-600 rounded-full flex items-center justify-center shadow-xl animate-scale-in">
                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                </svg>
              </div>
              <div class="absolute inset-0 bg-success-400 rounded-full animate-ping opacity-25"></div>
            </div>
          </div>
          <div>
            <h2 class="text-3xl font-bold bg-gradient-to-r from-success-600 to-success-700 bg-clip-text text-transparent mb-3">
              Email Verified Successfully!
            </h2>
            <p class="text-lg text-neutral-600 dark:text-neutral-400 max-w-md mx-auto">
              Your email address has been verified. You can now access all features of InvoiceRemindr.
            </p>
          </div>
          <div class="flex flex-col space-y-3 pt-4">
            <Button
              variant="secondary"
              size="lg"
              full-width
              @click="goToDashboard"
              class="!bg-gradient-to-r !from-success-600 !to-success-700 hover:!from-success-700 hover:!to-success-800 !text-white font-semibold shadow-lg hover:shadow-xl transition-all duration-200"
            >
              <template #icon>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                </svg>
              </template>
              Continue to Login
            </Button>
          </div>
        </div>

        <!-- Error State -->
        <div v-else-if="status === 'error'" class="space-y-8 py-8">
          <div class="flex justify-center">
            <div class="w-24 h-24 bg-gradient-to-br from-danger-400 to-danger-600 rounded-full flex items-center justify-center shadow-xl animate-shake-once">
              <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </div>
          </div>
          <div>
            <h2 class="text-3xl font-bold text-neutral-900 dark:text-neutral-50 mb-3">
              Verification Failed
            </h2>
            <p class="text-lg text-neutral-600 dark:text-neutral-400 max-w-md mx-auto">
              {{ errorMessage }}
            </p>
          </div>
          <div class="flex flex-col space-y-3 pt-4">
            <Button
              v-if="canResend"
              variant="secondary"
              size="lg"
              full-width
              :loading="resending"
              :disabled="resending"
              @click="resendVerificationEmail"
              class="!bg-gradient-to-r !from-warning-500 !to-warning-600 hover:!from-warning-600 hover:!to-warning-700 !text-white font-semibold shadow-lg hover:shadow-xl transition-all duration-200"
            >
              <template #icon v-if="!resending">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
              </template>
              {{ resending ? 'Sending...' : 'Resend Verification Email' }}
            </Button>
            <Button
              variant="ghost"
              size="lg"
              full-width
              @click="goToLogin"
              class="font-semibold"
            >
              Back to Login
            </Button>
          </div>
        </div>

        <!-- Already Verified State -->
        <div v-else-if="status === 'already-verified'" class="space-y-8 py-8">
          <div class="flex justify-center">
            <div class="w-24 h-24 bg-gradient-to-br from-primary-400 to-primary-600 rounded-full flex items-center justify-center shadow-xl animate-scale-in">
              <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
          </div>
          <div>
            <h2 class="text-3xl font-bold text-neutral-900 dark:text-neutral-50 mb-3">
              Email Already Verified
            </h2>
            <p class="text-lg text-neutral-600 dark:text-neutral-400 max-w-md mx-auto">
              Your email address has already been verified. You can log in to your account.
            </p>
          </div>
          <div class="flex flex-col space-y-3 pt-4">
            <Button
              variant="secondary"
              size="lg"
              full-width
              @click="goToDashboard"
              class="!bg-gradient-to-r !from-primary-600 !to-secondary-600 hover:!from-primary-700 hover:!to-secondary-700 !text-white font-semibold shadow-lg hover:shadow-xl transition-all duration-200"
            >
              <template #icon>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                </svg>
              </template>
              Continue to Login
            </Button>
          </div>
        </div>
      </Card>

      <!-- Footer -->
      <div class="mt-8 text-center animate-fade-in">
        <p class="text-sm text-neutral-500 dark:text-neutral-400">
          &copy; {{ new Date().getFullYear() }} InvoiceRemindr. All rights reserved.
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useNotificationStore } from '@/stores/notifications'
import authService from '@/services/authService'
import Button from '@/components/ui/Button.vue'
import Card from '@/components/ui/Card.vue'

const router = useRouter()
const route = useRoute()
const authStore = useAuthStore()
const notificationStore = useNotificationStore()

const status = ref('verifying')
const errorMessage = ref('')
const canResend = ref(false)
const resending = ref(false)

onMounted(() => {
  checkVerificationStatus()
})

const checkVerificationStatus = () => {
  const urlStatus = route.query.status

  if (!urlStatus) {
    status.value = 'error'
    errorMessage.value = 'Invalid verification link. Please check your email and try again.'
    canResend.value = true
    return
  }

  switch (urlStatus) {
    case 'success':
      status.value = 'success'
      notificationStore.success('Email verified successfully!')
      
      // If user is logged in, refresh their data
      if (authStore.isAuthenticated) {
        authStore.fetchUser()
      }
      break

    case 'already-verified':
      status.value = 'already-verified'
      break

    case 'invalid':
      status.value = 'error'
      errorMessage.value = 'This verification link is invalid or has expired.'
      canResend.value = true
      break

    default:
      status.value = 'error'
      errorMessage.value = 'An unexpected error occurred during verification.'
      canResend.value = true
  }
}

const resendVerificationEmail = async () => {
  // Try to get email from query params or logged-in user
  const emailToUse = route.query.email || authStore.user?.email
  
  if (!emailToUse) {
    notificationStore.error('Unable to resend verification email. Email address not found.')
    return
  }

  resending.value = true
  try {
    await authService.resendVerificationEmail(emailToUse)
    notificationStore.success('Verification email sent! Please check your inbox.')
    status.value = 'verifying'
    canResend.value = false
  } catch (error) {
    notificationStore.error(error.response?.data?.message || 'Failed to resend verification email.')
  } finally {
    resending.value = false
  }
}

const goToDashboard = () => {
  if (authStore.isAuthenticated) {
    router.push('/dashboard')
  } else {
    router.push('/login')
  }
}

const goToLogin = () => {
  router.push('/login')
}
</script>

<style scoped>
@keyframes blob {
  0%, 100% {
    transform: translate(0, 0) scale(1);
  }
  25% {
    transform: translate(20px, -30px) scale(1.1);
  }
  50% {
    transform: translate(-20px, 20px) scale(0.9);
  }
  75% {
    transform: translate(30px, 10px) scale(1.05);
  }
}

@keyframes scale-in {
  0% {
    transform: scale(0);
    opacity: 0;
  }
  50% {
    transform: scale(1.1);
  }
  100% {
    transform: scale(1);
    opacity: 1;
  }
}

@keyframes shake-once {
  0%, 100% {
    transform: translateX(0);
  }
  10%, 30%, 50%, 70%, 90% {
    transform: translateX(-5px);
  }
  20%, 40%, 60%, 80% {
    transform: translateX(5px);
  }
}

.animate-blob {
  animation: blob 10s ease-in-out infinite;
}

.animation-delay-2000 {
  animation-delay: 2s;
}

.animation-delay-4000 {
  animation-delay: 4s;
}

.animate-scale-in {
  animation: scale-in 0.5s ease-out;
}

.animate-shake-once {
  animation: shake-once 0.6s ease-in-out;
}
</style>

