/**
 * Store Helper Utilities
 * Provides higher-order functions for common store patterns
 */

/**
 * Wraps a store action with automatic loading and error state management
 *
 * This eliminates repetitive try-catch-finally patterns in store actions.
 * The wrapper automatically:
 * - Sets loading = true at the start
 * - Sets error = null at the start
 * - Catches errors and sets this.error
 * - Sets loading = false in finally block
 * - Re-throws errors for caller handling
 *
 * @param {Function} action - The async action to wrap
 * @returns {Function} Wrapped action with loading/error state management
 *
 * @example
 * // Before: repetitive pattern
 * async markInvoiceAsPaid(id) {
 *   this.loading = true
 *   this.error = null
 *   try {
 *     const response = await invoiceService.markPaid(id)
 *     return response.data
 *   } catch (error) {
 *     this.error = error.message || 'Failed to mark invoice as paid'
 *     throw error
 *   } finally {
 *     this.loading = false
 *   }
 * }
 *
 * // After: clean pattern
 * markInvoiceAsPaid: withLoadingState(async function(id) {
 *   const response = await invoiceService.markPaid(id)
 *   return response.data
 * })
 */
export function withLoadingState(action) {
  return async function wrappedAction(...args) {
    this.loading = true
    this.error = null

    try {
      return await action.call(this, ...args)
    } catch (error) {
      this.error = error.message || 'An error occurred'
      throw error
    } finally {
      this.loading = false
    }
  }
}

export default withLoadingState
