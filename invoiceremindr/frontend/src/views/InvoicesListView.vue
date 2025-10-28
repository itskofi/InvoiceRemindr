<template>
  <AppLayout>
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
      <div>
        <h1 class="text-3xl font-bold text-neutral-900 dark:text-neutral-50 mb-2">Invoices</h1>
        <p class="text-neutral-600 dark:text-neutral-400">
          Manage your invoices and payment reminders
        </p>
      </div>
      <div class="flex items-center space-x-3">
        <!-- View Toggle -->
        <div class="hidden sm:flex items-center bg-neutral-100 dark:bg-dark-700 rounded-lg p-1">
          <button
            @click="viewMode = 'list'"
            :class="viewMode === 'list' ? 'bg-white dark:bg-dark-600 shadow-soft' : 'text-neutral-600 dark:text-neutral-400'"
            class="p-2 rounded-lg transition-all duration-200"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
            </svg>
          </button>
          <button
            @click="viewMode = 'grid'"
            :class="viewMode === 'grid' ? 'bg-white dark:bg-dark-600 shadow-soft' : 'text-neutral-600 dark:text-neutral-400'"
            class="p-2 rounded-lg transition-all duration-200"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
            </svg>
          </button>
        </div>
        
        <router-link to="/invoices/new">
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

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-3 mb-6">
      <Card hoverable class="animate-fade-in-up">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400 mb-1">Total Outstanding</p>
            <p class="text-2xl font-bold text-neutral-900 dark:text-neutral-50">{{ formatCurrency(summaryStats.totalOutstanding, 'EUR') }}</p>
          </div>
          <div class="w-12 h-12 bg-gradient-to-br from-primary-100 to-primary-200 dark:from-primary-900/20 dark:to-primary-800/10 rounded-xl flex items-center justify-center">
            <svg class="w-6 h-6 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
        </div>
      </Card>

      <Card hoverable class="animate-fade-in-up animation-delay-100">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400 mb-1">Overdue</p>
            <div class="flex items-center space-x-2">
              <p class="text-2xl font-bold text-neutral-900 dark:text-neutral-50">{{ summaryStats.overdueCount }}</p>
              <Badge v-if="summaryStats.overdueCount > 0" variant="danger" pulse class="text-xs">Urgent</Badge>
            </div>
          </div>
          <div class="w-12 h-12 bg-gradient-to-br from-danger-100 to-danger-200 dark:from-danger-900/20 dark:to-danger-800/10 rounded-xl flex items-center justify-center">
            <svg class="w-6 h-6 text-danger-600 dark:text-danger-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
            </svg>
          </div>
        </div>
      </Card>

      <Card hoverable class="animate-fade-in-up animation-delay-200">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400 mb-1">Due This Week</p>
            <p class="text-2xl font-bold text-neutral-900 dark:text-neutral-50">{{ summaryStats.dueThisWeek }}</p>
          </div>
          <div class="w-12 h-12 bg-gradient-to-br from-warning-100 to-warning-200 dark:from-warning-900/20 dark:to-warning-800/10 rounded-xl flex items-center justify-center">
            <svg class="w-6 h-6 text-warning-600 dark:text-warning-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
        </div>
      </Card>
    </div>

    <!-- Filters -->
    <div class="mb-6">
      <Card class="animate-fade-in-down shadow-lg">
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-6">
          <!-- Search -->
          <div class="lg:col-span-2">
            <Input
              v-model="filters.search"
              type="text"
              label="Search"
              placeholder="Search by invoice number or client name..."
            >
              <template #icon>
                <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
              </template>
            </Input>
          </div>
          
          <!-- Status -->
          <div>
            <label for="status" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Status</label>
            <select
              id="status"
              v-model="filters.is_paid"
              class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all"
            >
              <option :value="null">All</option>
              <option :value="false">Unpaid</option>
              <option :value="true">Paid</option>
            </select>
          </div>
          
          <!-- Client Filter -->
          <div>
            <label for="client" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Client</label>
            <select
              id="client"
              v-model="filters.client_id"
              class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all"
            >
              <option :value="null">All Clients</option>
              <option v-for="client in uniqueClients" :key="client.id" :value="client.id">
                {{ client.name }}
              </option>
            </select>
          </div>
          
          <!-- Due Date From -->
          <div>
            <label for="due_from" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Due From</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="w-5 h-5 text-neutral-400 dark:text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
              </div>
              <input
                id="due_from"
                v-model="filters.due_from"
                type="date"
                class="block w-full pl-10 pr-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all dark:[color-scheme:dark]"
              />
            </div>
          </div>
          
          <!-- Due Date To -->
          <div>
            <label for="due_to" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Due To</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="w-5 h-5 text-neutral-400 dark:text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
              </div>
              <input
                id="due_to"
                v-model="filters.due_to"
                type="date"
                class="block w-full pl-10 pr-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all dark:[color-scheme:dark]"
              />
            </div>
          </div>
        </div>
        
        <!-- Second Row: Amount Range, Overdue, Actions -->
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-6 mt-4">
          <!-- Amount Min -->
          <div>
            <label for="amount_min" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Min Amount</label>
            <input
              id="amount_min"
              v-model.number="filters.amount_min"
              type="number"
              step="0.01"
              placeholder="0.00"
              class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all"
            />
          </div>
          
          <!-- Amount Max -->
          <div>
            <label for="amount_max" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Max Amount</label>
            <input
              id="amount_max"
              v-model.number="filters.amount_max"
              type="number"
              step="0.01"
              placeholder="999999.99"
              class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all"
            />
          </div>
          
          <!-- Overdue Only -->
          <div class="flex items-end">
            <label class="flex items-center cursor-pointer h-10">
              <input
                v-model="filters.overdue"
                type="checkbox"
                class="rounded border-neutral-300 dark:border-dark-600 text-primary-600 focus:ring-primary-500 transition-colors"
              />
              <span class="ml-2 text-sm text-neutral-700 dark:text-neutral-300">Overdue only</span>
            </label>
          </div>
          
          <!-- Spacer -->
          <div class="hidden lg:block"></div>
          
          <!-- Action Buttons -->
          <div class="lg:col-span-2 flex items-end gap-3">
            <Button @click="applyFilters" variant="primary" class="flex-1">
              <template #icon>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                </svg>
              </template>
              Apply
            </Button>
            <button
              @click="clearFilters"
              class="group px-4 py-2.5 rounded-lg border-2 border-neutral-200 dark:border-dark-600 bg-white dark:bg-dark-700 text-neutral-700 dark:text-neutral-300 hover:border-danger-400 dark:hover:border-danger-500 hover:bg-danger-50 dark:hover:bg-danger-900/20 hover:text-danger-600 dark:hover:text-danger-400 transition-all duration-200 flex items-center gap-2 font-medium text-sm focus:outline-none focus:ring-2 focus:ring-danger-500 focus:ring-offset-2 dark:focus:ring-offset-dark-800 whitespace-nowrap"
              title="Clear all filters"
            >
              <svg class="w-4 h-4 transition-transform duration-200 group-hover:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
              <span>Reset</span>
            </button>
          </div>
        </div>
      </Card>
    </div>

    <!-- Analytics Charts Section -->
    <div v-if="!invoiceStore.loading && invoiceStore.invoices.length > 0" class="mb-6 space-y-6">
      <!-- Status Distribution & Top Clients Row -->
      <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Status Distribution Mini Donut -->
        <Card title="Status Distribution" class="animate-fade-in-up">
          <template #headerAction>
            <span class="text-xs text-neutral-500 dark:text-neutral-400">Filtered view</span>
          </template>
          <div class="h-56 flex items-center justify-center">
            <div class="w-56 h-56">
              <DoughnutChart v-if="invoiceStatusChartData" :data="invoiceStatusChartData" :key="chartKey" />
            </div>
            <Spinner v-if="!invoiceStatusChartData" size="sm" />
          </div>
        </Card>

        <!-- Top Clients by Outstanding Amount -->
        <Card title="Top Clients by Outstanding" class="lg:col-span-2 animate-fade-in-up animation-delay-100">
          <template #headerAction>
            <span class="text-xs text-neutral-500 dark:text-neutral-400">Top 5</span>
          </template>
          <div class="h-56 w-full">
            <BarChart v-if="topClientsChartData" :data="topClientsChartData" :horizontal="true" :options="topClientsChartOptions" :key="chartKey" />
            <div v-else class="flex flex-col items-center justify-center h-full text-center px-4">
              <svg class="w-12 h-12 text-neutral-300 dark:text-neutral-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
              </svg>
              <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">No outstanding invoices</p>
              <p class="text-xs text-neutral-500 dark:text-neutral-500 mt-1">All invoices are paid!</p>
            </div>
          </div>
        </Card>
      </div>
    </div>

    <!-- Invoices Content -->
    <Card v-if="invoiceStore.loading" padding="lg">
      <Spinner size="lg" centered label="Loading invoices..." />
    </Card>

    <Card v-else-if="invoiceStore.invoices.length === 0" padding="lg">
      <div class="text-center py-12">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-primary-100 to-secondary-100 dark:from-primary-900/20 dark:to-secondary-900/20 rounded-2xl mb-6">
          <svg class="w-10 h-10 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
          </svg>
        </div>
        <h3 class="text-xl font-semibold text-neutral-900 dark:text-neutral-50 mb-2">No invoices found</h3>
        <p class="text-neutral-600 dark:text-neutral-400 mb-6">Get started by creating your first invoice.</p>
        <router-link to="/invoices/new">
          <Button variant="primary" size="lg">
            <template #icon>
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
              </svg>
            </template>
            Create Invoice
          </Button>
        </router-link>
      </div>
    </Card>

    <!-- List View -->
    <Card v-else-if="viewMode === 'list'" padding="none" class="animate-fade-in">
      <ul class="divide-y divide-neutral-200 dark:divide-dark-700">
        <li v-for="(invoice, index) in invoiceStore.invoices" :key="invoice.id" class="px-6 py-5 hover:bg-neutral-50 dark:hover:bg-dark-700/50 transition-all duration-200 animate-fade-in-up" :style="{ animationDelay: `${index * 30}ms` }">
          <div class="flex items-center justify-between">
            <div class="flex-1 min-w-0">
              <div class="flex items-center space-x-3 mb-2">
                <router-link :to="`/invoices/${invoice.id}`" class="text-base font-semibold text-neutral-900 dark:text-neutral-50 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                  {{ invoice.invoice_number }}
                </router-link>
                <Badge
                  :variant="invoice.is_paid ? 'success' : (isOverdue(invoice) ? 'danger' : 'warning')"
                  :pulse="isOverdue(invoice)"
                >
                  {{ getStatusText(invoice) }}
                </Badge>
              </div>
              <div class="flex items-center space-x-3 text-sm text-neutral-600 dark:text-neutral-400">
                <div class="flex items-center space-x-1.5">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                  </svg>
                  <span>{{ invoice.client?.name }}</span>
                </div>
                <span class="text-neutral-300 dark:text-neutral-600">•</span>
                <div class="flex items-center space-x-1.5">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                  </svg>
                  <span>Due {{ formatDate(invoice.due_date) }}</span>
                </div>
                <span class="text-neutral-300 dark:text-neutral-600">•</span>
                <div class="flex items-center space-x-1.5 font-semibold text-neutral-900 dark:text-neutral-50">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                  <span>{{ formatCurrency(invoice.amount, invoice.currency) }}</span>
                </div>
              </div>
              <div v-if="invoice.reminder_schedule" class="flex items-center space-x-2 mt-2">
                <div class="flex items-center space-x-1.5 text-xs px-2 py-1 rounded-md bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400 border border-primary-200 dark:border-primary-800">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                  </svg>
                  <span class="font-medium">Reminders: {{ invoice.reminder_schedule.name }}</span>
                </div>
                <span v-if="invoice.reminders_enabled === false" class="text-xs px-2 py-1 rounded-md bg-neutral-100 dark:bg-dark-700 text-neutral-600 dark:text-neutral-400 border border-neutral-200 dark:border-dark-600">
                  (Disabled)
                </span>
              </div>
              <div v-else-if="!invoice.is_paid" class="flex items-center space-x-1.5 text-xs text-neutral-500 dark:text-neutral-400 mt-2">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                </svg>
                <span>No reminder schedule</span>
              </div>
            </div>
            <div class="flex items-center space-x-2">
              <router-link :to="`/invoices/${invoice.id}`">
                <Button variant="ghost" size="sm">View</Button>
              </router-link>
              <Button
                v-if="!invoice.is_paid"
                @click="markAsPaid(invoice.id)"
                variant="success"
                size="sm"
              >
                Mark Paid
              </Button>
              <Button
                @click="deleteInvoice(invoice.id)"
                variant="danger"
                size="sm"
              >
                Delete
              </Button>
            </div>
          </div>
        </li>
      </ul>
    </Card>

    <!-- Grid View -->
    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-fade-in">
      <Card
        v-for="(invoice, index) in invoiceStore.invoices"
        :key="invoice.id"
        hoverable
        class="animate-fade-in-up"
        :style="{ animationDelay: `${index * 50}ms` }"
      >
        <div class="space-y-4">
          <div class="flex items-start justify-between">
            <div>
              <router-link :to="`/invoices/${invoice.id}`" class="text-lg font-semibold text-neutral-900 dark:text-neutral-50 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                {{ invoice.invoice_number }}
              </router-link>
              <p class="text-sm text-neutral-600 dark:text-neutral-400 mt-1">{{ invoice.client?.name }}</p>
            </div>
            <Badge
              :variant="invoice.is_paid ? 'success' : (isOverdue(invoice) ? 'danger' : 'warning')"
              :pulse="isOverdue(invoice)"
            >
              {{ getStatusText(invoice) }}
            </Badge>
          </div>
          
          <div class="space-y-2">
            <div class="flex items-center justify-between text-sm">
              <span class="text-neutral-600 dark:text-neutral-400">Amount</span>
              <span class="font-semibold text-neutral-900 dark:text-neutral-50">{{ formatCurrency(invoice.amount, invoice.currency) }}</span>
            </div>
            <div class="flex items-center justify-between text-sm">
              <span class="text-neutral-600 dark:text-neutral-400">Due Date</span>
              <span class="text-neutral-900 dark:text-neutral-50">{{ formatDate(invoice.due_date) }}</span>
            </div>
            <div v-if="invoice.reminder_schedule" class="pt-2 border-t border-neutral-100 dark:border-dark-600">
              <div class="flex items-start space-x-2">
                <svg class="w-4 h-4 text-primary-600 dark:text-primary-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                </svg>
                <div class="flex-1 min-w-0">
                  <p class="text-xs font-medium text-primary-700 dark:text-primary-400">{{ invoice.reminder_schedule.name }}</p>
                  <p v-if="invoice.reminders_enabled === false" class="text-xs text-neutral-500 dark:text-neutral-400 mt-0.5">(Reminders disabled)</p>
                </div>
              </div>
            </div>
            <div v-else-if="!invoice.is_paid" class="pt-2 border-t border-neutral-100 dark:border-dark-600">
              <div class="flex items-center space-x-1.5 text-xs text-neutral-500 dark:text-neutral-400">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                </svg>
                <span>No reminder schedule</span>
              </div>
            </div>
          </div>
          
          <div class="flex items-center space-x-2 pt-4 border-t border-neutral-200 dark:border-dark-700">
            <router-link :to="`/invoices/${invoice.id}`" class="flex-1">
              <Button variant="ghost" size="sm" full-width>View</Button>
            </router-link>
            <Button
              v-if="!invoice.is_paid"
              @click="markAsPaid(invoice.id)"
              variant="success"
              size="sm"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
              </svg>
            </Button>
            <Button
              @click="deleteInvoice(invoice.id)"
              variant="danger"
              size="sm"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
              </svg>
            </Button>
          </div>
        </div>
      </Card>
    </div>

    <!-- Pagination -->
    <Card v-if="invoiceStore.pagination && invoiceStore.pagination.last_page > 1" class="mt-6">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm text-neutral-600 dark:text-neutral-400">
            Showing
            <span class="font-semibold text-neutral-900 dark:text-neutral-50">{{ (invoiceStore.pagination.current_page - 1) * invoiceStore.pagination.per_page + 1 }}</span>
            to
            <span class="font-semibold text-neutral-900 dark:text-neutral-50">{{ Math.min(invoiceStore.pagination.current_page * invoiceStore.pagination.per_page, invoiceStore.pagination.total) }}</span>
            of
            <span class="font-semibold text-neutral-900 dark:text-neutral-50">{{ invoiceStore.pagination.total }}</span>
            invoices
          </p>
        </div>
        <div class="flex items-center space-x-2">
          <Button
            @click="previousPage"
            :disabled="invoiceStore.pagination.current_page === 1"
            variant="ghost"
            size="sm"
          >
            <template #icon>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
              </svg>
            </template>
            Previous
          </Button>
          <Button
            @click="nextPage"
            :disabled="invoiceStore.pagination.current_page === invoiceStore.pagination.last_page"
            variant="ghost"
            size="sm"
          >
            Next
            <template #iconRight>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
              </svg>
            </template>
          </Button>
        </div>
      </div>
    </Card>
  </AppLayout>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { useInvoiceStore } from '@/stores/invoices'
import { useNotificationStore } from '@/stores/notifications'
import { useDarkMode } from '@/composables/useDarkMode'
import AppLayout from '@/components/AppLayout.vue'
import Card from '@/components/ui/Card.vue'
import Badge from '@/components/ui/Badge.vue'
import Button from '@/components/ui/Button.vue'
import Input from '@/components/ui/Input.vue'
import Spinner from '@/components/ui/Spinner.vue'
import DoughnutChart from '@/components/charts/DoughnutChart.vue'
import BarChart from '@/components/charts/BarChart.vue'
import { colors } from '@/utils/chartConfig'

const invoiceStore = useInvoiceStore()
const notificationStore = useNotificationStore()
const { isDark } = useDarkMode()

const viewMode = ref('list') // 'list' or 'grid'

// Force chart re-render on theme change
const chartKey = ref(0)
watch(isDark, () => {
  chartKey.value++
})

const filters = ref({
  search: '',
  is_paid: null,
  overdue: false,
  upcoming: false,
  client_id: null,
  due_from: null,
  due_to: null,
  amount_min: null,
  amount_max: null
})

// Unique clients for filter dropdown
const uniqueClients = computed(() => {
  const invoices = invoiceStore.invoices || []
  const clientsMap = new Map()
  
  invoices.forEach(invoice => {
    if (invoice.client && !clientsMap.has(invoice.client.id)) {
      clientsMap.set(invoice.client.id, invoice.client)
    }
  })
  
  return Array.from(clientsMap.values()).sort((a, b) => a.name.localeCompare(b.name))
})

// Computed summary statistics
const summaryStats = computed(() => {
  const invoices = invoiceStore.invoices || []
  
  // Get today in user's local timezone, start of day
  const today = new Date()
  today.setHours(0, 0, 0, 0)
  
  const oneWeekFromNow = new Date(today.getTime() + 7 * 24 * 60 * 60 * 1000)
  
  let totalOutstanding = 0
  let overdueCount = 0
  let dueThisWeek = 0
  
  invoices.forEach(invoice => {
    if (!invoice.is_paid) {
      totalOutstanding += parseFloat(invoice.amount || 0)
      
      const dueDate = new Date(invoice.due_date)
      dueDate.setHours(0, 0, 0, 0)
      
      // Only overdue if due date is strictly BEFORE today (not equal to today)
      if (dueDate < today) {
        overdueCount++
      }
      
      // Due this week: today or later, within next 7 days
      if (dueDate >= today && dueDate <= oneWeekFromNow) {
        dueThisWeek++
      }
    }
  })
  
  return {
    totalOutstanding,
    overdueCount,
    dueThisWeek
  }
})

// Chart Data - Invoice Status Distribution
const invoiceStatusChartData = computed(() => {
  const invoices = invoiceStore.invoices || []
  if (invoices.length === 0) return null
  
  let paid = 0
  let pending = 0
  let overdue = 0
  
  // Get today in user's local timezone, start of day
  const today = new Date()
  today.setHours(0, 0, 0, 0)
  
  invoices.forEach(invoice => {
    if (invoice.is_paid) {
      paid++
    } else {
      const dueDate = new Date(invoice.due_date)
      dueDate.setHours(0, 0, 0, 0)
      
      // Only overdue if due date is strictly BEFORE today (not equal to today)
      if (dueDate < today) {
        overdue++
      } else {
        pending++
      }
    }
  })
  
  if (paid + pending + overdue === 0) return null
  
  return {
    labels: ['Paid', 'Pending', 'Overdue'],
    datasets: [{
      data: [paid, pending, overdue],
      backgroundColor: [colors.success, colors.info, colors.danger],
      borderColor: ['#fff', '#fff', '#fff'],
      borderWidth: 2,
    }]
  }
})

// Chart Data - Top Clients by Outstanding Amount
const topClientsChartData = computed(() => {
  const invoices = invoiceStore.invoices || []
  const clientsMap = new Map()
  
  invoices.forEach(invoice => {
    if (!invoice.is_paid && invoice.client) {
      const clientId = invoice.client.id
      const clientName = invoice.client.name
      const existing = clientsMap.get(clientId) || { name: clientName, total: 0 }
      existing.total += parseFloat(invoice.amount || 0)
      clientsMap.set(clientId, existing)
    }
  })
  
  const topClients = Array.from(clientsMap.values())
    .sort((a, b) => b.total - a.total)
    .slice(0, 5)
  
  if (topClients.length === 0) return null
  
  return {
    labels: topClients.map(c => c.name),
    datasets: [{
      label: 'Outstanding Amount',
      data: topClients.map(c => c.total),
      backgroundColor: colors.primary,
      borderRadius: 8,
      isCurrency: true
    }]
  }
})

// Chart Options - Top Clients
const topClientsChartOptions = computed(() => {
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
        enabled: true,
        callbacks: {
          label: (context) => {
            const value = context.parsed.x
            return `Outstanding: ${new Intl.NumberFormat('en-US', {
              style: 'currency',
              currency: 'EUR'
            }).format(value)}`
          }
        }
      }
    },
    scales: {
      x: {
        beginAtZero: true,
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
            return new Intl.NumberFormat('en-US', {
              style: 'currency',
              currency: 'EUR',
              minimumFractionDigits: 0,
            }).format(value)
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

const isOverdue = (invoice) => {
  if (invoice.is_paid) return false
  
  // Get today in user's local timezone, start of day
  const today = new Date()
  today.setHours(0, 0, 0, 0)
  
  // Parse the due date string and set to start of day in user's local timezone
  const dueDate = new Date(invoice.due_date)
  dueDate.setHours(0, 0, 0, 0)
  
  // Only overdue if due date is strictly BEFORE today (not equal to today)
  return dueDate < today
}

const getStatusText = (invoice) => {
  if (invoice.is_paid) return 'Paid'
  if (isOverdue(invoice)) return 'Overdue'
  return 'Pending'
}

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString()
}

const formatCurrency = (amount, currency) => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: currency || 'EUR'
  }).format(amount)
}

const applyFilters = () => {
  invoiceStore.setFilters(filters.value)
  invoiceStore.fetchInvoices(1, filters.value)
}

const clearFilters = () => {
  filters.value = {
    search: '',
    is_paid: null,
    overdue: false,
    upcoming: false,
    client_id: null,
    due_from: null,
    due_to: null,
    amount_min: null,
    amount_max: null
  }
  invoiceStore.clearFilters()
  invoiceStore.fetchInvoices(1, {})
}

const markAsPaid = async (id) => {
  const confirmed = await notificationStore.confirm({
    title: 'Mark as Paid',
    message: 'Mark this invoice as paid?',
    variant: 'info',
    confirmText: 'Mark as Paid',
    cancelText: 'Cancel'
  })
  
  if (confirmed) {
    try {
      await invoiceStore.markInvoiceAsPaid(id)
      notificationStore.success('Invoice marked as paid successfully!')
    } catch (error) {
      notificationStore.error('Failed to mark invoice as paid')
    }
  }
}

const deleteInvoice = async (id) => {
  const confirmed = await notificationStore.confirm({
    title: 'Delete Invoice',
    message: 'Are you sure you want to delete this invoice?',
    description: 'This action cannot be undone.',
    variant: 'danger',
    confirmText: 'Delete',
    cancelText: 'Cancel'
  })
  
  if (confirmed) {
    try {
      await invoiceStore.deleteInvoice(id)
      notificationStore.success('Invoice deleted successfully!')
    } catch (error) {
      notificationStore.error('Failed to delete invoice')
    }
  }
}

const previousPage = () => {
  if (invoiceStore.pagination.current_page > 1) {
    invoiceStore.fetchInvoices(invoiceStore.pagination.current_page - 1, filters.value)
  }
}

const nextPage = () => {
  if (invoiceStore.pagination.current_page < invoiceStore.pagination.last_page) {
    invoiceStore.fetchInvoices(invoiceStore.pagination.current_page + 1, filters.value)
  }
}

onMounted(() => {
  invoiceStore.fetchInvoices()
})
</script>
