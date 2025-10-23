import { describe, it, expect, vi, beforeEach } from 'vitest'
import importService from '@/services/importService'
import api from '@/services/api'

// Mock the API service
vi.mock('@/services/api')

describe('Import Service', () => {
  beforeEach(() => {
    vi.clearAllMocks()
  })

  it('validateCsv calls API with correct endpoint and file', async () => {
    const file = new File(['test content'], 'test.csv', { type: 'text/csv' })
    const mockResponse = {
      data: {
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
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await importService.validateCsv(file)

    expect(api.post).toHaveBeenCalledWith('/import/validate', expect.any(FormData), {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    })
    expect(result).toEqual(mockResponse)
  })

  it('executeCsvImport calls API with correct endpoint and file', async () => {
    const file = new File(['test content'], 'test.csv', { type: 'text/csv' })
    const mockResponse = {
      data: {
        success: true,
        imported_clients: 1,
        imported_invoices: 1,
        skipped_invoices: 0,
        errors: {},
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await importService.executeCsvImport(file)

    expect(api.post).toHaveBeenCalledWith('/import/execute', expect.any(FormData), {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    })
    expect(result).toEqual(mockResponse)
  })

  it('validateCsv handles validation errors', async () => {
    const file = new File(['test content'], 'test.csv', { type: 'text/csv' })
    const error = {
      response: {
        status: 422,
        data: {
          message: 'The given data was invalid.',
          errors: {
            headers: ['CSV headers are incorrect. Required: client_name, client_email, invoice_number, invoice_date, due_date, amount, currency'],
          },
        },
      },
    }

    api.post.mockRejectedValue(error)

    await expect(importService.validateCsv(file)).rejects.toThrow()
  })

  it('executeCsvImport handles import errors', async () => {
    const file = new File(['test content'], 'test.csv', { type: 'text/csv' })
    const error = {
      response: {
        status: 400,
        data: {
          message: 'Import failed: Invalid file format',
        },
      },
    }

    api.post.mockRejectedValue(error)

    await expect(importService.executeCsvImport(file)).rejects.toThrow()
  })

  it('validateCsv handles network errors', async () => {
    const file = new File(['test content'], 'test.csv', { type: 'text/csv' })
    const error = new Error('Network Error')

    api.post.mockRejectedValue(error)

    await expect(importService.validateCsv(file)).rejects.toThrow('Network Error')
  })

  it('executeCsvImport handles network errors', async () => {
    const file = new File(['test content'], 'test.csv', { type: 'text/csv' })
    const error = new Error('Network Error')

    api.post.mockRejectedValue(error)

    await expect(importService.executeCsvImport(file)).rejects.toThrow('Network Error')
  })

  it('validateCsv handles timeout errors', async () => {
    const file = new File(['test content'], 'test.csv', { type: 'text/csv' })
    const error = new Error('timeout of 5000ms exceeded')

    api.post.mockRejectedValue(error)

    await expect(importService.validateCsv(file)).rejects.toThrow('timeout of 5000ms exceeded')
  })

  it('executeCsvImport handles timeout errors', async () => {
    const file = new File(['test content'], 'test.csv', { type: 'text/csv' })
    const error = new Error('timeout of 5000ms exceeded')

    api.post.mockRejectedValue(error)

    await expect(importService.executeCsvImport(file)).rejects.toThrow('timeout of 5000ms exceeded')
  })

  it('validateCsv handles server errors', async () => {
    const file = new File(['test content'], 'test.csv', { type: 'text/csv' })
    const error = {
      response: {
        status: 500,
        data: {
          message: 'Internal Server Error',
        },
      },
    }

    api.post.mockRejectedValue(error)

    await expect(importService.validateCsv(file)).rejects.toThrow()
  })

  it('executeCsvImport handles server errors', async () => {
    const file = new File(['test content'], 'test.csv', { type: 'text/csv' })
    const error = {
      response: {
        status: 500,
        data: {
          message: 'Internal Server Error',
        },
      },
    }

    api.post.mockRejectedValue(error)

    await expect(importService.executeCsvImport(file)).rejects.toThrow()
  })

  it('validateCsv handles unauthorized errors', async () => {
    const file = new File(['test content'], 'test.csv', { type: 'text/csv' })
    const error = {
      response: {
        status: 401,
        data: {
          message: 'Unauthorized',
        },
      },
    }

    api.post.mockRejectedValue(error)

    await expect(importService.validateCsv(file)).rejects.toThrow()
  })

  it('executeCsvImport handles unauthorized errors', async () => {
    const file = new File(['test content'], 'test.csv', { type: 'text/csv' })
    const error = {
      response: {
        status: 401,
        data: {
          message: 'Unauthorized',
        },
      },
    }

    api.post.mockRejectedValue(error)

    await expect(importService.executeCsvImport(file)).rejects.toThrow()
  })

  it('validateCsv handles forbidden errors', async () => {
    const file = new File(['test content'], 'test.csv', { type: 'text/csv' })
    const error = {
      response: {
        status: 403,
        data: {
          message: 'Forbidden',
        },
      },
    }

    api.post.mockRejectedValue(error)

    await expect(importService.validateCsv(file)).rejects.toThrow()
  })

  it('executeCsvImport handles forbidden errors', async () => {
    const file = new File(['test content'], 'test.csv', { type: 'text/csv' })
    const error = {
      response: {
        status: 403,
        data: {
          message: 'Forbidden',
        },
      },
    }

    api.post.mockRejectedValue(error)

    await expect(importService.executeCsvImport(file)).rejects.toThrow()
  })

  it('validateCsv handles maintenance mode', async () => {
    const file = new File(['test content'], 'test.csv', { type: 'text/csv' })
    const error = {
      response: {
        status: 503,
        data: {
          message: 'Service Unavailable',
        },
      },
    }

    api.post.mockRejectedValue(error)

    await expect(importService.validateCsv(file)).rejects.toThrow()
  })

  it('executeCsvImport handles maintenance mode', async () => {
    const file = new File(['test content'], 'test.csv', { type: 'text/csv' })
    const error = {
      response: {
        status: 503,
        data: {
          message: 'Service Unavailable',
        },
      },
    }

    api.post.mockRejectedValue(error)

    await expect(importService.executeCsvImport(file)).rejects.toThrow()
  })

  it('validateCsv handles rate limiting', async () => {
    const file = new File(['test content'], 'test.csv', { type: 'text/csv' })
    const error = {
      response: {
        status: 429,
        data: {
          message: 'Too Many Requests',
        },
      },
    }

    api.post.mockRejectedValue(error)

    await expect(importService.validateCsv(file)).rejects.toThrow()
  })

  it('executeCsvImport handles rate limiting', async () => {
    const file = new File(['test content'], 'test.csv', { type: 'text/csv' })
    const error = {
      response: {
        status: 429,
        data: {
          message: 'Too Many Requests',
        },
      },
    }

    api.post.mockRejectedValue(error)

    await expect(importService.executeCsvImport(file)).rejects.toThrow()
  })

  it('validateCsv handles empty file', async () => {
    const file = new File([''], 'empty.csv', { type: 'text/csv' })
    const mockResponse = {
      data: {
        valid: false,
        errors: {
          headers: ['CSV file is empty'],
        },
        preview: [],
        total_rows: 0,
        valid_rows: 0,
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await importService.validateCsv(file)

    expect(result.data.valid).toBe(false)
    expect(result.data.total_rows).toBe(0)
  })

  it('executeCsvImport handles empty file', async () => {
    const file = new File([''], 'empty.csv', { type: 'text/csv' })
    const mockResponse = {
      data: {
        success: true,
        imported_clients: 0,
        imported_invoices: 0,
        skipped_invoices: 0,
        errors: {},
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await importService.executeCsvImport(file)

    expect(result.data.imported_clients).toBe(0)
    expect(result.data.imported_invoices).toBe(0)
  })

  it('validateCsv handles large file', async () => {
    const file = new File(['test content'], 'large.csv', { type: 'text/csv' })
    const mockResponse = {
      data: {
        valid: true,
        errors: {},
        preview: Array.from({ length: 10 }, (_, i) => ({
          client_name: `Client ${i + 1}`,
          client_email: `client${i + 1}@example.com`,
          invoice_number: `INV-${i + 1}`,
          amount: '1000.00',
          currency: 'EUR',
          row_errors: [],
        })),
        total_rows: 1000,
        valid_rows: 1000,
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await importService.validateCsv(file)

    expect(result.data.total_rows).toBe(1000)
    expect(result.data.valid_rows).toBe(1000)
    expect(result.data.preview).toHaveLength(10)
  })

  it('executeCsvImport handles large file', async () => {
    const file = new File(['test content'], 'large.csv', { type: 'text/csv' })
    const mockResponse = {
      data: {
        success: true,
        imported_clients: 500,
        imported_invoices: 1000,
        skipped_invoices: 0,
        errors: {},
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await importService.executeCsvImport(file)

    expect(result.data.imported_clients).toBe(500)
    expect(result.data.imported_invoices).toBe(1000)
  })
})
