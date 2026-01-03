/**
 * Composable for managing form state and reactivity
 *
 * Provides reactive form data management with dirty tracking,
 * field-level updates, and form reset functionality.
 *
 * @param {Object} initialState - Initial form data object
 * @returns {Object} Form state and methods
 *   - formData: ref - Reactive form data
 *   - isDirty: computed - Whether form has been modified from initial state
 *   - setField: (fieldName, value) => void - Update a single field
 *   - setFields: (fieldsObject) => void - Update multiple fields at once
 *   - resetForm: () => void - Reset form to initial state
 *   - getFormData: () => Object - Get current form data snapshot
 *
 * @example
 * const { formData, isDirty, setField, resetForm } = useForm({
 *   name: '',
 *   email: ''
 * })
 *
 * setField('name', 'John')
 * resetForm() // Reset to { name: '', email: '' }
 */
import { ref, computed, watch } from 'vue'

export function useForm(initialState = {}) {
  // Store initial state for comparison and reset
  const initialStateSnapshot = JSON.parse(JSON.stringify(initialState))

  // Reactive form data
  const formData = ref(JSON.parse(JSON.stringify(initialState)))

  // Track if form has been modified
  const isDirty = computed(() => {
    return JSON.stringify(formData.value) !== JSON.stringify(initialStateSnapshot)
  })

  /**
   * Update a single field in the form
   * @param {string} fieldName - The field to update
   * @param {*} value - The new value for the field
   */
  const setField = (fieldName, value) => {
    if (fieldName in formData.value) {
      formData.value[fieldName] = value
    } else {
      // Allow setting new fields not in initial state
      formData.value[fieldName] = value
    }
  }

  /**
   * Update multiple fields at once
   * @param {Object} fieldsObject - Object with field names as keys and new values
   */
  const setFields = (fieldsObject) => {
    Object.keys(fieldsObject).forEach(key => {
      formData.value[key] = fieldsObject[key]
    })
  }

  /**
   * Reset form to initial state
   */
  const resetForm = () => {
    formData.value = JSON.parse(JSON.stringify(initialStateSnapshot))
  }

  /**
   * Get a snapshot of current form data
   * @returns {Object} Current form data
   */
  const getFormData = () => {
    return JSON.parse(JSON.stringify(formData.value))
  }

  return {
    formData,
    isDirty,
    setField,
    setFields,
    resetForm,
    getFormData,
  }
}
