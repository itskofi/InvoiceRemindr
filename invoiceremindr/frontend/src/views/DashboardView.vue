<template>
  <AppLayout>
    <div class="space-y-6">
      <!-- Header -->
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
        <p class="mt-1 text-sm text-gray-500">
          Welcome back, {{ authStore.userName }}! Here's an overview of your invoices.
        </p>
      </div>

      <!-- Error Message -->
      <div v-if="error" class="rounded-md bg-red-50 p-4">
        <div class="flex">
          <div class="flex-shrink-0">
            <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
          <div class="ml-3">
            <h3 class="text-sm font-medium text-red-800">Error loading dashboard data</h3>
            <div class="mt-2 text-sm text-red-700">
              <p>{{ error }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="flex justify-center items-center py-12">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-primary"></div>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Total Open Invoices</dt>
                  <dd class="text-lg font-medium text-gray-900">{{ stats.totalOpen || 0 }}</dd>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-red-500 rounded-md flex items-center justify-center">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Overdue Invoices</dt>
                  <dd class="text-lg font-medium text-gray-900">{{ stats.overdue || 0 }}</dd>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Paid This Month</dt>
                  <dd class="text-lg font-medium text-gray-900">{{ stats.paidThisMonth || 0 }}</dd>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-yellow-500 rounded-md flex items-center justify-center">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Upcoming (7 days)</dt>
                  <dd class="text-lg font-medium text-gray-900">{{ stats.upcoming || 0 }}</dd>
                </dl>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <h3 class="text-lg leading-6 font-medium text-gray-900">Quick Actions</h3>
          <div class="mt-5">
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
              <router-link
                to="/invoices/new"
                class="relative group bg-white p-6 focus-within:ring-2 focus-within:ring-inset focus-within:ring-primary rounded-lg border border-gray-300 hover:border-gray-400"
              >
                <div>
                  <span class="rounded-lg inline-flex p-3 bg-primary text-white ring-4 ring-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                  </span>
                </div>
                <div class="mt-8">
                  <h3 class="text-lg font-medium">
                    <span class="absolute inset-0" aria-hidden="true"></span>
                    Create Invoice
                  </h3>
                  <p class="mt-2 text-sm text-gray-500">
                    Add a new invoice manually
                  </p>
                </div>
              </router-link>

              <router-link
                to="/import"
                class="relative group bg-white p-6 focus-within:ring-2 focus-within:ring-inset focus-within:ring-primary rounded-lg border border-gray-300 hover:border-gray-400"
              >
                <div>
                  <span class="rounded-lg inline-flex p-3 bg-green-500 text-white ring-4 ring-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path>
                    </svg>
                  </span>
                </div>
                <div class="mt-8">
                  <h3 class="text-lg font-medium">
                    <span class="absolute inset-0" aria-hidden="true"></span>
                    Import CSV
                  </h3>
                  <p class="mt-2 text-sm text-gray-500">
                    Import invoices from CSV file
                  </p>
                </div>
              </router-link>

              <router-link
                to="/clients/new"
                class="relative group bg-white p-6 focus-within:ring-2 focus-within:ring-inset focus-within:ring-primary rounded-lg border border-gray-300 hover:border-gray-400"
              >
                <div>
                  <span class="rounded-lg inline-flex p-3 bg-blue-500 text-white ring-4 ring-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                  </span>
                </div>
                <div class="mt-8">
                  <h3 class="text-lg font-medium">
                    <span class="absolute inset-0" aria-hidden="true"></span>
                    Add Client
                  </h3>
                  <p class="mt-2 text-sm text-gray-500">
                    Create a new client
                  </p>
                </div>
              </router-link>

              <router-link
                to="/settings"
                class="relative group bg-white p-6 focus-within:ring-2 focus-within:ring-inset focus-within:ring-primary rounded-lg border border-gray-300 hover:border-gray-400"
              >
                <div>
                  <span class="rounded-lg inline-flex p-3 bg-gray-500 text-white ring-4 ring-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                  </span>
                </div>
                <div class="mt-8">
                  <h3 class="text-lg font-medium">
                    <span class="absolute inset-0" aria-hidden="true"></span>
                    Settings
                  </h3>
                  <p class="mt-2 text-sm text-gray-500">
                    Configure SMTP and preferences
                  </p>
                </div>
              </router-link>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Activity -->
      <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <h3 class="text-lg leading-6 font-medium text-gray-900">Recent Activity</h3>
          <div class="mt-5">
            <div v-if="recentActivity.length === 0" class="text-center py-6">
              <p class="text-gray-500">No recent activity</p>
            </div>
            <div v-else class="flow-root">
              <ul class="-mb-8">
                <li v-for="(activity, index) in recentActivity" :key="index" class="relative pb-8">
                  <div v-if="index !== recentActivity.length - 1" class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></div>
                  <div class="relative flex space-x-3">
                    <div>
                      <span 
                        :class="getActivityIconClass(activity.action)"
                        class="h-8 w-8 rounded-full flex items-center justify-center ring-8 ring-white"
                      >
                        <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                          <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                      </span>
                    </div>
                    <div class="min-w-0 flex-1">
                      <div class="flex justify-between space-x-4">
                        <div class="flex-1">
                          <p class="text-sm font-medium text-gray-900">{{ activity.description }}</p>
                          
                          <!-- Invoice details -->
                          <div v-if="activity.related_data && activity.related_data.invoice_number" class="mt-1 text-sm text-gray-500 space-y-1">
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
                          <div v-else-if="activity.related_data && activity.related_data.client_name" class="mt-1 text-sm text-gray-500 space-y-1">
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
                          <div v-else-if="activity.metadata" class="mt-1 text-sm text-gray-500">
                            <div v-if="activity.metadata.imported_clients" class="space-y-1">
                              <div>Imported {{ activity.metadata.imported_clients }} clients</div>
                              <div>Imported {{ activity.metadata.imported_invoices }} invoices</div>
                              <div v-if="activity.metadata.skipped_invoices > 0">Skipped {{ activity.metadata.skipped_invoices }} invoices</div>
                            </div>
                          </div>
                        </div>
                        
                        <div class="text-right text-sm whitespace-nowrap text-gray-500">
                          <time>{{ formatDate(activity.created_at) }}</time>
                        </div>
                      </div>
                    </div>
                  </div>
                </li>
              </ul>
            </div>
          </div>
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
    'invoice_created': 'bg-blue-500',
    'invoice_updated': 'bg-indigo-500',
    'invoice_deleted': 'bg-red-500',
    'invoice_paid': 'bg-green-500',
    'client_created': 'bg-blue-400',
    'client_updated': 'bg-indigo-400',
    'client_deleted': 'bg-red-400',
    'email_sent': 'bg-purple-500',
    'import_success': 'bg-teal-500',
  }
  return classMap[action] || 'bg-gray-400'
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
