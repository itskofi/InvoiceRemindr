<template>
  <AppLayout>
    <div class="max-w-6xl mx-auto">
      <!-- Header -->
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-neutral-900 dark:text-neutral-50 mb-2">Settings</h1>
        <p class="text-neutral-600 dark:text-neutral-400">
          Configure your account, SMTP settings, and preferences
        </p>
      </div>

      <!-- Loading State -->
      <div v-if="isLoading">
        <Spinner size="lg" centered label="Loading settings..." />
      </div>

      <!-- Settings Content with Tabs -->
      <div v-else class="animate-fade-in">
        <!-- Tab Navigation -->
        <Card padding="none" class="mb-6">
          <div class="border-b border-neutral-200 dark:border-dark-700">
            <nav class="flex -mb-px">
              <button
                v-for="tab in tabs"
                :key="tab.id"
                @click="activeTab = tab.id"
                :class="activeTab === tab.id ? 'border-primary-600 text-primary-600 dark:text-primary-400' : 'border-transparent text-neutral-500 hover:text-neutral-700 hover:border-neutral-300 dark:text-neutral-400 dark:hover:text-neutral-300'"
                class="flex items-center px-6 py-4 text-sm font-medium border-b-2 transition-all duration-200"
              >
                <component :is="tab.icon" class="w-5 h-5 mr-2" />
                {{ tab.label }}
              </button>
            </nav>
          </div>
        </Card>

        <!-- Tab Content -->
        <div class="space-y-6">
          <!-- User Profile Tab -->
          <div v-show="activeTab === 'profile'" class="animate-fade-in">
            <Card title="User Profile" class="animate-fade-in-up">
              <form @submit.prevent="saveProfile" class="space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                  <Input
                    v-model="profileForm.name"
                    label="Full Name"
                    type="text"
                    placeholder="Your full name"
                    required
                  >
                    <template #icon>
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                      </svg>
                    </template>
                  </Input>

                  <Input
                    v-model="profileForm.email"
                    label="Email Address"
                    type="email"
                    placeholder="you@example.com"
                    required
                  >
                    <template #icon>
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                      </svg>
                    </template>
                  </Input>

                  <div>
                    <label for="timezone" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Timezone</label>
                    <select
                      id="timezone"
                      v-model="profileForm.timezone"
                      class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all"
                    >
                      <option value="UTC">UTC</option>
                      <option value="Europe/Berlin">Europe/Berlin</option>
                      <option value="Europe/London">Europe/London</option>
                      <option value="America/New_York">America/New_York</option>
                      <option value="America/Los_Angeles">America/Los_Angeles</option>
                      <option value="Asia/Tokyo">Asia/Tokyo</option>
                    </select>
                  </div>

                  <div>
                    <label for="language" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Language</label>
                    <select
                      id="language"
                      v-model="profileForm.language"
                      class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all"
                    >
                      <option value="en">English</option>
                      <option value="de">Deutsch</option>
                    </select>
                  </div>
                </div>

                <div class="flex justify-end pt-4">
                  <Button
                    type="submit"
                    variant="primary"
                    :loading="isSavingProfile"
                    :disabled="isSavingProfile"
                  >
                    <template #icon>
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                      </svg>
                    </template>
                    Save Changes
                  </Button>
                </div>
              </form>
            </Card>
          </div>

          <!-- SMTP Settings Tab -->
          <div v-show="activeTab === 'smtp'" class="animate-fade-in">
            <Card title="SMTP Configuration" class="animate-fade-in-up">
              <form @submit.prevent="saveSmtp" class="space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                  <Input
                    v-model="smtpForm.host"
                    label="SMTP Host"
                    type="text"
                    placeholder="smtp.example.com"
                    required
                  >
                    <template #icon>
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"></path>
                      </svg>
                    </template>
                  </Input>

                  <Input
                    v-model="smtpForm.port"
                    label="SMTP Port"
                    type="number"
                    placeholder="587"
                    required
                  >
                    <template #icon>
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                      </svg>
                    </template>
                  </Input>

                  <Input
                    v-model="smtpForm.username"
                    label="SMTP Username"
                    type="text"
                    placeholder="your@email.com"
                  >
                    <template #icon>
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                      </svg>
                    </template>
                  </Input>

                  <Input
                    v-model="smtpForm.password"
                    label="SMTP Password"
                    type="password"
                    placeholder="••••••••"
                  >
                    <template #icon>
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                      </svg>
                    </template>
                  </Input>

                  <Input
                    v-model="smtpForm.from_email"
                    label="From Email"
                    type="email"
                    placeholder="noreply@example.com"
                    required
                  />

                  <Input
                    v-model="smtpForm.from_name"
                    label="From Name"
                    type="text"
                    placeholder="InvoiceRemindr"
                    required
                  />
                </div>

                <div>
                  <label for="encryption" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Encryption</label>
                  <select
                    id="encryption"
                    v-model="smtpForm.encryption"
                    class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all"
                  >
                    <option value="tls">TLS</option>
                    <option value="ssl">SSL</option>
                    <option value="">None</option>
                  </select>
                </div>

                <div class="flex justify-between pt-4">
                  <Button
                    @click="testSmtp"
                    variant="secondary"
                    :loading="isTestingSmtp"
                    :disabled="isTestingSmtp"
                  >
                    <template #icon>
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                      </svg>
                    </template>
                    Test Connection
                  </Button>
                  <Button
                    type="submit"
                    variant="primary"
                    :loading="isSavingSmtp"
                    :disabled="isSavingSmtp"
                  >
                    <template #icon>
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                      </svg>
                    </template>
                    Save SMTP Settings
                  </Button>
                </div>
              </form>
            </Card>

            <!-- TODO: Email Deliverability Card - Muss später noch eingebunden werden -->
            <!--
            <Card title="Email Deliverability" class="mt-6 animate-fade-in-up animation-delay-100">
              <div class="space-y-6">
                <div class="bg-gradient-to-r from-info-50 to-primary-50 dark:from-info-900/20 dark:to-primary-900/20 border border-info-200 dark:border-info-800 rounded-xl p-4">
                  <div class="flex items-start">
                    <div class="flex-shrink-0">
                      <svg class="h-5 w-5 text-info-600 dark:text-info-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                      </svg>
                    </div>
                    <div class="ml-3">
                      <h4 class="text-sm font-semibold text-info-900 dark:text-info-300 mb-1">Why Deliverability Matters</h4>
                      <p class="text-sm text-info-800 dark:text-info-400">
                        Proper SPF, DKIM, and DMARC records ensure your reminder emails land in your clients' inboxes, not spam folders.
                      </p>
                    </div>
                  </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                  <div class="p-4 bg-white dark:bg-dark-700 border border-neutral-200 dark:border-dark-600 rounded-lg">
                    <div class="flex items-center justify-between mb-2">
                      <span class="text-sm font-medium text-neutral-700 dark:text-neutral-300">SPF Record</span>
                      <div class="w-3 h-3 rounded-full" :class="deliverabilityStatus.spf ? 'bg-success-500' : 'bg-warning-500'"></div>
                    </div>
                    <p class="text-xs text-neutral-600 dark:text-neutral-400">
                      {{ deliverabilityStatus.spf ? 'Configured' : 'Not detected' }}
                    </p>
                  </div>
                  <div class="p-4 bg-white dark:bg-dark-700 border border-neutral-200 dark:border-dark-600 rounded-lg">
                    <div class="flex items-center justify-between mb-2">
                      <span class="text-sm font-medium text-neutral-700 dark:text-neutral-300">DKIM Record</span>
                      <div class="w-3 h-3 rounded-full" :class="deliverabilityStatus.dkim ? 'bg-success-500' : 'bg-warning-500'"></div>
                    </div>
                    <p class="text-xs text-neutral-600 dark:text-neutral-400">
                      {{ deliverabilityStatus.dkim ? 'Configured' : 'Not detected' }}
                    </p>
                  </div>
                  <div class="p-4 bg-white dark:bg-dark-700 border border-neutral-200 dark:border-dark-600 rounded-lg">
                    <div class="flex items-center justify-between mb-2">
                      <span class="text-sm font-medium text-neutral-700 dark:text-neutral-300">DMARC Record</span>
                      <div class="w-3 h-3 rounded-full" :class="deliverabilityStatus.dmarc ? 'bg-success-500' : 'bg-warning-500'"></div>
                    </div>
                    <p class="text-xs text-neutral-600 dark:text-neutral-400">
                      {{ deliverabilityStatus.dmarc ? 'Configured' : 'Not detected' }}
                    </p>
                  </div>
                </div>

                <div>
                  <h4 class="text-sm font-semibold text-neutral-900 dark:text-neutral-50 mb-3">Quick Setup Guides</h4>
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <a
                      href="https://support.google.com/mail/answer/56256"
                      target="_blank"
                      rel="noopener noreferrer"
                      class="flex items-center p-3 bg-neutral-50 dark:bg-dark-700 border border-neutral-200 dark:border-dark-600 rounded-lg hover:bg-neutral-100 dark:hover:bg-dark-600 hover:border-primary dark:hover:border-primary transition-all group"
                    >
                      <div class="w-8 h-8 bg-danger-100 dark:bg-danger-900/30 rounded flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-danger-600 dark:text-danger-400" fill="currentColor" viewBox="0 0 20 20">
                          <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                          <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                        </svg>
                      </div>
                      <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-neutral-900 dark:text-neutral-50 group-hover:text-primary transition-colors">Using Gmail?</p>
                        <p class="text-xs text-neutral-600 dark:text-neutral-400">Setup guide →</p>
                      </div>
                    </a>
                    <a
                      href="https://learn.microsoft.com/en-us/exchange/mail-flow-best-practices/use-connectors-to-configure-mail-flow/set-up-connectors-to-route-mail"
                      target="_blank"
                      rel="noopener noreferrer"
                      class="flex items-center p-3 bg-neutral-50 dark:bg-dark-700 border border-neutral-200 dark:border-dark-600 rounded-lg hover:bg-neutral-100 dark:hover:bg-dark-600 hover:border-primary dark:hover:border-primary transition-all group"
                    >
                      <div class="w-8 h-8 bg-info-100 dark:bg-info-900/30 rounded flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-info-600 dark:text-info-400" fill="currentColor" viewBox="0 0 20 20">
                          <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                          <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                        </svg>
                      </div>
                      <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-neutral-900 dark:text-neutral-50 group-hover:text-primary transition-colors">Using Outlook?</p>
                        <p class="text-xs text-neutral-600 dark:text-neutral-400">Setup guide →</p>
                      </div>
                    </a>
                    <a
                      href="https://documentation.mailgun.com/en/latest/quickstart-sending.html"
                      target="_blank"
                      rel="noopener noreferrer"
                      class="flex items-center p-3 bg-neutral-50 dark:bg-dark-700 border border-neutral-200 dark:border-dark-600 rounded-lg hover:bg-neutral-100 dark:hover:bg-dark-600 hover:border-primary dark:hover:border-primary transition-all group"
                    >
                      <div class="w-8 h-8 bg-warning-100 dark:bg-warning-900/30 rounded flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-warning-600 dark:text-warning-400" fill="currentColor" viewBox="0 0 20 20">
                          <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                          <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                        </svg>
                      </div>
                      <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-neutral-900 dark:text-neutral-50 group-hover:text-primary transition-colors">Using Mailgun?</p>
                        <p class="text-xs text-neutral-600 dark:text-neutral-400">Setup guide →</p>
                      </div>
                    </a>
                    <a
                      href="https://docs.sendgrid.com/ui/account-and-settings/how-to-set-up-domain-authentication"
                      target="_blank"
                      rel="noopener noreferrer"
                      class="flex items-center p-3 bg-neutral-50 dark:bg-dark-700 border border-neutral-200 dark:border-dark-600 rounded-lg hover:bg-neutral-100 dark:hover:bg-dark-600 hover:border-primary dark:hover:border-primary transition-all group"
                    >
                      <div class="w-8 h-8 bg-success-100 dark:bg-success-900/30 rounded flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-success-600 dark:text-success-400" fill="currentColor" viewBox="0 0 20 20">
                          <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                          <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                        </svg>
                      </div>
                      <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-neutral-900 dark:text-neutral-50 group-hover:text-primary transition-colors">Using SendGrid?</p>
                        <p class="text-xs text-neutral-600 dark:text-neutral-400">Setup guide →</p>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
            </Card>
            -->
          </div>

          <!-- Account Tab -->
          <div v-show="activeTab === 'account'" class="animate-fade-in space-y-6">
            <!-- Danger Zone -->
            <Card title="Danger Zone" class="border-danger-200 dark:border-danger-800">
              <div class="space-y-4">
                <div class="bg-danger-50 dark:bg-danger-900/20 border border-danger-200 dark:border-danger-800 rounded-lg p-4">
                  <div class="flex items-start">
                    <div class="flex-shrink-0">
                      <svg class="h-5 w-5 text-danger-600 dark:text-danger-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                      </svg>
                    </div>
                    <div class="ml-3 flex-1">
                      <h4 class="text-sm font-semibold text-danger-900 dark:text-danger-300 mb-1">Delete Account</h4>
                      <p class="text-sm text-danger-800 dark:text-danger-400 mb-3">
                        Once you delete your account, there is no going back. All your data including clients, invoices, and templates will be permanently deleted.
                      </p>
                      <Button
                        @click="showDeleteAccountDialog = true"
                        variant="danger"
                        size="sm"
                      >
                        <template #icon>
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                          </svg>
                        </template>
                        Delete Account
                      </Button>
                    </div>
                  </div>
                </div>
              </div>
            </Card>
          </div>

          <!-- Preferences Tab -->
          <div v-show="activeTab === 'preferences'" class="animate-fade-in">
            <Card title="Application Preferences" class="animate-fade-in-up">
              <form @submit.prevent="savePreferences" class="space-y-6">
                <div>
                  <label for="date_format" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Date Format</label>
                  <select
                    id="date_format"
                    v-model="preferencesForm.date_format"
                    class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all"
                  >
                    <option value="Y-m-d">YYYY-MM-DD (2024-03-15)</option>
                    <option value="d/m/Y">DD/MM/YYYY (15/03/2024)</option>
                    <option value="m/d/Y">MM/DD/YYYY (03/15/2024)</option>
                    <option value="d.m.Y">DD.MM.YYYY (15.03.2024)</option>
                  </select>
                </div>

                <div>
                  <label for="currency" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Default Currency</label>
                  <select
                    id="currency"
                    v-model="preferencesForm.currency"
                    class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all"
                  >
                    <option value="USD">USD - US Dollar</option>
                    <option value="EUR">EUR - Euro</option>
                    <option value="GBP">GBP - British Pound</option>
                    <option value="JPY">JPY - Japanese Yen</option>
                  </select>
                </div>

                <!-- Invoice Defaults Section -->
                <div class="pt-6 border-t border-neutral-200 dark:border-dark-700">
                  <h3 class="text-base font-semibold text-neutral-900 dark:text-neutral-50 mb-4">Invoice Defaults</h3>
                  <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                      <label for="default_payment_terms" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Payment Terms</label>
                      <select
                        id="default_payment_terms"
                        v-model="preferencesForm.default_payment_terms"
                        class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all"
                      >
                        <option value="7">Net 7</option>
                        <option value="14">Net 14</option>
                        <option value="30">Net 30</option>
                        <option value="60">Net 60</option>
                        <option value="90">Net 90</option>
                      </select>
                      <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">Default days until invoice is due</p>
                    </div>

                    <div>
                      <label for="default_reminder_schedule" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Default Reminder Schedule</label>
                      <select
                        id="default_reminder_schedule"
                        v-model="preferencesForm.default_reminder_schedule_id"
                        class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all"
                      >
                        <option :value="null">None</option>
                        <option value="1">Standard Schedule</option>
                        <option value="2">Gentle Approach</option>
                        <option value="3">Aggressive Follow-up</option>
                      </select>
                      <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">Auto-assigned to new invoices</p>
                    </div>

                    <div>
                      <label for="invoice_number_pattern" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Invoice Number Pattern</label>
                      <input
                        id="invoice_number_pattern"
                        v-model="preferencesForm.invoice_number_pattern"
                        type="text"
                        placeholder="INV-{YYYY}-{####}"
                        class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all"
                      />
                      <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">{YYYY} = year, {####} = sequence</p>
                    </div>
                  </div>
                </div>

                <!-- Email Defaults Section -->
                <div class="pt-6 border-t border-neutral-200 dark:border-dark-700">
                  <h3 class="text-base font-semibold text-neutral-900 dark:text-neutral-50 mb-4">Email Defaults</h3>
                  <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                      <label for="bcc_email" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">BCC Email</label>
                      <input
                        id="bcc_email"
                        v-model="preferencesForm.bcc_email"
                        type="email"
                        placeholder="bcc@example.com"
                        class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all"
                      />
                      <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">Receive a copy of all reminder emails</p>
                    </div>

                    <div>
                      <label for="reply_to_email" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Reply-To Email</label>
                      <input
                        id="reply_to_email"
                        v-model="preferencesForm.reply_to_email"
                        type="email"
                        placeholder="replies@example.com"
                        class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all"
                      />
                      <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">Where clients' replies should go</p>
                    </div>
                  </div>
                </div>

                <div class="flex justify-end pt-4">
                  <Button
                    type="submit"
                    variant="primary"
                    :loading="isSavingPreferences"
                    :disabled="isSavingPreferences"
                  >
                    <template #icon>
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                      </svg>
                    </template>
                    Save Preferences
                  </Button>
                </div>
              </form>
            </Card>
          </div>
        </div>
      </div>
    </div>

    <!-- Delete Account Dialog -->
    <DeleteAccountDialog
      v-model="showDeleteAccountDialog"
      @confirm="handleDeleteAccount"
    />
  </AppLayout>
</template>

<script setup>
import { ref, onMounted, h } from 'vue'
import { useRouter } from 'vue-router'
import AppLayout from '@/components/AppLayout.vue'
import Card from '@/components/ui/Card.vue'
import Button from '@/components/ui/Button.vue'
import Input from '@/components/ui/Input.vue'
import Spinner from '@/components/ui/Spinner.vue'
import DeleteAccountDialog from '@/components/DeleteAccountDialog.vue'
import settingsService from '@/services/settings'
import authService from '@/services/authService'
import { useNotificationStore } from '@/stores/notifications'
import { useAuthStore } from '@/stores/auth'

const notificationStore = useNotificationStore()
const authStore = useAuthStore()
const router = useRouter()

// Tab configuration
const tabs = ref([
  {
    id: 'profile',
    label: 'User Profile',
    icon: () => h('svg', { class: 'w-5 h-5', fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
      h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z' })
    ])
  },
  {
    id: 'smtp',
    label: 'SMTP Settings',
    icon: () => h('svg', { class: 'w-5 h-5', fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
      h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z' })
    ])
  },
  {
    id: 'preferences',
    label: 'Preferences',
    icon: () => h('svg', { class: 'w-5 h-5', fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
      h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z' }),
      h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M15 12a3 3 0 11-6 0 3 3 0 016 0z' })
    ])
  },
  {
    id: 'account',
    label: 'Account',
    icon: () => h('svg', { class: 'w-5 h-5', fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
      h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z' })
    ])
  }
])

const activeTab = ref('profile')
const isLoading = ref(true)
const isSavingProfile = ref(false)
const isSavingSmtp = ref(false)
const isSavingPreferences = ref(false)
const isTestingSmtp = ref(false)
const showDeleteAccountDialog = ref(false)

// Forms
const profileForm = ref({
  name: '',
  email: '',
  timezone: 'UTC',
  language: 'en'
})

const smtpForm = ref({
  host: '',
  port: 587,
  username: '',
  password: '',
  encryption: 'tls',
  from_email: '',
  from_name: ''
})

const preferencesForm = ref({
  date_format: 'Y-m-d',
  currency: 'EUR',
  default_payment_terms: 30,
  default_reminder_schedule_id: null,
  invoice_number_pattern: 'INV-{YYYY}-{####}',
  bcc_email: '',
  reply_to_email: ''
})

// TODO: Muss später noch eingebunden werden
/*
const deliverabilityStatus = ref({
  spf: false,
  dkim: false,
  dmarc: false
})
*/

// Methods
const loadSettings = async () => {
  try {
    const response = await settingsService.getSettings()
    const settings = response.data || response
    
    // Populate forms
    if (settings.user) {
      profileForm.value = {
        name: settings.user.name || '',
        email: settings.user.email || '',
        timezone: settings.user.timezone || 'UTC',
        language: settings.user.language || 'en'
      }
    }
    
    if (settings.smtp) {
      smtpForm.value = {
        host: settings.smtp.smtp_host || '',
        port: settings.smtp.smtp_port || 587,
        username: settings.smtp.smtp_username || '',
        password: '', // Don't populate password for security
        encryption: settings.smtp.smtp_encryption || 'tls',
        from_email: settings.smtp.smtp_from_address || '',
        from_name: settings.smtp.smtp_from_name || ''
      }
    }
    
    if (settings.preferences) {
      preferencesForm.value = {
        date_format: settings.preferences.date_format || 'Y-m-d',
        currency: settings.preferences.currency || 'EUR'
      }
    }
  } catch (error) {
    console.error('Failed to load settings:', error)
    notificationStore.error('Failed to load settings')
  } finally {
    isLoading.value = false
  }
}

const saveProfile = async () => {
  isSavingProfile.value = true
  try {
    await settingsService.updateProfile(profileForm.value)
    notificationStore.success('Profile updated successfully!')
  } catch (error) {
    console.error('Failed to save profile:', error)
    notificationStore.error(error.response?.data?.message || 'Failed to save profile')
  } finally {
    isSavingProfile.value = false
  }
}

const saveSmtp = async () => {
  isSavingSmtp.value = true
  try {
    // Only include password if it's been entered (not empty)
    const smtpData = { ...smtpForm.value }
    if (!smtpData.password) {
      delete smtpData.password
    }
    await settingsService.updateSmtp(smtpData)
    notificationStore.success('SMTP settings saved successfully!')
  } catch (error) {
    console.error('Failed to save SMTP settings:', error)
    notificationStore.error(error.response?.data?.message || 'Failed to save SMTP settings')
  } finally {
    isSavingSmtp.value = false
  }
}

const savePreferences = async () => {
  isSavingPreferences.value = true
  try {
    // Preferences are stored with the user profile, so we need to include name and email
    const data = {
      name: profileForm.value.name,
      email: profileForm.value.email,
      timezone: profileForm.value.timezone,
      language: profileForm.value.language,
      ...preferencesForm.value
    }
    await settingsService.updatePreferences(data)
    notificationStore.success('Preferences saved successfully!')
  } catch (error) {
    console.error('Failed to save preferences:', error)
    notificationStore.error(error.response?.data?.message || 'Failed to save preferences')
  } finally {
    isSavingPreferences.value = false
  }
}

const testSmtp = async () => {
  isTestingSmtp.value = true
  try {
    // Transform form data to match API expectations
    const testData = {
      smtp_host: smtpForm.value.host,
      smtp_port: smtpForm.value.port,
      smtp_username: smtpForm.value.username,
      smtp_password: smtpForm.value.password,
      smtp_encryption: smtpForm.value.encryption,
      smtp_from_address: smtpForm.value.from_email,
      smtp_from_name: smtpForm.value.from_name
    }
    await settingsService.testSmtpConnection(testData)
    notificationStore.success('SMTP connection successful!')
  } catch (error) {
    console.error('SMTP test failed:', error)
    notificationStore.error(error.response?.data?.message || 'SMTP connection failed')
  } finally {
    isTestingSmtp.value = false
  }
}

const handleDeleteAccount = async (password) => {
  try {
    await authService.deleteAccount(password)
    
    // Clear auth data
    authStore.logout()
    authService.removeToken()
    authService.removeUser()
    
    // Show success message
    notificationStore.success('Your account has been deleted successfully')
    
    // Close dialog and redirect to login
    showDeleteAccountDialog.value = false
    router.push('/login')
  } catch (error) {
    console.error('Failed to delete account:', error)
    notificationStore.error(error.response?.data?.message || 'Failed to delete account')
    showDeleteAccountDialog.value = false
  }
}

onMounted(() => {
  loadSettings()
})
</script>

<style scoped>
.animate-fade-in {
  animation: fadeIn 0.3s ease-in-out;
}

@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}
</style>
