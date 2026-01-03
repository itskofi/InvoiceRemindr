import { ref, onMounted, onUnmounted } from 'vue'

/**
 * Composable for managing modal state and lifecycle
 * Centralizes modal open/close logic with support for:
 * - ESC key handling
 * - Backdrop click handling
 * - Body scroll lock/unlock
 * - onClose callback
 *
 * @param {Object} options - Configuration options
 * @param {boolean} options.closeOnEscape - Close modal on ESC key (default: true)
 * @param {boolean} options.closeOnBackdrop - Close modal on backdrop click (default: true)
 * @param {Function} options.onClose - Callback function when modal closes
 * @returns {Object} Modal state and methods { isOpen, open, close }
 *
 * @example
 * const { isOpen, open, close } = useModal({
 *   closeOnEscape: true,
 *   closeOnBackdrop: true,
 *   onClose: () => console.log('Modal closed')
 * })
 */
export function useModal(options = {}) {
  const {
    closeOnEscape = true,
    closeOnBackdrop = true,
    onClose = null,
  } = options

  const isOpen = ref(false)

  /**
   * Opens the modal and locks body scroll
   */
  const open = () => {
    isOpen.value = true
    lockBodyScroll()
  }

  /**
   * Closes the modal and unlocks body scroll
   * Calls onClose callback if provided
   */
  const close = () => {
    isOpen.value = false
    unlockBodyScroll()
    if (typeof onClose === 'function') {
      onClose()
    }
  }

  /**
   * Locks body scroll by setting overflow hidden
   */
  const lockBodyScroll = () => {
    document.body.style.overflow = 'hidden'
  }

  /**
   * Unlocks body scroll by restoring default overflow
   */
  const unlockBodyScroll = () => {
    document.body.style.overflow = ''
  }

  /**
   * Handles ESC key press to close modal
   */
  const handleEscapeKey = (event) => {
    if (event.key === 'Escape' && isOpen.value && closeOnEscape) {
      close()
    }
  }

  /**
   * Handles backdrop click to close modal
   */
  const handleBackdropClick = () => {
    if (closeOnBackdrop) {
      close()
    }
  }

  /**
   * Setup event listeners on mount
   */
  onMounted(() => {
    document.addEventListener('keydown', handleEscapeKey)
  })

  /**
   * Cleanup event listeners on unmount
   */
  onUnmounted(() => {
    document.removeEventListener('keydown', handleEscapeKey)
    // Ensure body scroll is unlocked when component unmounts
    unlockBodyScroll()
  })

  return {
    isOpen,
    open,
    close,
    handleBackdropClick,
  }
}
