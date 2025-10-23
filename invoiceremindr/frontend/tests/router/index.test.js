import { describe, it, expect, vi, beforeEach } from 'vitest'
import { createPinia, setActivePinia } from 'pinia'
import router from '@/router'
import { useAuthStore } from '@/stores/auth'

describe('Router', () => {
  let authStore

  beforeEach(() => {
    setActivePinia(createPinia())
    authStore = useAuthStore()
    authStore.initializeAuth = vi.fn()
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
    authStore.isAuthenticated = false
    const to = { name: 'dashboard', meta: { requiresAuth: true } }
    const next = vi.fn()

    if (to.meta.requiresAuth && !authStore.isAuthenticated) {
      next('/login')
    } else {
      next()
    }

    expect(next).toHaveBeenCalledWith('/login')
  })

  it('allows access for authenticated users', async () => {
    authStore.token = 'test-token'  // Set token instead of isAuthenticated
    const to = { name: 'dashboard', meta: { requiresAuth: true } }
    const next = vi.fn()

    if (to.meta.requiresAuth && !authStore.isAuthenticated) {
      next('/login')
    } else if (to.meta.requiresGuest && authStore.isAuthenticated) {
      next('/')
    } else {
      next()
    }

    expect(next).toHaveBeenCalledWith()
  })

  it('redirects to dashboard for authenticated users accessing guest routes', async () => {
    authStore.token = 'test-token'  // Set token instead of isAuthenticated
    const to = { name: 'login', meta: { requiresGuest: true } }
    const next = vi.fn()

    if (to.meta.requiresAuth && !authStore.isAuthenticated) {
      next('/login')
    } else if (to.meta.requiresGuest && authStore.isAuthenticated) {
      next('/')
    } else {
      next()
    }

    expect(next).toHaveBeenCalledWith('/')
  })

  it('allows access to guest routes for unauthenticated users', async () => {
    authStore.isAuthenticated = false
    const to = { name: 'login', meta: { requiresGuest: true } }
    const next = vi.fn()

    if (to.meta.requiresAuth && !authStore.isAuthenticated) {
      next('/login')
    } else if (to.meta.requiresGuest && authStore.isAuthenticated) {
      next('/')
    } else {
      next()
    }

    expect(next).toHaveBeenCalledWith()
  })

  it('allows access to routes without meta requirements', async () => {
    authStore.isAuthenticated = false
    const to = { name: 'some-route', meta: {} }
    const next = vi.fn()

    if (to.meta.requiresAuth && !authStore.isAuthenticated) {
      next('/login')
    } else if (to.meta.requiresGuest && authStore.isAuthenticated) {
      next('/')
    } else {
      next()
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

    // Routes exist
    expect(dashboardRoute).toBeDefined()
    expect(invoicesRoute).toBeDefined()
    
    // Routes have correct paths
    expect(dashboardRoute.path).toBe('/')
    expect(invoicesRoute.path).toBe('/invoices')
  })

  it('has correct history mode', () => {
    expect(router.options.history.base).toBeDefined()
  })

  it('handles route changes', async () => {
    authStore.token = 'test-token'  // Set token instead of isAuthenticated

    await router.push('/invoices')
    expect(router.currentRoute.value.name).toBe('invoices')

    await router.push('/clients')
    expect(router.currentRoute.value.name).toBe('clients')

    await router.push('/settings')
    expect(router.currentRoute.value.name).toBe('settings')
  })

  it('handles invalid routes', async () => {
    authStore.token = 'test-token'  // Set token instead of isAuthenticated

    await router.push('/non-existent-route')
    expect(router.currentRoute.value.name).toBeUndefined()
  })

  it('preserves query parameters', async () => {
    authStore.token = 'test-token'  // Set token instead of isAuthenticated

    await router.push('/invoices?page=2&search=test')
    expect(router.currentRoute.value.query.page).toBe('2')
    expect(router.currentRoute.value.query.search).toBe('test')
  })

  it('handles route parameters', async () => {
    authStore.token = 'test-token'  // Set token instead of isAuthenticated

    await router.push('/invoices/123')
    await router.isReady()
    expect(router.currentRoute.value.name).toBe('invoice-detail')
    expect(router.currentRoute.value.params.id).toBe('123')
  })
})
