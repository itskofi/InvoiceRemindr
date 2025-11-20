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
        <SettingsTabs v-model="activeTab" :tabs="tabs" />

        <!-- Tab Content -->
        <div class="space-y-6">
          <!-- User Profile Tab -->
          <div v-show="activeTab === 'profile'" class="animate-fade-in">
            <SettingsProfile
              v-model:form="profileForm"
              :is-saving="isSavingProfile"
              @save="saveProfile"
            />
          </div>

          <!-- SMTP Settings Tab -->
          <div v-show="activeTab === 'smtp'" class="animate-fade-in">
            <SettingsSMTP
              v-model:form="smtpForm"
              :is-saving="isSavingSmtp"
              :is-testing="isTestingSmtp"
              @save="saveSmtp"
              @test="testSmtp"
            />
          </div>

          <!-- Account Tab -->
          <div v-show="activeTab === 'account'" class="animate-fade-in space-y-6">
            <SettingsAccount @delete="showDeleteAccountDialog = true" />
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
import Spinner from '@/components/ui/Spinner.vue'
import DeleteAccountDialog from '@/components/DeleteAccountDialog.vue'
import settingsService from '@/services/settings'
import authService from '@/services/authService'
import { useNotificationStore } from '@/stores/notifications'
import { useAuthStore } from '@/stores/auth'

// Import new components
import SettingsTabs from '@/components/settings/SettingsTabs.vue'
import SettingsProfile from '@/components/settings/SettingsProfile.vue'
import SettingsSMTP from '@/components/settings/SettingsSMTP.vue'
import SettingsAccount from '@/components/settings/SettingsAccount.vue'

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
