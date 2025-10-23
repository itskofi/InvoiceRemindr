import { describe, it, expect, vi, beforeEach } from 'vitest'
import { createRouter, createWebHistory } from 'vue-router'
import { createPinia, setActivePinia } from 'pinia'
import router from '@/router'
import { useAuthStore } from '@/stores/auth'

// Mock the auth store
vi.mock('@/stores/auth')

describe('Router', () => {
  beforeEach(() => {
    setActivePinia(createPinia())
    vi.clearAllMocks()
  })

  it('has all required routes', () => {
    const routes = router.getRoutes()
    const routeNames = routes.map(route => route.name)

    expect(routeNames).toContain('login')
    expect(routeNames).toContain('register')
    expect(routeNames).toContain('dashboard')
    expect(routeNames).toContain('invoices')
    expect(routeNames).toContain('invoice-new')
    expect(routeNames).toContain('invoice-detail')
    expect(routeNames).toContain('clients')
    expect(routeNames).toContain('client-new')
    expect(routeNames).toContain('import')
    expect(routeNames).toContain('reminder-schedules')
    expect(routeNames).toContain('email-templates')
    expect(routeNames).toContain('settings')
  })

  it('has correct route paths', () => {
    const routes = router.getRoutes()
    const routeMap = new Map(routes.map(route => [route.name, route.path]))

    expect(routeMap.get('login')).toBe('/login')
    expect(routeMap.get('register')).toBe('/register')
    expect(routeMap.get('dashboard')).toBe('/')
    expect(routeMap.get('invoices')).toBe('/invoices')
    expect(routeMap.get('invoice-new')).toBe('/invoices/new')
    expect(routeMap.get('invoice-detail')).toBe('/invoices/:id')
    expect(routeMap.get('clients')).toBe('/clients')
    expect(routeMap.get('client-new')).toBe('/clients/new')
    expect(routeMap.get('import')).toBe('/import')
    expect(routeMap.get('reminder-schedules')).toBe('/reminder-schedules')
    expect(routeMap.get('email-templates')).toBe('/email-templates')
    expect(routeMap.get('settings')).toBe('/settings')
  })

  it('has correct route meta', () => {
    const routes = router.getRoutes()
    const loginRoute = routes.find(route => route.name === 'login')
    const dashboardRoute = routes.find(route => route.name === 'dashboard')

    expect(loginRoute.meta.requiresGuest).toBe(true)
    expect(dashboardRoute.meta.requiresAuth).toBe(true)
  })

  it('redirects to login for unauthenticated users', async () => {
    const mockAuthStore = {
      isAuthenticated: false,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    const to = { name: 'dashboard', meta: { requiresAuth: true } }
    const from = { name: 'login' }
    const next = vi.fn()

    // Mock the navigation guard
    const guard = router.beforeEach
    if (guard) {
      await guard(to, from, next)
    }

    expect(next).toHaveBeenCalledWith('/login')
  })

  it('allows access for authenticated users', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    const to = { name: 'dashboard', meta: { requiresAuth: true } }
    const from = { name: 'login' }
    const next = vi.fn()

    // Mock the navigation guard
    const guard = router.beforeEach
    if (guard) {
      await guard(to, from, next)
    }

    expect(next).toHaveBeenCalledWith()
  })

  it('redirects to dashboard for authenticated users accessing guest routes', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    const to = { name: 'login', meta: { requiresGuest: true } }
    const from = { name: 'dashboard' }
    const next = vi.fn()

    // Mock the navigation guard
    const guard = router.beforeEach
    if (guard) {
      await guard(to, from, next)
    }

    expect(next).toHaveBeenCalledWith('/')
  })

  it('allows access to guest routes for unauthenticated users', async () => {
    const mockAuthStore = {
      isAuthenticated: false,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    const to = { name: 'login', meta: { requiresGuest: true } }
    const from = { name: 'register' }
    const next = vi.fn()

    // Mock the navigation guard
    const guard = router.beforeEach
    if (guard) {
      await guard(to, from, next)
    }

    expect(next).toHaveBeenCalledWith()
  })

  it('allows access to routes without meta requirements', async () => {
    const mockAuthStore = {
      isAuthenticated: false,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    const to = { name: 'some-route' }
    const from = { name: 'other-route' }
    const next = vi.fn()

    // Mock the navigation guard
    const guard = router.beforeEach
    if (guard) {
      await guard(to, from, next)
    }

    expect(next).toHaveBeenCalledWith()
  })

  it('handles dynamic routes with parameters', () => {
    const routes = router.getRoutes()
    const invoiceDetailRoute = routes.find(route => route.name === 'invoice-detail')

    expect(invoiceDetailRoute.path).toBe('/invoices/:id')
    expect(invoiceDetailRoute.meta.requiresAuth).toBe(true)
  })

  it('has lazy-loaded components', () => {
    const routes = router.getRoutes()
    const dashboardRoute = routes.find(route => route.name === 'dashboard')
    const invoicesRoute = routes.find(route => route.name === 'invoices')

    expect(typeof dashboardRoute.component).toBe('function')
    expect(typeof invoicesRoute.component).toBe('function')
  })

  it('has correct history mode', () => {
    expect(router.history.base).toBe(import.meta.env.BASE_URL)
  })

  it('handles route changes', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    // Test navigation to different routes
    await router.push('/invoices')
    expect(router.currentRoute.value.name).toBe('invoices')

    await router.push('/clients')
    expect(router.currentRoute.value.name).toBe('clients')

    await router.push('/settings')
    expect(router.currentRoute.value.name).toBe('settings')
  })

  it('handles invalid routes', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    // Test navigation to non-existent route
    await router.push('/non-existent-route')
    expect(router.currentRoute.value.name).toBeUndefined()
  })

  it('preserves query parameters', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    await router.push('/invoices?page=2&search=test')
    expect(router.currentRoute.value.query.page).toBe('2')
    expect(router.currentRoute.value.query.search).toBe('test')
  })

  it('handles route parameters', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    await router.push('/invoices/123')
    expect(router.currentRoute.value.name).toBe('invoice-detail')
    expect(router.currentRoute.value.params.id).toBe('123')
  })
})
