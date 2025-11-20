<template>
  <Card
    hoverable
    class="group cursor-pointer transition-all duration-200 hover:shadow-lg"
    @click="$emit('select', preset)"
  >
    <div class="flex items-start space-x-4">
      <div :class="[
        'flex-shrink-0 w-12 h-12 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-200',
        preset.colorClass
      ]">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="preset.icon"></path>
        </svg>
      </div>
      <div class="flex-1 min-w-0">
        <h3 class="text-lg font-semibold text-neutral-900 dark:text-neutral-50 mb-1">
          {{ preset.name }}
        </h3>
        <p class="text-sm text-neutral-600 dark:text-neutral-400 mb-3">
          {{ preset.description }}
        </p>
        <Badge variant="info">
          {{ preset.offsets.length }} reminder{{ preset.offsets.length !== 1 ? 's' : '' }}
        </Badge>
      </div>
      <div class="flex-shrink-0">
        <svg class="w-5 h-5 text-neutral-400 group-hover:text-secondary-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
      </div>
    </div>
  </Card>
</template>

<script setup>
import Card from '@/components/ui/Card.vue'
import Badge from '@/components/ui/Badge.vue'

defineProps({
  preset: {
    type: Object,
    required: true,
    validator: (preset) => {
      return preset.name && preset.description && preset.colorClass && preset.offsets && preset.icon
    }
  }
})

defineEmits(['select'])
</script>
