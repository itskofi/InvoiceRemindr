import { defineStore } from 'pinia'
import importService from '@/services/importService'

export const useImportStore = defineStore('imports', {
  state: () => ({
    validationResult: null,
    importResult: null,
    loading: false,
    error: null,
  }),

  getters: {
    isLoading: (state) => state.loading,
    hasValidationResult: (state) => state.validationResult !== null,
    hasImportResult: (state) => state.importResult !== null,
  },

  actions: {
    async validateCsv(file) {
      this.loading = true
      this.error = null
      this.validationResult = null
      
      try {
        const response = await importService.validateCsv(file)
        this.validationResult = response.data
        return response.data
      } catch (error) {
        this.error = error.response?.data?.message || error.message || 'Validation failed'
        throw error
      } finally {
        this.loading = false
      }
    },

    async executeCsvImport(file) {
      this.loading = true
      this.error = null
      this.importResult = null
      
      try {
        const response = await importService.executeCsvImport(file)
        this.importResult = response.data
        return response.data
      } catch (error) {
        this.error = error.response?.data?.message || error.message || 'Import failed'
        throw error
      } finally {
        this.loading = false
      }
    },

    clearValidation() {
      this.validationResult = null
      this.error = null
    },

    clearImport() {
      this.importResult = null
      this.error = null
    },

    reset() {
      this.validationResult = null
      this.importResult = null
      this.loading = false
      this.error = null
    }
  }
})
