<script setup>
import { RouterView } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useDarkMode } from '@/composables/useDarkMode'
import { onMounted } from 'vue'

const authStore = useAuthStore()
const { initDarkMode } = useDarkMode()

onMounted(() => {
  authStore.initializeAuth()
  initDarkMode()
})
</script>

<template>
  <div id="app" class="min-h-screen">
    <RouterView />
  </div>
</template>
