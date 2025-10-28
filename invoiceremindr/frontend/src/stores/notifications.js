import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useNotificationStore = defineStore('notifications', () => {
  // Toast notifications state
  const toasts = ref([])
  let toastIdCounter = 0

  // Confirmation dialog state
  const confirmDialog = ref({
    isOpen: false,
    title: '',
    message: '',
    description: '',
    variant: 'danger',
    confirmText: 'Confirm',
    cancelText: 'Cancel',
    resolver: null,
  })

  /**
   * Add a toast notification
   */
  const addToast = ({
    variant = 'info',
    title = '',
    message,
    duration = 5000,
    showProgress = true,
  }) => {
    const id = ++toastIdCounter
    
    toasts.value.push({
      id,
      variant,
      title,
      message,
      duration,
      showProgress,
    })

    return id
  }

  /**
   * Remove a toast notification
   */
  const removeToast = (id) => {
    const index = toasts.value.findIndex((toast) => toast.id === id)
    if (index !== -1) {
      toasts.value.splice(index, 1)
    }
  }

  /**
   * Clear all toast notifications
   */
  const clearAllToasts = () => {
    toasts.value = []
  }

  /**
   * Show success toast
   */
  const success = (message, title = 'Success', options = {}) => {
    return addToast({
      variant: 'success',
      title,
      message,
      duration: options.duration || 5000,
      showProgress: options.showProgress !== false,
    })
  }

  /**
   * Show error toast
   */
  const error = (message, title = 'Error', options = {}) => {
    return addToast({
      variant: 'error',
      title,
      message,
      duration: options.duration || 6000, // Errors stay a bit longer
      showProgress: options.showProgress !== false,
    })
  }

  /**
   * Show warning toast
   */
  const warning = (message, title = 'Warning', options = {}) => {
    return addToast({
      variant: 'warning',
      title,
      message,
      duration: options.duration || 5000,
      showProgress: options.showProgress !== false,
    })
  }

  /**
   * Show info toast
   */
  const info = (message, title = '', options = {}) => {
    return addToast({
      variant: 'info',
      title,
      message,
      duration: options.duration || 5000,
      showProgress: options.showProgress !== false,
    })
  }

  /**
   * Show confirmation dialog (Promise-based)
   */
  const confirm = ({
    title = 'Confirm Action',
    message = 'Are you sure?',
    description = '',
    variant = 'danger',
    confirmText = 'Confirm',
    cancelText = 'Cancel',
  } = {}) => {
    return new Promise((resolve) => {
      confirmDialog.value = {
        isOpen: true,
        title,
        message,
        description,
        variant,
        confirmText,
        cancelText,
        resolver: resolve,
      }
    })
  }

  /**
   * Resolve confirmation dialog
   */
  const resolveConfirm = (result) => {
    if (confirmDialog.value.resolver) {
      confirmDialog.value.resolver(result)
    }
    confirmDialog.value = {
      isOpen: false,
      title: '',
      message: '',
      description: '',
      variant: 'danger',
      confirmText: 'Confirm',
      cancelText: 'Cancel',
      resolver: null,
    }
  }

  return {
    // State
    toasts,
    confirmDialog,
    
    // Toast methods
    addToast,
    removeToast,
    clearAllToasts,
    success,
    error,
    warning,
    info,
    
    // Confirm methods
    confirm,
    resolveConfirm,
  }
})




