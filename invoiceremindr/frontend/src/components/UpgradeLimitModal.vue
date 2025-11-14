<template>
  <Teleport to="body">
    <Transition name="modal">
      <div v-if="isOpen" class="fixed inset-0 z-50 overflow-y-auto" @click.self="closeModal">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black/30 backdrop-blur-sm transition-opacity"></div>
        
        <!-- Modal Container -->
        <div class="flex min-h-full items-center justify-center p-4">
          <div 
            class="relative w-full max-w-md transform overflow-hidden rounded-2xl bg-white dark:bg-dark-800 p-6 text-left align-middle shadow-xl transition-all border border-neutral-200 dark:border-dark-700"
            @click.stop
          >
            <!-- Close Button -->
            <button
              @click="closeModal"
              class="absolute top-4 right-4 text-neutral-400 hover:text-neutral-600 dark:hover:text-neutral-200 transition-colors"
            >
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>

            <!-- Icon -->
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-gradient-to-br from-primary-100 to-secondary-100 dark:from-primary-900/30 dark:to-secondary-900/30 mb-4">
              <svg class="h-8 w-8 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
              </svg>
            </div>

            <!-- Title -->
            <h3 class="text-xl font-bold text-center text-neutral-900 dark:text-neutral-50 mb-2">
              Invoice Limit Reached
            </h3>

            <!-- Description -->
            <div class="mt-2 mb-6">
              <p class="text-sm text-center text-neutral-600 dark:text-neutral-400">
                You've reached your invoice limit of <span class="font-semibold text-neutral-900 dark:text-neutral-50">{{ invoiceLimit }}</span> unpaid invoices.
              </p>
              <p class="text-sm text-center text-neutral-600 dark:text-neutral-400 mt-2">
                Upgrade your plan to create more invoices and unlock additional features.
              </p>
            </div>

            <!-- Current Stats -->
            <div class="bg-neutral-50 dark:bg-dark-700 rounded-lg p-4 mb-6 border border-neutral-200 dark:border-dark-600">
              <div class="flex items-center justify-between mb-3">
                <span class="text-sm font-medium text-neutral-700 dark:text-neutral-300">Current Plan</span>
                <Badge variant="neutral">{{ currentPlan || 'Free' }}</Badge>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-neutral-700 dark:text-neutral-300">Unpaid Invoices</span>
                <span class="text-sm font-bold text-neutral-900 dark:text-neutral-50">{{ unpaidCount }} / {{ invoiceLimit }}</span>
              </div>
            </div>

            <!-- Benefits -->
            <div class="mb-6">
              <p class="text-sm font-semibold text-neutral-900 dark:text-neutral-50 mb-3">Upgrade to unlock:</p>
              <ul class="space-y-2">
                <li class="flex items-center text-sm text-neutral-600 dark:text-neutral-400">
                  <svg class="w-5 h-5 text-success-600 dark:text-success-400 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                  </svg>
                  More invoice slots
                </li>
                <li class="flex items-center text-sm text-neutral-600 dark:text-neutral-400">
                  <svg class="w-5 h-5 text-success-600 dark:text-success-400 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                  </svg>
                  Priority email support
                </li>
                <li class="flex items-center text-sm text-neutral-600 dark:text-neutral-400">
                  <svg class="w-5 h-5 text-success-600 dark:text-success-400 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                  </svg>
                  Advanced reporting features
                </li>
                <li class="flex items-center text-sm text-neutral-600 dark:text-neutral-400">
                  <svg class="w-5 h-5 text-success-600 dark:text-success-400 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                  </svg>
                  Automated reminder workflows
                </li>
              </ul>
            </div>

            <!-- Actions -->
            <div class="flex flex-col-reverse sm:flex-row gap-3">
              <Button
                @click="closeModal"
                variant="ghost"
                full-width
                class="sm:w-1/2"
              >
                Maybe Later
              </Button>
              <Button
                @click="goToSubscription"
                variant="primary"
                full-width
                class="sm:w-1/2"
              >
                <template #icon>
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                  </svg>
                </template>
                Upgrade Now
              </Button>
            </div>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup lang="ts">
import Button from './ui/Button.vue'
import Badge from './ui/Badge.vue'

defineProps({
  isOpen: {
    type: Boolean,
    required: true
  },
  invoiceLimit: {
    type: Number,
    default: 5
  },
  unpaidCount: {
    type: Number,
    default: 0
  },
  currentPlan: {
    type: String,
    default: 'Free'
  }
})

const emit = defineEmits(['close', 'upgrade'])

const closeModal = () => {
  emit('close')
}

const goToSubscription = () => {
  emit('upgrade')
}
</script>

<style scoped>
.modal-enter-active,
.modal-leave-active {
  transition: opacity 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}

.modal-enter-active .relative,
.modal-leave-active .relative {
  transition: transform 0.3s ease, opacity 0.3s ease;
}

.modal-enter-from .relative,
.modal-leave-to .relative {
  transform: scale(0.95);
  opacity: 0;
}
</style>
