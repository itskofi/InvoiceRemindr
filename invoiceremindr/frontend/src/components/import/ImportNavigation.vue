<template>
  <div v-if="currentStep < 3" class="px-6 py-4 bg-neutral-50 dark:bg-dark-800 border-t border-neutral-200 dark:border-dark-700 flex justify-between">
    <button
      v-if="currentStep > 0"
      @click="$emit('previous')"
      type="button"
      class="inline-flex items-center px-4 py-2 border border-neutral-300 dark:border-dark-600 shadow-soft text-sm font-medium rounded-lg text-neutral-700 dark:text-neutral-300 bg-white dark:bg-dark-700 hover:bg-neutral-50 dark:hover:bg-dark-600 transition-colors"
    >
      <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
      </svg>
      Previous
    </button>
    <div v-else></div>
    
    <button
      @click="$emit('next')"
      :disabled="!canProceed"
      type="button"
      class="inline-flex items-center px-4 py-2 border border-transparent shadow-soft text-sm font-medium rounded-lg text-white bg-primary hover:bg-primary-600 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
    >
      {{ currentStep === 2 ? 'Import' : 'Next' }}
      <svg class="-mr-1 ml-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
      </svg>
    </button>
  </div>
</template>

<script setup>
defineProps({
  currentStep: {
    type: Number,
    required: true
  },
  canProceed: {
    type: Boolean,
    required: true
  }
})

defineEmits(['previous', 'next'])
</script>
