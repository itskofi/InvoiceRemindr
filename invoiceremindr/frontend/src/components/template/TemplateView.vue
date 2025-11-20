<template>
  <div class="px-6 py-5">
    <div class="space-y-4">
      <div>
        <dt class="text-sm font-medium text-neutral-500 dark:text-neutral-400 mb-1">Subject</dt>
        <dd class="text-sm text-neutral-900 dark:text-neutral-50 bg-neutral-50 dark:bg-dark-700 p-3 rounded-lg">{{ template.subject }}</dd>
      </div>
      <div>
        <dt class="text-sm font-medium text-neutral-500 dark:text-neutral-400 mb-1">Email Body</dt>
        <dd class="text-sm text-neutral-900 dark:text-neutral-50 bg-neutral-50 dark:bg-dark-700 p-3 rounded-lg whitespace-pre-wrap">{{ template.body }}</dd>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  template: {
    type: Object,
    required: true
  }
})
</script>
