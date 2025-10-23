import { describe, it, expect, vi, beforeEach } from 'vitest'
import auditLogService from '@/services/auditLogService'
import api from '@/services/api'

// Mock the API service
vi.mock('@/services/api')

describe('Audit Log Service', () => {
  beforeEach(() => {
    vi.clearAllMocks()
  })

  it('fetchAuditLogs calls API with correct endpoint and parameters', async () => {
    const filters = {
      action: 'email_sent',
      loggable_type: 'invoice',
      date_from: '2024-01-01',
      date_to: '2024-01-31',
    }
    const mockResponse = {
      data: {
        data: [
          {
            id: 1,
            action: 'email_sent',
            loggable_type: 'invoice',
            loggable_id: 1,
            metadata: {
              invoice_number: 'INV-001',
              email_to: 'john@example.com',
            },
            created_at: '2024-01-15T10:00:00Z',
          },
        ],
        current_page: 1,
        last_page: 1,
        total: 1,
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await auditLogService.fetchAuditLogs(1, filters)

    expect(api.get).toHaveBeenCalledWith('/audit-logs?page=1&action=email_sent&loggable_type=invoice&date_from=2024-01-01&date_to=2024-01-31')
    expect(result).toEqual(mockResponse)
  })

  it('fetchAuditLogs calls API with default parameters', async () => {
    const mockResponse = {
      data: {
        data: [],
        current_page: 1,
        last_page: 1,
        total: 0,
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await auditLogService.fetchAuditLogs()

    expect(api.get).toHaveBeenCalledWith('/audit-logs?page=1&')
    expect(result).toEqual(mockResponse)
  })

  it('handles API errors', async () => {
    const error = new Error('Network error')

    api.get.mockRejectedValue(error)

    await expect(auditLogService.fetchAuditLogs()).rejects.toThrow('Network error')
  })

  it('handles validation errors', async () => {
    const filters = {
      action: 'invalid',
      date_from: 'invalid-date',
      date_to: 'invalid-date',
    }
    const error = {
      response: {
        status: 422,
        data: {
          message: 'The given data was invalid.',
          errors: {
            action: ['The selected action is invalid.'],
            date_from: ['The date from does not match the format Y-m-d.'],
            date_to: ['The date to does not match the format Y-m-d.'],
          },
        },
      },
    }

    api.get.mockRejectedValue(error)

    await expect(auditLogService.fetchAuditLogs(1, filters)).rejects.toThrow()
  })

  it('handles not found errors', async () => {
    const error = {
      response: {
        status: 404,
        data: {
          message: 'Audit logs not found',
        },
      },
    }

    api.get.mockRejectedValue(error)

    await expect(auditLogService.fetchAuditLogs()).rejects.toThrow()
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

    await expect(auditLogService.fetchAuditLogs()).rejects.toThrow()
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

    api.get.mockRejectedValue(error)

    await expect(auditLogService.fetchAuditLogs()).rejects.toThrow()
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

    await expect(auditLogService.fetchAuditLogs()).rejects.toThrow()
  })

  it('handles timeout errors', async () => {
    const error = new Error('timeout of 5000ms exceeded')

    api.get.mockRejectedValue(error)

    await expect(auditLogService.fetchAuditLogs()).rejects.toThrow('timeout of 5000ms exceeded')
  })

  it('handles network errors', async () => {
    const error = new Error('Network Error')

    api.get.mockRejectedValue(error)

    await expect(auditLogService.fetchAuditLogs()).rejects.toThrow('Network Error')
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

    await expect(auditLogService.fetchAuditLogs()).rejects.toThrow()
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

    await expect(auditLogService.fetchAuditLogs()).rejects.toThrow()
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

    const result = await auditLogService.fetchAuditLogs()

    expect(result.data.data).toEqual([])
    expect(result.data.total).toBe(0)
  })

  it('handles large datasets', async () => {
    const mockResponse = {
      data: {
        data: Array.from({ length: 100 }, (_, i) => ({
          id: i + 1,
          action: 'email_sent',
          loggable_type: 'invoice',
          loggable_id: i + 1,
          metadata: {
            invoice_number: `INV-${i + 1}`,
            email_to: `client${i + 1}@example.com`,
          },
          created_at: '2024-01-15T10:00:00Z',
        })),
        current_page: 1,
        last_page: 10,
        total: 1000,
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await auditLogService.fetchAuditLogs()

    expect(result.data.data).toHaveLength(100)
    expect(result.data.total).toBe(1000)
  })

  it('handles different action types', async () => {
    const actions = ['email_sent', 'email_failed', 'invoice_paid', 'import_success', 'import_failed']
    const mockResponses = actions.map((action, index) => ({
      data: {
        data: [
          {
            id: index + 1,
            action: action,
            loggable_type: 'invoice',
            loggable_id: 1,
            metadata: {
              invoice_number: 'INV-001',
            },
            created_at: '2024-01-15T10:00:00Z',
          },
        ],
        current_page: 1,
        last_page: 1,
        total: 1,
      },
    }))

    for (let i = 0; i < actions.length; i++) {
      api.get.mockResolvedValueOnce(mockResponses[i])

      const result = await auditLogService.fetchAuditLogs(1, { action: actions[i] })

      expect(result.data.data[0].action).toBe(actions[i])
    }
  })

  it('handles different loggable types', async () => {
    const loggableTypes = ['invoice', 'client', 'user', 'reminder_schedule', 'email_template']
    const mockResponses = loggableTypes.map((type, index) => ({
      data: {
        data: [
          {
            id: index + 1,
            action: 'email_sent',
            loggable_type: type,
            loggable_id: 1,
            metadata: {
              name: `${type} 1`,
            },
            created_at: '2024-01-15T10:00:00Z',
          },
        ],
        current_page: 1,
        last_page: 1,
        total: 1,
      },
    }))

    for (let i = 0; i < loggableTypes.length; i++) {
      api.get.mockResolvedValueOnce(mockResponses[i])

      const result = await auditLogService.fetchAuditLogs(1, { loggable_type: loggableTypes[i] })

      expect(result.data.data[0].loggable_type).toBe(loggableTypes[i])
    }
  })

  it('handles date range filtering', async () => {
    const dateRanges = [
      {
        date_from: '2024-01-01',
        date_to: '2024-01-31',
      },
      {
        date_from: '2024-02-01',
        date_to: '2024-02-29',
      },
      {
        date_from: '2024-03-01',
        date_to: '2024-03-31',
      },
    ]

    for (const dateRange of dateRanges) {
      const mockResponse = {
        data: {
          data: [
            {
              id: 1,
              action: 'email_sent',
              loggable_type: 'invoice',
              loggable_id: 1,
              metadata: {
                invoice_number: 'INV-001',
              },
              created_at: `${dateRange.date_from}T10:00:00Z`,
            },
          ],
          current_page: 1,
          last_page: 1,
          total: 1,
        },
      }

      api.get.mockResolvedValueOnce(mockResponse)

      const result = await auditLogService.fetchAuditLogs(1, dateRange)

      expect(result.data.data[0].created_at).toContain(dateRange.date_from)
    }
  })

  it('handles special characters in metadata', async () => {
    const mockResponse = {
      data: {
        data: [
          {
            id: 1,
            action: 'email_sent',
            loggable_type: 'invoice',
            loggable_id: 1,
            metadata: {
              invoice_number: 'INV-2024-001',
              client_name: 'John & Jane Doe',
              email_to: 'john.jane@example.com',
              amount: '1,500.50',
              currency: '€',
            },
            created_at: '2024-01-15T10:00:00Z',
          },
        ],
        current_page: 1,
        last_page: 1,
        total: 1,
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await auditLogService.fetchAuditLogs()

    expect(result.data.data[0].metadata.client_name).toBe('John & Jane Doe')
    expect(result.data.data[0].metadata.currency).toBe('€')
  })

  it('handles complex metadata structures', async () => {
    const mockResponse = {
      data: {
        data: [
          {
            id: 1,
            action: 'import_success',
            loggable_type: 'user',
            loggable_id: 1,
            metadata: {
              imported_clients: 5,
              imported_invoices: 10,
              skipped_invoices: 2,
              errors: {
                row_3: ['Invalid email format'],
                row_7: ['Missing required field'],
              },
            },
            created_at: '2024-01-15T10:00:00Z',
          },
        ],
        current_page: 1,
        last_page: 1,
        total: 1,
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await auditLogService.fetchAuditLogs()

    expect(result.data.data[0].metadata.imported_clients).toBe(5)
    expect(result.data.data[0].metadata.imported_invoices).toBe(10)
    expect(result.data.data[0].metadata.skipped_invoices).toBe(2)
    expect(result.data.data[0].metadata.errors).toHaveProperty('row_3')
    expect(result.data.data[0].metadata.errors).toHaveProperty('row_7')
  })

  it('handles pagination', async () => {
    const mockResponse = {
      data: {
        data: Array.from({ length: 15 }, (_, i) => ({
          id: i + 1,
          action: 'email_sent',
          loggable_type: 'invoice',
          loggable_id: i + 1,
          metadata: {
            invoice_number: `INV-${i + 1}`,
          },
          created_at: '2024-01-15T10:00:00Z',
        })),
        current_page: 2,
        last_page: 10,
        total: 150,
        per_page: 15,
        from: 16,
        to: 30,
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await auditLogService.fetchAuditLogs(2)

    expect(result.data.current_page).toBe(2)
    expect(result.data.last_page).toBe(10)
    expect(result.data.total).toBe(150)
    expect(result.data.per_page).toBe(15)
    expect(result.data.from).toBe(16)
    expect(result.data.to).toBe(30)
  })
})
