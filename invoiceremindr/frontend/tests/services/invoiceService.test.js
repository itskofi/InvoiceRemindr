import { describe, it, expect, vi, beforeEach } from 'vitest'
import invoiceService from '@/services/invoiceService'
import api from '@/services/api'

// Mock the API service
vi.mock('@/services/api')

describe('Invoice Service', () => {
  beforeEach(() => {
    vi.clearAllMocks()
  })

  it('fetchInvoices calls API with correct endpoint and parameters', async () => {
    const filters = { is_paid: true, overdue: true }
    const mockResponse = {
      data: {
        data: [
          { id: 1, invoice_number: 'INV-001', amount: '1000.00' },
          { id: 2, invoice_number: 'INV-002', amount: '2000.00' },
        ],
        current_page: 1,
        last_page: 1,
        total: 2,
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await invoiceService.fetchInvoices(1, filters)

    expect(api.get).toHaveBeenCalledWith('/invoices?page=1&is_paid=true&overdue=true')
    expect(result).toEqual(mockResponse)
  })

  it('fetchInvoices calls API with default parameters', async () => {
    const mockResponse = {
      data: {
        data: [],
        current_page: 1,
        last_page: 1,
        total: 0,
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await invoiceService.fetchInvoices()

    expect(api.get).toHaveBeenCalledWith('/invoices?page=1&')
    expect(result).toEqual(mockResponse)
  })

  it('getInvoice calls API with correct endpoint', async () => {
    const mockResponse = {
      data: {
        id: 1,
        invoice_number: 'INV-001',
        amount: '1000.00',
        client: { name: 'John Doe' },
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await invoiceService.getInvoice(1)

    expect(api.get).toHaveBeenCalledWith('/invoices/1')
    expect(result).toEqual(mockResponse)
  })

  it('createInvoice calls API with correct endpoint and data', async () => {
    const invoiceData = {
      client_id: 1,
      invoice_number: 'INV-001',
      amount: 1000.00,
      currency: 'EUR',
    }
    const mockResponse = {
      data: {
        id: 1,
        invoice_number: 'INV-001',
        amount: '1000.00',
        currency: 'EUR',
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await invoiceService.createInvoice(invoiceData)

    expect(api.post).toHaveBeenCalledWith('/invoices', invoiceData)
    expect(result).toEqual(mockResponse)
  })

  it('updateInvoice calls API with correct endpoint and data', async () => {
    const invoiceData = {
      client_id: 1,
      invoice_number: 'INV-001',
      amount: 1500.00,
      currency: 'EUR',
    }
    const mockResponse = {
      data: {
        id: 1,
        invoice_number: 'INV-001',
        amount: '1500.00',
        currency: 'EUR',
      },
    }

    api.put.mockResolvedValue(mockResponse)

    const result = await invoiceService.updateInvoice(1, invoiceData)

    expect(api.put).toHaveBeenCalledWith('/invoices/1', invoiceData)
    expect(result).toEqual(mockResponse)
  })

  it('deleteInvoice calls API with correct endpoint', async () => {
    const mockResponse = {
      status: 204,
    }

    api.delete.mockResolvedValue(mockResponse)

    const result = await invoiceService.deleteInvoice(1)

    expect(api.delete).toHaveBeenCalledWith('/invoices/1')
    expect(result).toEqual(mockResponse)
  })

  it('markPaid calls API with correct endpoint', async () => {
    const mockResponse = {
      data: {
        id: 1,
        invoice_number: 'INV-001',
        is_paid: true,
        paid_at: '2024-01-15T10:00:00Z',
      },
    }

    api.patch.mockResolvedValue(mockResponse)

    const result = await invoiceService.markPaid(1)

    expect(api.patch).toHaveBeenCalledWith('/invoices/1/mark-paid')
    expect(result).toEqual(mockResponse)
  })

  it('handles API errors', async () => {
    const error = new Error('Network error')

    api.get.mockRejectedValue(error)

    await expect(invoiceService.fetchInvoices()).rejects.toThrow('Network error')
  })

  it('handles validation errors', async () => {
    const invoiceData = {
      client_id: 999, // Non-existent client
      invoice_number: '',
      amount: -100, // Invalid amount
    }
    const error = {
      response: {
        status: 422,
        data: {
          message: 'The given data was invalid.',
          errors: {
            client_id: ['The selected client id is invalid.'],
            invoice_number: ['The invoice number field is required.'],
            amount: ['The amount must be at least 0.'],
          },
        },
      },
    }

    api.post.mockRejectedValue(error)

    await expect(invoiceService.createInvoice(invoiceData)).rejects.toThrow()
  })

  it('handles not found errors', async () => {
    const error = {
      response: {
        status: 404,
        data: {
          message: 'Invoice not found',
        },
      },
    }

    api.get.mockRejectedValue(error)

    await expect(invoiceService.getInvoice(999)).rejects.toThrow()
  })

  it('handles unauthorized errors', async () => {
    const error = {
      response: {
        status: 401,
        data: {
          message: 'Unauthorized',
        },
      },
    }

    api.get.mockRejectedValue(error)

    await expect(invoiceService.fetchInvoices()).rejects.toThrow()
  })

  it('handles forbidden errors', async () => {
    const error = {
      response: {
        status: 403,
        data: {
          message: 'Forbidden',
        },
      },
    }

    api.delete.mockRejectedValue(error)

    await expect(invoiceService.deleteInvoice(1)).rejects.toThrow()
  })

  it('handles server errors', async () => {
    const error = {
      response: {
        status: 500,
        data: {
          message: 'Internal Server Error',
        },
      },
    }

    api.get.mockRejectedValue(error)

    await expect(invoiceService.fetchInvoices()).rejects.toThrow()
  })

  it('handles timeout errors', async () => {
    const error = new Error('timeout of 5000ms exceeded')

    api.get.mockRejectedValue(error)

    await expect(invoiceService.fetchInvoices()).rejects.toThrow('timeout of 5000ms exceeded')
  })

  it('handles network errors', async () => {
    const error = new Error('Network Error')

    api.get.mockRejectedValue(error)

    await expect(invoiceService.fetchInvoices()).rejects.toThrow('Network Error')
  })

  it('handles maintenance mode', async () => {
    const error = {
      response: {
        status: 503,
        data: {
          message: 'Service Unavailable',
        },
      },
    }

    api.get.mockRejectedValue(error)

    await expect(invoiceService.fetchInvoices()).rejects.toThrow()
  })

  it('handles rate limiting', async () => {
    const error = {
      response: {
        status: 429,
        data: {
          message: 'Too Many Requests',
        },
      },
    }

    api.get.mockRejectedValue(error)

    await expect(invoiceService.fetchInvoices()).rejects.toThrow()
  })

  it('handles empty response', async () => {
    const mockResponse = {
      data: {
        data: [],
        current_page: 1,
        last_page: 1,
        total: 0,
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await invoiceService.fetchInvoices()

    expect(result.data.data).toEqual([])
    expect(result.data.total).toBe(0)
  })

  it('handles large datasets', async () => {
    const mockResponse = {
      data: {
        data: Array.from({ length: 100 }, (_, i) => ({
          id: i + 1,
          invoice_number: `INV-${i + 1}`,
          amount: '1000.00',
        })),
        current_page: 1,
        last_page: 10,
        total: 1000,
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await invoiceService.fetchInvoices()

    expect(result.data.data).toHaveLength(100)
    expect(result.data.total).toBe(1000)
  })
})
