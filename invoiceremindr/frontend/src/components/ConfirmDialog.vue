<template>
  <Modal
    :model-value="isOpen"
    :title="title"
    size="sm"
    :close-on-backdrop="false"
    :show-close="false"
    @update:model-value="handleCancel"
  >
    <div class="space-y-4">
      <!-- Icon -->
      <div class="flex justify-center">
        <div :class="iconContainerClasses" class="w-16 h-16 rounded-full flex items-center justify-center">
          <component :is="iconComponent" class="w-8 h-8" />
        </div>
      </div>
      
      <!-- Message -->
      <div class="text-center space-y-2">
        <p class="text-base text-neutral-700 dark:text-neutral-300">{{ message }}</p>
        <p v-if="description" class="text-sm text-neutral-500 dark:text-neutral-400">{{ description }}</p>
      </div>
    </div>
    
    <!-- Footer Buttons -->
    <template #footer>
      <div class="flex items-center justify-end gap-3">
        <Button
          ref="cancelButtonRef"
          @click="handleCancel"
          variant="ghost"
          size="md"
          :disabled="isProcessing"
        >
          {{ cancelText }}
        </Button>
        <Button
          ref="confirmButtonRef"
          @click="handleConfirm"
          :variant="confirmVariant"
          size="md"
          :loading="isProcessing"
          :disabled="isProcessing"
        >
          {{ confirmText }}
        </Button>
      </div>
    </template>
  </Modal>
</template>

<script setup>
import { ref, computed, watch, nextTick, h } from 'vue'
import { storeToRefs } from 'pinia'
import { useNotificationStore } from '@/stores/notifications'
import Modal from '@/components/ui/Modal.vue'
import Button from '@/components/ui/Button.vue'

const notificationStore = useNotificationStore()
const { confirmDialog } = storeToRefs(notificationStore)

const confirmButtonRef = ref(null)
const cancelButtonRef = ref(null)
const isProcessing = ref(false)

const isOpen = computed(() => confirmDialog.value.isOpen)
const title = computed(() => confirmDialog.value.title || 'Confirm Action')
const message = computed(() => confirmDialog.value.message || 'Are you sure?')
const description = computed(() => confirmDialog.value.description || '')
const variant = computed(() => confirmDialog.value.variant || 'danger')
const confirmText = computed(() => confirmDialog.value.confirmText || 'Confirm')
const cancelText = computed(() => confirmDialog.value.cancelText || 'Cancel')

// Icon components as render functions
const icons = {
  danger: () => h('svg', { class: 'w-8 h-8', fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
    h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z' })
  ]),
  warning: () => h('svg', { class: 'w-8 h-8', fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
    h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z' })
  ]),
  info: () => h('svg', { class: 'w-8 h-8', fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
    h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z' })
  ]),
}

const iconComponent = computed(() => icons[variant.value] || icons.info)

const iconContainerClasses = computed(() => {
  const variants = {
    danger: 'bg-danger-100 dark:bg-danger-900/30 text-danger-600 dark:text-danger-400',
    warning: 'bg-warning-100 dark:bg-warning-900/30 text-warning-600 dark:text-warning-400',
    info: 'bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400',
  }
  return variants[variant.value] || variants.info
})

const confirmVariant = computed(() => {
  const variantMap = {
    danger: 'danger',
    warning: 'secondary',
    info: 'primary',
  }
  return variantMap[variant.value] || 'primary'
})

const handleConfirm = async () => {
  isProcessing.value = true
  try {
    await notificationStore.resolveConfirm(true)
  } finally {
    isProcessing.value = false
  }
}

const handleCancel = () => {
  if (!isProcessing.value) {
    notificationStore.resolveConfirm(false)
  }
}

// Focus management and keyboard shortcuts
watch(isOpen, async (newValue) => {
  if (newValue) {
    await nextTick()
    // Focus the confirm button by default for danger actions
    // or cancel button for safer default
    if (variant.value === 'danger' && cancelButtonRef.value?.$el) {
      cancelButtonRef.value.$el.focus()
    } else if (confirmButtonRef.value?.$el) {
      confirmButtonRef.value.$el.focus()
    }
    
    // Add keyboard listener for Enter key
    const handleEnter = (e) => {
      if (e.key === 'Enter' && !isProcessing.value) {
        handleConfirm()
      }
    }
    document.addEventListener('keydown', handleEnter)
    
    // Cleanup
    return () => {
      document.removeEventListener('keydown', handleEnter)
    }
  }
})
</script>




