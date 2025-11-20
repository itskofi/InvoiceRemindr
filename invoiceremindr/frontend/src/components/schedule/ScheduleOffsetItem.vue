<template>
  <div class="flex items-center space-x-3 p-3 bg-neutral-50 dark:bg-dark-800 rounded-lg">
    <div class="flex-shrink-0 w-8 h-8 rounded-full bg-gradient-to-br from-secondary-400 to-secondary-600 flex items-center justify-center">
      <span class="text-xs font-semibold text-white">{{ index + 1 }}</span>
    </div>
    <div class="flex-1 grid grid-cols-1 gap-3 sm:grid-cols-2">
      <div>
        <label :for="`offset-days-${index}`" class="block text-xs font-medium text-neutral-700 dark:text-neutral-300 mb-1">
          Days from due date
        </label>
        <input
          :id="`offset-days-${index}`"
          type="number"
          :value="offset.days"
          @input="updateDays($event.target.value)"
          class="block w-full px-3 py-2 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-500"
          placeholder="e.g., -7 or 3"
        />
        <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">
          Negative = before, Positive = after
        </p>
      </div>
      <div>
        <label :for="`offset-tone-${index}`" class="block text-xs font-medium text-neutral-700 dark:text-neutral-300 mb-1">
          Email tone
        </label>
        <select
          :id="`offset-tone-${index}`"
          :value="offset.tone"
          @change="updateTone($event.target.value)"
          class="block w-full px-3 py-2 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-500"
        >
          <option value="friendly">Friendly</option>
          <option value="professional">Professional</option>
          <option value="urgent">Urgent</option>
        </select>
      </div>
    </div>
    <Button
      @click="$emit('remove', index)"
      variant="danger"
      size="sm"
      aria-label="Remove reminder"
    >
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
      </svg>
    </Button>
  </div>
</template>

<script setup>
import Button from '@/components/ui/Button.vue'

const props = defineProps({
  offset: {
    type: Object,
    required: true,
    validator: (offset) => {
      return typeof offset.days !== 'undefined' && offset.tone
    }
  },
  index: {
    type: Number,
    required: true
  }
})

const emit = defineEmits(['update', 'remove'])

const updateDays = (value) => {
  const days = parseInt(value, 10)
  if (!isNaN(days)) {
    emit('update', { ...props.offset, days })
  }
}

const updateTone = (tone) => {
  emit('update', { ...props.offset, tone })
}
</script>
