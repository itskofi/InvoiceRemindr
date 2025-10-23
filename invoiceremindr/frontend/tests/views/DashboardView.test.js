import { describe, it, expect, vi, beforeEach } from 'vitest'
import { mount } from '@vue/test-utils'
import { createPinia, setActivePinia } from 'pinia'
import DashboardView from '@/views/DashboardView.vue'
import dashboardService from '@/services/dashboardService'

// Mock the dashboard service
vi.mock('@/services/dashboardService')

describe('DashboardView', () => {
  beforeEach(() => {
    setActivePinia(createPinia())
    vi.clearAllMocks()
  })

  it('renders dashboard stats cards', async () => {
    const mockStats = {
      total_open: 10,
      total_overdue: 3,
      total_paid_this_month: 5,
      total_upcoming: 2,
    }

    dashboardService.fetchDashboardSummary.mockResolvedValue({ data: mockStats })

    const wrapper = mount(DashboardView)
    
    // Wait for data to load
    await wrapper.vm.$nextTick()

    expect(wrapper.text()).toContain('10')
    expect(wrapper.text()).toContain('3')
    expect(wrapper.text()).toContain('5')
    expect(wrapper.text()).toContain('2')
  })

  it('shows loading state initially', () => {
    const wrapper = mount(DashboardView)
    
    expect(wrapper.find('[data-testid="loading"]').exists()).toBe(true)
  })

  it('shows error state when data fetch fails', async () => {
    const errorMessage = 'Failed to fetch dashboard data'
    dashboardService.fetchDashboardSummary.mockRejectedValue(new Error(errorMessage))

    const wrapper = mount(DashboardView)
    
    await wrapper.vm.$nextTick()

    expect(wrapper.text()).toContain(errorMessage)
    expect(wrapper.find('[data-testid="error"]').exists()).toBe(true)
  })

  it('renders recent activity list', async () => {
    const mockActivity = [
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

    dashboardService.fetchDashboardSummary.mockResolvedValue({
      data: {
        total_open: 0,
        total_overdue: 0,
        total_paid_this_month: 0,
        total_upcoming: 0,
        recent_activity: mockActivity,
      },
    })

    const wrapper = mount(DashboardView)
    
    await wrapper.vm.$nextTick()

    expect(wrapper.text()).toContain('INV-001')
    expect(wrapper.text()).toContain('INV-002')
  })

  it('renders overdue invoices list', async () => {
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
        total_open: 0,
        total_overdue: 0,
        total_paid_this_month: 0,
        total_upcoming: 0,
        overdue_invoices: mockOverdueInvoices,
      },
    })

    const wrapper = mount(DashboardView)
    
    await wrapper.vm.$nextTick()

    expect(wrapper.text()).toContain('INV-001')
    expect(wrapper.text()).toContain('John Doe')
    expect(wrapper.text()).toContain('1,000.00 EUR')
  })

  it('shows empty state when no data', async () => {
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

    const wrapper = mount(DashboardView)
    
    await wrapper.vm.$nextTick()

    expect(wrapper.text()).toContain('No invoices found')
    expect(wrapper.find('[data-testid="empty-state"]').exists()).toBe(true)
  })

  it('refreshes data when refresh button is clicked', async () => {
    dashboardService.fetchDashboardSummary.mockResolvedValue({
      data: {
        total_open: 5,
        total_overdue: 2,
        total_paid_this_month: 3,
        total_upcoming: 1,
      },
    })

    const wrapper = mount(DashboardView)
    
    await wrapper.vm.$nextTick()

    // Click refresh button
    const refreshButton = wrapper.find('[data-testid="refresh-button"]')
    await refreshButton.trigger('click')

    expect(dashboardService.fetchDashboardSummary).toHaveBeenCalledTimes(2)
  })

  it('formats currency correctly', async () => {
    const mockStats = {
      total_open: 0,
      total_overdue: 0,
      total_paid_this_month: 0,
      total_upcoming: 0,
      overdue_invoices: [
        {
          id: 1,
          invoice_number: 'INV-001',
          client: { name: 'John Doe' },
          amount: '1500.50',
          currency: 'EUR',
          due_date: '2024-01-01',
        },
      ],
    }

    dashboardService.fetchDashboardSummary.mockResolvedValue({ data: mockStats })

    const wrapper = mount(DashboardView)
    
    await wrapper.vm.$nextTick()

    expect(wrapper.text()).toContain('1,500.50 EUR')
  })

  it('formats dates correctly', async () => {
    const mockStats = {
      total_open: 0,
      total_overdue: 0,
      total_paid_this_month: 0,
      total_upcoming: 0,
      recent_activity: [
        {
          id: 1,
          action: 'email_sent',
          created_at: '2024-01-15T10:30:00Z',
          metadata: {
            invoice_number: 'INV-001',
          },
        },
      ],
    }

    dashboardService.fetchDashboardSummary.mockResolvedValue({ data: mockStats })

    const wrapper = mount(DashboardView)
    
    await wrapper.vm.$nextTick()

    expect(wrapper.text()).toContain('Jan 15, 2024')
  })

  it('shows quick action buttons', async () => {
    dashboardService.fetchDashboardSummary.mockResolvedValue({
      data: {
        total_open: 0,
        total_overdue: 0,
        total_paid_this_month: 0,
        total_upcoming: 0,
      },
    })

    const wrapper = mount(DashboardView)
    
    await wrapper.vm.$nextTick()

    expect(wrapper.find('[data-testid="add-invoice-button"]').exists()).toBe(true)
    expect(wrapper.find('[data-testid="import-csv-button"]').exists()).toBe(true)
  })

  it('navigates to add invoice when button is clicked', async () => {
    const mockRouter = {
      push: vi.fn(),
    }

    const wrapper = mount(DashboardView, {
      global: {
        mocks: {
          $router: mockRouter,
        },
      },
    })

    const addInvoiceButton = wrapper.find('[data-testid="add-invoice-button"]')
    await addInvoiceButton.trigger('click')

    expect(mockRouter.push).toHaveBeenCalledWith('/invoices/new')
  })

  it('navigates to import when button is clicked', async () => {
    const mockRouter = {
      push: vi.fn(),
    }

    const wrapper = mount(DashboardView, {
      global: {
        mocks: {
          $router: mockRouter,
        },
      },
    })

    const importButton = wrapper.find('[data-testid="import-csv-button"]')
    await importButton.trigger('click')

    expect(mockRouter.push).toHaveBeenCalledWith('/import')
  })
})
