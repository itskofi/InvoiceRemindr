<template>
  <div class="flex items-center justify-between mb-8">
    <div>
      <h1 class="text-3xl font-bold text-neutral-900 dark:text-neutral-50 mb-2">{{ title }}</h1>
      <p class="text-neutral-600 dark:text-neutral-400">
        {{ subtitle }}
      </p>
    </div>
    <div class="flex items-center space-x-3">
      <!-- View Toggle -->
      <div v-if="showViewToggle" class="hidden sm:flex items-center bg-neutral-100 dark:bg-dark-700 rounded-lg p-1">
        <button
          @click="handleViewChange('list')"
          :class="viewMode === 'list' ? 'bg-white dark:bg-dark-600 shadow-soft' : 'text-neutral-600 dark:text-neutral-400'"
          class="p-2 rounded-lg transition-all duration-200"
          aria-label="List view"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
          </svg>
        </button>
        <button
          @click="handleViewChange('grid')"
          :class="viewMode === 'grid' ? 'bg-white dark:bg-dark-600 shadow-soft' : 'text-neutral-600 dark:text-neutral-400'"
          class="p-2 rounded-lg transition-all duration-200"
          aria-label="Grid view"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
          </svg>
        </button>
      </div>

      <Button @click="handleCreate" :variant="createButtonVariant" :size="createButtonSize">
        <template #icon>
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
          </svg>
        </template>
        {{ createButtonText }}
      </Button>
    </div>
  </div>
</template>

<script setup>
import Button from '../ui/Button.vue'

const props = defineProps({
  title: {
    type: String,
    default: 'Invoices'
  },
  subtitle: {
    type: String,
    default: 'Manage your invoices and payment reminders'
  },
  showViewToggle: {
    type: Boolean,
    default: true
  },
  viewMode: {
    type: String,
    default: 'list',
    validator: (value) => ['list', 'grid'].includes(value)
  },
  createButtonText: {
    type: String,
    default: 'New Invoice'
  },
  createButtonVariant: {
    type: String,
    default: 'primary'
  },
  createButtonSize: {
    type: String,
    default: 'lg'
  }
})

const emit = defineEmits(['view-change', 'create'])

const handleViewChange = (mode) => {
  emit('view-change', mode)
}

const handleCreate = () => {
  emit('create')
}
</script>
