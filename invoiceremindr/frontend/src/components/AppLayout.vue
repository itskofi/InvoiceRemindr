<template>
  <div class="min-h-screen bg-neutral-50 dark:bg-dark-900" style="padding-top: var(--global-banner-height, 0)">
    <!-- Sidebar -->
    <AppSidebar
      :is-collapsed="isSidebarCollapsed"
      :is-mobile-menu-open="isMobileMenuOpen"
      @update:is-collapsed="isSidebarCollapsed = $event"
      @update:is-mobile-menu-open="isMobileMenuOpen = $event"
    />
    
    <!-- Main Content Area -->
    <div
      :class="mainContentClasses"
      class="min-h-screen transition-all duration-300 bg-neutral-50 dark:bg-dark-900"
    >
      <!-- Top Bar -->
      <header class="sticky top-0 z-30 bg-white/80 dark:bg-dark-800/80 backdrop-blur-xl border-b border-neutral-200 dark:border-dark-700">
        <div class="px-4 sm:px-6 lg:px-8 py-4">
          <div class="flex items-center justify-between">
            <!-- Mobile Menu Button & Desktop Toggle & Breadcrumbs -->
            <div class="flex items-center space-x-4">
              <!-- Mobile Menu Button -->
              <button
                @click="toggleMobileMenu"
                class="lg:hidden p-2 rounded-lg hover:bg-neutral-100 dark:hover:bg-dark-700 transition-colors"
              >
                <svg class="w-6 h-6 text-neutral-600 dark:text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
              </button>
              
              <!-- Desktop Sidebar Toggle -->
              <button
                @click="toggleSidebar"
                class="hidden lg:block p-2 rounded-lg hover:bg-neutral-100 dark:hover:bg-dark-700 transition-colors"
                title="Toggle Sidebar"
              >
                <svg class="w-5 h-5 text-neutral-600 dark:text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
              </button>
              
              <!-- Breadcrumbs -->
              <nav class="hidden sm:flex items-center space-x-2 text-sm">
                <router-link
                  to="/dashboard"
                  class="text-neutral-500 dark:text-neutral-400 hover:text-neutral-900 dark:hover:text-neutral-50 transition-colors"
                >
                  Home
                </router-link>
                <span v-if="breadcrumbs.length > 0" class="text-neutral-300 dark:text-neutral-600">/</span>
                <template v-for="(crumb, index) in breadcrumbs" :key="index">
                  <router-link
                    v-if="crumb.to"
                    :to="crumb.to"
                    class="text-neutral-500 dark:text-neutral-400 hover:text-neutral-900 dark:hover:text-neutral-50 transition-colors"
                  >
                    {{ crumb.label }}
                  </router-link>
                  <span
                    v-else
                    class="text-neutral-900 dark:text-neutral-50 font-medium"
                  >
                    {{ crumb.label }}
                  </span>
                  <span v-if="index < breadcrumbs.length - 1" class="text-neutral-300 dark:text-neutral-600">/</span>
                </template>
              </nav>
            </div>
            
            <!-- Right Side Actions -->
            <div class="flex items-center space-x-3">
              <!-- Search (placeholder for future)
              <button
                class="hidden md:flex items-center space-x-2 px-3 py-2 rounded-lg bg-neutral-100 dark:bg-dark-700 text-neutral-500 dark:text-neutral-400 hover:text-neutral-900 dark:hover:text-neutral-50 transition-colors"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <span class="text-sm">Search</span>
                <kbd class="hidden lg:inline-flex items-center px-2 py-0.5 text-xs font-mono bg-white dark:bg-dark-800 border border-neutral-200 dark:border-dark-600 rounded">⌘K</kbd>
              </button>
               -->
            </div>
          </div>
        </div>
      </header>
      
      <!-- Page Content -->
      <main class="px-4 sm:px-6 lg:px-8 py-8 animate-fade-in-up">
        <div class="max-w-7xl mx-auto">
          <slot />
        </div>
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import AppSidebar from '@/components/AppSidebar.vue'

const route = useRoute()

// Initialize sidebar state from localStorage
const isSidebarCollapsed = ref(false)
const isMobileMenuOpen = ref(false)

// Load sidebar state from localStorage on mount
onMounted(() => {
  const savedState = localStorage.getItem('sidebarCollapsed')
  if (savedState !== null) {
    isSidebarCollapsed.value = savedState === 'true'
  }
})

// Watch for changes and save to localStorage
watch(isSidebarCollapsed, (newValue) => {
  localStorage.setItem('sidebarCollapsed', String(newValue))
})

const mainContentClasses = computed(() => {
  return isSidebarCollapsed.value ? 'lg:ml-20' : 'lg:ml-64'
})

const toggleMobileMenu = () => {
  isMobileMenuOpen.value = !isMobileMenuOpen.value
}

const toggleSidebar = () => {
  isSidebarCollapsed.value = !isSidebarCollapsed.value
}

// Generate breadcrumbs based on current route
const breadcrumbs = computed(() => {
  const crumbs = []
  const routeName = route.name
  
  // Map route names to breadcrumb labels
  const breadcrumbMap = {
    'dashboard': [{ label: 'Dashboard' }],
    'invoices': [{ label: 'Invoices' }],
    'invoice-new': [
      { label: 'Invoices', to: '/invoices' },
      { label: 'New Invoice' }
    ],
    'invoice-edit': [
      { label: 'Invoices', to: '/invoices' },
      { label: 'Edit Invoice' }
    ],
    'invoice-detail': [
      { label: 'Invoices', to: '/invoices' },
      { label: 'Invoice Detail' }
    ],
    'clients': [{ label: 'Clients' }],
    'client-new': [
      { label: 'Clients', to: '/clients' },
      { label: 'New Client' }
    ],
    'client-edit': [
      { label: 'Clients', to: '/clients' },
      { label: 'Edit Client' }
    ],
    'import': [{ label: 'Import' }],
    'reminder-schedules': [{ label: 'Reminder Schedules' }],
    'email-templates': [{ label: 'Email Templates' }],
    'subscription': [{ label: 'Subscription & Billing' }],
    'settings': [{ label: 'Settings' }],
  }
  
  return breadcrumbMap[routeName] || []
})
</script>
