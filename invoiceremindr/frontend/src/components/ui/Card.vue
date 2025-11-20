<template>
  <div
    :class="cardClasses"
    class="bg-white dark:bg-dark-800 rounded-xl transition-all duration-300"
    :role="role"
    :aria-labelledby="headerId || undefined"
  >
    <!-- Card Header -->
    <div v-if="$slots.header || title || $slots.headerAction" class="px-6 py-4 border-b border-neutral-200 dark:border-dark-700">
      <slot name="header">
        <div class="flex items-center justify-between gap-4">
          <h3 :id="headerId" class="text-lg font-semibold text-neutral-900 dark:text-neutral-50">{{ title }}</h3>
          <div v-if="$slots.headerAction" class="flex-shrink-0">
            <slot name="headerAction" />
          </div>
        </div>
      </slot>
    </div>
    
    <!-- Card Body -->
    <div :class="paddingClasses">
      <slot />
    </div>
    
    <!-- Card Footer -->
    <div v-if="$slots.footer" class="px-6 py-4 border-t border-neutral-200 dark:border-dark-700 bg-neutral-50 dark:bg-dark-900/50 rounded-b-xl">
      <slot name="footer" />
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  title: {
    type: String,
    default: '',
  },
  role: {
    type: String,
    default: 'group',
  },
  hoverable: {
    type: Boolean,
    default: false,
  },
  bordered: {
    type: Boolean,
    default: true,
  },
  shadow: {
    type: String,
    default: 'soft',
    validator: (value) => ['none', 'soft', 'soft-lg', 'soft-xl'].includes(value),
  },
  padding: {
    type: String,
    default: 'normal',
    validator: (value) => ['none', 'sm', 'normal', 'lg'].includes(value),
  },
  glass: {
    type: Boolean,
    default: false,
  },
})

const cardClasses = computed(() => {
  const classes = []
  
  // Border
  if (props.bordered) {
    classes.push('border border-neutral-200 dark:border-dark-700')
  }
  
  // Shadow
  if (props.shadow !== 'none') {
    classes.push(`shadow-${props.shadow}`)
  }
  
  // Hover effect
  if (props.hoverable) {
    classes.push('hover:shadow-soft-xl hover:scale-[1.02] hover:border-primary-300 dark:hover:border-primary-600 cursor-pointer')
  }
  
  // Glass effect
  if (props.glass) {
    classes.push('glass')
  }
  
  return classes.join(' ')
})

const paddingClasses = computed(() => {
  const paddings = {
    none: '',
    sm: 'p-4',
    normal: 'p-6',
    lg: 'p-8',
  }
  
  return paddings[props.padding]
})

// header id for aria-labelledby
const headerId = `card-header-${Math.random().toString(36).slice(2, 9)}`
</script>

