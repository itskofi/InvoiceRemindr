<template>
  <Card v-if="pagination && pagination.last_page > 1" :class="cardClass">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm text-neutral-600 dark:text-neutral-400">
          Showing
          <span class="font-semibold text-neutral-900 dark:text-neutral-50">{{ startItem }}</span>
          to
          <span class="font-semibold text-neutral-900 dark:text-neutral-50">{{ endItem }}</span>
          of
          <span class="font-semibold text-neutral-900 dark:text-neutral-50">{{ pagination.total }}</span>
          {{ itemLabel }}
        </p>
      </div>
      <div class="flex items-center space-x-2">
        <Button
          @click="handlePrevious"
          :disabled="pagination.current_page === 1"
          variant="ghost"
          size="sm"
        >
          <template #icon>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
          </template>
          Previous
        </Button>
        <Button
          @click="handleNext"
          :disabled="pagination.current_page === pagination.last_page"
          variant="ghost"
          size="sm"
        >
          Next
          <template #iconRight>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
          </template>
        </Button>
      </div>
    </div>
  </Card>
</template>

<script setup>
import { computed } from 'vue'
import Card from '../ui/Card.vue'
import Button from '../ui/Button.vue'

const props = defineProps({
  pagination: {
    type: Object,
    required: true,
    validator: (value) => {
      return value &&
             typeof value.current_page === 'number' &&
             typeof value.last_page === 'number' &&
             typeof value.per_page === 'number' &&
             typeof value.total === 'number'
    }
  },
  itemLabel: {
    type: String,
    default: 'items'
  },
  cardClass: {
    type: String,
    default: 'mt-6'
  }
})

const emit = defineEmits(['previous', 'next'])

const startItem = computed(() => {
  return (props.pagination.current_page - 1) * props.pagination.per_page + 1
})

const endItem = computed(() => {
  return Math.min(
    props.pagination.current_page * props.pagination.per_page,
    props.pagination.total
  )
})

const handlePrevious = () => {
  emit('previous')
}

const handleNext = () => {
  emit('next')
}
</script>
