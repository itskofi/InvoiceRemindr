<template>
  <div>
    <!-- Success Message -->
    <div v-if="emailSent" class="mb-6">
      <Card padding="normal" class="bg-success-50 dark:bg-success-900/20 border-success-200 dark:border-success-800">
        <div class="flex items-start">
          <div class="flex-shrink-0">
            <svg class="h-5 w-5 text-success-600 dark:text-success-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
          <div class="ml-3">
            <h3 class="text-sm font-semibold text-success-800 dark:text-success-300">
              Check your email
            </h3>
            <p class="mt-1 text-sm text-success-700 dark:text-success-400">
              If an account exists with <strong>{{ formData.email }}</strong>, you will receive a password reset link shortly.
            </p>
          </div>
        </div>
      </Card>
    </div>

    <!-- Form -->
    <Card v-if="!emailSent" :shadow="'soft-lg'" :padding="'lg'" class="backdrop-blur-sm border border-neutral-200 dark:border-neutral-800">
      <form class="space-y-5" @submit.prevent="handleSubmit">
        <!-- Email Input -->
        <FormInput
          v-model="formData.email"
          type="email"
          label="Email address"
          placeholder="you@example.com"
          autocomplete="email"
          :error="getFirstError('email')"
          required
        >
          <template #icon>
            <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
            </svg>
          </template>
        </FormInput>

        <!-- Error Message -->
        <div v-if="generalError" class="rounded-lg bg-danger-50 dark:bg-danger-900/20 border border-danger-200 dark:border-danger-800 p-4 animate-shake">
          <div class="flex items-center">
            <svg class="w-5 h-5 text-danger-600 dark:text-danger-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="text-sm text-danger-700 dark:text-danger-300">{{ generalError }}</p>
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
          {{ loading ? 'Sending...' : 'Send reset link' }}
        </Button>
      </form>
    </Card>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useForm } from '@/composables/useForm'
import { useFormValidation } from '@/composables/useFormValidation'
import api from '@/services/api'
import Button from '@/components/ui/Button.vue'
import FormInput from '@/components/ui/FormInput.vue'
import Card from '@/components/ui/Card.vue'

// Initialize form composable
const { formData } = useForm({
  email: ''
})

// Initialize validation composable
const { getFirstError, setError, clearAllErrors } = useFormValidation()

// General error for non-field-specific errors
const generalError = ref('')
const loading = ref(false)
const emailSent = ref(false)

const handleSubmit = async () => {
  generalError.value = ''
  clearAllErrors()
  loading.value = true

  try {
    await api.post('/password/forgot', {
      email: formData.value.email
    })

    emailSent.value = true
  } catch (err) {
    const axiosError = err
    if (axiosError.response?.data?.errors?.email) {
      // Set field-specific error
      const emailErrors = axiosError.response.data.errors.email
      setError('email', Array.isArray(emailErrors) ? emailErrors[0] : emailErrors)
    } else {
      // Set general error
      generalError.value = axiosError.response?.data?.message || 'Failed to send reset link. Please try again.'
    }
  } finally {
    loading.value = false
  }
}
</script>
