<template>
  <div class="space-y-4">
    <TemplateListItem
      v-for="template in templates"
      :key="template.id"
      :template="template"
      :is-editing="editingId === template.id"
      :is-saving="isSaving"
      :is-sending-test="isSendingTest"
      @toggle-edit="$emit('toggle-edit', $event)"
      @cancel-edit="$emit('cancel-edit')"
      @save="$emit('save', { id: template.id, ...$event })"
      @preview="$emit('preview', { id: template.id, ...$event })"
      @send-test="$emit('send-test', { id: template.id, ...$event })"
    />
  </div>
</template>

<script setup>
import TemplateListItem from './TemplateListItem.vue'

defineProps({
  templates: {
    type: Array,
    required: true
  },
  editingId: {
    type: [String, Number],
    default: null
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
