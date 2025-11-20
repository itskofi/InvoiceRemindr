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
        <VerificationLoading v-if="status === 'verifying'" />

        <!-- Success State -->
        <VerificationSuccess v-else-if="status === 'success'" />

        <!-- Error State -->
        <VerificationError 
          v-else-if="status === 'error'" 
          :message="errorMessage"
          :is-resending="resending"
          @resend="resendVerificationEmail"
        />

        <!-- Already Verified State -->
        <VerificationAlreadyVerified v-else-if="status === 'already-verified'" />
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
import { useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useNotificationStore } from '@/stores/notifications'
import authService from '@/services/authService'
import Card from '@/components/ui/Card.vue'
import VerificationLoading from '@/components/verification/VerificationLoading.vue'
import VerificationSuccess from '@/components/verification/VerificationSuccess.vue'
import VerificationError from '@/components/verification/VerificationError.vue'
import VerificationAlreadyVerified from '@/components/verification/VerificationAlreadyVerified.vue'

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

.animate-blob {
  animation: blob 10s ease-in-out infinite;
}

.animation-delay-2000 {
  animation-delay: 2s;
}

.animation-delay-4000 {
  animation-delay: 4s;
}
</style>

