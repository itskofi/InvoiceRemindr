<template>
  <span :class="badgeClasses" class="inline-flex items-center font-medium rounded-full transition-all duration-200" :aria-hidden="ariaHidden">
    <!-- Icon (optional) -->
    <span v-if="$slots.icon" class="mr-1.5">
      <slot name="icon" />
    </span>
    
    <!-- Pulse indicator for urgent states -->
    <span v-if="pulse" class="relative flex h-2 w-2 mr-2">
      <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75" :class="pulseColor"></span>
      <span class="relative inline-flex rounded-full h-2 w-2" :class="pulseColor"></span>
    </span>
    
    <slot />
  </span>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  variant: {
    type: String,
    default: 'default',
    validator: (value) => ['default', 'primary', 'secondary', 'success', 'warning', 'danger', 'info'].includes(value),
  },
  size: {
    type: String,
    default: 'md',
    validator: (value) => ['sm', 'md', 'lg'].includes(value),
  },
  pulse: {
    type: Boolean,
    default: false,
  },
  outlined: {
    type: Boolean,
    default: false,
  },
  ariaHidden: {
    type: Boolean,
    default: false,
  },
})

const badgeClasses = computed(() => {
  const classes = []
  
  // Size styles
  const sizes = {
    sm: 'px-2 py-0.5 text-xs',
    md: 'px-2.5 py-1 text-sm',
    lg: 'px-3 py-1.5 text-base',
  }
  
  // Variant styles
  const variants = props.outlined ? {
    default: 'bg-transparent border border-neutral-300 dark:border-neutral-600 text-neutral-700 dark:text-neutral-300',
    primary: 'bg-transparent border border-primary-500 text-primary-600 dark:text-primary-400',
    secondary: 'bg-transparent border border-secondary-500 text-secondary-600 dark:text-secondary-400',
    success: 'bg-transparent border border-success-500 text-success-600 dark:text-success-400',
    warning: 'bg-transparent border border-warning-500 text-warning-600 dark:text-warning-400',
    danger: 'bg-transparent border border-danger-500 text-danger-600 dark:text-danger-400',
    info: 'bg-transparent border border-blue-500 text-blue-600 dark:text-blue-400',
  } : {
    default: 'bg-neutral-100 dark:bg-neutral-700 text-neutral-700 dark:text-neutral-300',
    primary: 'bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300',
    secondary: 'bg-secondary-100 dark:bg-secondary-900/30 text-secondary-700 dark:text-secondary-300',
    success: 'bg-success-100 dark:bg-success-900/30 text-success-700 dark:text-success-300',
    warning: 'bg-warning-100 dark:bg-warning-900/30 text-warning-700 dark:text-warning-300',
    danger: 'bg-danger-100 dark:bg-danger-900/30 text-danger-700 dark:text-danger-300',
    info: 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300',
  }
  
  classes.push(sizes[props.size])
  classes.push(variants[props.variant])
  
  return classes.join(' ')
})

const pulseColor = computed(() => {
  const colors = {
    default: 'bg-neutral-400',
    primary: 'bg-primary-500',
    secondary: 'bg-secondary-500',
    success: 'bg-success-500',
    warning: 'bg-warning-500',
    danger: 'bg-danger-500',
    info: 'bg-blue-500',
  }
  
  return colors[props.variant]
})
</script>

