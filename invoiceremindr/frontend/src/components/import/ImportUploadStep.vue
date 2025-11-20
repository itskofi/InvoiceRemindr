<template>
  <div>
    <h3 class="text-xl font-semibold text-neutral-900 dark:text-neutral-50 mb-6">Upload CSV File</h3>
    
    <!-- Info Card -->
    <div class="mb-8 bg-gradient-to-r from-primary-50 to-secondary-50 dark:from-primary-900/20 dark:to-secondary-900/20 border border-primary-200 dark:border-primary-800 rounded-xl p-5">
      <div class="flex">
        <div class="flex-shrink-0">
          <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/40 rounded-lg flex items-center justify-center">
            <svg class="h-5 w-5 text-primary-600 dark:text-primary-400" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
            </svg>
          </div>
        </div>
        <div class="ml-4 flex-1">
          <h4 class="text-sm font-semibold text-primary-900 dark:text-primary-300 mb-2">CSV Format Requirements</h4>
          <div class="text-sm text-primary-800 dark:text-primary-400">
            <p class="mb-2">Your CSV file should include the following columns:</p>
            <ul class="space-y-1">
              <li class="flex items-center">
                <svg class="w-4 h-4 mr-2 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                client_name, client_email
              </li>
              <li class="flex items-center">
                <svg class="w-4 h-4 mr-2 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                invoice_number, invoice_date, due_date
              </li>
              <li class="flex items-center">
                <svg class="w-4 h-4 mr-2 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                amount, currency
              </li>
            </ul>
          </div>
          <div class="mt-4">
            <a href="/sample-import-template.csv" download="invoice-import-template.csv" class="inline-flex items-center text-sm font-semibold text-primary-700 hover:text-primary-800 dark:text-primary-400 dark:hover:text-primary-300 transition-colors">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path>
              </svg>
              Download sample CSV template
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Drag and Drop Area -->
    <div
      @dragover.prevent="dragOver = true"
      @dragleave.prevent="dragOver = false"
      @drop.prevent="handleFileDrop"
      class="relative mt-6 flex justify-center px-6 pt-8 pb-8 border-2 border-dashed rounded-2xl transition-all duration-300 cursor-pointer hover:border-primary-400 hover:bg-primary-50/50 dark:hover:bg-primary-900/10"
      :class="dragOver ? 'border-primary-500 bg-primary-50 dark:bg-primary-900/20 scale-105' : 'border-neutral-300 dark:border-dark-600'"
    >
      <div class="space-y-3 text-center">
        <div class="mx-auto w-16 h-16 bg-gradient-to-br from-primary-100 to-secondary-100 dark:from-primary-900/40 dark:to-secondary-900/40 rounded-2xl flex items-center justify-center" :class="dragOver && 'animate-bounce-subtle'">
          <svg class="h-10 w-10 text-primary-600 dark:text-primary-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </div>
        <div class="flex text-sm text-neutral-600 dark:text-neutral-400">
          <label for="file-upload" class="relative cursor-pointer rounded-lg font-semibold text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary-500 transition-colors">
            <span>Upload a file</span>
            <input
              id="file-upload"
              type="file"
              accept=".csv"
              class="sr-only"
              @change="handleFileSelect"
            />
          </label>
          <p class="pl-1">or drag and drop</p>
        </div>
        <p class="text-xs text-neutral-500 dark:text-neutral-400">CSV files only</p>
      </div>
    </div>

    <div v-if="selectedFile" class="mt-6 p-4 bg-neutral-100 dark:bg-dark-700 rounded-lg border border-neutral-200 dark:border-dark-600">
      <div class="flex items-center justify-between">
        <div class="flex items-center">
          <div class="w-12 h-12 bg-primary-100 dark:bg-primary-900/30 rounded-lg flex items-center justify-center">
            <svg class="h-6 w-6 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
            </svg>
          </div>
          <div class="ml-4">
            <p class="text-sm font-semibold text-neutral-900 dark:text-neutral-50">{{ selectedFile.name }}</p>
            <p class="text-xs text-neutral-500 dark:text-neutral-400 mt-0.5">{{ formatFileSize(selectedFile.size) }}</p>
          </div>
        </div>
        <button
          @click="$emit('remove-file')"
          class="p-2 text-danger-600 hover:text-danger-700 dark:text-danger-400 dark:hover:text-danger-300 hover:bg-danger-50 dark:hover:bg-danger-900/20 rounded-lg transition-all"
        >
          <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const props = defineProps({
  selectedFile: {
    type: Object,
    default: null
  }
})

const emit = defineEmits(['file-selected', 'remove-file'])

const dragOver = ref(false)

const handleFileSelect = (event) => {
  const file = event.target.files[0]
  if (file && file.type === 'text/csv') {
    emit('file-selected', file)
  }
}

const handleFileDrop = (event) => {
  dragOver.value = false
  const file = event.dataTransfer.files[0]
  if (file && file.type === 'text/csv') {
    emit('file-selected', file)
  }
}

const formatFileSize = (bytes) => {
  if (bytes === 0) return '0 Bytes'
  const k = 1024
  const sizes = ['Bytes', 'KB', 'MB', 'GB']
  const i = Math.floor(Math.log(bytes) / Math.log(k))
  return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i]
}
</script>
