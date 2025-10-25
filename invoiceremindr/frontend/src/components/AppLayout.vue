<template>
  <div class="min-h-screen bg-slate-50">
    <!-- Navigation -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex">
            <div class="flex-shrink-0 flex items-center">
              <div class="flex items-center space-x-2.5">
                <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                  </svg>
                </div>
                <h1 class="text-lg font-semibold text-slate-900">
                  InvoiceRemindr
                </h1>
              </div>
            </div>
            <div class="hidden sm:ml-10 sm:flex sm:space-x-1 sm:items-center">
              <router-link
                to="/"
                class="relative text-slate-600 hover:text-slate-900 px-3 py-2 text-sm font-medium transition-colors duration-150"
                :class="{ 'text-primary': $route.name === 'dashboard' }"
              >
                Dashboard
                <span v-if="$route.name === 'dashboard'" class="absolute bottom-0 left-0 w-full h-0.5 bg-primary"></span>
              </router-link>
              <router-link
                to="/invoices"
                class="relative text-slate-600 hover:text-slate-900 px-3 py-2 text-sm font-medium transition-colors duration-150"
                :class="{ 'text-primary': $route.name?.startsWith('invoice') }"
              >
                Invoices
                <span v-if="$route.name?.startsWith('invoice')" class="absolute bottom-0 left-0 w-full h-0.5 bg-primary"></span>
              </router-link>
              <router-link
                to="/clients"
                class="relative text-slate-600 hover:text-slate-900 px-3 py-2 text-sm font-medium transition-colors duration-150"
                :class="{ 'text-primary': $route.name?.startsWith('client') }"
              >
                Clients
                <span v-if="$route.name?.startsWith('client')" class="absolute bottom-0 left-0 w-full h-0.5 bg-primary"></span>
              </router-link>
              <router-link
                to="/import"
                class="relative text-slate-600 hover:text-slate-900 px-3 py-2 text-sm font-medium transition-colors duration-150"
                :class="{ 'text-primary': $route.name === 'import' }"
              >
                Import
                <span v-if="$route.name === 'import'" class="absolute bottom-0 left-0 w-full h-0.5 bg-primary"></span>
              </router-link>
              <router-link
                to="/reminder-schedules"
                class="relative text-slate-600 hover:text-slate-900 px-3 py-2 text-sm font-medium transition-colors duration-150"
                :class="{ 'text-primary': $route.name === 'reminder-schedules' }"
              >
                Schedules
                <span v-if="$route.name === 'reminder-schedules'" class="absolute bottom-0 left-0 w-full h-0.5 bg-primary"></span>
              </router-link>
              <router-link
                to="/email-templates"
                class="relative text-slate-600 hover:text-slate-900 px-3 py-2 text-sm font-medium transition-colors duration-150"
                :class="{ 'text-primary': $route.name === 'email-templates' }"
              >
                Templates
                <span v-if="$route.name === 'email-templates'" class="absolute bottom-0 left-0 w-full h-0.5 bg-primary"></span>
              </router-link>
              <router-link
                to="/settings"
                class="relative text-slate-600 hover:text-slate-900 px-3 py-2 text-sm font-medium transition-colors duration-150"
                :class="{ 'text-primary': $route.name === 'settings' }"
              >
                Settings
                <span v-if="$route.name === 'settings'" class="absolute bottom-0 left-0 w-full h-0.5 bg-primary"></span>
              </router-link>
            </div>
          </div>
          <div class="flex items-center">
            <div class="flex items-center space-x-4">
              <div class="hidden md:flex items-center space-x-3">
                <div class="w-8 h-8 bg-slate-100 rounded-full flex items-center justify-center">
                  <span class="text-slate-700 text-sm font-medium">{{ userInitials }}</span>
                </div>
                <span class="text-sm font-medium text-slate-700">{{ authStore.userName }}</span>
              </div>
              <button
                @click="handleLogout"
                class="flex items-center space-x-1.5 px-3 py-1.5 text-sm font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-50 rounded-lg transition-colors duration-150"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span class="hidden sm:inline">Logout</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <!-- Main content -->
    <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
      <slot />
    </main>
  </div>
</template>

<script setup>
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'
import { computed } from 'vue'

const authStore = useAuthStore()
const router = useRouter()

const userInitials = computed(() => {
  const name = authStore.userName || 'U'
  const parts = name.split(' ')
  if (parts.length >= 2) {
    return (parts[0][0] + parts[1][0]).toUpperCase()
  }
  return name.substring(0, 2).toUpperCase()
})

const handleLogout = async () => {
  await authStore.logout()
  router.push('/login')
}
</script>
