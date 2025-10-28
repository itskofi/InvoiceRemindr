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
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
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

      <!-- Analytics Charts Grid -->
      <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Invoice Status Breakdown -->
        <Card title="Invoice Status Breakdown" class="animate-fade-in-up">
          <template #headerAction>
            <span class="text-xs text-neutral-500 dark:text-neutral-400">Current period</span>
          </template>
          <div class="h-64 flex items-center justify-center">
            <div class="w-56 h-56">
              <DoughnutChart v-if="statusChartData" :data="statusChartData" :key="chartKey" />
            </div>
            <div v-if="!statusChartData" class="flex items-center justify-center h-full">
              <Spinner size="md" />
            </div>
          </div>
        </Card>

        <!-- Reminder Effectiveness -->
        <Card title="Reminder Effectiveness" class="animate-fade-in-up">
          <template #headerAction>
            <span class="text-xs text-neutral-500 dark:text-neutral-400">Payment success rates</span>
          </template>
          <div class="h-64 w-full">
            <BarChart v-if="reminderEffectivenessData" :data="reminderEffectivenessData" :horizontal="true" :options="reminderEffectivenessOptions" :key="chartKey" />
            <div v-else-if="loading" class="flex items-center justify-center h-full">
              <Spinner size="md" />
            </div>
            <div v-else class="flex flex-col items-center justify-center h-full text-center px-4">
              <div class="inline-flex items-center justify-center w-16 h-16 bg-neutral-100 dark:bg-dark-700 rounded-2xl mb-4">
                <svg class="w-8 h-8 text-neutral-400 dark:text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
              </div>
              <p class="text-sm font-medium text-neutral-500 dark:text-neutral-400">No reminder data yet</p>
              <p class="text-xs text-neutral-400 dark:text-neutral-500 mt-1">Send some reminders and track payments to see effectiveness</p>
            </div>
          </div>
        </Card>
      </div>

      <!-- Revenue Trends (Full Width) -->
      <Card title="Revenue Trends" class="animate-fade-in-up">
        <template #headerAction>
          <div class="flex items-center gap-3 flex-wrap">
            <!-- Data View Filter -->
            <div class="flex items-center bg-neutral-200 dark:bg-neutral-700 rounded-lg p-1 gap-1">
              <button
                v-for="view in revenueDataViews"
                :key="view.value"
                @click="revenueDataView = view.value"
                :class="revenueDataView === view.value 
                  ? 'bg-white dark:bg-neutral-800 shadow-sm text-neutral-900 dark:text-neutral-50' 
                  : 'text-neutral-600 dark:text-neutral-400 hover:text-neutral-900 dark:hover:text-neutral-200'"
                class="px-3 py-1.5 text-xs font-semibold rounded-md transition-all duration-200"
              >
                {{ view.label }}
              </button>
            </div>
            
            <!-- Time Period Filter -->
            <div class="flex items-center bg-neutral-200 dark:bg-neutral-700 rounded-lg p-1 gap-1">
              <button
                v-for="period in revenuePeriods"
                :key="period.value"
                @click="selectedRevenuePeriod = period.value"
                :class="selectedRevenuePeriod === period.value 
                  ? 'bg-white dark:bg-neutral-800 shadow-sm text-neutral-900 dark:text-neutral-50' 
                  : 'text-neutral-600 dark:text-neutral-400 hover:text-neutral-900 dark:hover:text-neutral-200'"
                class="px-3 py-1.5 text-xs font-semibold rounded-md transition-all duration-200"
              >
                {{ period.label }}
              </button>
            </div>
          </div>
        </template>
        <div class="h-96 w-full">
          <LineChart v-if="revenueChartData" :data="revenueChartData" :key="chartKey" />
          <div v-else-if="loading" class="flex items-center justify-center h-full">
            <Spinner size="md" />
          </div>
          <div v-else class="flex flex-col items-center justify-center h-full text-center px-4">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-neutral-100 dark:bg-dark-700 rounded-2xl mb-4">
              <svg class="w-8 h-8 text-neutral-400 dark:text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
              </svg>
            </div>
            <p class="text-sm font-medium text-neutral-500 dark:text-neutral-400">No revenue data yet</p>
            <p class="text-xs text-neutral-400 dark:text-neutral-500 mt-1">Create invoices to see revenue trends</p>
          </div>
        </div>
      </Card>

      <!-- Upcoming Reminders Widget -->
      <Card title="Upcoming Reminders" class="animate-fade-in-up">
        <template #headerAction>
          <span class="text-xs text-neutral-500 dark:text-neutral-400">Next 48 hours</span>
        </template>
        <div v-if="upcomingReminders.length === 0" class="text-center py-8">
          <div class="inline-flex items-center justify-center w-12 h-12 bg-neutral-100 dark:bg-dark-700 rounded-xl mb-3">
            <svg class="w-6 h-6 text-neutral-400 dark:text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
          <p class="text-sm text-neutral-500 dark:text-neutral-400">No reminders scheduled in the next 48 hours</p>
        </div>
        <div v-else class="space-y-3">
          <div v-for="reminder in upcomingReminders" :key="reminder.id" class="flex items-center justify-between p-3 bg-neutral-50 dark:bg-dark-700 rounded-lg hover:bg-neutral-100 dark:hover:bg-dark-600 transition-colors">
            <div class="flex items-center space-x-3 flex-1">
              <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-secondary-500 to-secondary-600 rounded-lg flex items-center justify-center shadow-soft">
                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                  <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                </svg>
              </div>
              <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-neutral-900 dark:text-neutral-50 truncate">{{ reminder.invoice_number }}</p>
                <p class="text-xs text-neutral-500 dark:text-neutral-400 truncate">{{ reminder.client_name }}</p>
              </div>
            </div>
            <div class="text-right ml-3">
              <p class="text-xs font-medium text-neutral-700 dark:text-neutral-300">{{ formatReminderTime(reminder.scheduled_at) }}</p>
              <Badge :variant="getReminderBadgeVariant(reminder.reminder_type)" class="text-xs mt-1">
                {{ formatReminderType(reminder.reminder_type) }}
              </Badge>
            </div>
          </div>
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
import DoughnutChart from '@/components/charts/DoughnutChart.vue'
import LineChart from '@/components/charts/LineChart.vue'
import BarChart from '@/components/charts/BarChart.vue'
import { colors } from '@/utils/chartConfig'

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
const revenuePeriods = [
  { label: '3M', value: 3 },
  { label: '6M', value: 6 },
  { label: '12M', value: 12 }
]

// Revenue data view filter
const revenueDataView = ref('both') // 'invoiced', 'collected', 'both'
const revenueDataViews = [
  { label: 'Both', value: 'both' },
  { label: 'Invoiced', value: 'invoiced' },
  { label: 'Collected', value: 'collected' }
]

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

// Upcoming reminders (from dashboard store)
const upcomingReminders = computed(() => dashboardStore.upcomingReminders || [])

const dismissAlerts = () => {
  alertsDismissed.value = true
}

// Chart Data - Invoice Status Breakdown (Donut)
const statusChartData = computed(() => {
  const total = stats.value.totalOpen + stats.value.overdue + stats.value.paidThisMonth
  if (total === 0) return null
  
  return {
    labels: ['Paid', 'Pending', 'Overdue'],
    datasets: [{
      data: [stats.value.paidThisMonth || 0, stats.value.totalOpen || 0, stats.value.overdue || 0],
      backgroundColor: [colors.success, colors.info, colors.danger],
      borderColor: ['#fff', '#fff', '#fff'],
      borderWidth: 2,
    }]
  }
})

// Chart Data - Revenue Trends (Line)
const revenueChartData = computed(() => {
  const trends = dashboardStore.revenueTrends
  
  if (!trends || trends.length === 0) {
    return null
  }
  
  const months = trends.map(t => {
    // Use month_name or month_year based on period
    return selectedRevenuePeriod.value > 6 ? t.month_year : t.month_name
  })
  const invoiced = trends.map(t => t.invoiced)
  const collected = trends.map(t => t.collected)
  
  const datasets = []
  
  // Add datasets based on selected view
  if (revenueDataView.value === 'invoiced' || revenueDataView.value === 'both') {
    datasets.push({
      label: 'Invoiced',
      data: invoiced,
      borderColor: colors.primary,
      backgroundColor: colors.primary + '20',
      fill: true,
      tension: 0.4,
      isCurrency: true
    })
  }
  
  if (revenueDataView.value === 'collected' || revenueDataView.value === 'both') {
    datasets.push({
      label: 'Collected',
      data: collected,
      borderColor: colors.success,
      backgroundColor: colors.success + '20',
      fill: true,
      tension: 0.4,
      isCurrency: true
    })
  }
  
  return {
    labels: months,
    datasets: datasets
  }
})

// Chart Data - Reminder Effectiveness (Horizontal Bar)
const reminderEffectivenessData = computed(() => {
  const effectiveness = dashboardStore.reminderEffectiveness
  
  // Check if we have any data
  const hasData = effectiveness.totals.first_reminder > 0 || 
                  effectiveness.totals.second_reminder > 0 || 
                  effectiveness.totals.third_plus_reminder > 0
  
  if (!hasData) {
    // Return null to show a "no data" state
    return null
  }
  
  return {
    labels: ['1st Reminder', '2nd Reminder', '3rd+ Reminder'],
    datasets: [{
      label: 'Payment Success Rate',
      data: [
        effectiveness.success_rates.first_reminder || 0,
        effectiveness.success_rates.second_reminder || 0,
        effectiveness.success_rates.third_plus_reminder || 0
      ],
      backgroundColor: [colors.success, colors.warning, colors.danger],
      borderRadius: 8,
      isPercentage: true
    }]
  }
})

const reminderEffectivenessOptions = computed(() => {
  const textColor = isDark.value ? '#d1d5db' : '#525252'
  const gridColor = isDark.value ? '#374151' : '#e5e5e5'
  
  return {
    indexAxis: 'y',
    maintainAspectRatio: false,
    plugins: {
      legend: {
        display: false
      },
      tooltip: {
        callbacks: {
          label: (context) => {
            return `Success Rate: ${context.parsed.x}%`
          }
        }
      }
    },
    scales: {
      x: {
        beginAtZero: true,
        max: 100,
        grid: {
          display: true,
          color: gridColor,
          drawBorder: false
        },
        ticks: {
          color: textColor,
          font: {
            family: "'Inter', sans-serif",
            size: 11
          },
          callback: function(value) {
            return value + '%'
          }
        },
        title: {
          display: true,
          text: 'Payment Success Rate (%)',
          color: textColor,
          font: {
            family: "'Inter', sans-serif",
            size: 12
          }
        }
      },
      y: {
        grid: {
          display: false
        },
        ticks: {
          color: textColor,
          font: {
            family: "'Inter', sans-serif",
            size: 11
          }
        }
      }
    }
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

const formatReminderTime = (dateString) => {
  if (!dateString) return ''
  const date = new Date(dateString)
  const now = new Date()
  const tomorrow = new Date(now)
  tomorrow.setDate(tomorrow.getDate() + 1)
  
  if (date.toDateString() === now.toDateString()) {
    return 'Today ' + date.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' })
  } else if (date.toDateString() === tomorrow.toDateString()) {
    return 'Tomorrow ' + date.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' })
  } else {
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' }) + ' ' + date.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' })
  }
}

const getReminderBadgeVariant = (reminderType) => {
  const variants = {
    'before_due': 'info',
    'on_due': 'warning',
    'overdue': 'danger'
  }
  return variants[reminderType] || 'info'
}

const formatReminderType = (reminderType) => {
  const types = {
    'before_due': 'Before Due',
    'on_due': 'Due Today',
    'overdue': 'Overdue'
  }
  return types[reminderType] || reminderType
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
