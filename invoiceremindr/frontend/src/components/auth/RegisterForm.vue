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
      <form class="form-spacing" @submit.prevent="$emit('submit')">
        <!-- Name Input -->
        <Input
          :model-value="form.name"
          @update:model-value="$emit('update:form', { ...form, name: $event })"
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
          :model-value="form.email"
          @update:model-value="$emit('update:form', { ...form, email: $event })"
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
          :model-value="form.password"
          @update:model-value="$emit('update:form', { ...form, password: $event })"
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
          :model-value="form.password_confirmation"
          @update:model-value="$emit('update:form', { ...form, password_confirmation: $event })"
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
              :value="form.timezone"
              @change="$emit('update:form', { ...form, timezone: $event.target.value })"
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
              :value="form.language"
              @change="$emit('update:form', { ...form, language: $event.target.value })"
              class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-500 transition-all"
            >
              <option value="en">English</option>
              <option value="de">Deutsch</option>
            </select>
          </div>
        </div>

        <!-- Terms & Privacy -->
        <div class="flex items-start space-x-2">
          <input
            id="terms"
            :checked="form.terms_accepted"
            @change="$emit('update:form', { ...form, terms_accepted: $event.target.checked })"
            type="checkbox"
            class="mt-0.5 w-4 h-4 text-secondary-600 bg-white dark:bg-dark-700 border-neutral-300 dark:border-dark-600 rounded focus:ring-secondary-500 focus:ring-2"
          />
          <label for="terms" class="text-xs text-neutral-600 dark:text-neutral-400">
            I agree to the
            <router-link to="/terms-of-service" class="text-secondary-600 hover:text-secondary-700 dark:text-secondary-400 dark:hover:text-secondary-300 underline">Terms</router-link>
            and
            <router-link to="/privacy-policy" class="text-secondary-600 hover:text-secondary-700 dark:text-secondary-400 dark:hover:text-secondary-300 underline">Privacy Policy</router-link>
          </label>
        </div>
        
        <!-- Custom Terms Error -->
        <div v-if="termsError" class="rounded-lg bg-warning-50 dark:bg-warning-900/20 border border-warning-200 dark:border-warning-800 p-3">
          <p class="text-sm text-warning-700 dark:text-warning-300">{{ termsError }}</p>
        </div>

        <!-- Error Message -->
        <div v-if="error" class="rounded-lg bg-danger-50 dark:bg-danger-900/20 border border-danger-200 dark:border-danger-800 p-3 animate-shake">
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
import { defineProps, defineEmits } from 'vue'
import Button from '@/components/ui/Button.vue'
import Input from '@/components/ui/Input.vue'
import Card from '@/components/ui/Card.vue'

defineProps({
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

defineEmits(['update:form', 'submit'])
</script>

<style scoped>
/* Form input spacing - balanced for above-the-fold fit */
.form-spacing > * + * {
  margin-top: 0.875rem; /* 14px - reduced from 18px for better fit */
}
</style>
