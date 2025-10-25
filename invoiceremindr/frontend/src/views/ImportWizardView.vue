<template>
  <AppLayout>
    <div class="max-w-4xl mx-auto">
      <!-- Header -->
      <div class="mb-6">
        <div class="flex items-center">
          <router-link
            to="/invoices"
            class="mr-4 text-slate-400 hover:text-slate-600 transition-colors"
          >
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
          </router-link>
          <div>
            <h1 class="text-2xl font-bold text-slate-900">Import Invoices</h1>
            <p class="mt-1 text-sm text-slate-500">Import multiple invoices from a CSV file</p>
          </div>
        </div>
      </div>

      <!-- Progress Steps -->
      <nav aria-label="Progress" class="mb-8">
        <ol class="space-y-4 md:flex md:space-y-0 md:space-x-8">
          <li
            v-for="(step, index) in steps"
            :key="step.id"
            class="md:flex-1"
          >
            <div
              class="group pl-4 py-2 flex flex-col border-l-4 md:pl-0 md:pt-4 md:pb-0 md:border-l-0 md:border-t-4"
              :class="{
                'border-primary': currentStep > index,
                'border-primary': currentStep === index,
                'border-slate-200': currentStep < index
              }"
            >
              <span
                class="text-xs font-semibold tracking-wide uppercase"
                :class="{
                  'text-primary': currentStep >= index,
                  'text-slate-500': currentStep < index
                }"
              >
                Step {{ index + 1 }}
              </span>
              <span class="text-sm font-medium">{{ step.name }}</span>
            </div>
          </li>
        </ol>
      </nav>

      <!-- Step Content -->
      <div class="bg-white shadow-soft rounded-xl">
        <!-- Step 1: Upload File -->
        <div v-if="currentStep === 0" class="px-6 py-8">
          <h3 class="text-lg font-medium text-slate-900 mb-4">Upload CSV File</h3>
          
          <div class="mb-6">
            <div class="bg-primary-50 border border-primary-200 rounded-xl p-4">
              <div class="flex">
                <div class="flex-shrink-0">
                  <svg class="h-5 w-5 text-primary-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                  </svg>
                </div>
                <div class="ml-3 flex-1">
                  <h4 class="text-sm font-medium text-primary-800">CSV Format Requirements</h4>
                  <div class="mt-2 text-sm text-primary-700">
                    <p>Your CSV file should include the following columns:</p>
                    <ul class="list-disc list-inside mt-1">
                      <li>client_name, client_email</li>
                      <li>invoice_number, invoice_date, due_date</li>
                      <li>amount, currency</li>
                    </ul>
                  </div>
                  <div class="mt-4">
                    <a href="/sample-import-template.csv" download="invoice-import-template.csv" class="text-sm font-medium text-primary-800 hover:text-primary-900">
                      Download sample CSV template →
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div
            @dragover.prevent="dragOver = true"
            @dragleave.prevent="dragOver = false"
            @drop.prevent="handleFileDrop"
            class="mt-6 flex justify-center px-6 pt-5 pb-6 border-2 border-dashed rounded-xl transition-colors"
            :class="dragOver ? 'border-primary bg-primary-50' : 'border-slate-300'"
          >
            <div class="space-y-1 text-center">
              <svg class="mx-auto h-12 w-12 text-slate-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
              <div class="flex text-sm text-slate-600">
                <label for="file-upload" class="relative cursor-pointer bg-white rounded-lg font-medium text-primary hover:text-primary-600 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary transition-colors">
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
              <p class="text-xs text-slate-500">CSV files only</p>
            </div>
          </div>

          <div v-if="selectedFile" class="mt-4 p-4 bg-slate-50 rounded-lg">
            <div class="flex items-center justify-between">
              <div class="flex items-center">
                <svg class="h-8 w-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <div class="ml-3">
                  <p class="text-sm font-medium text-slate-900">{{ selectedFile.name }}</p>
                  <p class="text-xs text-slate-500">{{ formatFileSize(selectedFile.size) }}</p>
                </div>
              </div>
              <button
                @click="removeFile"
                class="text-danger-600 hover:text-danger-900 transition-colors"
              >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
              </button>
            </div>
          </div>
        </div>

        <!-- Step 2: Map Columns -->
        <div v-if="currentStep === 1" class="px-6 py-8">
          <h3 class="text-lg font-medium text-slate-900 mb-4">Map CSV Columns</h3>
          <p class="text-sm text-slate-500 mb-6">Map your CSV columns to the required fields</p>

          <div class="space-y-4">
            <div
              v-for="field in requiredFields"
              :key="field.key"
              class="grid grid-cols-2 gap-4 items-center"
            >
              <div>
                <label class="block text-sm font-medium text-slate-700">
                  {{ field.label }}
                  <span v-if="field.required" class="text-danger-500">*</span>
                </label>
                <p class="text-xs text-slate-500 mt-1">{{ field.description }}</p>
              </div>
              <div>
                <select
                  v-model="columnMapping[field.key]"
                  :required="field.required"
                  class="block w-full border border-slate-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm"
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
        <div v-if="currentStep === 2" class="px-6 py-8">
          <h3 class="text-lg font-medium text-slate-900 mb-4">Preview & Confirm</h3>
          <p class="text-sm text-slate-500 mb-6">
            Review the invoices that will be imported (showing first 5)
          </p>

          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
              <thead class="bg-slate-50">
                <tr>
                  <th class="px-3 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Client</th>
                  <th class="px-3 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Invoice #</th>
                  <th class="px-3 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Amount</th>
                  <th class="px-3 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Due Date</th>
                  <th class="px-3 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-slate-200">
                <tr v-for="(row, index) in previewData.slice(0, 5)" :key="index">
                  <td class="px-3 py-4 whitespace-nowrap text-sm">
                    <div class="font-medium text-slate-900">{{ row.client_name }}</div>
                    <div class="text-slate-500">{{ row.client_email }}</div>
                  </td>
                  <td class="px-3 py-4 whitespace-nowrap text-sm text-slate-900">{{ row.invoice_number }}</td>
                  <td class="px-3 py-4 whitespace-nowrap text-sm text-slate-900">
                    {{ row.amount }} {{ row.currency }}
                  </td>
                  <td class="px-3 py-4 whitespace-nowrap text-sm text-slate-900">{{ row.due_date }}</td>
                  <td class="px-3 py-4 whitespace-nowrap">
                    <span
                      class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                      :class="row.valid ? 'bg-success-100 text-success-800' : 'bg-danger-100 text-danger-800'"
                    >
                      {{ row.valid ? 'Valid' : 'Invalid' }}
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="mt-4 p-4 bg-slate-50 rounded-lg">
            <dl class="grid grid-cols-3 gap-4 text-center">
              <div>
                <dt class="text-sm font-medium text-slate-500">Total Rows</dt>
                <dd class="mt-1 text-2xl font-semibold text-slate-900">{{ previewData.length }}</dd>
              </div>
              <div>
                <dt class="text-sm font-medium text-slate-500">Valid</dt>
                <dd class="mt-1 text-2xl font-semibold text-success-600">{{ validRows }}</dd>
              </div>
              <div>
                <dt class="text-sm font-medium text-slate-500">Invalid</dt>
                <dd class="mt-1 text-2xl font-semibold text-danger-600">{{ invalidRows }}</dd>
              </div>
            </dl>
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
        <div v-if="currentStep < 3" class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-between">
          <button
            v-if="currentStep > 0"
            @click="previousStep"
            type="button"
            class="inline-flex items-center px-4 py-2 border border-slate-300 shadow-soft text-sm font-medium rounded-lg text-slate-700 bg-white hover:bg-slate-50 transition-colors"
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
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import AppLayout from '@/components/AppLayout.vue'
import { useImportStore } from '@/stores/imports'

const router = useRouter()
const importStore = useImportStore()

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
      alert(errorMsg)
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
    
    alert(errorMsg)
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
        alert('No data to preview. Please go back and upload a file.')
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
    alert('No file selected')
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
  } catch (error) {
    console.error('Import failed:', error)
    alert(`Import failed: ${error.message || 'Unknown error'}`)
    importProgress.value = 100
  }
}
</script>
