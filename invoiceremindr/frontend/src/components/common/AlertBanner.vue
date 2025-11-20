<template>
  <div v-if="visible" :class="containerClass">
    <Card padding="none" :class="cardClass">
      <div class="px-6 py-4">
        <div class="flex items-start">
          <div class="flex-shrink-0">
            <component :is="'svg'" class="h-6 w-6" :class="iconColor" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="icon" />
            </component>
          </div>
          <div class="ml-3 flex-1">
            <h3 class="text-sm font-semibold mb-2" :class="titleColor">
              {{ title }}
            </h3>
            <div v-if="$slots.default" :class="contentColor">
              <slot></slot>
            </div>
            <p v-else class="mt-1 text-sm" :class="contentColor">
              {{ message }}
            </p>
            <div v-if="actions && actions.length > 0" class="mt-3 flex gap-2 flex-wrap">
              <Button
                v-for="(action, index) in actions"
                :key="index"
                @click="handleAction(action)"
                :variant="action.variant || variant"
                :size="action.size || 'sm'"
              >
                {{ action.text }}
              </Button>
            </div>
            <slot name="actions"></slot>
          </div>
          <button
            v-if="dismissible"
            @click="handleDismiss"
            class="ml-3 flex-shrink-0 transition-colors"
            :class="dismissColor"
          >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>
      </div>
    </Card>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import Card from '../ui/Card.vue'
import Button from '../ui/Button.vue'

const props = defineProps({
  title: {
    type: String,
    required: true
  },
  message: {
    type: String,
    default: ''
  },
  icon: {
    type: String,
    default: 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'
  },
  variant: {
    type: String,
    default: 'warning',
    validator: (value) => ['primary', 'secondary', 'success', 'warning', 'danger', 'info'].includes(value)
  },
  actions: {
    type: Array,
    default: () => []
  },
  dismissible: {
    type: Boolean,
    default: false
  },
  containerClass: {
    type: String,
    default: 'mb-6 animate-fade-in'
  }
})

const emit = defineEmits(['dismiss', 'action'])

const visible = ref(true)

const cardClass = computed(() => {
  const variantMap = {
    primary: 'border-l-4 border-primary-500 bg-primary-50 dark:bg-primary-900/10',
    secondary: 'border-l-4 border-secondary-500 bg-secondary-50 dark:bg-secondary-900/10',
    success: 'border-l-4 border-success-500 bg-success-50 dark:bg-success-900/10',
    warning: 'border-l-4 border-warning-500 bg-warning-50 dark:bg-warning-900/10',
    danger: 'border-l-4 border-danger-500 bg-danger-50 dark:bg-danger-900/20',
    info: 'border-l-4 border-blue-500 bg-blue-50 dark:bg-blue-900/10'
  }
  return variantMap[props.variant]
})

const iconColor = computed(() => {
  const variantMap = {
    primary: 'text-primary-600 dark:text-primary-400',
    secondary: 'text-secondary-600 dark:text-secondary-400',
    success: 'text-success-600 dark:text-success-400',
    warning: 'text-warning-600 dark:text-warning-400',
    danger: 'text-danger-600 dark:text-danger-400',
    info: 'text-blue-600 dark:text-blue-400'
  }
  return variantMap[props.variant]
})

const titleColor = computed(() => {
  const variantMap = {
    primary: 'text-primary-800 dark:text-primary-300',
    secondary: 'text-secondary-800 dark:text-secondary-300',
    success: 'text-success-800 dark:text-success-300',
    warning: 'text-warning-800 dark:text-warning-300',
    danger: 'text-danger-800 dark:text-danger-300',
    info: 'text-blue-800 dark:text-blue-300'
  }
  return variantMap[props.variant]
})

const contentColor = computed(() => {
  const variantMap = {
    primary: 'text-primary-700 dark:text-primary-400',
    secondary: 'text-secondary-700 dark:text-secondary-400',
    success: 'text-success-700 dark:text-success-400',
    warning: 'text-warning-700 dark:text-warning-400',
    danger: 'text-danger-700 dark:text-danger-400',
    info: 'text-blue-700 dark:text-blue-400'
  }
  return variantMap[props.variant]
})

const dismissColor = computed(() => {
  const variantMap = {
    primary: 'text-primary-400 hover:text-primary-600 dark:hover:text-primary-300',
    secondary: 'text-secondary-400 hover:text-secondary-600 dark:hover:text-secondary-300',
    success: 'text-success-400 hover:text-success-600 dark:hover:text-success-300',
    warning: 'text-warning-400 hover:text-warning-600 dark:hover:text-warning-300',
    danger: 'text-danger-400 hover:text-danger-600 dark:hover:text-danger-300',
    info: 'text-blue-400 hover:text-blue-600 dark:hover:text-blue-300'
  }
  return variantMap[props.variant]
})

const handleDismiss = () => {
  visible.value = false
  emit('dismiss')
}

const handleAction = (action) => {
  if (action.onClick) {
    action.onClick()
  }
  emit('action', action)
}
</script>
