<template>
  <AppLayout>
    <div class="max-w-5xl mx-auto">
      <!-- Header -->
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
            <h1 class="text-3xl font-bold text-neutral-900 dark:text-neutral-50 mb-2">Import Invoices</h1>
            <p class="text-neutral-600 dark:text-neutral-400">Import multiple invoices and clients from a CSV file</p>
          </div>
        </div>
      </div>

      <!-- Progress Steps -->
      <Card padding="lg" class="mb-8 animate-fade-in-down">
        <nav aria-label="Progress">
          <ol class="flex items-center w-full">
            <li
              v-for="(step, index) in steps"
              :key="step.id"
              class="flex-1 flex flex-col items-center relative"
            >
              <!-- Step Circle -->
              <div
                class="relative flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full transition-all duration-300 z-10"
                :class="currentStep > index ? 'bg-gradient-to-br from-success-500 to-success-600 shadow-glow-sm' : currentStep === index ? 'bg-gradient-to-br from-primary-500 to-primary-600 shadow-glow-sm scale-110' : 'bg-neutral-200 dark:bg-dark-700'"
              >
                <svg v-if="currentStep > index" class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                </svg>
                <span v-else class="text-sm font-semibold" :class="currentStep === index ? 'text-white' : 'text-neutral-600 dark:text-neutral-400'">
                  {{ index + 1 }}
                </span>
              </div>
              
              <!-- Connecting Line - Only show if not last step -->
              <div 
                v-if="index < steps.length - 1" 
                class="absolute top-6 left-1/2 w-full h-0.5 -translate-y-1/2"
                style="z-index: 0;"
              >
                <div 
                  class="h-full rounded-full transition-all duration-500" 
                  :class="currentStep > index ? 'bg-gradient-to-r from-success-500 to-success-600' : 'bg-neutral-300 dark:bg-dark-600'"
                ></div>
              </div>
              
              <!-- Step Label - Below the circle -->
              <div class="mt-3 text-center">
                <span
                  class="text-xs font-semibold tracking-wide uppercase block mb-1"
                  :class="currentStep >= index ? 'text-primary-600 dark:text-primary-400' : 'text-neutral-500 dark:text-neutral-400'"
                >
                  Step {{ index + 1 }}
                </span>
                <span class="text-sm font-medium text-neutral-900 dark:text-neutral-50 whitespace-nowrap">{{ step.name }}</span>
              </div>
            </li>
          </ol>
        </nav>
      </Card>

      <!-- Step Content -->
      <Card padding="lg" class="animate-fade-in-up">
        <!-- Step 1: Upload File -->
        <div v-if="currentStep === 0">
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
                @click="removeFile"
                class="p-2 text-danger-600 hover:text-danger-700 dark:text-danger-400 dark:hover:text-danger-300 hover:bg-danger-50 dark:hover:bg-danger-900/20 rounded-lg transition-all"
              >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
              </button>
            </div>
          </div>
        </div>

        <!-- Step 2: Map Columns -->
        <div v-if="currentStep === 1">
          <h3 class="text-xl font-semibold text-neutral-900 dark:text-neutral-50 mb-2">Map CSV Columns</h3>
          <p class="text-sm text-neutral-600 dark:text-neutral-400 mb-6">Map your CSV columns to the required fields</p>

          <div class="space-y-4">
            <div
              v-for="field in requiredFields"
              :key="field.key"
              class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center p-4 bg-neutral-50 dark:bg-dark-700 rounded-lg"
            >
              <div>
                <label class="block text-sm font-semibold text-neutral-900 dark:text-neutral-50">
                  {{ field.label }}
                  <span v-if="field.required" class="text-danger-500 dark:text-danger-400">*</span>
                </label>
                <p class="text-xs text-neutral-600 dark:text-neutral-400 mt-1">{{ field.description }}</p>
              </div>
              <div>
                <select
                  v-model="columnMapping[field.key]"
                  :required="field.required"
                  class="block w-full bg-white dark:bg-dark-800 border border-neutral-300 dark:border-dark-600 text-neutral-900 dark:text-neutral-50 rounded-lg py-2.5 px-3 focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all text-sm"
                >
                  <option value="">-- Select Column --</option>
                  <option v-for="col in csvColumns" :key="col" :value="col">
                    {{ col }}
                  </option>
                </select>
              </div>
            </div>
          </div>
        </div>

        <!-- Step 3: Preview & Confirm -->
        <div v-if="currentStep === 2">
          <h3 class="text-xl font-semibold text-neutral-900 dark:text-neutral-50 mb-2">Preview & Confirm</h3>
          <p class="text-sm text-neutral-600 dark:text-neutral-400 mb-6">
            Review the invoices that will be imported (showing first 5)
          </p>

          <div class="overflow-x-auto rounded-lg border border-neutral-200 dark:border-dark-700">
            <table class="min-w-full divide-y divide-neutral-200 dark:divide-dark-700">
              <thead class="bg-neutral-50 dark:bg-dark-800">
                <tr>
                  <th class="px-4 py-3 text-left text-xs font-semibold text-neutral-700 dark:text-neutral-300 uppercase tracking-wider">Client</th>
                  <th class="px-4 py-3 text-left text-xs font-semibold text-neutral-700 dark:text-neutral-300 uppercase tracking-wider">Invoice #</th>
                  <th class="px-4 py-3 text-left text-xs font-semibold text-neutral-700 dark:text-neutral-300 uppercase tracking-wider">Amount</th>
                  <th class="px-4 py-3 text-left text-xs font-semibold text-neutral-700 dark:text-neutral-300 uppercase tracking-wider">Due Date</th>
                  <th class="px-4 py-3 text-left text-xs font-semibold text-neutral-700 dark:text-neutral-300 uppercase tracking-wider">Status</th>
                </tr>
              </thead>
              <tbody class="bg-white dark:bg-dark-900 divide-y divide-neutral-200 dark:divide-dark-700">
                <tr v-for="(row, index) in previewData.slice(0, 5)" :key="index" class="hover:bg-neutral-50 dark:hover:bg-dark-800 transition-colors">
                  <td class="px-4 py-4 text-sm">
                    <div class="font-semibold text-neutral-900 dark:text-neutral-50">{{ row.client_name }}</div>
                    <div class="text-neutral-500 dark:text-neutral-400 text-xs mt-0.5">{{ row.client_email }}</div>
                  </td>
                  <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-neutral-900 dark:text-neutral-50">{{ row.invoice_number }}</td>
                  <td class="px-4 py-4 whitespace-nowrap text-sm font-semibold text-neutral-900 dark:text-neutral-50">
                    {{ row.amount }} {{ row.currency }}
                  </td>
                  <td class="px-4 py-4 whitespace-nowrap text-sm text-neutral-900 dark:text-neutral-50">{{ row.due_date }}</td>
                  <td class="px-4 py-4 whitespace-nowrap">
                    <Badge :variant="row.valid ? 'success' : 'danger'">
                      {{ row.valid ? 'Valid' : 'Invalid' }}
                    </Badge>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="mt-6 grid grid-cols-3 gap-4">
            <div class="bg-gradient-to-br from-primary-50 to-primary-100 dark:from-primary-900/20 dark:to-primary-800/10 rounded-lg p-4 text-center">
              <dt class="text-xs font-semibold text-primary-700 dark:text-primary-400 uppercase tracking-wide mb-2">Total Rows</dt>
              <dd class="text-3xl font-bold text-primary-900 dark:text-primary-300">{{ previewData.length }}</dd>
            </div>
            <div class="bg-gradient-to-br from-success-50 to-success-100 dark:from-success-900/20 dark:to-success-800/10 rounded-lg p-4 text-center">
              <dt class="text-xs font-semibold text-success-700 dark:text-success-400 uppercase tracking-wide mb-2">Valid</dt>
              <dd class="text-3xl font-bold text-success-900 dark:text-success-300">{{ validRows }}</dd>
            </div>
            <div class="bg-gradient-to-br from-danger-50 to-danger-100 dark:from-danger-900/20 dark:to-danger-800/10 rounded-lg p-4 text-center">
              <dt class="text-xs font-semibold text-danger-700 dark:text-danger-400 uppercase tracking-wide mb-2">Invalid</dt>
              <dd class="text-3xl font-bold text-danger-900 dark:text-danger-300">{{ invalidRows }}</dd>
            </div>
          </div>
        </div>

        <!-- Step 4: Import Progress -->
        <div v-if="currentStep === 3" class="px-6 py-8">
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

        <!-- Navigation Buttons -->
        <div v-if="currentStep < 3" class="px-6 py-4 bg-neutral-50 dark:bg-dark-800 border-t border-neutral-200 dark:border-dark-700 flex justify-between">
          <button
            v-if="currentStep > 0"
            @click="previousStep"
            type="button"
            class="inline-flex items-center px-4 py-2 border border-neutral-300 dark:border-dark-600 shadow-soft text-sm font-medium rounded-lg text-neutral-700 dark:text-neutral-300 bg-white dark:bg-dark-700 hover:bg-neutral-50 dark:hover:bg-dark-600 transition-colors"
          >
            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Previous
          </button>
          <div v-else></div>
          
          <button
            @click="nextStep"
            :disabled="!canProceed"
            type="button"
            class="inline-flex items-center px-4 py-2 border border-transparent shadow-soft text-sm font-medium rounded-lg text-white bg-primary hover:bg-primary-600 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
          >
            {{ currentStep === 2 ? 'Import' : 'Next' }}
            <svg class="-mr-1 ml-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
          </button>
        </div>
      </Card>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import AppLayout from '@/components/AppLayout.vue'
import Card from '@/components/ui/Card.vue'
import Badge from '@/components/ui/Badge.vue'
import { useImportStore } from '@/stores/imports'
import { useNotificationStore } from '@/stores/notifications'

const router = useRouter()
const importStore = useImportStore()
const notificationStore = useNotificationStore()

const currentStep = ref(0)
const dragOver = ref(false)
const selectedFile = ref(null)
const csvColumns = ref([])
const csvData = ref([])
const previewData = ref([])
const importProgress = ref(0)

const isImporting = computed(() => importStore.isLoading && currentStep.value === 3)
const importResult = computed(() => importStore.importResult || { imported_invoices: 0, skipped_invoices: 0, errors: [] })

const steps = [
  { id: 1, name: 'Upload File' },
  { id: 2, name: 'Map Columns' },
  { id: 3, name: 'Preview' },
  { id: 4, name: 'Import' }
]

const requiredFields = [
  { key: 'client_name', label: 'Client Name', description: 'Full name of the client', required: true },
  { key: 'client_email', label: 'Client Email', description: 'Email address', required: true },
  { key: 'invoice_number', label: 'Invoice Number', description: 'Unique invoice identifier', required: true },
  { key: 'invoice_date', label: 'Invoice Date', description: 'YYYY-MM-DD format', required: true },
  { key: 'due_date', label: 'Due Date', description: 'YYYY-MM-DD format', required: true },
  { key: 'amount', label: 'Amount', description: 'Numeric value', required: true },
  { key: 'currency', label: 'Currency', description: 'USD, EUR, etc.', required: false },
  { key: 'description', label: 'Description', description: 'Invoice description', required: false }
]

const columnMapping = ref({})

const canProceed = computed(() => {
  if (currentStep.value === 0) return selectedFile.value !== null
  if (currentStep.value === 1) {
    return requiredFields
      .filter(f => f.required)
      .every(f => columnMapping.value[f.key])
  }
  if (currentStep.value === 2) return validRows.value > 0
  return false
})

const validRows = computed(() => {
  return previewData.value.filter(row => row.valid).length
})

const invalidRows = computed(() => {
  return previewData.value.filter(row => !row.valid).length
})

const handleFileSelect = (event) => {
  const file = event.target.files[0]
  if (file && file.type === 'text/csv') {
    selectedFile.value = file
    parseCSV(file)
  }
}

const handleFileDrop = (event) => {
  dragOver.value = false
  const file = event.dataTransfer.files[0]
  if (file && file.type === 'text/csv') {
    selectedFile.value = file
    parseCSV(file)
  }
}

const removeFile = () => {
  selectedFile.value = null
  csvColumns.value = []
  csvData.value = []
  previewData.value = []
  columnMapping.value = {}
  importStore.reset()
}

const parseCSV = async (file) => {
  try {
    // Use the backend validation endpoint to parse and validate CSV
    const result = await importStore.validateCsv(file)
    
    // Always extract column names and preview data
    if (result.preview && result.preview.length > 0) {
      csvColumns.value = Object.keys(result.preview[0]).filter(key => key !== 'valid' && key !== 'row_errors')
      
      // Auto-map columns
      csvColumns.value.forEach(column => {
        const lowerColumn = column.toLowerCase().replace(/[_\s]/g, '')
        requiredFields.forEach(field => {
          const fieldName = field.key.toLowerCase().replace(/[_\s]/g, '')
          if (lowerColumn === fieldName || lowerColumn.includes(fieldName)) {
            columnMapping.value[field.key] = column
          }
        })
      })
      
      // Store the preview data
      previewData.value = result.preview
    }
    
    // Check if there are validation errors at file/header level
    if (!result.valid && (result.errors.file || result.errors.headers)) {
      // Show detailed error message
      let errorMsg = 'CSV validation failed:\n\n'
      if (result.errors) {
        if (result.errors.file) {
          errorMsg += result.errors.file.join('\n')
        } else if (result.errors.headers) {
          errorMsg += result.errors.headers.join('\n')
        } else {
          errorMsg += JSON.stringify(result.errors, null, 2)
        }
      }
      notificationStore.error(errorMsg, 'Validation Failed')
      removeFile()
    }
  } catch (error) {
    console.error('Error validating CSV:', error)
    
    // Build a detailed error message
    let errorMsg = 'Failed to validate CSV file:\n\n'
    
    if (error.response?.data?.errors) {
      // Handle structured errors from backend
      const errors = error.response.data.errors
      if (errors.file) {
        errorMsg += errors.file.join('\n')
      } else if (errors.headers) {
        errorMsg += errors.headers.join('\n')
      } else {
        errorMsg += JSON.stringify(errors, null, 2)
      }
    } else if (error.response?.data?.message) {
      errorMsg += error.response.data.message
    } else if (error.message) {
      errorMsg += error.message
    } else {
      errorMsg += 'An unknown error occurred'
    }
    
    notificationStore.error(errorMsg, 'Validation Failed')
    removeFile()
  }
}

const formatFileSize = (bytes) => {
  if (bytes === 0) return '0 Bytes'
  const k = 1024
  const sizes = ['Bytes', 'KB', 'MB', 'GB']
  const i = Math.floor(Math.log(bytes) / Math.log(k))
  return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i]
}

const nextStep = async () => {
  if (currentStep.value === 2) {
    await startImport()
  } else {
    if (currentStep.value === 1) {
      // Preview is already generated from backend validation
      // Just verify we have the data
      if (!previewData.value || previewData.value.length === 0) {
        notificationStore.warning('No data to preview. Please go back and upload a file.')
        return
      }
    }
    currentStep.value++
  }
}

const previousStep = () => {
  if (currentStep.value > 0) {
    currentStep.value--
  }
}

const startImport = async () => {
  if (!selectedFile.value) {
    notificationStore.warning('No file selected')
    return
  }
  
  currentStep.value = 3
  importProgress.value = 0
  
  try {
    // Simulate progress while importing
    const progressInterval = setInterval(() => {
      if (importProgress.value < 90) {
        importProgress.value += 10
      }
    }, 200)
    
    const result = await importStore.executeCsvImport(selectedFile.value)
    
    clearInterval(progressInterval)
    importProgress.value = 100
    
    console.log('Import completed:', result)
    notificationStore.success('Import completed successfully!')
  } catch (error) {
    console.error('Import failed:', error)
    notificationStore.error(error.message || 'Unknown error', 'Import Failed')
    importProgress.value = 100
  }
}
</script>
