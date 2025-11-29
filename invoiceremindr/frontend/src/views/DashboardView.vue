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
      <CriticalAlertsBanner
        :overdue-count="stats.overdue"
        :smtp-configured="smtpConfigured"
        :dismissed="alertsDismissed"
        @dismiss="dismissAlerts"
      />

      <!-- Stats Cards -->
      <DashboardStatsGrid :stats="stats" />

      <!-- Quick Actions 
      <QuickActionsGrid />
      -->

      <!-- Recent Activity -->
      <ActivityFeed :activities="recentActivity" />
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
import Button from '@/components/ui/Button.vue'
import Spinner from '@/components/ui/Spinner.vue'
import CriticalAlertsBanner from '@/components/dashboard/CriticalAlertsBanner.vue'
import DashboardStatsGrid from '@/components/dashboard/DashboardStatsGrid.vue'
import QuickActionsGrid from '@/components/dashboard/QuickActionsGrid.vue'
import ActivityFeed from '@/components/dashboard/ActivityFeed.vue'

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

const dismissAlerts = () => {
  alertsDismissed.value = true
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
