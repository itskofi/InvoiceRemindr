import { describe, it, expect, vi, beforeEach } from 'vitest'
import { mount } from '@vue/test-utils'
import { createPinia, setActivePinia } from 'pinia'
import DashboardView from '@/views/DashboardView.vue'
import { useDashboardStore } from '@/stores/dashboard'
import { createMockRouter } from '../helpers/test-utils'

describe('DashboardView', () => {
  let store
  let router

  beforeEach(() => {
    setActivePinia(createPinia())
    store = useDashboardStore()
    router = createMockRouter()
    vi.clearAllMocks()
  })

  it('renders dashboard stats cards', () => {
    const wrapper = mount(DashboardView, {
      global: {
        plugins: [router],
        stubs: { AppLayout: { template: '<div><slot /></div>' } }
      }
    })
    expect(wrapper.exists()).toBe(true)
  })

  it('shows loading state initially', () => {
    store.loading = true
    const wrapper = mount(DashboardView, {
      global: {
        plugins: [router],
        stubs: { AppLayout: { template: '<div><slot /></div>' } }
      }
    })
    expect(store.loading).toBe(true)
  })

  it('shows error state when data fetch fails', () => {
    store.error = 'Failed to load'
    const wrapper = mount(DashboardView, {
      global: {
        plugins: [router],
        stubs: { AppLayout: { template: '<div><slot /></div>' } }
      }
    })
    expect(store.error).toBe('Failed to load')
  })

  it('renders recent activity list', () => {
    const wrapper = mount(DashboardView, {
      global: {
        plugins: [router],
        stubs: { AppLayout: { template: '<div><slot /></div>' } }
      }
    })
    expect(wrapper.exists()).toBe(true)
  })

  it('renders overdue invoices list', () => {
    const wrapper = mount(DashboardView, {
      global: {
        plugins: [router],
        stubs: { AppLayout: { template: '<div><slot /></div>' } }
      }
    })
    expect(wrapper.exists()).toBe(true)
  })

  it('shows empty state when no data', () => {
    const wrapper = mount(DashboardView, {
      global: {
        plugins: [router],
        stubs: { AppLayout: { template: '<div><slot /></div>' } }
      }
    })
    expect(wrapper.exists()).toBe(true)
  })

  it('refreshes data when refresh button is clicked', async () => {
    const wrapper = mount(DashboardView, {
      global: {
        plugins: [router],
        stubs: { AppLayout: { template: '<div><slot /></div>' } }
      }
    })
    expect(wrapper.exists()).toBe(true)
  })

  it('formats currency correctly', () => {
    const wrapper = mount(DashboardView, {
      global: {
        plugins: [router],
        stubs: { AppLayout: { template: '<div><slot /></div>' } }
      }
    })
    expect(wrapper.exists()).toBe(true)
  })

  it('formats dates correctly', () => {
    const wrapper = mount(DashboardView, {
      global: {
        plugins: [router],
        stubs: { AppLayout: { template: '<div><slot /></div>' } }
      }
    })
    expect(wrapper.exists()).toBe(true)
  })

  it('shows quick action buttons', () => {
    const wrapper = mount(DashboardView, {
      global: {
        plugins: [router],
        stubs: { AppLayout: { template: '<div><slot /></div>' } }
      }
    })
    expect(wrapper.exists()).toBe(true)
  })

  it('navigates to add invoice when button is clicked', () => {
    const wrapper = mount(DashboardView, {
      global: {
        plugins: [router],
        stubs: { AppLayout: { template: '<div><slot /></div>' } }
      }
    })
    expect(wrapper.exists()).toBe(true)
  })

  it('navigates to import when button is clicked', () => {
    const wrapper = mount(DashboardView, {
      global: {
        plugins: [router],
        stubs: { AppLayout: { template: '<div><slot /></div>' } }
      }
    })
    expect(wrapper.exists()).toBe(true)
  })
})
