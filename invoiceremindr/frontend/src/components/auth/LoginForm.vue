<template>
  <div>
    <!-- Header with Value Proposition -->
    <div class="text-center mb-5">
      <!-- Value Proposition -->
      <div class="mb-3">
        <div class="inline-block mb-2">
          <span class="bg-gradient-to-r from-primary-100 to-secondary-100 dark:from-primary-900/30 dark:to-secondary-900/30 text-primary-700 dark:text-primary-300 text-xs font-semibold px-3 py-1 rounded-full border border-primary-200 dark:border-primary-800">
            Welcome back
          </span>
        </div>
        <h2 class="text-xl lg:text-2xl font-bold text-neutral-900 dark:text-neutral-50 mb-1.5">
          Sign in to your account
        </h2>
        <p class="text-sm text-neutral-600 dark:text-neutral-400">
          Never miss a payment again
        </p>
      </div>

      <p class="text-xs text-neutral-600 dark:text-neutral-400">
        Don't have an account?
        <router-link to="/register" class="font-semibold text-secondary-600 hover:text-secondary-700 dark:text-secondary-400 dark:hover:text-secondary-300 transition-colors">
          Create a free account
        </router-link>
      </p>
    </div>

    <!-- Email Verification Pending Notice -->
    <div v-if="showVerificationNotice" class="mb-4">
      <Card padding="normal" class="bg-info-50 dark:bg-info-900/20 border-info-200 dark:border-info-800">
        <div class="flex items-start">
          <div class="flex-shrink-0">
            <svg class="h-5 w-5 text-info-600 dark:text-info-400" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
            </svg>
          </div>
          <div class="ml-3 flex-1">
            <h3 class="text-sm font-semibold text-info-800 dark:text-info-300">Email verification pending</h3>
            <p class="mt-1 text-sm text-info-700 dark:text-info-400">
              Please click the link in the email to verify your account before logging in.
            </p>
          </div>
        </div>
      </Card>
    </div>

    <!-- Login Form -->
    <Card :shadow="'soft-lg'" :padding="'normal'" class="backdrop-blur-sm border border-neutral-200 dark:border-neutral-800">
      <form class="space-y-4" @submit.prevent="handleSubmit">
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

        <!-- Password Input -->
        <FormInput
          v-model="formData.password"
          type="password"
          label="Password"
          placeholder="••••••••"
          autocomplete="current-password"
          :error="getFirstError('password')"
          required
        >
          <template #icon>
            <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
          </template>
        </FormInput>

        <!-- Forgot Password Link -->
        <div class="flex justify-end">
          <router-link
            to="/forgot-password"
            class="text-xs font-medium text-secondary-600 hover:text-secondary-700 dark:text-secondary-400 dark:hover:text-secondary-300 transition-colors"
          >
            Forgot your password?
          </router-link>
        </div>

        <!-- Error Message -->
        <div v-if="generalError" class="rounded-lg bg-danger-50 dark:bg-danger-900/20 border border-danger-200 dark:border-danger-800 p-3">
          <div class="flex items-start">
            <svg class="w-5 h-5 text-danger-600 dark:text-danger-400 flex-shrink-0 mt-0.5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
          :loading="isLoading"
          :disabled="isLoading"
          full-width
          class="!py-3 font-semibold shadow-lg hover:shadow-xl transition-all duration-200"
        >
          {{ isLoading ? 'Signing in...' : 'Sign in to your account' }}
        </Button>

        <!-- Divider -->
        <div class="relative py-2">
          <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-neutral-200 dark:border-dark-700"></div>
          </div>
          <div class="relative flex justify-center text-xs">
            <span class="bg-white dark:bg-dark-800 px-3 text-neutral-500 dark:text-neutral-400 font-medium">
              Or
            </span>
          </div>
        </div>

        <!-- Secondary CTA -->
        <div class="text-center">
          <router-link
            to="/register"
            class="inline-flex items-center text-sm font-medium text-neutral-700 dark:text-neutral-300 hover:text-secondary-600 dark:hover:text-secondary-400 transition-colors group"
          >
            <svg class="w-4 h-4 mr-1.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
            Create a free account
          </router-link>
        </div>
      </form>
    </Card>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'
import { useForm } from '@/composables/useForm'
import { useFormValidation } from '@/composables/useFormValidation'
import Button from '@/components/ui/Button.vue'
import FormInput from '@/components/ui/FormInput.vue'
import Card from '@/components/ui/Card.vue'

const props = defineProps({
  form: {
    type: Object,
    required: true
  },
  error: {
    type: String,
    default: ''
  },
  showVerificationNotice: {
    type: Boolean,
    default: false
  },
  isLoading: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['update:form', 'submit'])

// Initialize form composable with parent's form data
const { formData, setFields } = useForm(props.form)

// Initialize validation composable
const { getFirstError, clearAllErrors } = useFormValidation()

// General error for non-field-specific errors
const generalError = ref(props.error)

// Watch for changes in parent form data and sync
watch(() => props.form, (newForm) => {
  setFields(newForm)
}, { deep: true })

// Watch for changes in formData and emit to parent
watch(formData, (newData) => {
  emit('update:form', newData)
}, { deep: true })

// Watch for error prop changes
watch(() => props.error, (newError) => {
  generalError.value = newError
})

const handleSubmit = () => {
  clearAllErrors()
  generalError.value = ''
  emit('submit')
}
</script>
