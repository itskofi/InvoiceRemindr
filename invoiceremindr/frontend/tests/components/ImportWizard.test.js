import { describe, it, expect, vi, beforeEach } from 'vitest'
import { mount } from '@vue/test-utils'
import { createPinia, setActivePinia } from 'pinia'
import ImportWizardView from '@/views/ImportWizardView.vue'
import importService from '@/services/importService'

// Mock the import service
vi.mock('@/services/importService')

describe('ImportWizardView', () => {
  beforeEach(() => {
    setActivePinia(createPinia())
    vi.clearAllMocks()
  })

  it('renders file upload step initially', () => {
    const wrapper = mount(ImportWizardView)
    
    expect(wrapper.find('[data-testid="file-upload"]').exists()).toBe(true)
    expect(wrapper.find('[data-testid="validation-preview"]').exists()).toBe(false)
    expect(wrapper.find('[data-testid="import-results"]').exists()).toBe(false)
  })

  it('validates CSV file on upload', async () => {
    const mockValidationResult = {
      valid: true,
      errors: {},
      preview: [
        {
          client_name: 'John Doe',
          client_email: 'john@example.com',
          invoice_number: 'INV-001',
          amount: '1000.00',
          currency: 'EUR',
          row_errors: [],
        },
      ],
      total_rows: 1,
      valid_rows: 1,
    }

    importService.validateCsv.mockResolvedValue({ data: mockValidationResult })

    const wrapper = mount(ImportWizardView)
    const fileInput = wrapper.find('input[type="file"]')
    
    const file = new File(['test content'], 'test.csv', { type: 'text/csv' })
    await fileInput.setValue(file)

    // Wait for validation to complete
    await wrapper.vm.$nextTick()

    expect(importService.validateCsv).toHaveBeenCalledWith(file)
    expect(wrapper.find('[data-testid="validation-preview"]').exists()).toBe(true)
  })

  it('shows validation errors', async () => {
    const mockValidationResult = {
      valid: false,
      errors: {
        row_2: ['Invalid email format'],
      },
      preview: [],
      total_rows: 1,
      valid_rows: 0,
    }

    importService.validateCsv.mockResolvedValue({ data: mockValidationResult })

    const wrapper = mount(ImportWizardView)
    const fileInput = wrapper.find('input[type="file"]')
    
    const file = new File(['test content'], 'test.csv', { type: 'text/csv' })
    await fileInput.setValue(file)

    await wrapper.vm.$nextTick()

    expect(wrapper.text()).toContain('Invalid email format')
    expect(wrapper.find('[data-testid="validation-errors"]').exists()).toBe(true)
  })

  it('executes import when validation is successful', async () => {
    const mockValidationResult = {
      valid: true,
      errors: {},
      preview: [],
      total_rows: 1,
      valid_rows: 1,
    }

    const mockImportResult = {
      success: true,
      imported_clients: 1,
      imported_invoices: 1,
      skipped_invoices: 0,
      errors: {},
    }

    importService.validateCsv.mockResolvedValue({ data: mockValidationResult })
    importService.executeCsvImport.mockResolvedValue({ data: mockImportResult })

    const wrapper = mount(ImportWizardView)
    
    // Simulate file upload and validation
    const fileInput = wrapper.find('input[type="file"]')
    const file = new File(['test content'], 'test.csv', { type: 'text/csv' })
    await fileInput.setValue(file)
    await wrapper.vm.$nextTick()

    // Click import button
    const importButton = wrapper.find('[data-testid="import-button"]')
    await importButton.trigger('click')

    expect(importService.executeCsvImport).toHaveBeenCalledWith(file)
    expect(wrapper.find('[data-testid="import-results"]').exists()).toBe(true)
  })

  it('shows import results', async () => {
    const mockImportResult = {
      success: true,
      imported_clients: 2,
      imported_invoices: 3,
      skipped_invoices: 1,
      errors: {},
    }

    importService.executeCsvImport.mockResolvedValue({ data: mockImportResult })

    const wrapper = mount(ImportWizardView)
    
    // Set import results directly
    await wrapper.setData({
      currentStep: 'results',
      importResults: mockImportResult,
    })

    expect(wrapper.text()).toContain('2 clients imported')
    expect(wrapper.text()).toContain('3 invoices imported')
    expect(wrapper.text()).toContain('1 invoices skipped')
  })

  it('handles import errors', async () => {
    const mockImportResult = {
      success: false,
      message: 'Import failed: Invalid file format',
    }

    importService.executeCsvImport.mockResolvedValue({ data: mockImportResult })

    const wrapper = mount(ImportWizardView)
    
    // Set import results directly
    await wrapper.setData({
      currentStep: 'results',
      importResults: mockImportResult,
    })

    expect(wrapper.text()).toContain('Import failed: Invalid file format')
    expect(wrapper.find('[data-testid="import-error"]').exists()).toBe(true)
  })

  it('resets wizard when starting over', async () => {
    const wrapper = mount(ImportWizardView)
    
    // Set to results step
    await wrapper.setData({
      currentStep: 'results',
      importResults: { success: true },
    })

    // Click start over button
    const startOverButton = wrapper.find('[data-testid="start-over-button"]')
    await startOverButton.trigger('click')

    expect(wrapper.vm.currentStep).toBe('upload')
    expect(wrapper.vm.selectedFile).toBeNull()
    expect(wrapper.vm.validationResult).toBeNull()
    expect(wrapper.vm.importResults).toBeNull()
  })

  it('validates file type', async () => {
    const wrapper = mount(ImportWizardView)
    const fileInput = wrapper.find('input[type="file"]')
    
    // Try to upload non-CSV file
    const file = new File(['test content'], 'test.txt', { type: 'text/plain' })
    await fileInput.setValue(file)

    await wrapper.vm.$nextTick()

    expect(wrapper.text()).toContain('Please select a CSV file')
  })

  it('shows loading state during validation', async () => {
    let resolvePromise
    const promise = new Promise(resolve => {
      resolvePromise = resolve
    })
    
    importService.validateCsv.mockReturnValue(promise)

    const wrapper = mount(ImportWizardView)
    const fileInput = wrapper.find('input[type="file"]')
    
    const file = new File(['test content'], 'test.csv', { type: 'text/csv' })
    await fileInput.setValue(file)

    await wrapper.vm.$nextTick()

    expect(wrapper.find('[data-testid="loading"]').exists()).toBe(true)

    resolvePromise({ data: { valid: true, errors: {}, preview: [], total_rows: 0, valid_rows: 0 } })
    await promise

    expect(wrapper.find('[data-testid="loading"]').exists()).toBe(false)
  })

  it('shows loading state during import', async () => {
    let resolvePromise
    const promise = new Promise(resolve => {
      resolvePromise = resolve
    })
    
    importService.executeCsvImport.mockReturnValue(promise)

    const wrapper = mount(ImportWizardView)
    
    // Set to validation step
    await wrapper.setData({
      currentStep: 'validation',
      validationResult: { valid: true, errors: {}, preview: [], total_rows: 1, valid_rows: 1 },
    })

    const importButton = wrapper.find('[data-testid="import-button"]')
    await importButton.trigger('click')

    expect(wrapper.find('[data-testid="import-loading"]').exists()).toBe(true)

    resolvePromise({ data: { success: true, imported_clients: 0, imported_invoices: 0, skipped_invoices: 0, errors: {} } })
    await promise

    expect(wrapper.find('[data-testid="import-loading"]').exists()).toBe(false)
  })
})
