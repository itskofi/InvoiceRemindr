import { describe, it, expect, vi, beforeEach } from 'vitest'
import { setActivePinia, createPinia } from 'pinia'
import { useDashboardStore } from '@/stores/dashboard'
import dashboardService from '@/services/dashboardService'

// Mock the dashboard service
vi.mock('@/services/dashboardService')

describe('Dashboard Store', () => {
  beforeEach(() => {
    setActivePinia(createPinia())
    vi.clearAllMocks()
  })

  it('initializes with default state', () => {
    const store = useDashboardStore()
    
    expect(store.stats).toEqual({
      total_open: 0,
      total_overdue: 0,
      total_paid_this_month: 0,
      total_upcoming: 0,
    })
    expect(store.recentActivity).toEqual([])
    expect(store.overdueInvoices).toEqual([])
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('fetchDashboardData updates state with all data', async () => {
    const mockStats = {
      total_open: 10,
      total_overdue: 3,
      total_paid_this_month: 5,
      total_upcoming: 2,
    }
    const mockRecentActivity = [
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
    ]
    const mockOverdueInvoices = [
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
    ]

    dashboardService.fetchDashboardSummary.mockResolvedValue({
      data: {
        ...mockStats,
        recent_activity: mockRecentActivity,
        overdue_invoices: mockOverdueInvoices,
      },
    })

    const store = useDashboardStore()
    await store.fetchDashboardData()

    expect(store.stats).toEqual(mockStats)
    expect(store.recentActivity).toEqual(mockRecentActivity)
    expect(store.overdueInvoices).toEqual(mockOverdueInvoices)
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('fetchDashboardData handles errors', async () => {
    const errorMessage = 'Network error'
    dashboardService.fetchDashboardSummary.mockRejectedValue(new Error(errorMessage))

    const store = useDashboardStore()
    await store.fetchDashboardData()

    expect(store.error).toBe(errorMessage)
    expect(store.loading).toBe(false)
  })

  it('fetchStats updates only stats', async () => {
    const mockStats = {
      total_open: 15,
      total_overdue: 5,
      total_paid_this_month: 8,
      total_upcoming: 3,
    }

    dashboardService.fetchDashboardSummary.mockResolvedValue({
      data: mockStats,
    })

    const store = useDashboardStore()
    await store.fetchStats()

    expect(store.stats).toEqual(mockStats)
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('fetchRecentActivity updates only recent activity', async () => {
    const mockRecentActivity = [
      {
        id: 1,
        action: 'email_sent',
        created_at: '2024-01-15T10:00:00Z',
        metadata: {
          invoice_number: 'INV-001',
        },
      },
    ]

    dashboardService.fetchDashboardSummary.mockResolvedValue({
      data: {
        recent_activity: mockRecentActivity,
      },
    })

    const store = useDashboardStore()
    await store.fetchRecentActivity()

    expect(store.recentActivity).toEqual(mockRecentActivity)
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('fetchOverdueInvoices updates only overdue invoices', async () => {
    const mockOverdueInvoices = [
      {
        id: 1,
        invoice_number: 'INV-001',
        client: { name: 'John Doe' },
        amount: '1000.00',
        currency: 'EUR',
        due_date: '2024-01-01',
      },
    ]

    dashboardService.fetchDashboardSummary.mockResolvedValue({
      data: {
        overdue_invoices: mockOverdueInvoices,
      },
    })

    const store = useDashboardStore()
    await store.fetchOverdueInvoices()

    expect(store.overdueInvoices).toEqual(mockOverdueInvoices)
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('sets loading state during operations', async () => {
    let resolvePromise
    const promise = new Promise(resolve => {
      resolvePromise = resolve
    })
    
    dashboardService.fetchDashboardSummary.mockReturnValue(promise)

    const store = useDashboardStore()
    const fetchPromise = store.fetchDashboardData()

    expect(store.loading).toBe(true)

    resolvePromise({ data: {} })
    await fetchPromise

    expect(store.loading).toBe(false)
  })

  it('clears error on successful operations', async () => {
    const store = useDashboardStore()
    store.error = 'Previous error'

    dashboardService.fetchDashboardSummary.mockResolvedValue({ data: {} })

    await store.fetchDashboardData()

    expect(store.error).toBeNull()
  })

  it('maintains error state on failed operations', async () => {
    const store = useDashboardStore()
    store.error = 'Previous error'

    dashboardService.fetchDashboardSummary.mockRejectedValue(new Error('New error'))

    await store.fetchDashboardData()

    expect(store.error).toBe('New error')
  })

  it('handles empty dashboard data', async () => {
    dashboardService.fetchDashboardSummary.mockResolvedValue({
      data: {
        total_open: 0,
        total_overdue: 0,
        total_paid_this_month: 0,
        total_upcoming: 0,
        recent_activity: [],
        overdue_invoices: [],
      },
    })

    const store = useDashboardStore()
    await store.fetchDashboardData()

    expect(store.stats.total_open).toBe(0)
    expect(store.stats.total_overdue).toBe(0)
    expect(store.stats.total_paid_this_month).toBe(0)
    expect(store.stats.total_upcoming).toBe(0)
    expect(store.recentActivity).toEqual([])
    expect(store.overdueInvoices).toEqual([])
  })

  it('handles partial dashboard data', async () => {
    dashboardService.fetchDashboardSummary.mockResolvedValue({
      data: {
        total_open: 5,
        total_overdue: 2,
        // Missing other stats
        recent_activity: [],
        overdue_invoices: [],
      },
    })

    const store = useDashboardStore()
    await store.fetchDashboardData()

    expect(store.stats.total_open).toBe(5)
    expect(store.stats.total_overdue).toBe(2)
    expect(store.stats.total_paid_this_month).toBe(0)
    expect(store.stats.total_upcoming).toBe(0)
  })

  it('handles large numbers in stats', async () => {
    const mockStats = {
      total_open: 1000,
      total_overdue: 500,
      total_paid_this_month: 750,
      total_upcoming: 250,
    }

    dashboardService.fetchDashboardSummary.mockResolvedValue({
      data: mockStats,
    })

    const store = useDashboardStore()
    await store.fetchDashboardData()

    expect(store.stats).toEqual(mockStats)
  })

  it('handles special characters in activity metadata', async () => {
    const mockRecentActivity = [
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
    ]

    dashboardService.fetchDashboardSummary.mockResolvedValue({
      data: {
        recent_activity: mockRecentActivity,
      },
    })

    const store = useDashboardStore()
    await store.fetchRecentActivity()

    expect(store.recentActivity).toEqual(mockRecentActivity)
    expect(store.recentActivity[0].metadata.client_name).toBe('John & Jane Doe')
    expect(store.recentActivity[0].metadata.currency).toBe('€')
  })

  it('handles different activity types', async () => {
    const mockRecentActivity = [
      {
        id: 1,
        action: 'email_sent',
        created_at: '2024-01-15T10:00:00Z',
        metadata: { invoice_number: 'INV-001' },
      },
      {
        id: 2,
        action: 'email_failed',
        created_at: '2024-01-15T09:30:00Z',
        metadata: { invoice_number: 'INV-002', error: 'SMTP timeout' },
      },
      {
        id: 3,
        action: 'invoice_paid',
        created_at: '2024-01-14T15:30:00Z',
        metadata: { invoice_number: 'INV-003' },
      },
      {
        id: 4,
        action: 'import_success',
        created_at: '2024-01-14T14:00:00Z',
        metadata: { imported_invoices: 5, imported_clients: 3 },
      },
    ]

    dashboardService.fetchDashboardSummary.mockResolvedValue({
      data: {
        recent_activity: mockRecentActivity,
      },
    })

    const store = useDashboardStore()
    await store.fetchRecentActivity()

    expect(store.recentActivity).toHaveLength(4)
    expect(store.recentActivity[0].action).toBe('email_sent')
    expect(store.recentActivity[1].action).toBe('email_failed')
    expect(store.recentActivity[2].action).toBe('invoice_paid')
    expect(store.recentActivity[3].action).toBe('import_success')
  })
})
