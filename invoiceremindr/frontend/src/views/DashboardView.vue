<template>
  <AppLayout>
    <!-- Hero Section -->
    <div class="mb-10">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-3xl lg:text-4xl font-bold text-neutral-900 dark:text-neutral-50 mb-2">
            Welcome back, <span class="bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent">{{ authStore.userName || 'User' }}</span>! 👋
          </h1>
          <p class="text-lg text-neutral-600 dark:text-neutral-400">
            Here's what's happening with your invoices today.
          </p>
        </div>
        <router-link
          to="/invoices/new"
          class="hidden md:block"
        >
          <Button variant="primary" size="lg">
            <template #icon>
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
              </svg>
            </template>
            New Invoice
          </Button>
        </router-link>
      </div>
    </div>

    <!-- Error Message -->
    <div v-if="error" class="mb-6">
      <Card padding="normal" class="bg-danger-50 dark:bg-danger-900/20 border-danger-200 dark:border-danger-800 animate-fade-in">
        <div class="flex">
          <div class="flex-shrink-0">
            <svg class="h-6 w-6 text-danger-600 dark:text-danger-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
          <div class="ml-3">
            <h3 class="text-sm font-semibold text-danger-800 dark:text-danger-300">Error loading dashboard data</h3>
            <p class="mt-1 text-sm text-danger-700 dark:text-danger-400">{{ error }}</p>
          </div>
        </div>
      </Card>
    </div>

    <!-- Loading State -->
    <div v-if="loading">
      <Spinner size="lg" centered label="Loading your dashboard..." />
    </div>

    <div v-else class="space-y-8">
      <!-- Critical Alerts -->
      <div v-if="hasAlerts" class="mb-8 animate-fade-in-down">
        <Card padding="none" class="border-l-4 border-danger-500 bg-danger-50 dark:bg-danger-900/20">
          <div class="px-6 py-4">
            <div class="flex items-start">
              <div class="flex-shrink-0">
                <svg class="h-6 w-6 text-danger-600 dark:text-danger-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
              </div>
              <div class="ml-3 flex-1">
                <h3 class="text-sm font-semibold text-danger-800 dark:text-danger-300 mb-2">Action Required</h3>
                <ul class="space-y-2">
                  <li v-if="stats.overdue > 0" class="text-sm text-danger-700 dark:text-danger-400 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                    </svg>
                    <strong>{{ stats.overdue }} overdue invoice{{ stats.overdue !== 1 ? 's' : '' }}</strong>&nbsp;requiring attention
                  </li>
                  <li v-if="!smtpConfigured" class="text-sm text-danger-700 dark:text-danger-400 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                      <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                    </svg>
                    <router-link to="/settings" class="font-medium underline hover:text-danger-900 dark:hover:text-danger-200">Configure SMTP settings</router-link> to send reminders
                  </li>
                </ul>
              </div>
              <button @click="dismissAlerts" class="ml-3 flex-shrink-0 text-danger-400 hover:text-danger-600 dark:hover:text-danger-300">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
              </button>
            </div>
          </div>
        </Card>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Total Open Card -->
        <Card hoverable class="relative overflow-hidden group animate-fade-in-up">
          <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-primary-500/10 to-transparent rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
          <div class="relative">
            <div class="mb-4">
              <div class="w-12 h-12 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl flex items-center justify-center shadow-glow-sm group-hover:scale-110 transition-transform duration-300">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
              </div>
            </div>
            <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400 mb-1">Total Open</p>
            <p class="text-3xl font-bold text-neutral-900 dark:text-neutral-50">{{ stats.totalOpen || 0 }}</p>
          </div>
        </Card>

        <!-- Overdue Card -->
        <Card hoverable class="relative overflow-hidden group animate-fade-in-up animation-delay-100">
          <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-danger-500/10 to-transparent rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
          <div class="relative">
            <!-- Urgent Badge - Positioned Absolutely -->
            <Badge v-if="stats.overdue > 0" variant="danger" pulse class="absolute top-0 right-0">Urgent</Badge>
            
            <div class="mb-4">
              <div class="w-12 h-12 bg-gradient-to-br from-danger-500 to-danger-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
              </div>
            </div>
            <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400 mb-1">Overdue</p>
            <p class="text-3xl font-bold text-neutral-900 dark:text-neutral-50">{{ stats.overdue || 0 }}</p>
          </div>
        </Card>

        <!-- Paid This Month Card -->
        <Card hoverable class="relative overflow-hidden group animate-fade-in-up animation-delay-200">
          <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-success-500/10 to-transparent rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
          <div class="relative">
            <div class="mb-4">
              <div class="w-12 h-12 bg-gradient-to-br from-success-500 to-success-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
            </div>
            <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400 mb-1">Paid This Month</p>
            <p class="text-3xl font-bold text-neutral-900 dark:text-neutral-50">{{ stats.paidThisMonth || 0 }}</p>
          </div>
        </Card>

        <!-- Due in 7 Days Card -->
        <Card hoverable class="relative overflow-hidden group animate-fade-in-up animation-delay-300">
          <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-secondary-500/10 to-transparent rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
          <div class="relative">
            <div class="mb-4">
              <div class="w-12 h-12 bg-gradient-to-br from-secondary-500 to-secondary-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
            </div>
            <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400 mb-1">Due in 7 Days</p>
            <p class="text-3xl font-bold text-neutral-900 dark:text-neutral-50">{{ stats.upcoming || 0 }}</p>
          </div>
        </Card>
      </div>

      <!-- Quick Actions -->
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

      <!-- Recent Activity -->
      <Card title="Recent Activity" class="animate-fade-in-up">
        <div v-if="recentActivity.length === 0" class="text-center py-12">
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
            <li v-for="(activity, index) in recentActivity" :key="index" class="py-4 animate-fade-in-up" :style="{ animationDelay: `${index * 50}ms` }">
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
    </div>
  </AppLayout>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useDashboardStore } from '@/stores/dashboard'
import { useDarkMode } from '@/composables/useDarkMode'
import AppLayout from '@/components/AppLayout.vue'
import Card from '@/components/ui/Card.vue'
import Badge from '@/components/ui/Badge.vue'
import Button from '@/components/ui/Button.vue'
import Spinner from '@/components/ui/Spinner.vue'

const authStore = useAuthStore()
const dashboardStore = useDashboardStore()
const { isDark } = useDarkMode()

// Force chart re-render on theme change
const chartKey = ref(0)
watch(isDark, () => {
  chartKey.value++
})

// Revenue period filter
const selectedRevenuePeriod = ref(6)

// Revenue data view filter
const revenueDataView = ref('both') // 'invoiced', 'collected', 'both'
// Watch for period/view changes and reload revenue trends
watch([selectedRevenuePeriod, revenueDataView], async ([newPeriod]) => {
  await dashboardStore.fetchRevenueTrends(newPeriod)
  chartKey.value++
})

// Computed properties from the dashboard store
const stats = computed(() => ({
  totalOpen: dashboardStore.stats.total_open,
  overdue: dashboardStore.stats.total_overdue,
  paidThisMonth: dashboardStore.stats.total_paid_this_month,
  upcoming: dashboardStore.stats.total_upcoming
}))

const recentActivity = computed(() => dashboardStore.recentActivity)
const loading = computed(() => dashboardStore.loading)
const error = computed(() => dashboardStore.error)

// Alert system
const alertsDismissed = ref(false)
const smtpConfigured = ref(true) // TODO: Get from settings store
const hasAlerts = computed(() => {
  if (alertsDismissed.value) return false
  return stats.value.overdue > 0 || !smtpConfigured.value
})

const dismissAlerts = () => {
  alertsDismissed.value = true
}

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

onMounted(async () => {
  try {
    // Fetch real dashboard data from the API
    await dashboardStore.fetchDashboardData()
  } catch (error) {
    console.error('Failed to load dashboard data:', error)
  }
})
</script>

<style scoped>
.animation-delay-100 {
  animation-delay: 100ms;
}

.animation-delay-200 {
  animation-delay: 200ms;
}

.animation-delay-300 {
  animation-delay: 300ms;
}
</style>
