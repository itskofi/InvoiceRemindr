<template>
  <Card title="Quick Actions">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
      <router-link
        to="/invoices/new"
        class="group relative flex items-center p-4 rounded-xl border-2 border-neutral-200 dark:border-dark-700 hover:border-primary-400 dark:hover:border-primary-600 hover:shadow-soft-lg transition-all duration-300 hover:-translate-y-1"
      >
        <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-soft">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
          </svg>
        </div>
        <div class="ml-4">
          <h4 class="text-sm font-semibold text-neutral-900 dark:text-neutral-50">Create Invoice</h4>
          <p class="text-xs text-neutral-500 dark:text-neutral-400 mt-0.5">Add new invoice</p>
        </div>
      </router-link>

      <router-link
        to="/import"
        class="group relative flex items-center p-4 rounded-xl border-2 border-neutral-200 dark:border-dark-700 hover:border-success-400 dark:hover:border-success-600 hover:shadow-soft-lg transition-all duration-300 hover:-translate-y-1"
      >
        <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-success-500 to-success-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-soft">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path>
          </svg>
        </div>
        <div class="ml-4">
          <h4 class="text-sm font-semibold text-neutral-900 dark:text-neutral-50">Import CSV</h4>
          <p class="text-xs text-neutral-500 dark:text-neutral-400 mt-0.5">Bulk import</p>
        </div>
      </router-link>

      <router-link
        to="/clients/new"
        class="group relative flex items-center p-4 rounded-xl border-2 border-neutral-200 dark:border-dark-700 hover:border-secondary-400 dark:hover:border-secondary-600 hover:shadow-soft-lg transition-all duration-300 hover:-translate-y-1"
      >
        <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-secondary-500 to-secondary-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-soft">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
          </svg>
        </div>
        <div class="ml-4">
          <h4 class="text-sm font-semibold text-neutral-900 dark:text-neutral-50">Add Client</h4>
          <p class="text-xs text-neutral-500 dark:text-neutral-400 mt-0.5">New client</p>
        </div>
      </router-link>

      <router-link
        to="/settings"
        class="group relative flex items-center p-4 rounded-xl border-2 border-neutral-200 dark:border-dark-700 hover:border-neutral-400 dark:hover:border-neutral-600 hover:shadow-soft-lg transition-all duration-300 hover:-translate-y-1"
      >
        <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-neutral-500 to-neutral-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-soft">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
          </svg>
        </div>
        <div class="ml-4">
          <h4 class="text-sm font-semibold text-neutral-900 dark:text-neutral-50">Settings</h4>
          <p class="text-xs text-neutral-500 dark:text-neutral-400 mt-0.5">Configure app</p>
        </div>
      </router-link>
    </div>
  </Card>
</template>

<script setup>
import Card from '../ui/Card.vue'
</script>
