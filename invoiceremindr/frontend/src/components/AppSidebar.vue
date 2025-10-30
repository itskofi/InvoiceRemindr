<template>
  <div>
    <!-- Mobile Overlay -->
    <Transition name="fade">
      <div
        v-if="isMobileMenuOpen"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm z-40 lg:hidden"
        @click="closeMobileMenu"
      ></div>
    </Transition>
    
    <!-- Sidebar -->
    <aside
      :class="sidebarClasses"
      class="fixed top-0 left-0 z-50 h-screen transition-all duration-300 ease-in-out"
    >
      <div class="flex flex-col h-full bg-white dark:bg-dark-800 border-r border-neutral-200 dark:border-dark-700">
        <!-- Logo & Brand -->
        <div class="flex items-center justify-between px-6 py-5 border-b border-neutral-200 dark:border-dark-700">
          <router-link to="/dashboard" class="flex items-center space-x-3 group">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center transform group-hover:scale-110 transition-transform duration-200">
              <img src="/logo-icon.svg" alt="InvoiceRemindr Logo" class="w-full h-full" />
            </div>
            <span 
              v-if="!isCollapsed" 
              class="text-xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent whitespace-nowrap transition-opacity duration-150"
            >
              InvoiceRemindr
            </span>
          </router-link>
          
          <!-- Mobile Close Button -->
          <button
            v-if="isMobile"
            @click="closeMobileMenu"
            class="lg:hidden p-2 rounded-lg hover:bg-neutral-100 dark:hover:bg-dark-700 transition-colors"
          >
            <svg class="w-6 h-6 text-neutral-600 dark:text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>
        
        <!-- Navigation -->
        <nav class="flex-1 px-3 py-6 space-y-1 overflow-y-auto custom-scrollbar">
          <router-link
            v-for="item in navigation"
            :key="item.name"
            :to="item.to"
            @click="handleNavClick"
            :class="getNavItemClasses(item)"
            class="group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all duration-200"
          >
            <component :is="item.icon" class="flex-shrink-0 w-5 h-5 transition-colors" />
            <span 
              v-if="!isCollapsed" 
              class="ml-3 whitespace-nowrap transition-opacity duration-150"
            >
              {{ item.name }}
            </span>
            <span
              v-if="!isCollapsed && item.badge"
              class="ml-auto inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 transition-opacity duration-150"
            >
              {{ item.badge }}
            </span>
          </router-link>
        </nav>
        
        <!-- Bottom Section -->
        <div class="p-4 border-t border-neutral-200 dark:border-dark-700 space-y-3">
          <!-- Theme Toggle -->
          <div class="flex items-center justify-center">
            <ThemeToggle variant="sidebar" />
          </div>
          
          <!-- User Profile -->
          <div
            :class="isCollapsed ? 'justify-center' : 'justify-between'"
            class="flex items-center px-3 py-2.5 rounded-lg bg-neutral-50 dark:bg-dark-700/50 transition-all"
          >
            <div class="flex items-center space-x-3 min-w-0">
              <div class="w-9 h-9 bg-gradient-to-br from-primary-400 to-secondary-500 rounded-full flex items-center justify-center flex-shrink-0">
                <span class="text-white text-sm font-semibold">{{ userInitials }}</span>
              </div>
              <div v-if="!isCollapsed" class="flex-1 min-w-0 transition-opacity duration-150">
                <p class="text-sm font-medium text-neutral-900 dark:text-neutral-50 truncate">
                  {{ authStore.userName || 'User' }}
                </p>
                <p class="text-xs text-neutral-500 dark:text-neutral-400 truncate">
                  {{ authStore.userEmail || 'user@example.com' }}
                </p>
              </div>
            </div>
            <button
              v-if="!isCollapsed"
              @click="handleLogout"
              class="flex-shrink-0 p-2 text-neutral-400 hover:text-danger-600 dark:hover:text-danger-400 transition-colors rounded-lg hover:bg-neutral-100 dark:hover:bg-dark-600"
              title="Logout"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
              </svg>
            </button>
          </div>
        </div>
      </div>
    </aside>
  </div>
</template>

<script setup>
import { ref, computed, h } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import ThemeToggle from '@/components/ThemeToggle.vue'

const props = defineProps({
  isCollapsed: {
    type: Boolean,
    default: false,
  },
  isMobileMenuOpen: {
    type: Boolean,
    default: false,
  },
})

const emit = defineEmits(['update:isCollapsed', 'update:isMobileMenuOpen'])

const route = useRoute()
const router = useRouter()
const authStore = useAuthStore()

const isMobile = ref(window.innerWidth < 1024)

// Navigation items with icons
const navigation = computed(() => [
  {
    name: 'Dashboard',
    to: '/dashboard',
    icon: h('svg', { class: 'w-5 h-5', fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
      h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6' })
    ]),
  },
  {
    name: 'Invoices',
    to: '/invoices',
    icon: h('svg', { class: 'w-5 h-5', fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
      h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z' })
    ]),
  },
  {
    name: 'Clients',
    to: '/clients',
    icon: h('svg', { class: 'w-5 h-5', fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
      h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z' })
    ]),
  },
  {
    name: 'Import',
    to: '/import',
    icon: h('svg', { class: 'w-5 h-5', fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
      h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10' })
    ]),
  },
  {
    name: 'Schedules',
    to: '/reminder-schedules',
    icon: h('svg', { class: 'w-5 h-5', fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
      h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z' })
    ]),
  },
  {
    name: 'Templates',
    to: '/email-templates',
    icon: h('svg', { class: 'w-5 h-5', fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
      h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z' })
    ]),
  },
  {
    name: 'Subscription',
    to: '/subscription',
    icon: h('svg', { class: 'w-5 h-5', fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
      h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z' })
    ]),
  },
  {
    name: 'Settings',
    to: '/settings',
    icon: h('svg', { class: 'w-5 h-5', fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
      h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z' }), h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M15 12a3 3 0 11-6 0 3 3 0 016 0z' })
    ]),
  },
])

const userInitials = computed(() => {
  const name = authStore.userName || 'U'
  const parts = name.split(' ')
  if (parts.length >= 2) {
    return (parts[0][0] + parts[1][0]).toUpperCase()
  }
  return name.substring(0, 2).toUpperCase()
})

const sidebarClasses = computed(() => {
  const classes = []
  
  if (props.isCollapsed) {
    classes.push('w-20')
  } else {
    classes.push('w-64')
  }
  
  // Mobile behavior
  if (isMobile.value) {
    if (props.isMobileMenuOpen) {
      classes.push('translate-x-0')
    } else {
      classes.push('-translate-x-full')
    }
  }
  
  return classes.join(' ')
})

const getNavItemClasses = (item) => {
  const isActive = route.path === item.to || (item.to !== '/dashboard' && route.path.startsWith(item.to))
  
  if (isActive) {
    return 'bg-gradient-to-r from-primary-500 to-primary-600 text-white shadow-glow-sm'
  }
  
  return 'text-neutral-600 dark:text-neutral-300 hover:bg-neutral-100 dark:hover:bg-dark-700 hover:text-neutral-900 dark:hover:text-neutral-50'
}

const handleNavClick = () => {
  if (isMobile.value) {
    closeMobileMenu()
  }
}

const closeMobileMenu = () => {
  emit('update:isMobileMenuOpen', false)
}

const handleLogout = async () => {
  await authStore.logout()
  router.push('/login')
}

// Handle window resize
if (typeof window !== 'undefined') {
  window.addEventListener('resize', () => {
    isMobile.value = window.innerWidth < 1024
  })
}
</script>

<style scoped>
/* Custom scrollbar for nav */
.custom-scrollbar::-webkit-scrollbar {
  width: 4px;
}

.custom-scrollbar::-webkit-scrollbar-track {
  background: transparent;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
  background: #d1d5db;
  border-radius: 2px;
}

.dark .custom-scrollbar::-webkit-scrollbar-thumb {
  background: #4b5563;
}
</style>

