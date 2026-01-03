import { ref, computed, watch } from 'vue'

/**
 * Pagination state management composable
 *
 * Provides reactive pagination state and methods for managing paginated data.
 * Works seamlessly with backend pagination metadata.
 *
 * @param {Object} options - Configuration options
 * @param {number} options.perPage - Number of items per page (default: 10)
 * @param {number} options.initialPage - Initial page number (default: 1)
 * @param {number} options.initialTotal - Initial total item count (default: 0)
 *
 * @returns {Object} Pagination state and methods
 * @returns {Ref<number>} return.currentPage - Current page number
 * @returns {Ref<number>} return.perPage - Items per page
 * @returns {Ref<number>} return.total - Total number of items
 * @returns {ComputedRef<number>} return.totalPages - Calculated total pages
 * @returns {ComputedRef<boolean>} return.hasNext - Whether next page exists
 * @returns {ComputedRef<boolean>} return.hasPrev - Whether previous page exists
 * @returns {ComputedRef<number>} return.from - First item number on current page
 * @returns {ComputedRef<number>} return.to - Last item number on current page
 * @returns {Function} return.nextPage - Move to next page
 * @returns {Function} return.prevPage - Move to previous page
 * @returns {Function} return.goToPage - Jump to specific page
 * @returns {Function} return.setTotal - Update total item count
 * @returns {Function} return.reset - Reset to initial state
 * @returns {Function} return.syncFromResponse - Sync with backend response metadata
 *
 * @example
 * const pagination = usePagination({ perPage: 15 })
 * // Use pagination.currentPage, pagination.nextPage(), etc.
 *
 * // Sync with API response
 * const response = await fetchItems(pagination.currentPage.value)
 * pagination.syncFromResponse(response.data)
 */
export function usePagination(options = {}) {
  const {
    perPage = 10,
    initialPage = 1,
    initialTotal = 0,
  } = options

  // State
  const currentPage = ref(initialPage)
  const pageSize = ref(perPage)
  const total = ref(initialTotal)

  // Computed properties
  const totalPages = computed(() => {
    return Math.ceil(total.value / pageSize.value) || 1
  })

  const hasNext = computed(() => {
    return currentPage.value < totalPages.value
  })

  const hasPrev = computed(() => {
    return currentPage.value > 1
  })

  const from = computed(() => {
    if (total.value === 0) return 0
    return (currentPage.value - 1) * pageSize.value + 1
  })

  const to = computed(() => {
    const calculatedTo = currentPage.value * pageSize.value
    return Math.min(calculatedTo, total.value)
  })

  // Methods
  const nextPage = () => {
    if (hasNext.value) {
      currentPage.value++
    }
  }

  const prevPage = () => {
    if (hasPrev.value) {
      currentPage.value--
    }
  }

  const goToPage = (page) => {
    const pageNum = Math.max(1, Math.min(page, totalPages.value))
    currentPage.value = pageNum
  }

  const setTotal = (count) => {
    total.value = count

    // Reset to first page if current page exceeds new total pages
    if (currentPage.value > totalPages.value) {
      currentPage.value = Math.max(1, totalPages.value)
    }
  }

  const reset = () => {
    currentPage.value = initialPage
    pageSize.value = perPage
    total.value = initialTotal
  }

  /**
   * Sync pagination state with backend response metadata
   * Handles Laravel pagination format: { current_page, last_page, per_page, total }
   *
   * @param {Object} metadata - Backend pagination metadata
   * @param {number} metadata.current_page - Current page from backend
   * @param {number} metadata.last_page - Total pages from backend
   * @param {number} metadata.per_page - Items per page from backend
   * @param {number} metadata.total - Total items from backend
   */
  const syncFromResponse = (metadata) => {
    if (metadata.current_page !== undefined) {
      currentPage.value = metadata.current_page
    }
    if (metadata.per_page !== undefined) {
      pageSize.value = metadata.per_page
    }
    if (metadata.total !== undefined) {
      total.value = metadata.total
    }
  }

  return {
    // State
    currentPage,
    perPage: pageSize,
    total,

    // Computed
    totalPages,
    hasNext,
    hasPrev,
    from,
    to,

    // Methods
    nextPage,
    prevPage,
    goToPage,
    setTotal,
    reset,
    syncFromResponse,
  }
}
