<template>
  <div :class="containerClasses" class="inline-flex items-center justify-center" role="status" aria-live="polite">
    <svg
      :class="spinnerClasses"
      class="animate-spin"
      xmlns="http://www.w3.org/2000/svg"
      fill="none"
      viewBox="0 0 24 24"
    >
      <circle
        class="opacity-25"
        cx="12"
        cy="12"
        r="10"
        stroke="currentColor"
        stroke-width="4"
      ></circle>
      <path
        class="opacity-75"
        fill="currentColor"
        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
      ></path>
    </svg>
    <span v-if="label" :class="labelClasses" class="ml-3 font-medium">{{ label }}</span>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  size: {
    type: String,
    default: 'md',
    validator: (value) => ['xs', 'sm', 'md', 'lg', 'xl'].includes(value),
  },
  color: {
    type: String,
    default: 'primary',
    validator: (value) => ['primary', 'secondary', 'white', 'neutral'].includes(value),
  },
  label: {
    type: String,
    default: '',
  },
  centered: {
    type: Boolean,
    default: false,
  },
})

const spinnerClasses = computed(() => {
  const classes = []
  
  // Size styles
  const sizes = {
    xs: 'w-3 h-3',
    sm: 'w-4 h-4',
    md: 'w-6 h-6',
    lg: 'w-8 h-8',
    xl: 'w-12 h-12',
  }
  
  // Color styles
  const colors = {
    primary: 'text-primary-600 dark:text-primary-400',
    secondary: 'text-secondary-600 dark:text-secondary-400',
    white: 'text-white',
    neutral: 'text-neutral-600 dark:text-neutral-400',
  }
  
  classes.push(sizes[props.size])
  classes.push(colors[props.color])
  
  return classes.join(' ')
})

const labelClasses = computed(() => {
  const colors = {
    primary: 'text-primary-600 dark:text-primary-400',
    secondary: 'text-secondary-600 dark:text-secondary-400',
    white: 'text-white',
    neutral: 'text-neutral-600 dark:text-neutral-400',
  }
  
  return colors[props.color]
})

const containerClasses = computed(() => {
  return props.centered ? 'flex items-center justify-center w-full py-12' : ''
})
</script>

