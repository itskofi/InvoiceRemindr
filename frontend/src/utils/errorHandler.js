/**
 * API Error Transformation and Handling Utilities
 *
 * Provides functions for extracting error information from Axios responses
 * and displaying user-friendly error notifications.
 */

/**
 * Parse Axios error and extract user-friendly message and field-level errors
 *
 * Handles multiple error scenarios:
 * - Network errors (no response received)
 * - Validation errors (422 status with field errors)
 * - Generic API errors (error message in response)
 * - Server errors (5xx status)
 *
 * @param {AxiosError} error - The Axios error object
 * @returns {Object} Parsed error object
 *   - message: {string} User-friendly error message
 *   - errors: {Object|null} Field-level validation errors (field: [errors])
 *   - status: {number|null} HTTP status code
 */
export function parseApiError(error) {
  // Network error - request made but no response received
  if (error.request && !error.response) {
    return {
      message: 'Network error. Please check your connection and try again.',
      errors: null,
      status: null
    }
  }

  // Response received with error status
  if (error.response) {
    const { status, data } = error.response

    // Validation error (422) with field-level errors
    if (status === 422 && data.errors) {
      return {
        message: data.message || 'Validation failed. Please check your input.',
        errors: data.errors,
        status
      }
    }

    // Generic API error with message
    if (data.message) {
      return {
        message: data.message,
        errors: null,
        status
      }
    }

    // Server error without message
    if (status >= 500) {
      return {
        message: 'Server error. Please try again later.',
        errors: null,
        status
      }
    }

    // Client error without message
    if (status >= 400) {
      return {
        message: 'An error occurred. Please try again.',
        errors: null,
        status
      }
    }
  }

  // Unknown error
  return {
    message: 'An unexpected error occurred. Please try again.',
    errors: null,
    status: null
  }
}

/**
 * Handle API error and display notification
 *
 * Parses the error and shows a toast notification to the user.
 * Note: 401 Unauthorized errors are handled by the API interceptor
 * and will redirect to login automatically.
 *
 * @param {AxiosError} error - The Axios error object
 * @param {Object} notificationStore - The notifications Pinia store
 * @returns {Object} Parsed error object for further handling if needed
 */
export function handleApiError(error, notificationStore) {
  const parsedError = parseApiError(error)

  // Show error notification (skip 401 as interceptor will handle it)
  if (parsedError.status !== 401) {
    notificationStore.error(parsedError.message)
  }

  return parsedError
}

/**
 * Check if error is a validation error (422 status)
 *
 * Useful for conditional logic when handling validation errors
 * differently from other error types.
 *
 * @param {AxiosError} error - The Axios error object
 * @returns {boolean} True if error is a 422 validation error
 */
export function isValidationError(error) {
  return error.response?.status === 422
}
