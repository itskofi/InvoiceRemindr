/**
 * Composable for creating CRUD store functionality
 *
 * Provides standardized state management, pagination, loading states,
 * and CRUD operations for Pinia stores.
 *
 * @param {Object} service - API service object with CRUD methods
 * @param {Object} options - Configuration options
 * @param {string} options.itemsKey - Key for items array in state (e.g., 'invoices', 'clients')
 * @param {string} options.currentItemKey - Key for current item in state (e.g., 'currentInvoice')
 * @param {string} options.fetchMethodName - Name of service method to fetch list (default: 'fetchItems')
 * @param {string} options.getMethodName - Name of service method to get single item (default: 'getItem')
 * @param {string} options.createMethodName - Name of service method to create item (default: 'createItem')
 * @param {string} options.updateMethodName - Name of service method to update item (default: 'updateItem')
 * @param {string} options.deleteMethodName - Name of service method to delete item (default: 'deleteItem')
 * @param {boolean} options.prependOnCreate - Whether to add new items at the start of the list (default: true)
 *
 * @returns {Object} Store configuration with state, getters, and actions
 */
export function useCrudStore(service, options = {}) {
  const {
    itemsKey = 'items',
    currentItemKey = 'currentItem',
    fetchMethodName = 'fetchItems',
    getMethodName = 'getItem',
    createMethodName = 'createItem',
    updateMethodName = 'updateItem',
    deleteMethodName = 'deleteItem',
    prependOnCreate = true,
  } = options

  return {
    /**
     * Standard state for CRUD operations
     */
    state: () => ({
      [itemsKey]: [],
      [currentItemKey]: null,
      pagination: {},
      loading: false,
      error: null,
    }),

    /**
     * Common getters
     */
    getters: {
      isLoading: (state) => state.loading,
      hasError: (state) => !!state.error,
    },

    /**
     * CRUD actions
     */
    actions: {
      /**
       * Fetch paginated list of items
       */
      async fetchItems(page = 1, filters = {}) {
        this.loading = true
        this.error = null
        try {
          const serviceFn = service[fetchMethodName]
          if (!serviceFn) {
            throw new Error(`Service method '${fetchMethodName}' not found`)
          }

          const response = await serviceFn(page, filters)
          const data = response.data.data || response.data
          this[itemsKey] = Array.isArray(data) ? data : []

          // Handle pagination if present
          if (response.data.current_page) {
            this.pagination = {
              current_page: response.data.current_page,
              last_page: response.data.last_page,
              per_page: response.data.per_page,
              total: response.data.total,
            }
          }

          return response
        } catch (error) {
          this.error = error.message || 'An error occurred while fetching items'
          throw error
        } finally {
          this.loading = false
        }
      },

      /**
       * Fetch single item by ID
       */
      async fetchItem(id) {
        this.loading = true
        this.error = null
        try {
          const serviceFn = service[getMethodName]
          if (!serviceFn) {
            throw new Error(`Service method '${getMethodName}' not found`)
          }

          const response = await serviceFn(id)
          this[currentItemKey] = response.data
          return response.data
        } catch (error) {
          this.error = error.message || 'An error occurred while fetching the item'
          throw error
        } finally {
          this.loading = false
        }
      },

      /**
       * Create new item
       */
      async createItem(itemData) {
        this.loading = true
        this.error = null
        try {
          const serviceFn = service[createMethodName]
          if (!serviceFn) {
            throw new Error(`Service method '${createMethodName}' not found`)
          }

          const response = await serviceFn(itemData)

          // Add to list
          if (prependOnCreate) {
            this[itemsKey].unshift(response.data)
          } else {
            this[itemsKey].push(response.data)
          }

          return response.data
        } catch (error) {
          this.error = error.message || 'An error occurred while creating the item'
          throw error
        } finally {
          this.loading = false
        }
      },

      /**
       * Update existing item
       */
      async updateItem(id, itemData) {
        this.loading = true
        this.error = null
        try {
          const serviceFn = service[updateMethodName]
          if (!serviceFn) {
            throw new Error(`Service method '${updateMethodName}' not found`)
          }

          const response = await serviceFn(id, itemData)

          // Update in list
          const index = this[itemsKey].findIndex(item => item.id === id)
          if (index !== -1) {
            this[itemsKey][index] = response.data
          }

          // Update current item if it matches
          if (this[currentItemKey]?.id === id) {
            this[currentItemKey] = response.data
          }

          return response.data
        } catch (error) {
          this.error = error.message || 'An error occurred while updating the item'
          throw error
        } finally {
          this.loading = false
        }
      },

      /**
       * Delete item
       */
      async deleteItem(id) {
        this.loading = true
        this.error = null
        try {
          const serviceFn = service[deleteMethodName]
          if (!serviceFn) {
            throw new Error(`Service method '${deleteMethodName}' not found`)
          }

          await serviceFn(id)

          // Remove from list
          this[itemsKey] = this[itemsKey].filter(item => item.id !== id)

          // Clear current item if it matches
          if (this[currentItemKey]?.id === id) {
            this[currentItemKey] = null
          }
        } catch (error) {
          this.error = error.message || 'An error occurred while deleting the item'
          throw error
        } finally {
          this.loading = false
        }
      },

      /**
       * Clear error state
       */
      clearError() {
        this.error = null
      },

      /**
       * Reset store to initial state
       */
      resetStore() {
        this[itemsKey] = []
        this[currentItemKey] = null
        this.pagination = {}
        this.loading = false
        this.error = null
      },
    },
  }
}
