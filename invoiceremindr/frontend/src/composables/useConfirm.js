import { useNotificationStore } from '@/stores/notifications'

/**
 * Composable for programmatic confirmation dialogs
 *
 * Provides a cleaner API than directly calling notificationStore.confirm()
 * by returning a function that shows a confirmation dialog and returns a Promise<boolean>
 *
 * @returns {Function} Function that shows confirmation and returns Promise<boolean>
 *
 * @example
 * const confirm = useConfirm()
 *
 * const deleteItem = async () => {
 *   const confirmed = await confirm({
 *     title: 'Delete Item?',
 *     message: 'This action cannot be undone.',
 *     confirmText: 'Delete',
 *     cancelText: 'Cancel',
 *     variant: 'danger'
 *   })
 *
 *   if (confirmed) {
 *     // proceed with deletion
 *   }
 * }
 */
export function useConfirm() {
  const notificationStore = useNotificationStore()

  /**
   * Show confirmation dialog and return result as Promise
   *
   * @param {Object} options - Confirmation dialog options
   * @param {string} options.title - Dialog title
   * @param {string} options.message - Dialog message/description
   * @param {string} options.description - Additional description (optional)
   * @param {string} options.confirmText - Text for confirm button (default: 'Confirm')
   * @param {string} options.cancelText - Text for cancel button (default: 'Cancel')
   * @param {string} options.variant - Button variant: 'primary', 'danger', 'warning' (default: 'danger')
   *
   * @returns {Promise<boolean>} Resolves to true if confirmed, false if cancelled
   */
  return async function confirm(options = {}) {
    const {
      title = 'Confirm Action',
      message = 'Are you sure?',
      description = '',
      confirmText = 'Confirm',
      cancelText = 'Cancel',
      variant = 'danger',
    } = options

    // Use the notification store's confirm method which already returns a Promise
    const result = await notificationStore.confirm({
      title,
      message,
      description,
      confirmText,
      cancelText,
      variant,
    })

    return result === true
  }
}
