<template>
  <Teleport to="body">
    <Transition name="modal">
      <div
        v-if="modelValue"
        class="fixed inset-0 z-50 overflow-y-auto"
        @click.self="handleBackdropClick"
      >
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity"></div>
        
        <!-- Modal Container -->
        <div class="flex min-h-full items-center justify-center p-4">
          <div
            :class="modalClasses"
            class="relative bg-white dark:bg-dark-800 rounded-2xl shadow-soft-xl transform transition-all animate-scale-in"
            role="dialog"
            aria-modal="true"
            :aria-labelledby="titleId || undefined"
          >
            <!-- Close Button -->
            <button
              v-if="showClose"
              @click="close"
              class="absolute top-4 right-4 text-neutral-400 hover:text-neutral-600 dark:hover:text-neutral-200 transition-colors z-10"
            >
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </button>
            
            <!-- Modal Header -->
            <div v-if="$slots.header || title" class="px-6 py-5 border-b border-neutral-200 dark:border-dark-700">
              <slot name="header">
                <h3 :id="titleId" class="text-xl font-semibold text-neutral-900 dark:text-neutral-50">{{ title }}</h3>
              </slot>
            </div>
            
            <!-- Modal Body -->
            <div class="px-6 py-6">
              <slot />
            </div>
            
            <!-- Modal Footer -->
            <div v-if="$slots.footer" class="px-6 py-4 border-t border-neutral-200 dark:border-dark-700 bg-neutral-50 dark:bg-dark-900/50 rounded-b-2xl">
              <slot name="footer" />
            </div>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup>
import { computed, watch } from 'vue'

const props = defineProps({
  modelValue: {
    type: Boolean,
    required: true,
  },
  title: {
    type: String,
    default: '',
  },
  size: {
    type: String,
    default: 'md',
    validator: (value) => ['sm', 'md', 'lg', 'xl', 'full'].includes(value),
  },
  closeOnBackdrop: {
    type: Boolean,
    default: true,
  },
  showClose: {
    type: Boolean,
    default: true,
  },
})

const emit = defineEmits(['update:modelValue', 'close'])

// Generate an id for the modal title to be used with aria-labelledby
const titleId = `modal-title-${Math.random().toString(36).slice(2, 9)}`

const close = () => {
  emit('update:modelValue', false)
  emit('close')
}

const handleBackdropClick = () => {
  if (props.closeOnBackdrop) {
    close()
  }
}

const modalClasses = computed(() => {
  const sizes = {
    sm: 'max-w-md w-full',
    md: 'max-w-lg w-full',
    lg: 'max-w-2xl w-full',
    xl: 'max-w-4xl w-full',
    full: 'max-w-7xl w-full mx-4',
  }
  
  return sizes[props.size]
})

// Handle ESC key to close modal
watch(() => props.modelValue, (newValue) => {
  if (newValue) {
    const handleEscape = (e) => {
      if (e.key === 'Escape') {
        close()
      }
    }
    document.addEventListener('keydown', handleEscape)
    
    // Prevent body scroll
    document.body.style.overflow = 'hidden'
    
    return () => {
      document.removeEventListener('keydown', handleEscape)
      document.body.style.overflow = ''
    }
  } else {
    document.body.style.overflow = ''
  }
})
</script>

<style scoped>
.modal-enter-active,
.modal-leave-active {
  transition: opacity 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}

.modal-enter-active .bg-white,
.modal-enter-active .dark\:bg-dark-800,
.modal-leave-active .bg-white,
.modal-leave-active .dark\:bg-dark-800 {
  transition: all 0.3s ease;
}

.modal-enter-from .bg-white,
.modal-enter-from .dark\:bg-dark-800,
.modal-leave-to .bg-white,
.modal-leave-to .dark\:bg-dark-800 {
  transform: scale(0.95);
  opacity: 0;
}
</style>

