<template>
  <Modal
    :model-value="isOpen"
    title="Delete Account"
    size="md"
    :close-on-backdrop="false"
    @update:model-value="handleClose"
  >
    <div class="space-y-4">
      <!-- Warning Icon -->
      <div class="flex justify-center">
        <div class="w-16 h-16 bg-danger-100 dark:bg-danger-900/30 text-danger-600 dark:text-danger-400 rounded-full flex items-center justify-center">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
          </svg>
        </div>
      </div>
      
      <!-- Warning Message -->
      <div class="text-center space-y-2">
        <p class="text-base font-semibold text-neutral-900 dark:text-neutral-50">
          This action cannot be undone
        </p>
        <p class="text-sm text-neutral-600 dark:text-neutral-400">
          Deleting your account will permanently remove:
        </p>
      </div>

      <!-- Warning List -->
      <div class="bg-danger-50 dark:bg-danger-900/20 border border-danger-200 dark:border-danger-800 rounded-lg p-4">
        <ul class="space-y-2 text-sm text-danger-900 dark:text-danger-300">
          <li class="flex items-start">
            <svg class="w-5 h-5 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
            </svg>
            <span>All your clients and their data</span>
          </li>
          <li class="flex items-start">
            <svg class="w-5 h-5 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
            </svg>
            <span>All invoices and reminder history</span>
          </li>
          <li class="flex items-start">
            <svg class="w-5 h-5 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
            </svg>
            <span>All email templates and schedules</span>
          </li>
          <li class="flex items-start">
            <svg class="w-5 h-5 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
            </svg>
            <span>Your account settings and preferences</span>
          </li>
        </ul>
      </div>

      <!-- Password Input -->
      <div class="pt-2">
        <label for="delete-password" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-2">
          Enter your password to confirm
        </label>
        <Input
          id="delete-password"
          v-model="password"
          type="password"
          placeholder="Your password"
          required
          :error="error"
          @keyup.enter="handleConfirm"
        >
          <template #icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
          </template>
        </Input>
      </div>
    </div>
    
    <!-- Footer Buttons -->
    <template #footer>
      <div class="flex items-center justify-end gap-3">
        <Button
          @click="handleClose"
          variant="ghost"
          size="md"
          :disabled="isDeleting"
        >
          Cancel
        </Button>
        <Button
          @click="handleConfirm"
          variant="danger"
          size="md"
          :loading="isDeleting"
          :disabled="isDeleting || !password"
        >
          <template #icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
            </svg>
          </template>
          Delete My Account
        </Button>
      </div>
    </template>
  </Modal>
</template>

<script setup>
import { ref, watch } from 'vue'
import Modal from '@/components/ui/Modal.vue'
import Button from '@/components/ui/Button.vue'
import Input from '@/components/ui/Input.vue'

const props = defineProps({
  modelValue: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['update:modelValue', 'confirm'])

const isOpen = ref(props.modelValue)
const password = ref('')
const error = ref('')
const isDeleting = ref(false)

watch(() => props.modelValue, (newValue) => {
  isOpen.value = newValue
  if (newValue) {
    // Reset form when dialog opens
    password.value = ''
    error.value = ''
  }
})

const handleClose = () => {
  if (!isDeleting.value) {
    emit('update:modelValue', false)
  }
}

const handleConfirm = async () => {
  if (!password.value || isDeleting.value) {
    return
  }

  error.value = ''
  isDeleting.value = true

  try {
    emit('confirm', password.value)
  } catch (err) {
    error.value = err.message || 'An error occurred'
    isDeleting.value = false
  }
}
</script>

