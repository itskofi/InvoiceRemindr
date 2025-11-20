<template>
  <div
    :class="toastClasses"
    class="relative overflow-hidden bg-white dark:bg-dark-800 rounded-xl shadow-soft-xl border animate-slide-in-right"
    role="alert"
    aria-live="polite"
    aria-atomic="true"
  >
    <!-- Content -->
    <div class="flex items-start p-4 gap-3">
      <!-- Icon -->
      <div :class="iconContainerClasses" class="flex-shrink-0 w-10 h-10 rounded-lg flex items-center justify-center">
        <component :is="iconComponent" class="w-5 h-5" />
      </div>
      
      <!-- Message -->
      <div class="flex-1 pt-0.5">
        <p v-if="title" class="font-semibold text-sm mb-0.5" :class="titleClasses">{{ title }}</p>
        <p class="text-sm" :class="messageClasses">{{ message }}</p>
      </div>
      
      <!-- Close Button -->
      <button
        @click="handleClose"
        class="flex-shrink-0 text-neutral-400 hover:text-neutral-600 dark:hover:text-neutral-200 transition-colors ml-2"
        aria-label="Close notification"
      >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>
    </div>
    
    <!-- Progress Bar -->
    <div
      v-if="showProgress && duration > 0"
      class="absolute bottom-0 left-0 h-1 transition-all ease-linear"
      :class="progressBarClasses"
      :style="{ width: `${progress}%` }"
    ></div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, h } from 'vue'

const props = defineProps({
  id: {
    type: [String, Number],
    required: true,
  },
  ariaLabel: {
    type: String,
    default: '',
  },
  variant: {
    type: String,
    default: 'info',
    validator: (value) => ['success', 'error', 'warning', 'info'].includes(value),
  },
  title: {
    type: String,
    default: '',
  },
  message: {
    type: String,
    required: true,
  },
  duration: {
    type: Number,
    default: 5000, // 5 seconds
  },
  showProgress: {
    type: Boolean,
    default: true,
  },
})

const emit = defineEmits(['close'])

const progress = ref(100)
let progressInterval = null
let autoCloseTimeout = null

// Icon components as render functions
const icons = {
  success: () => h('svg', { class: 'w-5 h-5', fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
    h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M5 13l4 4L19 7' })
  ]),
  error: () => h('svg', { class: 'w-5 h-5', fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
    h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M6 18L18 6M6 6l12 12' })
  ]),
  warning: () => h('svg', { class: 'w-5 h-5', fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
    h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z' })
  ]),
  info: () => h('svg', { class: 'w-5 h-5', fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
    h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z' })
  ]),
}

const iconComponent = computed(() => icons[props.variant])

const toastClasses = computed(() => {
  const variants = {
    success: 'border-success-200 dark:border-success-800',
    error: 'border-danger-200 dark:border-danger-800',
    warning: 'border-warning-200 dark:border-warning-800',
    info: 'border-primary-200 dark:border-primary-800',
  }
  return variants[props.variant]
})

const iconContainerClasses = computed(() => {
  const variants = {
    success: 'bg-success-100 dark:bg-success-900/30 text-success-600 dark:text-success-400',
    error: 'bg-danger-100 dark:bg-danger-900/30 text-danger-600 dark:text-danger-400',
    warning: 'bg-warning-100 dark:bg-warning-900/30 text-warning-600 dark:text-warning-400',
    info: 'bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400',
  }
  return variants[props.variant]
})

const titleClasses = computed(() => {
  const variants = {
    success: 'text-success-900 dark:text-success-100',
    error: 'text-danger-900 dark:text-danger-100',
    warning: 'text-warning-900 dark:text-warning-100',
    info: 'text-primary-900 dark:text-primary-100',
  }
  return variants[props.variant]
})

const messageClasses = computed(() => {
  return 'text-neutral-700 dark:text-neutral-300'
})

const progressBarClasses = computed(() => {
  const variants = {
    success: 'bg-success-500',
    error: 'bg-danger-500',
    warning: 'bg-warning-500',
    info: 'bg-primary-500',
  }
  return variants[props.variant]
})

const handleClose = () => {
  clearTimers()
  emit('close', props.id)
}

const clearTimers = () => {
  if (progressInterval) {
    clearInterval(progressInterval)
    progressInterval = null
  }
  if (autoCloseTimeout) {
    clearTimeout(autoCloseTimeout)
    autoCloseTimeout = null
  }
}

const startAutoClose = () => {
  if (props.duration > 0) {
    const startTime = Date.now()
    const updateInterval = 50 // Update progress every 50ms
    
    progressInterval = setInterval(() => {
      const elapsed = Date.now() - startTime
      const remaining = Math.max(0, props.duration - elapsed)
      progress.value = (remaining / props.duration) * 100
      
      if (remaining === 0) {
        clearInterval(progressInterval)
      }
    }, updateInterval)
    
    autoCloseTimeout = setTimeout(() => {
      handleClose()
    }, props.duration)
  }
}

onMounted(() => {
  startAutoClose()
})

onUnmounted(() => {
  clearTimers()
})
</script>

<style scoped>
/* Additional animations could be added here if needed */
</style>




