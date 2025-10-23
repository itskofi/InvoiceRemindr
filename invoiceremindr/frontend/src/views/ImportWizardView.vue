<template>
  <AppLayout>
    <div class="max-w-4xl mx-auto">
      <!-- Header -->
      <div class="mb-6">
        <div class="flex items-center">
          <router-link
            to="/invoices"
            class="mr-4 text-gray-400 hover:text-gray-600"
          >
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
          </router-link>
          <div>
            <h1 class="text-2xl font-bold text-gray-900">Import Invoices</h1>
            <p class="mt-1 text-sm text-gray-500">Import multiple invoices from a CSV file</p>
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
                'border-indigo-600': currentStep > index,
                'border-indigo-600': currentStep === index,
                'border-gray-200': currentStep < index
              }"
            >
              <span
                class="text-xs font-semibold tracking-wide uppercase"
                :class="{
                  'text-indigo-600': currentStep >= index,
                  'text-gray-500': currentStep < index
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
      <div class="bg-white shadow rounded-lg">
        <!-- Step 1: Upload File -->
        <div v-if="currentStep === 0" class="px-6 py-8">
          <h3 class="text-lg font-medium text-gray-900 mb-4">Upload CSV File</h3>
          
          <div class="mb-6">
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
              <div class="flex">
                <div class="flex-shrink-0">
                  <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                  </svg>
                </div>
                <div class="ml-3 flex-1">
                  <h4 class="text-sm font-medium text-blue-800">CSV Format Requirements</h4>
                  <div class="mt-2 text-sm text-blue-700">
                    <p>Your CSV file should include the following columns:</p>
                    <ul class="list-disc list-inside mt-1">
                      <li>client_name, client_email</li>
                      <li>invoice_number, invoice_date, due_date</li>
                      <li>amount, currency</li>
                    </ul>
                  </div>
                  <div class="mt-4">
                    <a href="#" class="text-sm font-medium text-blue-800 hover:text-blue-900">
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
            class="mt-6 flex justify-center px-6 pt-5 pb-6 border-2 border-dashed rounded-md transition-colors"
            :class="dragOver ? 'border-indigo-500 bg-indigo-50' : 'border-gray-300'"
          >
            <div class="space-y-1 text-center">
              <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
              <div class="flex text-sm text-gray-600">
                <label for="file-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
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
              <p class="text-xs text-gray-500">CSV files only</p>
            </div>
          </div>

          <div v-if="selectedFile" class="mt-4 p-4 bg-gray-50 rounded-md">
            <div class="flex items-center justify-between">
              <div class="flex items-center">
                <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <div class="ml-3">
                  <p class="text-sm font-medium text-gray-900">{{ selectedFile.name }}</p>
                  <p class="text-xs text-gray-500">{{ formatFileSize(selectedFile.size) }}</p>
                </div>
              </div>
              <button
                @click="removeFile"
                class="text-red-600 hover:text-red-900"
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
          <h3 class="text-lg font-medium text-gray-900 mb-4">Map CSV Columns</h3>
          <p class="text-sm text-gray-500 mb-6">Map your CSV columns to the required fields</p>

          <div class="space-y-4">
            <div
              v-for="field in requiredFields"
              :key="field.key"
              class="grid grid-cols-2 gap-4 items-center"
            >
              <div>
                <label class="block text-sm font-medium text-gray-700">
                  {{ field.label }}
                  <span v-if="field.required" class="text-red-500">*</span>
                </label>
                <p class="text-xs text-gray-500 mt-1">{{ field.description }}</p>
              </div>
              <div>
                <select
                  v-model="columnMapping[field.key]"
                  :required="field.required"
                  class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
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
          <h3 class="text-lg font-medium text-gray-900 mb-4">Preview & Confirm</h3>
          <p class="text-sm text-gray-500 mb-6">
            Review the invoices that will be imported (showing first 5)
          </p>

          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client</th>
                  <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Invoice #</th>
                  <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                  <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due Date</th>
                  <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <tr v-for="(row, index) in previewData.slice(0, 5)" :key="index">
                  <td class="px-3 py-4 whitespace-nowrap text-sm">
                    <div class="font-medium text-gray-900">{{ row.client_name }}</div>
                    <div class="text-gray-500">{{ row.client_email }}</div>
                  </td>
                  <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-900">{{ row.invoice_number }}</td>
                  <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-900">
                    {{ row.amount }} {{ row.currency }}
                  </td>
                  <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-900">{{ row.due_date }}</td>
                  <td class="px-3 py-4 whitespace-nowrap">
                    <span
                      class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                      :class="row.valid ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                    >
                      {{ row.valid ? 'Valid' : 'Invalid' }}
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="mt-4 p-4 bg-gray-50 rounded-md">
            <dl class="grid grid-cols-3 gap-4 text-center">
              <div>
                <dt class="text-sm font-medium text-gray-500">Total Rows</dt>
                <dd class="mt-1 text-2xl font-semibold text-gray-900">{{ previewData.length }}</dd>
              </div>
              <div>
                <dt class="text-sm font-medium text-gray-500">Valid</dt>
                <dd class="mt-1 text-2xl font-semibold text-green-600">{{ validRows }}</dd>
              </div>
              <div>
                <dt class="text-sm font-medium text-gray-500">Invalid</dt>
                <dd class="mt-1 text-2xl font-semibold text-red-600">{{ invalidRows }}</dd>
              </div>
            </dl>
          </div>
        </div>

        <!-- Step 4: Import Progress -->
        <div v-if="currentStep === 3" class="px-6 py-8">
          <div v-if="isImporting" class="text-center">
            <svg class="animate-spin mx-auto h-12 w-12 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <h3 class="mt-4 text-lg font-medium text-gray-900">Importing invoices...</h3>
            <p class="mt-2 text-sm text-gray-500">Please wait while we process your file</p>
            <div class="mt-6 max-w-md mx-auto">
              <div class="w-full bg-gray-200 rounded-full h-2">
                <div
                  class="bg-indigo-600 h-2 rounded-full transition-all duration-300"
                  :style="{ width: `${importProgress}%` }"
                ></div>
              </div>
              <p class="mt-2 text-sm text-gray-600">{{ importProgress }}% complete</p>
            </div>
          </div>

          <div v-else class="text-center">
            <svg class="mx-auto h-16 w-16 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h3 class="mt-4 text-lg font-medium text-gray-900">Import Complete!</h3>
            <p class="mt-2 text-sm text-gray-500">
              Successfully imported {{ importResult.success }} invoices
            </p>
            <div v-if="importResult.errors > 0" class="mt-2 text-sm text-red-600">
              {{ importResult.errors }} invoices failed to import
            </div>
            <div class="mt-6">
              <router-link
                to="/invoices"
                class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700"
              >
                View Invoices
              </router-link>
            </div>
          </div>
        </div>

        <!-- Navigation Buttons -->
        <div v-if="currentStep < 3" class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-between">
          <button
            v-if="currentStep > 0"
            @click="previousStep"
            type="button"
            class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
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
            class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed"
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

const router = useRouter()

const currentStep = ref(0)
const dragOver = ref(false)
const selectedFile = ref(null)
const csvColumns = ref([])
const previewData = ref([])
const isImporting = ref(false)
const importProgress = ref(0)
const importResult = ref({ success: 0, errors: 0 })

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
  previewData.value = []
}

const parseCSV = (file) => {
  // TODO: Implement actual CSV parsing
  // For now, simulate with mock data
  csvColumns.value = ['Client Name', 'Email', 'Invoice Number', 'Invoice Date', 'Due Date', 'Amount', 'Currency']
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
      generatePreview()
    }
    currentStep.value++
  }
}

const previousStep = () => {
  if (currentStep.value > 0) {
    currentStep.value--
  }
}

const generatePreview = () => {
  // TODO: Generate actual preview from mapped columns
  previewData.value = [
    {
      client_name: 'John Doe',
      client_email: 'john@example.com',
      invoice_number: 'INV-001',
      amount: '1500.00',
      currency: 'EUR',
      due_date: '2024-02-15',
      valid: true
    },
    {
      client_name: 'Jane Smith',
      client_email: 'jane@example.com',
      invoice_number: 'INV-002',
      amount: '2500.00',
      currency: 'EUR',
      due_date: '2024-02-20',
      valid: true
    }
  ]
}

const startImport = async () => {
  currentStep.value = 3
  isImporting.value = true
  importProgress.value = 0

  // Simulate import progress
  const interval = setInterval(() => {
    importProgress.value += 10
    if (importProgress.value >= 100) {
      clearInterval(interval)
      isImporting.value = false
      importResult.value = {
        success: validRows.value,
        errors: invalidRows.value
      }
    }
  }, 300)
}
</script>
