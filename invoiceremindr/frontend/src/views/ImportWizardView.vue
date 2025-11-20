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
      <ImportSteps :steps="steps" :current-step="currentStep" />

      <!-- Step Content -->
      <Card padding="lg" class="animate-fade-in-up">
        <!-- Step 1: Upload File -->
        <ImportUploadStep
          v-if="currentStep === 0"
          :selected-file="selectedFile"
          @file-selected="handleFileSelected"
          @remove-file="removeFile"
        />

        <!-- Step 2: Map Columns -->
        <ImportMappingStep
          v-if="currentStep === 1"
          :required-fields="requiredFields"
          :csv-columns="csvColumns"
          v-model:column-mapping="columnMapping"
          @update:column-mapping="updateMapping"
        />

        <!-- Step 3: Preview & Confirm -->
        <ImportPreviewStep
          v-if="currentStep === 2"
          :preview-data="previewData"
          :valid-rows="validRows"
          :invalid-rows="invalidRows"
        />

        <!-- Step 4: Import Progress -->
        <ImportProgressStep
          v-if="currentStep === 3"
          :is-importing="isImporting"
          :import-progress="importProgress"
          :import-result="importResult"
        />

        <!-- Navigation Buttons -->
        <ImportNavigation
          :current-step="currentStep"
          :can-proceed="canProceed"
          @previous="previousStep"
          @next="nextStep"
        />
      </Card>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import AppLayout from '@/components/AppLayout.vue'
import Card from '@/components/ui/Card.vue'
import { useImportStore } from '@/stores/imports'
import { useNotificationStore } from '@/stores/notifications'

// Import new components
import ImportSteps from '@/components/import/ImportSteps.vue'
import ImportUploadStep from '@/components/import/ImportUploadStep.vue'
import ImportMappingStep from '@/components/import/ImportMappingStep.vue'
import ImportPreviewStep from '@/components/import/ImportPreviewStep.vue'
import ImportProgressStep from '@/components/import/ImportProgressStep.vue'
import ImportNavigation from '@/components/import/ImportNavigation.vue'

const router = useRouter()
const importStore = useImportStore()
const notificationStore = useNotificationStore()

const currentStep = ref(0)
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

const handleFileSelected = (file) => {
  selectedFile.value = file
  parseCSV(file)
}

const removeFile = () => {
  selectedFile.value = null
  csvColumns.value = []
  csvData.value = []
  previewData.value = []
  columnMapping.value = {}
  importStore.reset()
}

const updateMapping = (key, value) => {
  columnMapping.value[key] = value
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
