<template>
  <div class="bg-gradient-to-r from-primary-50 to-secondary-50 dark:from-primary-900/20 dark:to-secondary-900/20 border border-primary-200 dark:border-primary-800 rounded-xl p-4">
    <div class="flex">
      <div class="flex-shrink-0">
        <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/40 rounded-lg flex items-center justify-center">
          <svg class="h-5 w-5 text-primary-600 dark:text-primary-400" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
          </svg>
        </div>
      </div>
      <div class="ml-4 flex-1">
        <h3 class="text-sm font-semibold text-primary-900 dark:text-primary-300 mb-2">Available Placeholders</h3>
        <div class="text-sm text-primary-800 dark:text-primary-400">
          <p class="mb-2">Use these placeholders in your templates:</p>
          <div class="grid grid-cols-2 gap-2 mt-2" v-pre>
            <code class="bg-primary-100 dark:bg-primary-900/40 text-primary-800 dark:text-primary-300 px-2 py-1 rounded text-xs">{{client_name}}</code>
            <code class="bg-primary-100 dark:bg-primary-900/40 text-primary-800 dark:text-primary-300 px-2 py-1 rounded text-xs">{{invoice_number}}</code>
            <code class="bg-primary-100 dark:bg-primary-900/40 text-primary-800 dark:text-primary-300 px-2 py-1 rounded text-xs">{{invoice_amount}}</code>
            <code class="bg-primary-100 dark:bg-primary-900/40 text-primary-800 dark:text-primary-300 px-2 py-1 rounded text-xs">{{due_date}}</code>
            <code class="bg-primary-100 dark:bg-primary-900/40 text-primary-800 dark:text-primary-300 px-2 py-1 rounded text-xs">{{user_name}}</code>
            <code class="bg-primary-100 dark:bg-primary-900/40 text-primary-800 dark:text-primary-300 px-2 py-1 rounded text-xs">{{currency}}</code>
            <code class="bg-primary-100 dark:bg-primary-900/40 text-primary-800 dark:text-primary-300 px-2 py-1 rounded text-xs">{{days_overdue}}</code>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
