<template>
  <div>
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
</template>

<script setup>
import Badge from '@/components/ui/Badge.vue'

defineProps({
  previewData: {
    type: Array,
    required: true
  },
  validRows: {
    type: Number,
    required: true
  },
  invalidRows: {
    type: Number,
    required: true
  }
})
</script>
