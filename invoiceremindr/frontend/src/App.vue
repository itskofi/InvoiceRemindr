<script setup>
import { RouterView } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useDarkMode } from '@/composables/useDarkMode'
import { onMounted } from 'vue'
import ToastContainer from '@/components/ToastContainer.vue'
import ConfirmDialog from '@/components/ConfirmDialog.vue'
import GlobalBanner from '@/components/GlobalBanner.vue'

const authStore = useAuthStore()
const { initDarkMode } = useDarkMode()

onMounted(() => {
  authStore.initializeAuth()
  initDarkMode()
})
</script>

<template>
  <div id="app" class="min-h-screen">
    <!-- <GlobalBanner /> -->
    <RouterView />
    <ToastContainer />
    <ConfirmDialog />
  </div>
</template>
