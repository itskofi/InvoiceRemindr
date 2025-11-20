<template>
  <Card :padding="padding">
    <div class="text-center py-12">
      <div class="inline-flex items-center justify-center rounded-2xl mb-6 bg-gradient-to-br" :class="[iconContainerSize, iconContainerColors]">
        <component :is="'svg'" class="text-white" :class="iconSize" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="icon" />
        </component>
      </div>
      <h3 class="text-xl font-semibold text-neutral-900 dark:text-neutral-50 mb-2">{{ title }}</h3>
      <p class="text-neutral-600 dark:text-neutral-400 mb-6">{{ description }}</p>
      <slot name="action">
        <Button v-if="action" :variant="action.variant || 'primary'" :size="action.size || 'lg'" @click="handleAction">
          <template v-if="action.icon" #icon>
            <component :is="'svg'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="action.icon" />
            </component>
          </template>
          {{ action.text }}
        </Button>
      </slot>
    </div>
  </Card>
</template>

<script setup>
import { computed } from 'vue'
import Card from '../ui/Card.vue'
import Button from '../ui/Button.vue'

const props = defineProps({
  icon: {
    type: String,
    required: true
  },
  title: {
    type: String,
    required: true
  },
  description: {
    type: String,
    required: true
  },
  action: {
    type: Object,
    default: null,
    validator: (value) => {
      return !value || value.text
    }
  },
  variant: {
    type: String,
    default: 'primary',
    validator: (value) => ['primary', 'secondary', 'neutral'].includes(value)
  },
  padding: {
    type: String,
    default: 'lg'
  },
  iconSize: {
    type: String,
    default: 'w-10 h-10'
  },
  iconContainerSize: {
    type: String,
    default: 'w-20 h-20'
  }
})

const emit = defineEmits(['action'])

const iconContainerColors = computed(() => {
  const variantMap = {
    primary: 'from-primary-100 to-secondary-100 dark:from-primary-900/20 dark:to-secondary-900/20 text-primary-600 dark:text-primary-400',
    secondary: 'from-secondary-100 to-primary-100 dark:from-secondary-900/20 dark:to-primary-900/20 text-secondary-600 dark:text-secondary-400',
    neutral: 'from-neutral-100 to-neutral-200 dark:from-neutral-900/20 dark:to-neutral-800/10 text-neutral-600 dark:text-neutral-400'
  }
  return variantMap[props.variant]
})

const handleAction = () => {
  if (props.action?.onClick) {
    props.action.onClick()
  }
  emit('action')
}
</script>
