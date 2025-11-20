<template>
  <div class="px-6 py-8">
    <div v-if="isImporting" class="text-center">
      <svg class="animate-spin mx-auto h-12 w-12 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
      </svg>
      <h3 class="mt-4 text-lg font-medium text-slate-900">Importing invoices...</h3>
      <p class="mt-2 text-sm text-slate-500">Please wait while we process your file</p>
      <div class="mt-6 max-w-md mx-auto">
        <div class="w-full bg-slate-200 rounded-full h-2">
          <div
            class="bg-primary h-2 rounded-full transition-all duration-300"
            :style="{ width: `${importProgress}%` }"
          ></div>
        </div>
        <p class="mt-2 text-sm text-slate-600">{{ importProgress }}% complete</p>
      </div>
    </div>

    <div v-else class="text-center">
      <svg class="mx-auto h-16 w-16 text-success-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
      </svg>
      <h3 class="mt-4 text-lg font-medium text-slate-900">Import Complete!</h3>
      <p class="mt-2 text-sm text-slate-500">
        Successfully imported {{ importResult.imported_invoices }} invoice{{ importResult.imported_invoices !== 1 ? 's' : '' }}
      </p>
      <p v-if="importResult.imported_clients > 0" class="mt-1 text-sm text-slate-500">
        Created {{ importResult.imported_clients }} new client{{ importResult.imported_clients !== 1 ? 's' : '' }}
      </p>
      <div v-if="importResult.skipped_invoices > 0" class="mt-2 text-sm text-warning-600">
        {{ importResult.skipped_invoices }} invoice{{ importResult.skipped_invoices !== 1 ? 's' : '' }} skipped
      </div>
      <div v-if="importResult.errors && importResult.errors.length > 0" class="mt-4 max-w-md mx-auto">
        <div class="bg-danger-50 border border-danger-200 rounded-xl p-4 text-left">
          <h4 class="text-sm font-medium text-danger-800 mb-2">Errors:</h4>
          <ul class="text-xs text-danger-700 list-disc list-inside space-y-1">
            <li v-for="(error, index) in importResult.errors.slice(0, 5)" :key="index">{{ error }}</li>
            <li v-if="importResult.errors.length > 5" class="font-medium">
              ... and {{ importResult.errors.length - 5 }} more
            </li>
          </ul>
        </div>
      </div>
      <div class="mt-6">
        <router-link
          to="/invoices"
          class="inline-flex items-center px-4 py-2 border border-transparent shadow-soft text-sm font-medium rounded-lg text-white bg-primary hover:bg-primary-600 transition-colors"
        >
          View Invoices
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  isImporting: {
    type: Boolean,
    required: true
  },
  importProgress: {
    type: Number,
    required: true
  },
  importResult: {
    type: Object,
    required: true
  }
})
</script>
