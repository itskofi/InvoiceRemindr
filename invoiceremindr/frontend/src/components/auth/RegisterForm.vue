<template>
  <div>
    <!-- Header -->
    <div class="text-center mb-4">
      <h2 class="text-xl lg:text-2xl font-bold text-neutral-900 dark:text-neutral-50 mb-1.5">
        Create your free account
      </h2>
      <p class="text-sm text-neutral-600 dark:text-neutral-400 mb-3">
        Automate your payment reminders in just 2 minutes
      </p>
      
      <!-- Trust Badges -->
      <div class="flex items-center justify-center space-x-4 mb-3 text-xs text-neutral-600 dark:text-neutral-400">
        <div class="flex items-center space-x-1.5">
          <svg class="w-4 h-4 text-success-600 dark:text-success-400" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
          </svg>
          <span>Free 30-day trial</span>
        </div>
        <span class="text-neutral-300 dark:text-neutral-600">·</span>
        <div class="flex items-center space-x-1.5">
          <svg class="w-4 h-4 text-success-600 dark:text-success-400" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
          </svg>
          <span>No credit card required</span>
        </div>
      </div>
      
      <p class="text-xs text-neutral-600 dark:text-neutral-400">
        Already have an account?
        <router-link to="/login" class="font-semibold text-secondary-600 hover:text-secondary-700 dark:text-secondary-400 dark:hover:text-secondary-300 transition-colors">
          Sign in
        </router-link>
      </p>
    </div>

    <!-- Registration Form -->
    <Card :shadow="'elevated'" :padding="'normal'" class="backdrop-blur-sm bg-white/95 dark:bg-dark-800/95 border border-neutral-200 dark:border-dark-700">
      <form class="form-spacing" @submit.prevent="handleSubmit">
        <!-- Name Input -->
        <FormInput
          v-model="formData.name"
          type="text"
          label="Full Name"
          placeholder="Your full name"
          :error="getFirstError('name')"
          required
        >
          <template #icon>
            <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
          </template>
        </FormInput>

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
          :error="getFirstError('password')"
          required
        >
          <template #icon>
            <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
          </template>
        </FormInput>

        <!-- Confirm Password Input -->
        <FormInput
          v-model="formData.password_confirmation"
          type="password"
          label="Confirm Password"
          placeholder="••••••••"
          :error="getFirstError('password_confirmation')"
          required
        >
          <template #icon>
            <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </template>
        </FormInput>

        <!-- Timezone & Language -->
        <div class="grid grid-cols-2 gap-4">
          <FormSelect
            v-model="formData.timezone"
            label="Timezone"
            :error="getFirstError('timezone')"
          >
            <option value="UTC">UTC</option>
          </FormSelect>

          <FormSelect
            v-model="formData.language"
            label="Language"
            :error="getFirstError('language')"
          >
            <option value="en">English</option>
          </FormSelect>
        </div>

        <!-- Terms & Privacy -->
        <FormCheckbox
          v-model="formData.terms_accepted"
          id="terms"
          :error="termsValidationError"
          :required="true"
        >
          <template #label>
            <span class="text-xs">
              I agree to the
              <router-link to="/terms-of-service" class="text-secondary-600 hover:text-secondary-700 dark:text-secondary-400 dark:hover:text-secondary-300 underline">Terms of Service</router-link>
              and
              <router-link to="/privacy-policy" class="text-secondary-600 hover:text-secondary-700 dark:text-secondary-400 dark:hover:text-secondary-300 underline">Privacy Policy</router-link>
            </span>
          </template>
        </FormCheckbox>

        <!-- Error Message -->
        <div v-if="generalError" class="rounded-lg bg-danger-50 dark:bg-danger-900/20 border border-danger-200 dark:border-danger-800 p-3 animate-shake">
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
          variant="secondary"
          size="lg"
          :loading="isLoading"
          :disabled="isLoading"
          full-width
          class="!bg-gradient-to-r !from-secondary-600 !to-primary-600 hover:!from-secondary-700 hover:!to-primary-700 !text-white font-semibold shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-[1.02]"
        >
          <span class="flex items-center justify-center space-x-2">
            <span>{{ isLoading ? 'Creating account...' : 'Create your free account' }}</span>
            <svg v-if="!isLoading" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
          </span>
        </Button>
      </form>
    </Card>
    
    <!-- Integration Trust Icons - Below Form -->
    <div class="mt-3 text-center">
      <p class="text-xs text-neutral-500 dark:text-neutral-400 mb-1.5">Integrates seamlessly with</p>
      <div class="flex items-center justify-center space-x-5 opacity-60">
        <div class="flex items-center space-x-1 text-neutral-600 dark:text-neutral-400">
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
            <path d="M24 5.457v13.909c0 .904-.732 1.636-1.636 1.636h-3.819V11.73L12 16.64l-6.545-4.91v9.273H1.636A1.636 1.636 0 0 1 0 19.366V5.457c0-2.023 2.309-3.178 3.927-1.964L12 9.545l8.073-6.052C21.69 2.28 24 3.434 24 5.457z"/>
          </svg>
          <span class="text-xs font-medium">Gmail</span>
        </div>
        <span class="text-neutral-300 dark:text-neutral-600">·</span>
        <div class="flex items-center space-x-1 text-neutral-600 dark:text-neutral-400">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
          </svg>
          <span class="text-xs font-medium">SMTP</span>
        </div>
        <span class="text-neutral-300 dark:text-neutral-600">·</span>
        <div class="flex items-center space-x-1 text-neutral-600 dark:text-neutral-400">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
          </svg>
          <span class="text-xs font-medium">CSV Import</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'
import { useForm } from '@/composables/useForm'
import { useFormValidation } from '@/composables/useFormValidation'
import Button from '@/components/ui/Button.vue'
import FormInput from '@/components/ui/FormInput.vue'
import FormSelect from '@/components/ui/FormSelect.vue'
import FormCheckbox from '@/components/ui/FormCheckbox.vue'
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
  termsError: {
    type: String,
    default: ''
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

// Terms error for checkbox validation
const termsValidationError = ref(props.termsError)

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

// Watch for termsError prop changes
watch(() => props.termsError, (newError) => {
  termsValidationError.value = newError
})

const handleSubmit = () => {
  clearAllErrors()
  generalError.value = ''
  termsValidationError.value = ''
  emit('submit')
}
</script>

<style scoped>
/* Form input spacing - balanced for above-the-fold fit */
.form-spacing > * + * {
  margin-top: 0.875rem; /* 14px - reduced from 18px for better fit */
}
</style>
