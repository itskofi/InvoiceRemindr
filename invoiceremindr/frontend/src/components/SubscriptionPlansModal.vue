<template>
  <Teleport to="body">
    <Transition name="modal">
      <div
        v-if="isOpen"
        class="fixed inset-0 z-50 overflow-y-auto"
        @click.self="close"
      >
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity" @click="close"></div>

        <!-- Modal -->
        <div class="flex min-h-full items-center justify-center p-4">
          <div
            class="relative bg-white dark:bg-dark-800 rounded-2xl shadow-2xl max-w-6xl w-full max-h-[90vh] overflow-hidden transform transition-all"
            @click.stop
          >
            <!-- Header -->
            <div class="sticky top-0 z-10 bg-white dark:bg-dark-800 border-b border-neutral-200 dark:border-dark-700 px-6 py-4">
              <div class="flex items-center justify-between">
                <div>
                  <h2 class="text-2xl font-bold text-neutral-900 dark:text-neutral-50">
                    Choose Your Plan
                  </h2>
                  <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">
                    Select a subscription plan that fits your business needs
                  </p>
                </div>
                <button
                  @click="close"
                  class="p-2 text-neutral-400 hover:text-neutral-600 dark:hover:text-neutral-200 rounded-lg hover:bg-neutral-100 dark:hover:bg-dark-700 transition-colors"
                >
                  <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>
            </div>

            <!-- Content -->
            <div class="p-6 overflow-y-auto max-h-[calc(90vh-120px)]">
              <SubscriptionPlans
                :plans="plans"
                :current-subscription="currentSubscription"
                @select-plan="handleSelectPlan"
              />
            </div>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup lang="ts">
// eslint-disable-next-line @typescript-eslint/ban-ts-comment
// @ts-ignore - Vue component import
import SubscriptionPlans from './SubscriptionPlans.vue'

defineProps<{
  isOpen: boolean
  plans: Array<Record<string, unknown>>
  currentSubscription: Record<string, unknown> | null
}>()

const emit = defineEmits<{
  (e: 'close'): void
  (e: 'select-plan', plan: Record<string, unknown>): void
}>()

const close = () => {
  emit('close')
}

const handleSelectPlan = (plan: Record<string, unknown>) => {
  emit('select-plan', plan)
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
