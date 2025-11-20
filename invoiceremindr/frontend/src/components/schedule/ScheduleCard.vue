<template>
  <Card hoverable class="group">
    <div class="space-y-4">
      <!-- Header -->
      <div class="flex items-start justify-between">
        <div class="flex-1">
          <div class="flex items-center space-x-2 mb-2">
            <h3 class="text-lg font-semibold text-neutral-900 dark:text-neutral-50">
              {{ schedule.name }}
            </h3>
            <Badge v-if="schedule.is_default" variant="success">
              Default
            </Badge>
          </div>
          <p v-if="schedule.description" class="text-sm text-neutral-600 dark:text-neutral-400">
            {{ schedule.description }}
          </p>
        </div>
        <div class="flex items-center space-x-2">
          <Button
            @click="$emit('edit', schedule)"
            variant="ghost"
            size="sm"
            aria-label="Edit schedule"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
          </Button>
          <Button
            v-if="!schedule.is_default"
            @click="$emit('set-default', schedule.id)"
            variant="ghost"
            size="sm"
            aria-label="Set as default"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
            </svg>
          </Button>
          <Button
            v-if="!schedule.is_default"
            @click="$emit('delete', schedule.id)"
            variant="danger"
            size="sm"
            aria-label="Delete schedule"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
            </svg>
          </Button>
        </div>
      </div>

      <!-- Reminder Offsets -->
      <div class="border-t border-neutral-200 dark:border-dark-700 pt-4">
        <h4 class="text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-3">
          Reminder Schedule ({{ schedule.offsets?.length || 0 }} reminders)
        </h4>
        <div class="space-y-2">
          <div
            v-for="(offset, index) in schedule.offsets"
            :key="index"
            class="flex items-center justify-between py-2 px-3 bg-neutral-50 dark:bg-dark-800 rounded-lg"
          >
            <div class="flex items-center space-x-3">
              <div class="flex-shrink-0 w-8 h-8 rounded-full bg-gradient-to-br from-secondary-400 to-secondary-600 flex items-center justify-center">
                <span class="text-xs font-semibold text-white">{{ index + 1 }}</span>
              </div>
              <div>
                <p class="text-sm font-medium text-neutral-900 dark:text-neutral-50">
                  {{ formatOffset(offset) }}
                </p>
                <p class="text-xs text-neutral-500 dark:text-neutral-400">
                  {{ formatOffsetDescription(offset) }}
                </p>
              </div>
            </div>
            <Badge :variant="offset.days < 0 ? 'warning' : offset.days === 0 ? 'info' : 'danger'">
              {{ offset.days < 0 ? 'Before' : offset.days === 0 ? 'On due date' : 'After' }}
            </Badge>
          </div>
        </div>
      </div>
    </div>
  </Card>
</template>

<script setup>
import Card from '@/components/ui/Card.vue'
import Badge from '@/components/ui/Badge.vue'
import Button from '@/components/ui/Button.vue'

defineProps({
  schedule: {
    type: Object,
    required: true,
    validator: (schedule) => {
      return schedule.id && schedule.name && Array.isArray(schedule.offsets)
    }
  }
})

defineEmits(['edit', 'delete', 'set-default'])

const formatOffset = (offset) => {
  const absDays = Math.abs(offset.days)
  const dayText = absDays === 1 ? 'day' : 'days'

  if (offset.days < 0) {
    return `${absDays} ${dayText} before due date`
  } else if (offset.days === 0) {
    return 'On due date'
  } else {
    return `${absDays} ${dayText} after due date`
  }
}

const formatOffsetDescription = (offset) => {
  const absDays = Math.abs(offset.days)
  const dayText = absDays === 1 ? 'day' : 'days'

  if (offset.days < 0) {
    return `Friendly reminder ${absDays} ${dayText} in advance`
  } else if (offset.days === 0) {
    return 'Payment is due today'
  } else {
    return `Follow-up for overdue invoice`
  }
}
</script>
