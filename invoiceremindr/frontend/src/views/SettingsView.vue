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
  </AppLayout>
</template>

<script setup>
import { ref, onMounted, h } from 'vue'
import AppLayout from '@/components/AppLayout.vue'
import Card from '@/components/ui/Card.vue'
import Button from '@/components/ui/Button.vue'
import Input from '@/components/ui/Input.vue'
import Spinner from '@/components/ui/Spinner.vue'
import settingsService from '@/services/settings'
import { useNotificationStore } from '@/stores/notifications'

const notificationStore = useNotificationStore()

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
  }
])

const activeTab = ref('profile')
const isLoading = ref(true)
const isSavingProfile = ref(false)
const isSavingSmtp = ref(false)
const isSavingPreferences = ref(false)
const isTestingSmtp = ref(false)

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
  currency: 'EUR'
})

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
