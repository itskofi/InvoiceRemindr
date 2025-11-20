<template>
  <Card :hoverable="hoverable" :class="cardClass">
    <div v-if="gradientEffect" class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500" :class="gradientClass"></div>
    <div :class="{ 'relative': gradientEffect, 'flex items-center gap-4': layout === 'horizontal' }">
      <!-- Badge - positioned absolutely for vertical layout -->
      <Badge v-if="badge && layout === 'vertical'" :variant="badge.variant" :pulse="badge.pulse" class="absolute top-0 right-0">
        {{ badge.text }}
      </Badge>

      <div :class="layout === 'vertical' ? 'mb-4' : 'flex-shrink-0'">
        <div v-if="icon" class="bg-gradient-to-br rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300" :class="[iconSizeClass, iconColorClass]">
          <component :is="'svg'" class="text-white" :class="iconClass" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="icon" />
          </component>
        </div>
      </div>

      <div :class="layout === 'horizontal' ? 'flex-1 min-w-0' : ''">
        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400 mb-1">{{ label }}</p>
        <div class="flex items-center space-x-2">
          <p class="font-bold text-neutral-900 dark:text-neutral-50" :class="valueSize">{{ value }}</p>
          <Badge v-if="badge && layout === 'horizontal'" :variant="badge.variant" :pulse="badge.pulse" class="text-xs">
            {{ badge.text }}
          </Badge>
        </div>
      </div>
    </div>
  </Card>
</template>

<script setup>
import { computed } from 'vue'
import Card from '../ui/Card.vue'
import Badge from '../ui/Badge.vue'

const props = defineProps({
  label: {
    type: String,
    required: true
  },
  value: {
    type: [String, Number],
    required: true
  },
  icon: {
    type: String,
    default: null
  },
  variant: {
    type: String,
    default: 'primary',
    validator: (value) => ['primary', 'secondary', 'success', 'warning', 'danger'].includes(value)
  },
  badge: {
    type: Object,
    default: null,
    validator: (value) => {
      return !value || (value.text && value.variant)
    }
  },
  hoverable: {
    type: Boolean,
    default: true
  },
  layout: {
    type: String,
    default: 'vertical',
    validator: (value) => ['vertical', 'horizontal'].includes(value)
  },
  gradientEffect: {
    type: Boolean,
    default: false
  },
  valueSize: {
    type: String,
    default: 'text-2xl',
    validator: (value) => ['text-xl', 'text-2xl', 'text-3xl'].includes(value)
  },
  animationDelay: {
    type: String,
    default: null
  }
})

const cardClass = computed(() => {
  const classes = ['relative overflow-hidden group']
  if (props.gradientEffect || props.animationDelay) {
    classes.push('animate-fade-in-up')
  }
  if (props.animationDelay) {
    classes.push(props.animationDelay)
  }
  return classes.join(' ')
})

const gradientClass = computed(() => {
  const variantMap = {
    primary: 'from-primary-500/10',
    secondary: 'from-secondary-500/10',
    success: 'from-success-500/10',
    warning: 'from-warning-500/10',
    danger: 'from-danger-500/10'
  }
  return `${variantMap[props.variant]} to-transparent`
})

const iconSizeClass = computed(() => {
  return props.layout === 'vertical' ? 'w-12 h-12' : 'w-12 h-12'
})

const iconClass = computed(() => {
  return props.layout === 'vertical' ? 'w-6 h-6' : 'w-6 h-6'
})

const iconColorClass = computed(() => {
  const variantMap = {
    primary: 'from-primary-500 to-primary-600',
    secondary: 'from-secondary-500 to-secondary-600',
    success: 'from-success-500 to-success-600',
    warning: 'from-warning-500 to-warning-600',
    danger: 'from-danger-500 to-danger-600'
  }

  if (props.layout === 'horizontal') {
    const bgVariantMap = {
      primary: 'from-primary-100 to-primary-200 dark:from-primary-900/20 dark:to-primary-800/10',
      secondary: 'from-secondary-100 to-secondary-200 dark:from-secondary-900/20 dark:to-secondary-800/10',
      success: 'from-success-100 to-success-200 dark:from-success-900/20 dark:to-success-800/10',
      warning: 'from-warning-100 to-warning-200 dark:from-warning-900/20 dark:to-warning-800/10',
      danger: 'from-danger-100 to-danger-200 dark:from-danger-900/20 dark:to-danger-800/10'
    }
    return bgVariantMap[props.variant]
  }

  return variantMap[props.variant]
})
</script>
