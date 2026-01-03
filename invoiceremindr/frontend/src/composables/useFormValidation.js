/**
 * Composable for managing form validation state and error messages
 *
 * Provides field-level and form-level error state management,
 * with methods to set, clear, and query validation errors.
 *
 * @returns {Object} Validation state and methods
 *   - errors: ref - Object mapping field names to error message arrays
 *   - hasErrors: computed - Whether form has any errors
 *   - setError: (fieldName, message|messages) => void - Set error(s) for a field
 *   - setErrors: (errorsObject) => void - Set errors for multiple fields
 *   - clearError: (fieldName) => void - Clear errors for a specific field
 *   - clearAllErrors: () => void - Clear all form errors
 *   - getErrors: (fieldName) => string[] - Get error messages for a field
 *   - hasFieldError: (fieldName) => boolean - Check if field has errors
 *   - getFirstError: (fieldName) => string|null - Get first error message for a field
 *
 * @example
 * const { errors, setError, clearError, hasErrors } = useFormValidation()
 *
 * setError('email', 'Invalid email format')
 * setError('password', ['Too short', 'Must contain number'])
 * clearError('email')
 * if (hasErrors.value) { ... }
 */
import { ref, computed } from 'vue'

export function useFormValidation() {
  // Store validation errors keyed by field name
  // Each field maps to an array of error messages
  const errors = ref({})

  /**
   * Computed property to check if form has any errors
   */
  const hasErrors = computed(() => {
    return Object.values(errors.value).some(
      fieldErrors => Array.isArray(fieldErrors) && fieldErrors.length > 0
    )
  })

  /**
   * Set error(s) for a specific field
   * @param {string} fieldName - The field name
   * @param {string|string[]} message - Error message(s)
   */
  const setError = (fieldName, message) => {
    if (typeof message === 'string') {
      errors.value[fieldName] = [message]
    } else if (Array.isArray(message)) {
      errors.value[fieldName] = message
    } else {
      errors.value[fieldName] = []
    }
  }

  /**
   * Set errors for multiple fields at once
   * Useful for handling server-side validation responses
   * @param {Object} errorsObject - Object with field names as keys, values as error message(s)
   */
  const setErrors = (errorsObject) => {
    Object.keys(errorsObject).forEach(fieldName => {
      setError(fieldName, errorsObject[fieldName])
    })
  }

  /**
   * Clear errors for a specific field
   * @param {string} fieldName - The field name
   */
  const clearError = (fieldName) => {
    delete errors.value[fieldName]
  }

  /**
   * Clear all form errors
   */
  const clearAllErrors = () => {
    errors.value = {}
  }

  /**
   * Get all error messages for a field
   * @param {string} fieldName - The field name
   * @returns {string[]} Array of error messages
   */
  const getErrors = (fieldName) => {
    return errors.value[fieldName] || []
  }

  /**
   * Check if a specific field has errors
   * @param {string} fieldName - The field name
   * @returns {boolean}
   */
  const hasFieldError = (fieldName) => {
    const fieldErrors = errors.value[fieldName]
    return Array.isArray(fieldErrors) && fieldErrors.length > 0
  }

  /**
   * Get the first error message for a field
   * @param {string} fieldName - The field name
   * @returns {string|null}
   */
  const getFirstError = (fieldName) => {
    const fieldErrors = getErrors(fieldName)
    return fieldErrors.length > 0 ? fieldErrors[0] : null
  }

  return {
    errors,
    hasErrors,
    setError,
    setErrors,
    clearError,
    clearAllErrors,
    getErrors,
    hasFieldError,
    getFirstError,
  }
}
