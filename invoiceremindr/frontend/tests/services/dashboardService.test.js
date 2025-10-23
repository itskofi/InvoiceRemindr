import { describe, it, expect, vi, beforeEach } from 'vitest'
import dashboardService from '@/services/dashboardService'
import api from '@/services/api'

// Mock the API service
vi.mock('@/services/api')

describe('Dashboard Service', () => {
  beforeEach(() => {
    vi.clearAllMocks()
  })

  it('fetchDashboardSummary calls API with correct endpoint', async () => {
    const mockResponse = {
      data: {
        total_open: 10,
        total_overdue: 3,
        total_paid_this_month: 5,
        total_upcoming: 2,
        recent_activity: [
          {
            id: 1,
            action: 'email_sent',
            created_at: '2024-01-15T10:00:00Z',
            metadata: {
              invoice_number: 'INV-001',
            },
          },
        ],
        overdue_invoices: [
          {
            id: 1,
            invoice_number: 'INV-001',
            client: { name: 'John Doe' },
            amount: '1000.00',
            currency: 'EUR',
            due_date: '2024-01-01',
          },
        ],
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await dashboardService.fetchDashboardSummary()

    expect(api.get).toHaveBeenCalledWith('/dashboard-summary')
    expect(result).toEqual(mockResponse)
  })

  it('handles API errors', async () => {
    const error = new Error('Network error')

    api.get.mockRejectedValue(error)

    await expect(dashboardService.fetchDashboardSummary()).rejects.toThrow('Network error')
  })

  it('handles validation errors', async () => {
    const error = {
      response: {
        status: 422,
        data: {
          message: 'The given data was invalid.',
          errors: {
            date_range: ['The date range field is required.'],
          },
        },
      },
    }

    api.get.mockRejectedValue(error)

    await expect(dashboardService.fetchDashboardSummary()).rejects.toThrow()
  })

  it('handles not found errors', async () => {
    const error = {
      response: {
        status: 404,
        data: {
          message: 'Dashboard data not found',
        },
      },
    }

    api.get.mockRejectedValue(error)

    await expect(dashboardService.fetchDashboardSummary()).rejects.toThrow()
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

    await expect(dashboardService.fetchDashboardSummary()).rejects.toThrow()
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

    await expect(dashboardService.fetchDashboardSummary()).rejects.toThrow()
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

    await expect(dashboardService.fetchDashboardSummary()).rejects.toThrow()
  })

  it('handles timeout errors', async () => {
    const error = new Error('timeout of 5000ms exceeded')

    api.get.mockRejectedValue(error)

    await expect(dashboardService.fetchDashboardSummary()).rejects.toThrow('timeout of 5000ms exceeded')
  })

  it('handles network errors', async () => {
    const error = new Error('Network Error')

    api.get.mockRejectedValue(error)

    await expect(dashboardService.fetchDashboardSummary()).rejects.toThrow('Network Error')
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

    await expect(dashboardService.fetchDashboardSummary()).rejects.toThrow()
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

    await expect(dashboardService.fetchDashboardSummary()).rejects.toThrow()
  })

  it('handles empty response', async () => {
    const mockResponse = {
      data: {
        total_open: 0,
        total_overdue: 0,
        total_paid_this_month: 0,
        total_upcoming: 0,
        recent_activity: [],
        overdue_invoices: [],
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await dashboardService.fetchDashboardSummary()

    expect(result.data.total_open).toBe(0)
    expect(result.data.total_overdue).toBe(0)
    expect(result.data.total_paid_this_month).toBe(0)
    expect(result.data.total_upcoming).toBe(0)
    expect(result.data.recent_activity).toEqual([])
    expect(result.data.overdue_invoices).toEqual([])
  })

  it('handles large datasets', async () => {
    const mockResponse = {
      data: {
        total_open: 1000,
        total_overdue: 500,
        total_paid_this_month: 750,
        total_upcoming: 250,
        recent_activity: Array.from({ length: 100 }, (_, i) => ({
          id: i + 1,
          action: 'email_sent',
          created_at: '2024-01-15T10:00:00Z',
          metadata: {
            invoice_number: `INV-${i + 1}`,
          },
        })),
        overdue_invoices: Array.from({ length: 50 }, (_, i) => ({
          id: i + 1,
          invoice_number: `INV-${i + 1}`,
          client: { name: `Client ${i + 1}` },
          amount: '1000.00',
          currency: 'EUR',
          due_date: '2024-01-01',
        })),
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await dashboardService.fetchDashboardSummary()

    expect(result.data.total_open).toBe(1000)
    expect(result.data.total_overdue).toBe(500)
    expect(result.data.total_paid_this_month).toBe(750)
    expect(result.data.total_upcoming).toBe(250)
    expect(result.data.recent_activity).toHaveLength(100)
    expect(result.data.overdue_invoices).toHaveLength(50)
  })

  it('handles special characters in data', async () => {
    const mockResponse = {
      data: {
        total_open: 10,
        total_overdue: 3,
        total_paid_this_month: 5,
        total_upcoming: 2,
        recent_activity: [
          {
            id: 1,
            action: 'email_sent',
            created_at: '2024-01-15T10:00:00Z',
            metadata: {
              invoice_number: 'INV-2024-001',
              client_name: 'John & Jane Doe',
              amount: '1,500.50',
              currency: '€',
            },
          },
        ],
        overdue_invoices: [
          {
            id: 1,
            invoice_number: 'INV-2024-001',
            client: { name: 'John & Jane Doe' },
            amount: '1,500.50',
            currency: '€',
            due_date: '2024-01-01',
          },
        ],
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await dashboardService.fetchDashboardSummary()

    expect(result.data.recent_activity[0].metadata.client_name).toBe('John & Jane Doe')
    expect(result.data.recent_activity[0].metadata.currency).toBe('€')
    expect(result.data.overdue_invoices[0].client.name).toBe('John & Jane Doe')
    expect(result.data.overdue_invoices[0].currency).toBe('€')
  })

  it('handles different activity types', async () => {
    const mockResponse = {
      data: {
        total_open: 10,
        total_overdue: 3,
        total_paid_this_month: 5,
        total_upcoming: 2,
        recent_activity: [
          {
            id: 1,
            action: 'email_sent',
            created_at: '2024-01-15T10:00:00Z',
            metadata: {
              invoice_number: 'INV-001',
            },
          },
          {
            id: 2,
            action: 'email_failed',
            created_at: '2024-01-15T09:30:00Z',
            metadata: {
              invoice_number: 'INV-002',
              error: 'SMTP timeout',
            },
          },
          {
            id: 3,
            action: 'invoice_paid',
            created_at: '2024-01-14T15:30:00Z',
            metadata: {
              invoice_number: 'INV-003',
            },
          },
          {
            id: 4,
            action: 'import_success',
            created_at: '2024-01-14T14:00:00Z',
            metadata: {
              imported_invoices: 5,
              imported_clients: 3,
            },
          },
        ],
        overdue_invoices: [],
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await dashboardService.fetchDashboardSummary()

    expect(result.data.recent_activity).toHaveLength(4)
    expect(result.data.recent_activity[0].action).toBe('email_sent')
    expect(result.data.recent_activity[1].action).toBe('email_failed')
    expect(result.data.recent_activity[2].action).toBe('invoice_paid')
    expect(result.data.recent_activity[3].action).toBe('import_success')
  })

  it('handles different currencies', async () => {
    const mockResponse = {
      data: {
        total_open: 10,
        total_overdue: 3,
        total_paid_this_month: 5,
        total_upcoming: 2,
        recent_activity: [],
        overdue_invoices: [
          {
            id: 1,
            invoice_number: 'INV-001',
            client: { name: 'John Doe' },
            amount: '1000.00',
            currency: 'EUR',
            due_date: '2024-01-01',
          },
          {
            id: 2,
            invoice_number: 'INV-002',
            client: { name: 'Jane Smith' },
            amount: '2000.00',
            currency: 'USD',
            due_date: '2024-01-05',
          },
          {
            id: 3,
            invoice_number: 'INV-003',
            client: { name: 'Bob Johnson' },
            amount: '1500.00',
            currency: 'GBP',
            due_date: '2024-01-10',
          },
        ],
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await dashboardService.fetchDashboardSummary()

    expect(result.data.overdue_invoices).toHaveLength(3)
    expect(result.data.overdue_invoices[0].currency).toBe('EUR')
    expect(result.data.overdue_invoices[1].currency).toBe('USD')
    expect(result.data.overdue_invoices[2].currency).toBe('GBP')
  })

  it('handles different date formats', async () => {
    const mockResponse = {
      data: {
        total_open: 10,
        total_overdue: 3,
        total_paid_this_month: 5,
        total_upcoming: 2,
        recent_activity: [
          {
            id: 1,
            action: 'email_sent',
            created_at: '2024-01-15T10:00:00Z',
            metadata: {
              invoice_number: 'INV-001',
            },
          },
          {
            id: 2,
            action: 'invoice_paid',
            created_at: '2024-01-14T15:30:00Z',
            metadata: {
              invoice_number: 'INV-002',
            },
          },
        ],
        overdue_invoices: [
          {
            id: 1,
            invoice_number: 'INV-001',
            client: { name: 'John Doe' },
            amount: '1000.00',
            currency: 'EUR',
            due_date: '2024-01-01',
          },
        ],
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await dashboardService.fetchDashboardSummary()

    expect(result.data.recent_activity[0].created_at).toBe('2024-01-15T10:00:00Z')
    expect(result.data.recent_activity[1].created_at).toBe('2024-01-14T15:30:00Z')
    expect(result.data.overdue_invoices[0].due_date).toBe('2024-01-01')
  })
})
