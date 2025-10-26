<template>
  <AppLayout>
    <div class="max-w-7xl mx-auto">
      <!-- Loading State -->
      <div v-if="isLoading">
        <Spinner size="lg" centered label="Loading invoice..." />
      </div>

      <!-- Invoice Content -->
      <div v-else-if="invoice" class="animate-fade-in">
        <!-- Header -->
        <div class="mb-8">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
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
                <h1 class="text-3xl font-bold text-neutral-900 dark:text-neutral-50 flex items-center gap-3">
                  {{ invoice.invoice_number }}
                </h1>
                <p class="mt-1 text-neutral-600 dark:text-neutral-400">Invoice Details</p>
              </div>
            </div>
            <Badge
              :variant="invoice.is_paid ? 'success' : (isOverdue ? 'danger' : 'warning')"
              :pulse="!invoice.is_paid && isOverdue"
              class="text-base px-4 py-2"
            >
              {{ getStatusText }}
            </Badge>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="mb-8 flex flex-wrap gap-3">
          <Button
            v-if="!invoice.is_paid"
            @click="markAsPaid"
            variant="success"
            size="md"
          >
            <template #icon>
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </template>
            Mark as Paid
          </Button>
          <Button
            @click="showPreviewModal"
            variant="ghost"
            size="md"
          >
            <template #icon>
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
              </svg>
            </template>
            Preview Email
          </Button>
          <Button
            @click="sendReminder"
            :loading="isSendingReminder"
            :disabled="isSendingReminder"
            variant="secondary"
            size="md"
          >
            <template #icon>
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
              </svg>
            </template>
            Send Reminder
          </Button>
          <router-link :to="`/invoices/${invoice.id}/edit`">
            <Button variant="ghost" size="md">
              <template #icon>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
              </template>
              Edit
            </Button>
          </router-link>
          <Button
            @click="deleteInvoice"
            variant="danger"
            size="md"
          >
            <template #icon>
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
              </svg>
            </template>
            Delete
          </Button>
        </div>

        <!-- Smart Suggestion Banner (for overdue invoices) -->
        <div v-if="!invoice.is_paid && isOverdue && daysOverdue > 3" class="mb-6 animate-fade-in">
          <Card padding="none" class="border-l-4 border-warning-500 bg-warning-50 dark:bg-warning-900/10">
            <div class="px-6 py-4">
              <div class="flex items-start">
                <div class="flex-shrink-0">
                  <svg class="h-6 w-6 text-warning-600 dark:text-warning-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                </div>
                <div class="ml-3 flex-1">
                  <h3 class="text-sm font-semibold text-warning-800 dark:text-warning-300">
                    Smart Suggestion
                  </h3>
                  <p class="mt-1 text-sm text-warning-700 dark:text-warning-400">
                    This invoice is {{ daysOverdue }} days overdue. Consider sending a {{ suggestedTone }} reminder to {{ invoice.client?.name }}.
                  </p>
                  <div class="mt-3 flex gap-2">
                    <Button
                      @click="sendReminderWithTone(suggestedTone)"
                      variant="warning"
                      size="sm"
                    >
                      Send {{ suggestedTone }} Reminder
                    </Button>
                    <Button
                      @click="showPreviewModal"
                      variant="ghost"
                      size="sm"
                    >
                      Preview First
                    </Button>
                  </div>
                </div>
              </div>
            </div>
          </Card>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
          <!-- Main Content -->
          <div class="lg:col-span-2 space-y-6">
            <!-- Invoice Details -->
            <Card title="Invoice Details" class="animate-fade-in-up">
              <dl class="grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-2">
                <div class="flex items-start space-x-3">
                  <div class="flex-shrink-0 w-10 h-10 bg-primary-100 dark:bg-primary-900/20 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                    </svg>
                  </div>
                  <div class="flex-1">
                    <dt class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Invoice Number</dt>
                    <dd class="mt-1 text-base font-semibold text-neutral-900 dark:text-neutral-50">{{ invoice.invoice_number }}</dd>
                  </div>
                </div>
                <div class="flex items-start space-x-3">
                  <div class="flex-shrink-0 w-10 h-10 bg-secondary-100 dark:bg-secondary-900/20 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-secondary-600 dark:text-secondary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                  </div>
                  <div class="flex-1">
                    <dt class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Amount</dt>
                    <dd class="mt-1 text-xl font-bold text-neutral-900 dark:text-neutral-50">
                      {{ formatCurrency(invoice.amount, invoice.currency) }}
                    </dd>
                  </div>
                </div>
                <div class="flex items-start space-x-3">
                  <div class="flex-shrink-0 w-10 h-10 bg-success-100 dark:bg-success-900/20 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-success-600 dark:text-success-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                  </div>
                  <div class="flex-1">
                    <dt class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Invoice Date</dt>
                    <dd class="mt-1 text-base font-semibold text-neutral-900 dark:text-neutral-50">{{ formatDate(invoice.invoice_date) }}</dd>
                  </div>
                </div>
                <div class="flex items-start space-x-3">
                  <div :class="isOverdue ? 'bg-danger-100 dark:bg-danger-900/20' : 'bg-warning-100 dark:bg-warning-900/20'" class="flex-shrink-0 w-10 h-10 rounded-lg flex items-center justify-center">
                    <svg :class="isOverdue ? 'text-danger-600 dark:text-danger-400' : 'text-warning-600 dark:text-warning-400'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                  </div>
                  <div class="flex-1">
                    <dt class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Due Date</dt>
                    <dd class="mt-1 text-base font-semibold text-neutral-900 dark:text-neutral-50">
                      {{ formatDate(invoice.due_date) }}
                      <span v-if="isOverdue" class="ml-2 text-danger-600 dark:text-danger-400 font-medium">(Overdue)</span>
                    </dd>
                  </div>
                </div>
                <div v-if="invoice.paid_date" class="sm:col-span-2 flex items-start space-x-3">
                  <div class="flex-shrink-0 w-10 h-10 bg-success-100 dark:bg-success-900/20 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-success-600 dark:text-success-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                  </div>
                  <div class="flex-1">
                    <dt class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Paid Date</dt>
                    <dd class="mt-1 text-base font-semibold text-neutral-900 dark:text-neutral-50">{{ formatDate(invoice.paid_date) }}</dd>
                  </div>
                </div>
                <div v-if="invoice.description" class="sm:col-span-2">
                  <dt class="text-sm font-medium text-neutral-600 dark:text-neutral-400 mb-2">Description</dt>
                  <dd class="text-sm text-neutral-700 dark:text-neutral-300 bg-neutral-50 dark:bg-dark-700 rounded-lg p-3">{{ invoice.description }}</dd>
                </div>
              </dl>
            </Card>

            <!-- Client Information -->
            <Card v-if="invoice.client" title="Client Information" class="animate-fade-in-up animation-delay-100">
              <div class="flex items-start space-x-4 mb-6">
                <div class="flex-shrink-0">
                  <div class="h-16 w-16 rounded-full bg-gradient-to-br from-primary-400 to-secondary-600 flex items-center justify-center shadow-soft">
                    <span class="text-xl font-semibold text-white">
                      {{ invoice.client.name.charAt(0).toUpperCase() }}
                    </span>
                  </div>
                </div>
                <div class="flex-1">
                  <h4 class="text-lg font-semibold text-neutral-900 dark:text-neutral-50">{{ invoice.client.name }}</h4>
                  <p v-if="invoice.client.company" class="text-sm text-neutral-600 dark:text-neutral-400">{{ invoice.client.company }}</p>
                </div>
              </div>
              <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="flex items-center space-x-3">
                  <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                  </svg>
                  <a :href="`mailto:${invoice.client.email}`" class="text-sm text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300 transition-colors">
                    {{ invoice.client.email }}
                  </a>
                </div>
                <div v-if="invoice.client.phone" class="flex items-center space-x-3">
                  <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                  </svg>
                  <a :href="`tel:${invoice.client.phone}`" class="text-sm text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300 transition-colors">
                    {{ invoice.client.phone }}
                  </a>
                </div>
                <div v-if="invoice.client.language" class="flex items-center space-x-3">
                  <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path>
                  </svg>
                  <span class="text-sm text-neutral-700 dark:text-neutral-300">{{ invoice.client.language.toUpperCase() }}</span>
                </div>
                <div v-if="invoice.client.address" class="sm:col-span-2 flex items-start space-x-3">
                  <svg class="w-5 h-5 text-neutral-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                  </svg>
                  <span class="text-sm text-neutral-700 dark:text-neutral-300">{{ formatAddress(invoice.client) }}</span>
                </div>
              </dl>
            </Card>

            <!-- Reminder History -->
            <Card title="Reminder History" class="animate-fade-in-up animation-delay-200">
              <div v-if="!reminderHistory || reminderHistory.length === 0" class="text-center py-12">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-neutral-100 to-neutral-200 dark:from-dark-700 dark:to-dark-600 rounded-2xl mb-4">
                  <svg class="w-8 h-8 text-neutral-400 dark:text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                  </svg>
                </div>
                <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">No reminders sent yet</p>
                <p class="text-xs text-neutral-500 dark:text-neutral-500 mt-1">Reminder history will appear here</p>
              </div>
              <div v-else class="space-y-4">
                <div v-for="(reminder, index) in reminderHistory" :key="reminder.id" class="relative flex items-start space-x-4 p-3 rounded-lg hover:bg-neutral-50 dark:hover:bg-dark-700 transition-colors">
                  <div class="flex-shrink-0">
                    <div :class="{
                      'bg-danger-100 dark:bg-danger-900/20': reminder.status === 'failed' || reminder.reminder_description?.includes('overdue'),
                      'bg-warning-100 dark:bg-warning-900/20': reminder.status === 'sent' && reminder.reminder_description?.includes('Due today'),
                      'bg-primary-100 dark:bg-primary-900/20': reminder.status === 'sent' && reminder.reminder_description?.includes('before due'),
                      'bg-success-100 dark:bg-success-900/20': reminder.status === 'sent' && !reminder.reminder_description
                    }" class="w-11 h-11 rounded-xl flex items-center justify-center shadow-soft">
                      <svg :class="{
                        'text-danger-600 dark:text-danger-400': reminder.status === 'failed' || reminder.reminder_description?.includes('overdue'),
                        'text-warning-600 dark:text-warning-400': reminder.status === 'sent' && reminder.reminder_description?.includes('Due today'),
                        'text-primary-600 dark:text-primary-400': reminder.status === 'sent' && reminder.reminder_description?.includes('before due'),
                        'text-success-600 dark:text-success-400': reminder.status === 'sent' && !reminder.reminder_description
                      }" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                      </svg>
                    </div>
                  </div>
                  <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between">
                      <div class="flex-1">
                        <p class="text-sm font-semibold" :class="{
                          'text-danger-600 dark:text-danger-400': reminder.reminder_description?.includes('overdue'),
                          'text-warning-600 dark:text-warning-400': reminder.reminder_description?.includes('Due today'),
                          'text-primary-600 dark:text-primary-400': reminder.reminder_description?.includes('before due'),
                          'text-neutral-900 dark:text-neutral-50': !reminder.reminder_description
                        }">
                          {{ reminder.reminder_description || 'Reminder' }}
                        </p>
                        <p class="mt-0.5 text-xs text-neutral-600 dark:text-neutral-400">
                          to {{ reminder.email_to }}
                        </p>
                      </div>
                      <Badge v-if="reminder.status === 'sent'" variant="success" class="text-xs">Sent</Badge>
                      <Badge v-else-if="reminder.status === 'failed'" variant="danger" class="text-xs">Failed</Badge>
                    </div>
                    <p class="mt-2 text-xs text-neutral-500 dark:text-neutral-400">{{ formatDateTime(reminder.sent_at) }}</p>
                  </div>
                </div>
              </div>
            </Card>
          </div>

          <!-- Sidebar -->
          <div class="space-y-6">
            <!-- Quick Stats -->
            <Card title="Quick Stats" class="animate-fade-in-up">
              <dl class="space-y-5">
                <div class="relative overflow-hidden rounded-lg bg-gradient-to-br from-primary-50 to-primary-100 dark:from-primary-900/20 dark:to-primary-800/10 p-4">
                  <dt class="text-xs font-medium text-primary-600 dark:text-primary-400 mb-2">Days Since Invoice</dt>
                  <dd class="text-3xl font-bold text-primary-700 dark:text-primary-300">{{ daysSinceInvoice }}</dd>
                  <div class="absolute top-2 right-2 w-12 h-12 bg-primary-200/30 dark:bg-primary-700/20 rounded-full blur-xl"></div>
                </div>
                <div class="relative overflow-hidden rounded-lg bg-gradient-to-br p-4" :class="daysUntilDue < 0 ? 'from-danger-50 to-danger-100 dark:from-danger-900/20 dark:to-danger-800/10' : 'from-warning-50 to-warning-100 dark:from-warning-900/20 dark:to-warning-800/10'">
                  <dt :class="daysUntilDue < 0 ? 'text-danger-600 dark:text-danger-400' : 'text-warning-600 dark:text-warning-400'" class="text-xs font-medium mb-2">Days Until Due</dt>
                  <dd class="text-3xl font-bold" :class="daysUntilDue < 0 ? 'text-danger-700 dark:text-danger-300' : 'text-warning-700 dark:text-warning-300'">
                    {{ daysUntilDue }}
                  </dd>
                  <div class="absolute top-2 right-2 w-12 h-12 rounded-full blur-xl" :class="daysUntilDue < 0 ? 'bg-danger-200/30 dark:bg-danger-700/20' : 'bg-warning-200/30 dark:bg-warning-700/20'"></div>
                </div>
                <div class="relative overflow-hidden rounded-lg bg-gradient-to-br from-secondary-50 to-secondary-100 dark:from-secondary-900/20 dark:to-secondary-800/10 p-4">
                  <dt class="text-xs font-medium text-secondary-600 dark:text-secondary-400 mb-2">Reminders Sent</dt>
                  <dd class="text-3xl font-bold text-secondary-700 dark:text-secondary-300">{{ reminderHistory?.length || 0 }}</dd>
                  <div class="absolute top-2 right-2 w-12 h-12 bg-secondary-200/30 dark:bg-secondary-700/20 rounded-full blur-xl"></div>
                </div>
              </dl>
              
              <!-- Next Scheduled Reminder -->
              <div v-if="nextReminder && !invoice.is_paid" class="mt-6 p-4 bg-gradient-to-r from-primary-50 to-secondary-50 dark:from-primary-900/20 dark:to-secondary-900/20 rounded-xl border border-primary-200 dark:border-primary-800">
                <div class="flex items-start">
                  <div class="flex-shrink-0">
                    <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/40 rounded-lg flex items-center justify-center">
                      <svg class="h-5 w-5 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                      </svg>
                    </div>
                  </div>
                  <div class="ml-3 flex-1">
                    <h4 class="text-sm font-semibold text-primary-900 dark:text-primary-300 mb-1">Next Auto-Reminder</h4>
                    <p class="text-sm text-primary-800 dark:text-primary-400">
                      {{ nextReminder.date }} at {{ nextReminder.time }}
                    </p>
                    <p class="text-xs text-primary-600 dark:text-primary-500 mt-1">
                      Type: {{ nextReminder.type }}
                    </p>
                  </div>
                </div>
              </div>
            </Card>

            <!-- Reminder Settings -->
            <Card v-if="invoice.reminder_schedule" title="Reminder Schedule" class="animate-fade-in-up animation-delay-100">
              <div class="space-y-4">
                <div class="flex items-start space-x-3 p-3 rounded-lg bg-neutral-50 dark:bg-dark-700">
                  <svg class="w-5 h-5 text-secondary-600 dark:text-secondary-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                  <div class="flex-1">
                    <p class="text-sm font-semibold text-neutral-900 dark:text-neutral-50">{{ invoice.reminder_schedule.name }}</p>
                    <p v-if="invoice.reminder_schedule.description" class="mt-1 text-xs text-neutral-600 dark:text-neutral-400">{{ invoice.reminder_schedule.description }}</p>
                    <div class="flex items-center gap-2 mt-2 flex-wrap">
                      <Badge :variant="invoice.reminder_schedule.is_active ? 'success' : 'warning'" class="text-xs">
                        {{ invoice.reminder_schedule.is_active ? 'Active' : 'Inactive' }}
                      </Badge>
                      <Badge v-if="invoice.reminder_schedule.skip_weekends" variant="secondary" class="text-xs">
                        Skips Weekends
                      </Badge>
                      <Badge v-if="invoice.reminder_schedule.offsets && invoice.reminder_schedule.offsets.length" variant="primary" class="text-xs">
                        {{ invoice.reminder_schedule.offsets.length }} Reminder{{ invoice.reminder_schedule.offsets.length !== 1 ? 's' : '' }}
                      </Badge>
                    </div>
                    <div v-if="invoice.reminder_schedule.default_send_time" class="mt-2 flex items-center text-xs text-neutral-600 dark:text-neutral-400">
                      <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                      </svg>
                      Default send time: {{ invoice.reminder_schedule.default_send_time.substring(0, 5) }}
                    </div>
                  </div>
                </div>
              </div>
            </Card>
          </div>
        </div>
      </div>

      <!-- Error State -->
      <div v-else class="animate-fade-in">
        <Card padding="lg">
          <div class="text-center py-12">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-danger-100 to-danger-200 dark:from-danger-900/20 dark:to-danger-800/10 rounded-2xl mb-6">
              <svg class="w-10 h-10 text-danger-600 dark:text-danger-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <h3 class="text-xl font-bold text-neutral-900 dark:text-neutral-50 mb-2">Invoice not found</h3>
            <p class="text-neutral-600 dark:text-neutral-400 mb-6">The invoice you're looking for doesn't exist or has been deleted.</p>
            <router-link to="/invoices">
              <Button variant="primary" size="lg">
                <template #icon>
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                  </svg>
                </template>
                Back to Invoices
              </Button>
            </router-link>
          </div>
        </Card>
      </div>
    </div>

    <!-- Email Preview Modal -->
    <div v-if="showEmailPreview" class="fixed z-50 inset-0 overflow-y-auto">
      <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-neutral-500 dark:bg-neutral-900 bg-opacity-75 dark:bg-opacity-75 transition-opacity" @click="closePreview"></div>
        
        <div class="inline-block align-bottom bg-white dark:bg-dark-800 rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full">
          <div class="bg-white dark:bg-dark-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
            <div class="sm:flex sm:items-start">
              <div class="w-full mt-3 text-center sm:mt-0 sm:text-left">
                <h3 class="text-lg leading-6 font-medium text-neutral-900 dark:text-neutral-50 mb-4">
                  Email Preview
                </h3>
                
                <div v-if="isLoadingPreview" class="flex justify-center items-center py-12">
                  <svg class="animate-spin h-8 w-8 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                </div>
                
                <div v-else-if="emailPreviewData" class="border border-neutral-300 dark:border-dark-600 rounded-xl overflow-hidden">
                  <div class="bg-neutral-50 dark:bg-dark-700 px-4 py-3 border-b border-neutral-300 dark:border-dark-600 space-y-2">
                    <div class="text-sm">
                      <span class="font-medium text-neutral-700 dark:text-neutral-300">To:</span>
                      <span class="ml-2 text-neutral-900 dark:text-neutral-50">{{ invoice.client?.email }}</span>
                    </div>
                    <div class="text-sm">
                      <span class="font-medium text-neutral-700 dark:text-neutral-300">Subject:</span>
                      <span class="ml-2 text-neutral-900 dark:text-neutral-50">{{ emailPreviewData.subject }}</span>
                    </div>
                  </div>
                  <div class="bg-white dark:bg-dark-800 px-4 py-4 max-h-96 overflow-y-auto">
                    <div class="text-sm text-neutral-900 dark:text-neutral-50 whitespace-pre-wrap">{{ emailPreviewData.body }}</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="bg-neutral-50 dark:bg-dark-900 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse gap-3">
            <button
              @click="sendReminderFromPreview"
              :disabled="isSendingReminder"
              type="button"
              class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-soft px-4 py-2 bg-primary text-base font-medium text-white hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50 transition-colors"
            >
              {{ isSendingReminder ? 'Queueing...' : 'Send Now' }}
            </button>
            <button
              @click="sendTestFromPreview"
              :disabled="isSendingTest"
              type="button"
              class="mt-3 w-full inline-flex justify-center rounded-lg border border-neutral-300 dark:border-dark-600 shadow-soft px-4 py-2 bg-white dark:bg-dark-700 text-base font-medium text-neutral-700 dark:text-neutral-300 hover:bg-neutral-50 dark:hover:bg-dark-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:mt-0 sm:w-auto sm:text-sm transition-colors"
            >
              {{ isSendingTest ? 'Queueing...' : 'Send Test to Me' }}
            </button>
            <button
              @click="closePreview"
              type="button"
              class="mt-3 w-full inline-flex justify-center rounded-lg border border-neutral-300 dark:border-dark-600 shadow-soft px-4 py-2 bg-white dark:bg-dark-700 text-base font-medium text-neutral-700 dark:text-neutral-300 hover:bg-neutral-50 dark:hover:bg-dark-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:mt-0 sm:w-auto sm:text-sm transition-colors"
            >
              Cancel
            </button>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import AppLayout from '@/components/AppLayout.vue'
import Card from '@/components/ui/Card.vue'
import Badge from '@/components/ui/Badge.vue'
import Button from '@/components/ui/Button.vue'
import Spinner from '@/components/ui/Spinner.vue'
import { useInvoiceStore } from '@/stores/invoices'
import { useNotificationStore } from '@/stores/notifications'

const route = useRoute()
const router = useRouter()
const invoiceStore = useInvoiceStore()
const notificationStore = useNotificationStore()

const invoice = ref(null)
const reminderHistory = ref([])
const isLoading = ref(true)
const isSendingReminder = ref(false)
const isSendingTest = ref(false)
const showEmailPreview = ref(false)
const isLoadingPreview = ref(false)
const emailPreviewData = ref(null)

const isOverdue = computed(() => {
  if (!invoice.value || invoice.value.is_paid) return false
  return new Date(invoice.value.due_date) < new Date()
})

const getStatusText = computed(() => {
  if (!invoice.value) return ''
  if (invoice.value.is_paid) return 'Paid'
  if (isOverdue.value) return 'Overdue'
  return 'Pending'
})

const daysSinceInvoice = computed(() => {
  if (!invoice.value) return 0
  const diffTime = Math.abs(new Date() - new Date(invoice.value.invoice_date))
  return Math.ceil(diffTime / (1000 * 60 * 60 * 24))
})

const daysUntilDue = computed(() => {
  if (!invoice.value) return 0
  const diffTime = new Date(invoice.value.due_date) - new Date()
  return Math.ceil(diffTime / (1000 * 60 * 60 * 24))
})

const daysOverdue = computed(() => {
  if (!isOverdue.value) return 0
  return Math.abs(daysUntilDue.value)
})

const suggestedTone = computed(() => {
  if (daysOverdue.value <= 7) return 'neutral'
  if (daysOverdue.value <= 14) return 'firm'
  return 'urgent'
})

const nextReminder = computed(() => {
  // TODO: Calculate from reminder schedule and invoice data
  // For now, return mock data if invoice is not paid and has schedule
  if (!invoice.value || invoice.value.is_paid || !invoice.value.reminder_schedule) return null
  
  const nextDate = new Date()
  nextDate.setDate(nextDate.getDate() + 2) // Mock: 2 days from now
  
  return {
    date: nextDate.toLocaleDateString('en-US', { weekday: 'long', month: 'short', day: 'numeric' }),
    time: '09:00 AM',
    type: isOverdue.value ? 'Overdue' : 'Before Due'
  }
})

const formatDate = (dateString) => {
  if (!dateString) return ''
  return new Date(dateString).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}

const formatDateTime = (dateString) => {
  if (!dateString) return ''
  return new Date(dateString).toLocaleString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

const formatCurrency = (amount, currency) => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: currency || 'EUR'
  }).format(amount)
}

const formatAddress = (client) => {
  const parts = [
    client.address,
    client.city,
    client.state,
    client.zip,
    client.country
  ].filter(Boolean)
  return parts.join(', ')
}

const markAsPaid = async () => {
  const confirmed = await notificationStore.confirm({
    title: 'Mark as Paid',
    message: 'Mark this invoice as paid?',
    variant: 'info',
    confirmText: 'Mark as Paid',
    cancelText: 'Cancel'
  })
  
  if (confirmed) {
    try {
      await invoiceStore.markInvoiceAsPaid(invoice.value.id)
      invoice.value = invoiceStore.currentInvoice
      notificationStore.success('Invoice marked as paid successfully!')
    } catch (error) {
      console.error('Failed to mark invoice as paid:', error)
      notificationStore.error(error.response?.data?.message || 'Failed to mark invoice as paid')
    }
  }
}

const sendReminder = async () => {
  isSendingReminder.value = true
  try {
    await invoiceStore.sendReminder(invoice.value.id)
    notificationStore.success('Reminder queued successfully! It will be sent shortly.')
    
    // Reload reminder history after a short delay to allow queue processing
    setTimeout(async () => {
      await fetchReminderHistory()
    }, 2000)
  } catch (error) {
    console.error('Failed to send reminder:', error)
    notificationStore.error(error.response?.data?.message || 'Failed to queue reminder')
  } finally {
    isSendingReminder.value = false
  }
}

const deleteInvoice = async () => {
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
      await invoiceStore.deleteInvoice(invoice.value.id)
      notificationStore.success('Invoice deleted successfully!')
      router.push('/invoices')
    } catch (error) {
      console.error('Failed to delete invoice:', error)
      notificationStore.error(error.response?.data?.message || 'Failed to delete invoice')
    }
  }
}

const fetchReminderHistory = async () => {
  try {
    const response = await invoiceStore.getReminders(invoice.value.id)
    reminderHistory.value = response.data || response
  } catch (error) {
    console.error('Failed to fetch reminder history:', error)
  }
}

const showPreviewModal = async () => {
  showEmailPreview.value = true
  isLoadingPreview.value = true
  emailPreviewData.value = null
  
  try {
    const preview = await invoiceStore.getEmailPreview(invoice.value.id)
    emailPreviewData.value = preview
  } catch (error) {
    notificationStore.error(error.response?.data?.message || 'Failed to load email preview')
    console.error('Failed to load email preview:', error)
    showEmailPreview.value = false
  } finally {
    isLoadingPreview.value = false
  }
}

const closePreview = () => {
  showEmailPreview.value = false
  emailPreviewData.value = null
}

const sendReminderFromPreview = async () => {
  await sendReminder()
  closePreview()
}

const sendTestFromPreview = async () => {
  isSendingTest.value = true
  try {
    await invoiceStore.sendTestReminder(invoice.value.id)
    notificationStore.success('Test email queued successfully! It will be sent to your address.')
    closePreview()
  } catch (error) {
    notificationStore.error(error.response?.data?.message || 'Failed to queue test email')
    console.error('Failed to queue test email:', error)
  } finally {
    isSendingTest.value = false
  }
}

const sendReminderWithTone = async (tone) => {
  // TODO: Implement tone-specific reminder sending
  notificationStore.info(`Sending ${tone} reminder...`)
  await sendReminder()
}

onMounted(async () => {
  const invoiceId = route.params.id
  
  try {
    await invoiceStore.fetchInvoice(invoiceId)
    invoice.value = invoiceStore.currentInvoice
    
    // Fetch reminder history if invoice is loaded
    if (invoice.value) {
      await fetchReminderHistory()
    }
    
    isLoading.value = false
  } catch (error) {
    console.error('Failed to load invoice:', error)
    invoice.value = null
    isLoading.value = false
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
</style>
