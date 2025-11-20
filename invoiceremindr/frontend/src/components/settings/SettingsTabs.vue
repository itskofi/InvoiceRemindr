<template>
  <Card padding="none" class="mb-6">
    <div class="border-b border-neutral-200 dark:border-dark-700">
      <nav class="flex -mb-px">
        <button
          v-for="tab in tabs"
          :key="tab.id"
          @click="$emit('update:modelValue', tab.id)"
          :class="modelValue === tab.id ? 'border-primary-600 text-primary-600 dark:text-primary-400' : 'border-transparent text-neutral-500 hover:text-neutral-700 hover:border-neutral-300 dark:text-neutral-400 dark:hover:text-neutral-300'"
          class="flex items-center px-6 py-4 text-sm font-medium border-b-2 transition-all duration-200"
        >
          <component :is="tab.icon" class="w-5 h-5 mr-2" />
          {{ tab.label }}
        </button>
      </nav>
    </div>
  </Card>
</template>

<script setup>
import Card from '@/components/ui/Card.vue'

defineProps({
  modelValue: {
    type: String,
    required: true
  },
  tabs: {
    type: Array,
    required: true
  }
})

defineEmits(['update:modelValue'])
</script>
