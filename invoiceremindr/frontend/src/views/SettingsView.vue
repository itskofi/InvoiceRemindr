<template>
  <AppLayout>
    <div class="space-y-6">
      <!-- Header -->
      <div>
        <h1 class="text-2xl font-bold text-slate-900">Settings</h1>
        <p class="mt-1 text-sm text-slate-500">
          Configure your SMTP settings and user preferences
        </p>
      </div>

      <!-- Loading State -->
      <div v-if="isLoading" class="bg-white shadow-soft rounded-xl p-8">
        <div class="flex justify-center items-center">
          <svg class="animate-spin h-8 w-8 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          <span class="ml-3 text-slate-600">Loading settings...</span>
        </div>
      </div>

      <!-- Settings Content -->
      <div v-else class="space-y-6">
        <!-- User Profile -->
        <div class="bg-white shadow-soft rounded-xl">
          <div class="px-6 py-5 border-b border-slate-200">
            <h3 class="text-lg font-medium leading-6 text-slate-900">User Profile</h3>
            <p class="mt-1 text-sm text-slate-500">Update your personal information</p>
          </div>
          
          <form @submit.prevent="saveProfile" class="px-6 py-5 space-y-6">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
              <div>
                <label for="name" class="block text-sm font-medium text-slate-700">
                  Full Name <span class="text-danger-500">*</span>
                </label>
                <input
                  id="name"
                  v-model="profileForm.name"
                  type="text"
                  required
                  class="mt-1 block w-full border border-slate-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm"
                />
              </div>

              <div>
                <label for="email" class="block text-sm font-medium text-slate-700">
                  Email Address <span class="text-danger-500">*</span>
                </label>
                <input
                  id="email"
                  v-model="profileForm.email"
                  type="email"
                  required
                  class="mt-1 block w-full border border-slate-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm"
                />
              </div>

              <div>
                <label for="timezone" class="block text-sm font-medium text-slate-700">
                  Timezone
                </label>
                <select
                  id="timezone"
                  v-model="profileForm.timezone"
                  class="mt-1 block w-full border border-slate-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm"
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
                <label for="language" class="block text-sm font-medium text-slate-700">
                  Language
                </label>
                <select
                  id="language"
                  v-model="profileForm.language"
                  class="mt-1 block w-full border border-slate-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm"
                >
                  <option value="en">English</option>
                  <option value="de">Deutsch</option>
                  <option value="fr">Français</option>
                  <option value="es">Español</option>
                </select>
              </div>
            </div>

            <div class="flex justify-end">
              <button
                type="submit"
                :disabled="isSavingProfile"
                class="inline-flex items-center px-4 py-2 border border-transparent shadow-soft text-sm font-medium rounded-lg text-white bg-primary hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary disabled:opacity-50 transition-colors"
              >
                {{ isSavingProfile ? 'Saving...' : 'Save Profile' }}
              </button>
            </div>
          </form>
        </div>

        <!-- Change Password -->
        <div class="bg-white shadow-soft rounded-xl">
          <div class="px-6 py-5 border-b border-slate-200">
            <h3 class="text-lg font-medium leading-6 text-slate-900">Change Password</h3>
            <p class="mt-1 text-sm text-slate-500">Update your password</p>
          </div>
          
          <form @submit.prevent="changePassword" class="px-6 py-5 space-y-6">
            <div>
              <label for="current_password" class="block text-sm font-medium text-slate-700">
                Current Password <span class="text-danger-500">*</span>
              </label>
              <input
                id="current_password"
                v-model="passwordForm.current_password"
                type="password"
                required
                class="mt-1 block w-full border border-slate-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm"
              />
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
              <div>
                <label for="new_password" class="block text-sm font-medium text-slate-700">
                  New Password <span class="text-danger-500">*</span>
                </label>
                <input
                  id="new_password"
                  v-model="passwordForm.new_password"
                  type="password"
                  required
                  class="mt-1 block w-full border border-slate-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm"
                />
              </div>

              <div>
                <label for="new_password_confirmation" class="block text-sm font-medium text-slate-700">
                  Confirm New Password <span class="text-danger-500">*</span>
                </label>
                <input
                  id="new_password_confirmation"
                  v-model="passwordForm.new_password_confirmation"
                  type="password"
                  required
                  class="mt-1 block w-full border border-slate-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm"
                />
              </div>
            </div>

            <div class="flex justify-end">
              <button
                type="submit"
                :disabled="isSavingPassword"
                class="inline-flex items-center px-4 py-2 border border-transparent shadow-soft text-sm font-medium rounded-lg text-white bg-primary hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary disabled:opacity-50 transition-colors"
              >
                {{ isSavingPassword ? 'Changing...' : 'Change Password' }}
              </button>
            </div>
          </form>
        </div>

        <!-- SMTP Settings -->
        <div class="bg-white shadow-soft rounded-xl">
          <div class="px-6 py-5 border-b border-slate-200">
            <h3 class="text-lg font-medium leading-6 text-slate-900">SMTP Settings</h3>
            <p class="mt-1 text-sm text-slate-500">Configure your email server settings</p>
          </div>
          
          <form @submit.prevent="saveSmtp" class="px-6 py-5 space-y-6">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
              <div class="sm:col-span-2">
                <label for="smtp_host" class="block text-sm font-medium text-slate-700">
                  SMTP Host <span class="text-danger-500">*</span>
                </label>
                <input
                  id="smtp_host"
                  v-model="smtpForm.smtp_host"
                  type="text"
                  required
                  class="mt-1 block w-full border border-slate-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm"
                  placeholder="smtp.example.com"
                />
              </div>

              <div>
                <label for="smtp_port" class="block text-sm font-medium text-slate-700">
                  SMTP Port <span class="text-danger-500">*</span>
                </label>
                <input
                  id="smtp_port"
                  v-model.number="smtpForm.smtp_port"
                  type="number"
                  required
                  class="mt-1 block w-full border border-slate-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm"
                  placeholder="587"
                />
              </div>

              <div>
                <label for="smtp_encryption" class="block text-sm font-medium text-slate-700">
                  Encryption
                </label>
                <select
                  id="smtp_encryption"
                  v-model="smtpForm.smtp_encryption"
                  class="mt-1 block w-full border border-slate-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm"
                >
                  <option value="">None</option>
                  <option value="tls">TLS</option>
                  <option value="ssl">SSL</option>
                </select>
              </div>

              <div>
                <label for="smtp_username" class="block text-sm font-medium text-slate-700">
                  Username <span class="text-danger-500">*</span>
                </label>
                <input
                  id="smtp_username"
                  v-model="smtpForm.smtp_username"
                  type="text"
                  required
                  class="mt-1 block w-full border border-slate-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm"
                  placeholder="username@example.com"
                />
              </div>

              <div>
                <label for="smtp_password" class="block text-sm font-medium text-slate-700">
                  Password <span class="text-danger-500">*</span>
                </label>
                <input
                  id="smtp_password"
                  v-model="smtpForm.smtp_password"
                  type="password"
                  required
                  class="mt-1 block w-full border border-slate-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm"
                  placeholder="••••••••"
                />
              </div>
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-slate-200">
              <button
                type="button"
                @click="testSmtp"
                :disabled="isTestingSmtp"
                class="inline-flex items-center px-4 py-2 border border-slate-300 shadow-soft text-sm font-medium rounded-lg text-slate-700 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary disabled:opacity-50 transition-colors"
              >
                <svg class="-ml-1 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                {{ isTestingSmtp ? 'Testing...' : 'Test Connection' }}
              </button>
              <button
                type="submit"
                :disabled="isSavingSmtp"
                class="inline-flex items-center px-4 py-2 border border-transparent shadow-soft text-sm font-medium rounded-lg text-white bg-primary hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary disabled:opacity-50 transition-colors"
              >
                {{ isSavingSmtp ? 'Saving...' : 'Save SMTP Settings' }}
              </button>
            </div>
          </form>
        </div>

        <!-- Company Information -->
        <div class="bg-white shadow-soft rounded-xl">
          <div class="px-6 py-5 border-b border-slate-200">
            <h3 class="text-lg font-medium leading-6 text-slate-900">Company Information</h3>
            <p class="mt-1 text-sm text-slate-500">Used in email templates and communications</p>
          </div>
          
          <form @submit.prevent="saveCompany" class="px-6 py-5 space-y-6">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
              <div class="sm:col-span-2">
                <label for="company_name" class="block text-sm font-medium text-slate-700">
                  Company Name
                </label>
                <input
                  id="company_name"
                  v-model="companyForm.company_name"
                  type="text"
                  class="mt-1 block w-full border border-slate-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm"
                  placeholder="Your Company Name"
                />
              </div>

              <div class="sm:col-span-2">
                <label for="company_from_address" class="block text-sm font-medium text-slate-700">
                  Email From Address
                </label>
                <input
                  id="company_from_address"
                  v-model="companyForm.smtp_from_address"
                  type="email"
                  class="mt-1 block w-full border border-slate-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm"
                  placeholder="noreply@example.com"
                />
                <p class="mt-1 text-xs text-slate-500">This will be used as the sender address for all emails</p>
              </div>

              <div class="sm:col-span-2">
                <label for="company_from_name" class="block text-sm font-medium text-slate-700">
                  Email From Name
                </label>
                <input
                  id="company_from_name"
                  v-model="companyForm.smtp_from_name"
                  type="text"
                  class="mt-1 block w-full border border-slate-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm"
                  placeholder="Your Company Name"
                />
                <p class="mt-1 text-xs text-slate-500">This will be displayed as the sender name in emails</p>
              </div>
            </div>

            <div class="flex justify-end">
              <button
                type="submit"
                :disabled="isSavingCompany"
                class="inline-flex items-center px-4 py-2 border border-transparent shadow-soft text-sm font-medium rounded-lg text-white bg-primary hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary disabled:opacity-50 transition-colors"
              >
                {{ isSavingCompany ? 'Saving...' : 'Save Company Info' }}
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Success/Error Messages -->
      <div v-if="successMessage" class="rounded-xl bg-success-50 p-4 border border-success-100">
        <div class="flex">
          <div class="flex-shrink-0">
            <svg class="h-5 w-5 text-success-500" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
          </div>
          <div class="ml-3">
            <p class="text-sm font-medium text-success-800">{{ successMessage }}</p>
          </div>
        </div>
      </div>

      <div v-if="errorMessage" class="rounded-xl bg-danger-50 p-4 border border-danger-100">
        <div class="flex">
          <div class="flex-shrink-0">
            <svg class="h-5 w-5 text-danger-500" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
            </svg>
          </div>
          <div class="ml-3">
            <p class="text-sm font-medium text-danger-800">{{ errorMessage }}</p>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import AppLayout from '@/components/AppLayout.vue'
import settingsApi from '@/services/settings'

const isLoading = ref(true)
const isSavingProfile = ref(false)
const isSavingPassword = ref(false)
const isSavingSmtp = ref(false)
const isTestingSmtp = ref(false)
const isSavingCompany = ref(false)
const successMessage = ref('')
const errorMessage = ref('')

const profileForm = reactive({
  name: '',
  email: '',
  timezone: 'UTC',
  language: 'en'
})

const passwordForm = reactive({
  current_password: '',
  new_password: '',
  new_password_confirmation: ''
})

const smtpForm = reactive({
  smtp_host: '',
  smtp_port: 587,
  smtp_encryption: 'tls',
  smtp_username: '',
  smtp_password: ''
})

const companyForm = reactive({
  company_name: '',
  smtp_from_address: '',
  smtp_from_name: ''
})

const showSuccess = (message) => {
  successMessage.value = message
  errorMessage.value = ''
  setTimeout(() => {
    successMessage.value = ''
  }, 5000)
}

const showError = (message) => {
  errorMessage.value = message
  successMessage.value = ''
  setTimeout(() => {
    errorMessage.value = ''
  }, 5000)
}

const saveProfile = async () => {
  isSavingProfile.value = true
  try {
    const response = await settingsApi.updateProfile({
      name: profileForm.name,
      email: profileForm.email,
      timezone: profileForm.timezone,
      language: profileForm.language
    })
    showSuccess(response.data.message)
  } catch (error) {
    console.error('Failed to save profile:', error)
    const message = error.response?.data?.message || 'Failed to save profile'
    showError(message)
  } finally {
    isSavingProfile.value = false
  }
}

const changePassword = async () => {
  if (passwordForm.new_password !== passwordForm.new_password_confirmation) {
    showError('New passwords do not match')
    return
  }

  isSavingPassword.value = true
  try {
    const response = await settingsApi.updatePassword({
      current_password: passwordForm.current_password,
      new_password: passwordForm.new_password,
      new_password_confirmation: passwordForm.new_password_confirmation
    })
    
    // Clear form
    passwordForm.current_password = ''
    passwordForm.new_password = ''
    passwordForm.new_password_confirmation = ''
    
    showSuccess(response.data.message)
  } catch (error) {
    console.error('Failed to change password:', error)
    const message = error.response?.data?.message || error.response?.data?.errors?.current_password?.[0] || 'Failed to change password'
    showError(message)
  } finally {
    isSavingPassword.value = false
  }
}

const testSmtp = async () => {
  isTestingSmtp.value = true
  try {
    const response = await settingsApi.testSmtpConnection({
      smtp_host: smtpForm.smtp_host,
      smtp_port: smtpForm.smtp_port,
      smtp_username: smtpForm.smtp_username,
      smtp_password: smtpForm.smtp_password,
      smtp_encryption: smtpForm.smtp_encryption,
      smtp_from_address: companyForm.smtp_from_address,
      smtp_from_name: companyForm.smtp_from_name
    })
    showSuccess(response.data.message)
  } catch (error) {
    console.error('SMTP test failed:', error)
    const message = error.response?.data?.message || 'SMTP connection failed. Please check your settings.'
    showError(message)
  } finally {
    isTestingSmtp.value = false
  }
}

const saveSmtp = async () => {
  isSavingSmtp.value = true
  try {
    const response = await settingsApi.updateSmtpSettings({
      smtp_host: smtpForm.smtp_host,
      smtp_port: smtpForm.smtp_port,
      smtp_username: smtpForm.smtp_username,
      smtp_password: smtpForm.smtp_password,
      smtp_encryption: smtpForm.smtp_encryption,
      smtp_from_address: companyForm.smtp_from_address,
      smtp_from_name: companyForm.smtp_from_name
    })
    showSuccess(response.data.message)
  } catch (error) {
    console.error('Failed to save SMTP settings:', error)
    const message = error.response?.data?.message || 'Failed to save SMTP settings'
    showError(message)
  } finally {
    isSavingSmtp.value = false
  }
}

const saveCompany = async () => {
  isSavingCompany.value = true
  try {
    const response = await settingsApi.updateCompany({
      company_name: companyForm.company_name,
      smtp_from_address: companyForm.smtp_from_address,
      smtp_from_name: companyForm.smtp_from_name
    })
    showSuccess(response.data.message)
  } catch (error) {
    console.error('Failed to save company info:', error)
    const message = error.response?.data?.message || 'Failed to save company information'
    showError(message)
  } finally {
    isSavingCompany.value = false
  }
}

onMounted(async () => {
  isLoading.value = true
  try {
    // Fetch profile and SMTP settings
    const [profileResponse, smtpResponse] = await Promise.all([
      settingsApi.getProfile(),
      settingsApi.getSmtpSettings()
    ])
    
    // Populate profile form
    const profile = profileResponse.data
    profileForm.name = profile.name || ''
    profileForm.email = profile.email || ''
    profileForm.timezone = profile.timezone || 'UTC'
    profileForm.language = profile.language || 'en'
    
    // Populate SMTP form
    const smtp = smtpResponse.data
    smtpForm.smtp_host = smtp.smtp_host || ''
    smtpForm.smtp_port = smtp.smtp_port || 587
    smtpForm.smtp_encryption = smtp.smtp_encryption || 'tls'
    smtpForm.smtp_username = smtp.smtp_username || ''
    smtpForm.smtp_password = ''
    
    // Populate company form (from both profile and smtp response)
    companyForm.company_name = profile.company_name || ''
    companyForm.smtp_from_address = profile.smtp_from_address || smtp.smtp_from_address || ''
    companyForm.smtp_from_name = profile.smtp_from_name || smtp.smtp_from_name || ''
    
  } catch (error) {
    console.error('Failed to load settings:', error)
    showError('Failed to load settings')
  } finally {
    isLoading.value = false
  }
})
</script>
