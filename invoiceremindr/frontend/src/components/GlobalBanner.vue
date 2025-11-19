<template>
  <div ref="bannerEl" v-if="visible" class="w-full fixed top-16 left-0 right-0 z-50 bg-gradient-to-r from-yellow-50 to-yellow-100 border-b border-yellow-200 dark:bg-gradient-to-r dark:from-dark-900 dark:to-dark-800 dark:border-dark-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between gap-4 py-3">
          <div class="flex items-center gap-3 text-sm text-neutral-900 dark:text-neutral-50">
          <span class="text-2xl">🚀</span>
          <div>
            <div class="font-semibold">Early Access — Become an early adopter and lock in 50% off for 6 months.</div>
            <div class="text-sm text-neutral-700 dark:text-neutral-300">➡️ Sign up below to join the waiting list.</div>
          </div>
        </div>

        <div class="flex items-center gap-3">
          <Button @click="openModal" variant="primary">Sign up</Button>
          <button @click="dismiss" class="text-sm text-neutral-700 dark:text-neutral-300 hover:underline">Close</button>
        </div>
      </div>

      <div v-if="message" class="py-2 text-sm text-success-700 dark:text-success-300">{{ message }}</div>
    </div>
  </div>

  <!-- Signup Modal -->
  <Modal v-model="showModal" title="Join Early Access" size="lg">
    <form @submit.prevent="submit" class="space-y-4">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <Input v-model="firstName" placeholder="First name" :error="firstNameError" required />
        <Input v-model="lastName" placeholder="Last name" :error="lastNameError" required />
      </div>

      <Input v-model="email" placeholder="Your email" type="email" :error="error" required clearable />

      <label class="flex items-start gap-2 text-sm">
        <input type="checkbox" v-model="agreed" class="mt-1 w-4 h-4" />
        <div>
          I agree to the <router-link to="/terms" class="underline">Terms of Service</router-link> and <router-link to="/privacy" class="underline">Privacy Policy</router-link>.
          <p v-if="agreedError" class="text-danger-600 text-xs mt-1">{{ agreedError }}</p>
        </div>
      </label>

      <div class="flex items-center justify-end gap-3">
        <Button type="button" variant="ghost" @click="showModal = false">Cancel</Button>
        <Button type="submit" :loading="loading" variant="primary">Join Waitlist</Button>
      </div>
    </form>
  </Modal>
</template>

<script setup>
import { ref, onMounted, watch, onBeforeUnmount, nextTick } from 'vue'
import api from '@/services/api'
import Input from '@/components/ui/Input.vue'
import Button from '@/components/ui/Button.vue'
import Modal from '@/components/ui/Modal.vue'

const bannerEl = ref(null)
const visible = ref(true)
const firstName = ref('')
const lastName = ref('')
const email = ref('')
const loading = ref(false)
const message = ref('')
const error = ref('')
const firstNameError = ref('')
const lastNameError = ref('')
const agreed = ref(false)
const agreedError = ref('')
const showModal = ref(false)

const openModal = () => {
  showModal.value = true
}

// hide if previously dismissed
const dismissed = localStorage.getItem('globalBannerDismissed')
if (dismissed === 'true') {
  visible.value = false
}

const dismiss = () => {
  visible.value = false
  localStorage.setItem('globalBannerDismissed', 'true')
}

const setBannerHeightVar = async () => {
  await nextTick()
  const el = bannerEl.value
  if (el && visible.value) {
    const height = el.getBoundingClientRect().height
    document.documentElement.style.setProperty('--global-banner-height', `${height}px`)
  } else {
    document.documentElement.style.setProperty('--global-banner-height', '0px')
  }
}

onMounted(() => {
  setBannerHeightVar()
  window.addEventListener('resize', setBannerHeightVar)
})

watch(visible, () => {
  setBannerHeightVar()
})

onBeforeUnmount(() => {
  window.removeEventListener('resize', setBannerHeightVar)
  document.documentElement.style.setProperty('--global-banner-height', '0px')
})

const validateEmail = (value) => {
  if (!value) return 'Please enter an email.'
  const re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\\.,;:\s@\"]+\.)+[^<>()[\]\\.,;:\s@\"]{2,})$/i
  return re.test(value) ? '' : 'Invalid email address.'
}

const validateName = (value) => {
  if (!value || !value.trim()) return 'Please fill out this field.'
  if (value.length > 255) return 'Too long.'
  return ''
}

const submit = async () => {
  firstNameError.value = validateName(firstName.value)
  lastNameError.value = validateName(lastName.value)
  error.value = validateEmail(email.value)
  agreedError.value = agreed.value ? '' : 'You must agree to the Terms and Privacy Policy.'
  message.value = ''
  if (firstNameError.value || lastNameError.value || error.value || agreedError.value) return

  loading.value = true
  try {
    const res = await api.post('/early-access', {
      first_name: firstName.value,
      last_name: lastName.value,
      email: email.value,
      agreed: agreed.value,
    })
    // close modal and show success message in the banner
    showModal.value = false
    message.value = res.data.message || 'Thanks! We will be in touch.'
    firstName.value = ''
    lastName.value = ''
    email.value = ''
    agreed.value = false
    // keep the banner visible so the user sees the confirmation, then auto-dismiss
    setTimeout(() => {
      dismiss()
    }, 3000)
  } catch (err) {
    error.value = err.response?.data?.message || 'Failed to submit. Please try again later.'
  } finally {
    loading.value = false
  }
}
</script>

