<template>
  <div class="min-h-screen flex overflow-hidden">
    <!-- Left Side - Auth Illustration -->
    <AuthIllustration
      title="Start managing"
      titleHighlight="invoices smarter"
      subtitle="Join thousands of businesses automating their payment reminders."
      :benefits="benefits"
      gradientFrom="from-secondary-500"
      gradientVia="via-secondary-600"
      gradientTo="to-primary-600"
    />
    
    <!-- Right Side - Registration Form -->
    <div class="w-full lg:w-[55%] flex items-center justify-center p-6 lg:p-8 bg-neutral-50 dark:bg-dark-900 overflow-y-auto">
      <div class="w-full max-w-md animate-fade-in-up">
        <!-- Dark Mode Toggle -->
        <div class="flex justify-end mb-4">
          <ThemeToggle />
        </div>
        
        <!-- Registration Form Component -->
        <RegisterForm
          :form="form"
          :error="error"
          :terms-error="termsError"
          :is-loading="authStore.isLoading"
          @update:form="form = $event"
          @submit="handleRegister"
        />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useNotificationStore } from '@/stores/notifications'
import ThemeToggle from '@/components/ThemeToggle.vue'
import AuthIllustration from '@/components/auth/AuthIllustration.vue'
import RegisterForm from '@/components/auth/RegisterForm.vue'

const router = useRouter()
const authStore = useAuthStore()
const notificationStore = useNotificationStore()

const termsError = ref('')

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
  'Real-time payment tracking'
]

const handleRegister = async () => {
  error.value = ''
  termsError.value = ''
  
  // Custom validation for terms
  if (!form.value.terms_accepted) {
    termsError.value = 'You must accept the Terms of Service and Privacy Policy to continue.'
    return
  }
  
  try {
    await authStore.register(form.value)
    notificationStore.success('Registration successful! Please check your email to verify your account before logging in.')
    
    // Redirect to login with verification pending notice
    router.push({
      name: 'login',
      query: { 
        email: form.value.email,
        verified: 'pending'
      }
    })
  } catch (err) {
    error.value = err.response?.data?.message || 'Registration failed. Please try again.'
  }
}
</script>
