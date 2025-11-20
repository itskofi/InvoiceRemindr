<template>
  <AlertBanner
    v-if="showSuggestion"
    title="Smart Suggestion"
    variant="warning"
    :actions="actions"
    @action="handleAction"
  >
    <p class="mt-1 text-sm text-warning-700 dark:text-warning-400">
      This invoice is {{ daysOverdue }} days overdue. Consider sending a <strong>{{ suggestedTone }}</strong> reminder to {{ clientName }}.
    </p>
  </AlertBanner>
</template>

<script setup>
import { computed } from 'vue'
import AlertBanner from '../common/AlertBanner.vue'

const props = defineProps({
  isPaid: {
    type: Boolean,
    required: true
  },
  daysOverdue: {
    type: Number,
    required: true
  },
  clientName: {
    type: String,
    required: true
  },
  minDaysOverdue: {
    type: Number,
    default: 3
  }
})

const emit = defineEmits(['send-reminder', 'preview-email'])

const showSuggestion = computed(() => {
  return !props.isPaid && props.daysOverdue > props.minDaysOverdue
})

const suggestedTone = computed(() => {
  if (props.daysOverdue <= 7) return 'friendly'
  if (props.daysOverdue <= 14) return 'polite'
  if (props.daysOverdue <= 30) return 'firm'
  return 'urgent'
})

const actions = computed(() => [
  {
    text: `Send ${suggestedTone.value} Reminder`,
    variant: 'warning',
    size: 'sm',
    onClick: () => emit('send-reminder', suggestedTone.value)
  },
  {
    text: 'Preview First',
    variant: 'ghost',
    size: 'sm',
    onClick: () => emit('preview-email')
  }
])

const handleAction = (action) => {
  // Actions are handled via their onClick callbacks
}
</script>
