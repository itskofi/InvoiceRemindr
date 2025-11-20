<template>
  <div v-if="previewData" class="fixed z-10 inset-0 overflow-y-auto">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
      <div class="fixed inset-0 bg-neutral-500 dark:bg-neutral-900 bg-opacity-75 dark:bg-opacity-75 transition-opacity" @click="$emit('close')"></div>
      
      <div class="inline-block align-bottom bg-white dark:bg-dark-800 rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full">
        <div class="bg-white dark:bg-dark-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
          <div class="sm:flex sm:items-start">
            <div class="w-full mt-3 text-center sm:mt-0 sm:text-left">
              <h3 class="text-lg leading-6 font-medium text-neutral-900 dark:text-neutral-50 mb-4">
                Email Preview
              </h3>
              <div class="border border-neutral-300 dark:border-dark-600 rounded-xl overflow-hidden">
                <div class="bg-neutral-50 dark:bg-dark-700 px-4 py-3 border-b border-neutral-300 dark:border-dark-600">
                  <div class="text-sm">
                    <span class="font-medium text-neutral-700 dark:text-neutral-300">Subject:</span>
                    <span class="ml-2 text-neutral-900 dark:text-neutral-50">{{ previewData.subject }}</span>
                  </div>
                </div>
                <div class="bg-white dark:bg-dark-800 px-4 py-4">
                  <div class="text-sm text-neutral-900 dark:text-neutral-50 whitespace-pre-wrap">{{ previewData.body }}</div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="bg-neutral-50 dark:bg-dark-900 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
          <button
            @click="$emit('close')"
            type="button"
            class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-soft px-4 py-2 bg-primary text-base font-medium text-white hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:ml-3 sm:w-auto sm:text-sm transition-colors"
          >
            Close
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  previewData: {
    type: Object,
    default: null
  }
})

defineEmits(['close'])
</script>
