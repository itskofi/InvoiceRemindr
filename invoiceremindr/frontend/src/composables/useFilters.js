import { reactive, computed } from 'vue'

/**
 * Composable for managing filter state in list views
 *
 * Provides a consistent interface for handling filters across the application.
 * Automatically cleans up empty values before sending to API.
 *
 * @param {Object} initialFilters - Initial filter object (e.g., { search: '', status: '', dateFrom: '' })
 * @returns {Object} Filters object with state, methods, and computed properties
 *
 * @example
 * const { filters, setFilter, clearFilter, clearAllFilters, hasActiveFilters } = useFilters({
 *   search: '',
 *   status: '',
 *   dateFrom: '',
 *   dateTo: ''
 * })
 *
 * // Set a filter value
 * setFilter('search', 'John Doe')
 *
 * // Clear a specific filter
 * clearFilter('search')
 *
 * // Clear all filters
 * clearAllFilters()
 *
 * // Check if any filters are active
 * if (hasActiveFilters.value) {
 *   console.log('Filters are active')
 * }
 *
 * // Get number of active filters
 * console.log(activeFiltersCount.value)
 *
 * // Apply filters explicitly (for apply button pattern)
 * applyFilters()
 *
 * // Reset to initial state
 * resetFilters()
 *
 * // Get clean filters for API call (removes empty values)
 * const cleanFilters = getCleanFilters()
 */
export function useFilters(initialFilters = {}) {
  // Store initial filters for reset
  const initialState = JSON.parse(JSON.stringify(initialFilters))

  // Reactive filter state
  const filters = reactive({ ...initialFilters })

  // Track pending changes (for explicit apply pattern)
  const pendingFilters = reactive({ ...initialFilters })

  // Track if filters have been explicitly applied
  const isApplied = reactive({ value: true })

  /**
   * Set a single filter value
   * @param {string} key - Filter key
   * @param {*} value - Filter value
   */
  const setFilter = (key, value) => {
    pendingFilters[key] = value
    isApplied.value = false
  }

  /**
   * Clear a single filter by key
   * @param {string} key - Filter key to clear
   */
  const clearFilter = (key) => {
    if (key in pendingFilters) {
      pendingFilters[key] = initialState[key] ?? ''
      isApplied.value = false
    }
  }

  /**
   * Clear all filters to initial state
   */
  const clearAllFilters = () => {
    Object.keys(pendingFilters).forEach(key => {
      pendingFilters[key] = initialState[key] ?? ''
    })
    isApplied.value = false
  }

  /**
   * Apply pending filters (for explicit apply button pattern)
   */
  const applyFilters = () => {
    Object.assign(filters, pendingFilters)
    isApplied.value = true
  }

  /**
   * Reset filters to initial state
   */
  const resetFilters = () => {
    Object.assign(pendingFilters, initialState)
    Object.assign(filters, initialState)
    isApplied.value = true
  }

  /**
   * Get clean filters object with empty values removed
   * This is meant to be used when sending filters to the API
   * @returns {Object} Filters with null and empty string values removed
   */
  const getCleanFilters = () => {
    const clean = {}
    Object.entries(filters).forEach(([key, value]) => {
      // Include filter if it has a value (not null, not empty string, not undefined)
      if (value !== null && value !== '' && value !== undefined) {
        clean[key] = value
      }
    })
    return clean
  }

  /**
   * Check if any filters have active values
   */
  const hasActiveFilters = computed(() => {
    return Object.entries(filters).some(
      ([key, value]) =>
        value !== null && value !== '' && value !== undefined && value !== initialState[key]
    )
  })

  /**
   * Count number of active filters
   */
  const activeFiltersCount = computed(() => {
    return Object.entries(filters).filter(
      ([key, value]) =>
        value !== null && value !== '' && value !== undefined && value !== initialState[key]
    ).length
  })

  /**
   * Check if pending filters differ from applied filters
   */
  const hasPendingChanges = computed(() => {
    return JSON.stringify(pendingFilters) !== JSON.stringify(filters)
  })

  return {
    filters,
    pendingFilters,
    setFilter,
    clearFilter,
    clearAllFilters,
    applyFilters,
    resetFilters,
    getCleanFilters,
    hasActiveFilters,
    activeFiltersCount,
    hasPendingChanges,
    isApplied,
  }
}
