<template>
  <Card title="Recent Activity" class="animate-fade-in-up">
    <div v-if="activities.length === 0" class="text-center py-12">
      <div class="inline-flex items-center justify-center w-16 h-16 bg-neutral-100 dark:bg-dark-700 rounded-2xl mb-4">
        <svg class="w-8 h-8 text-neutral-400 dark:text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
        </svg>
      </div>
      <p class="text-sm font-medium text-neutral-500 dark:text-neutral-400">No recent activity</p>
      <p class="text-xs text-neutral-400 dark:text-neutral-500 mt-1">Activity will appear here once you start using the app</p>
    </div>

    <div v-else class="flow-root">
      <ul class="divide-y divide-neutral-200 dark:divide-dark-700">
        <li v-for="(activity, index) in activities" :key="index" class="py-4 animate-fade-in-up" :style="{ animationDelay: `${index * 50}ms` }">
          <div class="flex items-start space-x-4">
            <div class="flex-shrink-0">
              <div
                :class="getActivityIconClass(activity.action)"
                class="w-11 h-11 rounded-xl flex items-center justify-center shadow-soft"
              >
                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                </svg>
              </div>
            </div>

            <div class="flex-1 min-w-0">
              <p class="text-sm font-semibold text-neutral-900 dark:text-neutral-50">{{ activity.description }}</p>

              <!-- Invoice details -->
              <div v-if="activity.related_data && activity.related_data.invoice_number" class="mt-2 text-sm text-neutral-600 dark:text-neutral-400 space-y-1">
                <div class="flex items-center">
                  <span class="font-medium mr-2">Invoice:</span>
                  <span>{{ activity.related_data.invoice_number }}</span>
                </div>
                <div class="flex items-center">
                  <span class="font-medium mr-2">Client:</span>
                  <span>{{ activity.related_data.client_name }}</span>
                </div>
                <div class="flex items-center">
                  <span class="font-medium mr-2">Amount:</span>
                  <span class="font-semibold">{{ formatCurrency(activity.related_data.amount, activity.related_data.currency) }}</span>
                </div>
              </div>

              <!-- Client details -->
              <div v-else-if="activity.related_data && activity.related_data.client_name" class="mt-2 text-sm text-neutral-600 dark:text-neutral-400 space-y-1">
                <div class="flex items-center">
                  <span class="font-medium mr-2">Client:</span>
                  <span>{{ activity.related_data.client_name }}</span>
                </div>
                <div v-if="activity.related_data.client_email" class="flex items-center">
                  <span class="font-medium mr-2">Email:</span>
                  <span>{{ activity.related_data.client_email }}</span>
                </div>
              </div>

              <!-- Metadata from import -->
              <div v-else-if="activity.metadata" class="mt-2 text-sm text-neutral-600 dark:text-neutral-400">
                <div v-if="activity.metadata.imported_clients" class="space-y-1">
                  <div>Imported {{ activity.metadata.imported_clients }} clients</div>
                  <div>Imported {{ activity.metadata.imported_invoices }} invoices</div>
                  <div v-if="activity.metadata.skipped_invoices > 0">Skipped {{ activity.metadata.skipped_invoices }} invoices</div>
                </div>
              </div>
            </div>

            <div class="flex-shrink-0 text-sm text-neutral-500 dark:text-neutral-400">
              <time>{{ formatDate(activity.created_at) }}</time>
            </div>
          </div>
        </li>
      </ul>
    </div>
  </Card>
</template>

<script setup>
import Card from '../ui/Card.vue'

defineProps({
  activities: {
    type: Array,
    default: () => []
  }
})

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString()
}

const formatCurrency = (amount, currency = 'USD') => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: currency
  }).format(amount)
}

const getActivityIconClass = (action) => {
  const classMap = {
    'invoice_created': 'bg-primary-500',
    'invoice_updated': 'bg-primary-600',
    'invoice_deleted': 'bg-danger-500',
    'invoice_paid': 'bg-success-500',
    'client_created': 'bg-primary-400',
    'client_updated': 'bg-primary-500',
    'client_deleted': 'bg-danger-500',
    'email_sent': 'bg-slate-500',
    'import_success': 'bg-success-500',
  }
  return classMap[action] || 'bg-slate-400'
}
</script>
