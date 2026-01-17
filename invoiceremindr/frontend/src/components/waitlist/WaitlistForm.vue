<template>
  <div class="w-full max-w-md mx-auto">
    <!-- Success State -->
    <div v-if="isSuccess" class="text-center py-8">
      <!-- Animated Checkmark -->
      <div class="mb-6 flex justify-center">
        <div class="relative">
          <div class="absolute inset-0 bg-success-100 dark:bg-success-900/30 rounded-full animate-ping opacity-75"></div>
          <div class="relative bg-gradient-to-r from-success-500 to-success-600 rounded-full p-4 shadow-lg">
            <svg
              class="w-12 h-12 text-white animate-check-draw"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="3"
                d="M5 13l4 4L19 7"
              />
            </svg>
          </div>
        </div>
      </div>

      <!-- Success Message -->
      <h3 class="text-2xl font-bold text-neutral-900 dark:text-neutral-50 mb-3">
        Vielen Dank!
      </h3>
      <p class="text-neutral-600 dark:text-neutral-400 leading-relaxed">
        Sie stehen jetzt auf der Waitlist. Wir benachrichtigen Sie, sobald wir starten.
      </p>
    </div>

    <!-- Form State -->
    <div v-else>
      <form @submit.prevent="handleSubmit" class="space-y-4">
        <!-- First Name & Last Name (Grid) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <FormInput
            v-model="formData.firstName"
            type="text"
            label="Vorname"
            placeholder="Max"
            :error="getFirstError('firstName')"
            :disabled="isLoading"
            required
          />

          <FormInput
            v-model="formData.lastName"
            type="text"
            label="Nachname"
            placeholder="Mustermann"
            :error="getFirstError('lastName')"
            :disabled="isLoading"
            required
          />
        </div>

        <!-- Email Input -->
        <FormInput
          v-model="formData.email"
          type="email"
          label="E-Mail"
          placeholder="max@beispiel.de"
          :error="getFirstError('email')"
          :disabled="isLoading"
          required
        />

        <!-- Terms & Conditions Checkbox -->
        <FormCheckbox
          v-model="formData.agreed"
          :error="getFirstError('agreed')"
          :disabled="isLoading"
          required
        >
          <template #label>
            <span class="text-sm text-neutral-700 dark:text-neutral-300">
              Ich akzeptiere die
              <a
                href="/legal/terms"
                target="_blank"
                class="font-medium text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300 underline transition-colors"
              >
                AGB
              </a>
              und
              <a
                href="/legal/privacy"
                target="_blank"
                class="font-medium text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300 underline transition-colors"
              >
                Datenschutzerklärung
              </a>
              <span class="text-danger-500">*</span>
            </span>
          </template>
        </FormCheckbox>

        <!-- General Error Message -->
        <div
          v-if="generalError"
          class="rounded-lg bg-danger-50 dark:bg-danger-900/20 border border-danger-200 dark:border-danger-800 p-3"
        >
          <div class="flex items-start">
            <svg
              class="w-5 h-5 text-danger-600 dark:text-danger-400 flex-shrink-0 mt-0.5 mr-2"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
              />
            </svg>
            <p class="text-sm text-danger-700 dark:text-danger-300">
              {{ generalError }}
            </p>
          </div>
        </div>

        <!-- Submit Button -->
        <Button
          type="submit"
          variant="primary"
          size="lg"
          :loading="isLoading"
          :disabled="isLoading || !formData.agreed"
          full-width
          class="!py-3 font-semibold shadow-lg hover:shadow-xl transition-all duration-200"
        >
          {{ isLoading ? 'Wird gesendet...' : 'Auf Waitlist eintragen' }}
        </Button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'
import { useForm } from '@/composables/useForm'
import { useFormValidation } from '@/composables/useFormValidation'
import FormInput from '@/components/ui/FormInput.vue'
import FormCheckbox from '@/components/ui/FormCheckbox.vue'
import Button from '@/components/ui/Button.vue'
import api from '@/services/api'

// Form state
const { formData, resetForm } = useForm({
  firstName: '',
  lastName: '',
  email: '',
  agreed: false,
})

// Validation state
const { errors, setErrors, clearAllErrors, getFirstError } = useFormValidation()

// Loading and success state
const isLoading = ref(false)
const isSuccess = ref(false)
const generalError = ref('')

// Form submission handler
const handleSubmit = async () => {
  // Clear previous errors
  clearAllErrors()
  generalError.value = ''

  // Basic client-side validation
  if (!formData.value.firstName.trim()) {
    setErrors({ firstName: 'Vorname ist erforderlich' })
    return
  }

  if (!formData.value.lastName.trim()) {
    setErrors({ lastName: 'Nachname ist erforderlich' })
    return
  }

  if (!formData.value.email.trim()) {
    setErrors({ email: 'E-Mail ist erforderlich' })
    return
  }

  if (!formData.value.agreed) {
    setErrors({ agreed: 'Sie müssen die AGB akzeptieren' })
    return
  }

  // Submit to API
  isLoading.value = true

  try {
    await api.post('/early-access', {
      first_name: formData.value.firstName,
      last_name: formData.value.lastName,
      email: formData.value.email,
    })

    // Success - show success state
    isSuccess.value = true
    resetForm()
  } catch (error) {
    // Handle validation errors from server
    if (error.response?.status === 422 && error.response?.data?.errors) {
      const serverErrors = {}
      const apiErrors = error.response.data.errors

      // Map server errors to form fields
      if (apiErrors.first_name) {
        serverErrors.firstName = apiErrors.first_name
      }
      if (apiErrors.last_name) {
        serverErrors.lastName = apiErrors.last_name
      }
      if (apiErrors.email) {
        serverErrors.email = apiErrors.email
      }

      setErrors(serverErrors)
    } else {
      // General error
      generalError.value =
        error.response?.data?.message ||
        'Ein Fehler ist aufgetreten. Bitte versuchen Sie es später erneut.'
    }
  } finally {
    isLoading.value = false
  }
}

// Watch for changes and clear errors on field update
watch(
  () => formData.value.firstName,
  () => {
    if (errors.value.firstName) {
      clearAllErrors()
    }
  }
)

watch(
  () => formData.value.lastName,
  () => {
    if (errors.value.lastName) {
      clearAllErrors()
    }
  }
)

watch(
  () => formData.value.email,
  () => {
    if (errors.value.email) {
      clearAllErrors()
    }
  }
)

watch(
  () => formData.value.agreed,
  () => {
    if (errors.value.agreed) {
      clearAllErrors()
    }
  }
)
</script>

<style scoped>
/* Checkmark animation */
@keyframes check-draw {
  0% {
    stroke-dasharray: 0, 100;
    opacity: 0;
  }
  50% {
    opacity: 1;
  }
  100% {
    stroke-dasharray: 100, 100;
    opacity: 1;
  }
}

.animate-check-draw {
  animation: check-draw 0.6s ease-in-out;
}

/* Ping animation (Tailwind default, but added for clarity) */
@keyframes ping {
  75%,
  100% {
    transform: scale(2);
    opacity: 0;
  }
}

.animate-ping {
  animation: ping 1.5s cubic-bezier(0, 0, 0.2, 1) infinite;
}
</style>
