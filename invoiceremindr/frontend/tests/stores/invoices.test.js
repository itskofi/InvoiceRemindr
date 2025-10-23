import { describe, it, expect, vi, beforeEach } from 'vitest'
import { setActivePinia, createPinia } from 'pinia'
import { useInvoiceStore } from '@/stores/invoices'
import invoiceService from '@/services/invoiceService'

// Mock the invoice service
vi.mock('@/services/invoiceService')

describe('Invoice Store', () => {
  beforeEach(() => {
    setActivePinia(createPinia())
    vi.clearAllMocks()
  })

  it('initializes with default state', () => {
    const store = useInvoiceStore()
    
    expect(store.invoices).toEqual([])
    expect(store.pagination).toEqual({})
    expect(store.currentInvoice).toBeNull()
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('fetchInvoices updates state with data', async () => {
    const mockInvoices = [
      { id: 1, invoice_number: 'INV-001', amount: '1000.00' },
      { id: 2, invoice_number: 'INV-002', amount: '2000.00' },
    ]
    const mockPagination = {
      current_page: 1,
      last_page: 2,
      total: 2,
    }

    invoiceService.fetchInvoices.mockResolvedValue({
      data: {
        data: mockInvoices,
        current_page: 1,
        last_page: 2,
        total: 2,
      },
    })

    const store = useInvoiceStore()
    await store.fetchInvoices()

    expect(store.invoices).toEqual(mockInvoices)
    expect(store.pagination).toEqual(mockPagination)
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('fetchInvoices handles errors', async () => {
    const errorMessage = 'Network error'
    invoiceService.fetchInvoices.mockRejectedValue(new Error(errorMessage))

    const store = useInvoiceStore()
    await store.fetchInvoices()

    expect(store.error).toBe(errorMessage)
    expect(store.loading).toBe(false)
  })

  it('fetchInvoices passes filters to service', async () => {
    invoiceService.fetchInvoices.mockResolvedValue({
      data: { data: [], current_page: 1, last_page: 1, total: 0 },
    })

    const store = useInvoiceStore()
    const filters = { is_paid: true, overdue: true }
    await store.fetchInvoices(1, filters)

    expect(invoiceService.fetchInvoices).toHaveBeenCalledWith(1, filters)
  })

  it('fetchInvoice updates currentInvoice', async () => {
    const mockInvoice = { id: 1, invoice_number: 'INV-001', amount: '1000.00' }
    invoiceService.getInvoice.mockResolvedValue({ data: mockInvoice })

    const store = useInvoiceStore()
    await store.fetchInvoice(1)

    expect(store.currentInvoice).toEqual(mockInvoice)
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('createInvoice returns created invoice', async () => {
    const mockInvoice = { id: 1, invoice_number: 'INV-001', amount: '1000.00' }
    const invoiceData = { client_id: 1, amount: 1000.00 }
    
    invoiceService.createInvoice.mockResolvedValue({ data: mockInvoice })

    const store = useInvoiceStore()
    const result = await store.createInvoice(invoiceData)

    expect(result).toEqual(mockInvoice)
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('createInvoice handles errors', async () => {
    const errorMessage = 'Validation error'
    invoiceService.createInvoice.mockRejectedValue(new Error(errorMessage))

    const store = useInvoiceStore()
    
    await expect(store.createInvoice({})).rejects.toThrow(errorMessage)
    expect(store.error).toBe(errorMessage)
    expect(store.loading).toBe(false)
  })

  it('updateInvoice returns updated invoice', async () => {
    const mockInvoice = { id: 1, invoice_number: 'INV-001', amount: '1500.00' }
    const invoiceData = { amount: 1500.00 }
    
    invoiceService.updateInvoice.mockResolvedValue({ data: mockInvoice })

    const store = useInvoiceStore()
    const result = await store.updateInvoice(1, invoiceData)

    expect(result).toEqual(mockInvoice)
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('deleteInvoice removes invoice from store', async () => {
    invoiceService.deleteInvoice.mockResolvedValue({})

    const store = useInvoiceStore()
    store.invoices = [
      { id: 1, invoice_number: 'INV-001' },
      { id: 2, invoice_number: 'INV-002' },
    ]

    await store.deleteInvoice(1)

    expect(store.invoices).toEqual([{ id: 2, invoice_number: 'INV-002' }])
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('markInvoiceAsPaid updates invoice in store', async () => {
    const updatedInvoice = { id: 1, invoice_number: 'INV-001', is_paid: true }
    invoiceService.markPaid.mockResolvedValue({ data: updatedInvoice })

    const store = useInvoiceStore()
    store.invoices = [
      { id: 1, invoice_number: 'INV-001', is_paid: false },
      { id: 2, invoice_number: 'INV-002', is_paid: false },
    ]
    store.currentInvoice = { id: 1, invoice_number: 'INV-001', is_paid: false }

    const result = await store.markInvoiceAsPaid(1)

    expect(result).toEqual(updatedInvoice)
    expect(store.invoices[0]).toEqual(updatedInvoice)
    expect(store.currentInvoice).toEqual(updatedInvoice)
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('markInvoiceAsPaid handles errors', async () => {
    const errorMessage = 'Invoice not found'
    invoiceService.markPaid.mockRejectedValue(new Error(errorMessage))

    const store = useInvoiceStore()
    
    await expect(store.markInvoiceAsPaid(999)).rejects.toThrow(errorMessage)
    expect(store.error).toBe(errorMessage)
    expect(store.loading).toBe(false)
  })

  it('sets loading state during operations', async () => {
    let resolvePromise
    const promise = new Promise(resolve => {
      resolvePromise = resolve
    })
    
    invoiceService.fetchInvoices.mockReturnValue(promise)

    const store = useInvoiceStore()
    const fetchPromise = store.fetchInvoices()

    expect(store.loading).toBe(true)

    resolvePromise({ data: { data: [], current_page: 1, last_page: 1, total: 0 } })
    await fetchPromise

    expect(store.loading).toBe(false)
  })
})
