<template>
  <div
    :class="skeletonClasses"
    class="animate-pulse bg-neutral-200 dark:bg-dark-700 relative overflow-hidden"
  >
    <div class="shimmer absolute inset-0"></div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  width: {
    type: String,
    default: '100%',
  },
  height: {
    type: String,
    default: '1rem',
  },
  variant: {
    type: String,
    default: 'text',
    validator: (value) => ['text', 'circular', 'rectangular', 'rounded'].includes(value),
  },
})

const skeletonClasses = computed(() => {
  const classes = []
  
  // Variant styles
  const variants = {
    text: 'rounded',
    circular: 'rounded-full',
    rectangular: '',
    rounded: 'rounded-lg',
  }
  
  classes.push(variants[props.variant])
  
  return classes.join(' ')
})

const skeletonStyles = computed(() => {
  return {
    width: props.width,
    height: props.height,
  }
})
</script>

<style scoped>
div {
  width: v-bind('props.width');
  height: v-bind('props.height');
}
</style>

