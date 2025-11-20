<template>
  <Card padding="lg" class="mb-8 animate-fade-in-down">
    <nav aria-label="Progress">
      <ol class="flex items-center w-full">
        <li
          v-for="(step, index) in steps"
          :key="step.id"
          class="flex-1 flex flex-col items-center relative"
        >
          <!-- Step Circle -->
          <div
            class="relative flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full transition-all duration-300 z-10"
            :class="currentStep > index ? 'bg-gradient-to-br from-success-500 to-success-600 shadow-glow-sm' : currentStep === index ? 'bg-gradient-to-br from-primary-500 to-primary-600 shadow-glow-sm scale-110' : 'bg-neutral-200 dark:bg-dark-700'"
          >
            <svg v-if="currentStep > index" class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
            </svg>
            <span v-else class="text-sm font-semibold" :class="currentStep === index ? 'text-white' : 'text-neutral-600 dark:text-neutral-400'">
              {{ index + 1 }}
            </span>
          </div>
          
          <!-- Connecting Line - Only show if not last step -->
          <div 
            v-if="index < steps.length - 1" 
            class="absolute top-6 left-1/2 w-full h-0.5 -translate-y-1/2"
            style="z-index: 0;"
          >
            <div 
              class="h-full rounded-full transition-all duration-500" 
              :class="currentStep > index ? 'bg-gradient-to-r from-success-500 to-success-600' : 'bg-neutral-300 dark:bg-dark-600'"
            ></div>
          </div>
          
          <!-- Step Label - Below the circle -->
          <div class="mt-3 text-center">
            <span
              class="text-xs font-semibold tracking-wide uppercase block mb-1"
              :class="currentStep >= index ? 'text-primary-600 dark:text-primary-400' : 'text-neutral-500 dark:text-neutral-400'"
            >
              Step {{ index + 1 }}
            </span>
            <span class="text-sm font-medium text-neutral-900 dark:text-neutral-50 whitespace-nowrap">{{ step.name }}</span>
          </div>
        </li>
      </ol>
    </nav>
  </Card>
</template>

<script setup>
import Card from '@/components/ui/Card.vue'

defineProps({
  steps: {
    type: Array,
    required: true
  },
  currentStep: {
    type: Number,
    required: true
  }
})
</script>
