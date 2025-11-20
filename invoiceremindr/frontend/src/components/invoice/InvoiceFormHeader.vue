<template>
  <div class="mb-8">
    <div class="flex items-center">
      <router-link
        to="/invoices"
        class="mr-4 p-2 rounded-lg text-neutral-400 hover:text-neutral-600 dark:hover:text-neutral-300 hover:bg-neutral-100 dark:hover:bg-dark-700 transition-all"
      >
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
      </router-link>
      <div>
        <h1 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-50">
          {{ isEdit ? 'Edit Invoice' : 'Create Invoice' }}
        </h1>
        <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">
          {{ isEdit ? 'Update invoice information' : 'Add a new invoice manually' }}
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  isEdit: {
    type: Boolean,
    default: false
  }
})
</script>
