<template>
  <div class="bg-white dark:bg-dark-800 shadow-soft rounded-xl overflow-hidden">
    <div class="px-6 py-4 border-b border-neutral-200 dark:border-dark-700">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
          <div>
            <h3 class="text-lg font-medium text-neutral-900 dark:text-neutral-50">{{ template.name }}</h3>
            <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">{{ template.description }}</p>
          </div>
        </div>
        <div class="flex items-center gap-3">
          <button
            @click="$emit('toggle-edit', template.id)"
            class="ml-4 inline-flex items-center px-3 py-2 border border-neutral-300 dark:border-dark-600 shadow-soft text-sm leading-4 font-medium rounded-lg text-neutral-700 dark:text-neutral-300 bg-white dark:bg-dark-700 hover:bg-neutral-50 dark:hover:bg-dark-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors"
          >
            <svg v-if="!isEditing" class="-ml-0.5 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
            <svg v-else class="-ml-0.5 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
            {{ isEditing ? 'Cancel' : 'Edit' }}
          </button>
        </div>
      </div>
    </div>

    <!-- View Mode -->
    <TemplateView
      v-if="!isEditing"
      :template="template"
    />

    <!-- Edit Mode -->
    <TemplateEditForm
      v-else
      :template="template"
      :is-saving="isSaving"
      :is-sending-test="isSendingTest"
      @save="$emit('save', $event)"
      @cancel="$emit('cancel-edit')"
      @preview="$emit('preview', $event)"
      @send-test="$emit('send-test', $event)"
    />
  </div>
</template>

<script setup>
import TemplateView from './TemplateView.vue'
import TemplateEditForm from './TemplateEditForm.vue'

defineProps({
  template: {
    type: Object,
    required: true
  },
  isEditing: {
    type: Boolean,
    default: false
  },
  isSaving: {
    type: Boolean,
    default: false
  },
  isSendingTest: {
    type: Boolean,
    default: false
  }
})

defineEmits(['toggle-edit', 'cancel-edit', 'save', 'preview', 'send-test'])
</script>
