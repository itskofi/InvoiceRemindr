<template>
  <button
    @click="toggleDarkMode"
    :class="buttonClass"
    class="relative inline-flex items-center justify-center p-2 rounded-lg transition-all duration-200 hover:scale-105 active:scale-95"
    :title="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
  >
    <!-- Sun Icon (Light Mode) -->
    <transition name="icon-fade">
      <svg
        v-if="!isDark"
        class="w-5 h-5 text-secondary-600 dark:text-secondary-400"
        fill="none"
        stroke="currentColor"
        viewBox="0 0 24 24"
        xmlns="http://www.w3.org/2000/svg"
      >
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"
        ></path>
      </svg>
    </transition>
    
    <!-- Moon Icon (Dark Mode) -->
    <transition name="icon-fade">
      <svg
        v-if="isDark"
        class="w-5 h-5 text-primary-400"
        fill="none"
        stroke="currentColor"
        viewBox="0 0 24 24"
        xmlns="http://www.w3.org/2000/svg"
      >
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"
        ></path>
      </svg>
    </transition>
  </button>
</template>

<script setup>
import { computed } from 'vue'
import { useDarkMode } from '@/composables/useDarkMode'

const props = defineProps({
  variant: {
    type: String,
    default: 'default', // 'default', 'sidebar'
  },
})

const { isDark, toggleDarkMode } = useDarkMode()

const buttonClass = computed(() => {
  const base = 'group'
  
  if (props.variant === 'sidebar') {
    return `${base} bg-transparent hover:bg-neutral-100 dark:hover:bg-dark-700`
  }
  
  return `${base} bg-neutral-100 hover:bg-neutral-200 dark:bg-dark-800 dark:hover:bg-dark-700`
})
</script>

<style scoped>
.icon-fade-enter-active,
.icon-fade-leave-active {
  transition: all 0.3s ease;
}

.icon-fade-enter-from {
  opacity: 0;
  transform: rotate(-90deg) scale(0.5);
}

.icon-fade-leave-to {
  opacity: 0;
  transform: rotate(90deg) scale(0.5);
}
</style>

