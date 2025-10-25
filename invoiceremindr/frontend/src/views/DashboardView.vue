<template>
  <AppLayout>
    <!-- Header -->
    <div class="mb-8">
      <h1 class="text-2xl font-semibold text-slate-900">Dashboard</h1>
      <p class="mt-1 text-sm text-slate-600">
        Welcome back, {{ authStore.userName }}! Here's an overview of your invoices.
      </p>
    </div>

    <!-- Error Message -->
    <div v-if="error" class="mb-6 rounded-lg bg-danger-50 border border-danger-200 p-4">
      <div class="flex">
        <div class="flex-shrink-0">
          <svg class="h-5 w-5 text-danger-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
        </div>
        <div class="ml-3">
          <h3 class="text-sm font-medium text-danger-800">Error loading dashboard data</h3>
          <p class="mt-1 text-sm text-danger-700">{{ error }}</p>
        </div>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="flex justify-center items-center py-12">
      <div class="animate-spin rounded-full h-10 w-10 border-2 border-primary border-t-transparent"></div>
    </div>

    <div v-else class="space-y-8">
      <!-- Stats Cards -->
      <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div class="bg-white rounded-lg border border-slate-200 p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-slate-600">Total Open</p>
              <p class="mt-2 text-3xl font-semibold text-slate-900">{{ stats.totalOpen || 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-primary-50 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
              </svg>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg border border-slate-200 p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-slate-600">Overdue</p>
              <p class="mt-2 text-3xl font-semibold text-slate-900">{{ stats.overdue || 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-danger-50 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-danger-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
              </svg>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg border border-slate-200 p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-slate-600">Paid This Month</p>
              <p class="mt-2 text-3xl font-semibold text-slate-900">{{ stats.paidThisMonth || 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-success-50 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-success-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg border border-slate-200 p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-slate-600">Due in 7 Days</p>
              <p class="mt-2 text-3xl font-semibold text-slate-900">{{ stats.upcoming || 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-warning-50 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-warning-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
          </div>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="bg-white rounded-lg border border-slate-200 p-6">
        <h3 class="text-lg font-semibold text-slate-900 mb-5">Quick Actions</h3>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
          <router-link
            to="/invoices/new"
            class="group relative flex items-center p-4 rounded-lg border border-slate-200 hover:border-primary-300 hover:bg-primary-50 transition-all duration-150"
          >
            <div class="flex-shrink-0 w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center group-hover:bg-primary-200 transition-colors">
              <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
              </svg>
            </div>
            <div class="ml-4">
              <h4 class="text-sm font-medium text-slate-900">Create Invoice</h4>
              <p class="text-xs text-slate-500 mt-0.5">Add new invoice</p>
            </div>
          </router-link>

          <router-link
            to="/import"
            class="group relative flex items-center p-4 rounded-lg border border-slate-200 hover:border-success-300 hover:bg-success-50 transition-all duration-150"
          >
            <div class="flex-shrink-0 w-10 h-10 bg-success-100 rounded-lg flex items-center justify-center group-hover:bg-success-200 transition-colors">
              <svg class="w-5 h-5 text-success-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path>
              </svg>
            </div>
            <div class="ml-4">
              <h4 class="text-sm font-medium text-slate-900">Import CSV</h4>
              <p class="text-xs text-slate-500 mt-0.5">Bulk import</p>
            </div>
          </router-link>

          <router-link
            to="/clients/new"
            class="group relative flex items-center p-4 rounded-lg border border-slate-200 hover:border-primary-300 hover:bg-primary-50 transition-all duration-150"
          >
            <div class="flex-shrink-0 w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center group-hover:bg-slate-200 transition-colors">
              <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
              </svg>
            </div>
            <div class="ml-4">
              <h4 class="text-sm font-medium text-slate-900">Add Client</h4>
              <p class="text-xs text-slate-500 mt-0.5">New client</p>
            </div>
          </router-link>

          <router-link
            to="/settings"
            class="group relative flex items-center p-4 rounded-lg border border-slate-200 hover:border-slate-300 hover:bg-slate-50 transition-all duration-150"
          >
            <div class="flex-shrink-0 w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center group-hover:bg-slate-200 transition-colors">
              <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
              </svg>
            </div>
            <div class="ml-4">
              <h4 class="text-sm font-medium text-slate-900">Settings</h4>
              <p class="text-xs text-slate-500 mt-0.5">Configure app</p>
            </div>
          </router-link>
        </div>
      </div>

      <!-- Recent Activity -->
      <div class="bg-white rounded-lg border border-slate-200 p-6">
        <h3 class="text-lg font-semibold text-slate-900 mb-5">Recent Activity</h3>
        
        <div v-if="recentActivity.length === 0" class="text-center py-8">
          <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
          </svg>
          <p class="mt-2 text-sm text-slate-500">No recent activity</p>
        </div>

        <div v-else class="flow-root">
          <ul class="divide-y divide-slate-200">
            <li v-for="(activity, index) in recentActivity" :key="index" class="py-4">
              <div class="flex items-start space-x-4">
                <div class="flex-shrink-0">
                  <div 
                    :class="getActivityIconClass(activity.action)"
                    class="w-10 h-10 rounded-lg flex items-center justify-center"
                  >
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                  </div>
                </div>

                <div class="flex-1 min-w-0">
                  <p class="text-sm font-medium text-slate-900">{{ activity.description }}</p>
                  
                  <!-- Invoice details -->
                  <div v-if="activity.related_data && activity.related_data.invoice_number" class="mt-2 text-sm text-slate-600 space-y-1">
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
                  <div v-else-if="activity.related_data && activity.related_data.client_name" class="mt-2 text-sm text-slate-600 space-y-1">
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
                  <div v-else-if="activity.metadata" class="mt-2 text-sm text-slate-600">
                    <div v-if="activity.metadata.imported_clients" class="space-y-1">
                      <div>Imported {{ activity.metadata.imported_clients }} clients</div>
                      <div>Imported {{ activity.metadata.imported_invoices }} invoices</div>
                      <div v-if="activity.metadata.skipped_invoices > 0">Skipped {{ activity.metadata.skipped_invoices }} invoices</div>
                    </div>
                  </div>
                </div>
                
                <div class="flex-shrink-0 text-sm text-slate-500">
                  <time>{{ formatDate(activity.created_at) }}</time>
                </div>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { computed, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useDashboardStore } from '@/stores/dashboard'
import AppLayout from '@/components/AppLayout.vue'

const authStore = useAuthStore()
const dashboardStore = useDashboardStore()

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
