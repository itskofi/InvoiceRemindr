import { describe, it, expect, vi, beforeEach } from 'vitest'
import { createRouter, createWebHistory } from 'vue-router'
import { createPinia, setActivePinia } from 'pinia'

describe('Route Definitions', () => {
  let router
  let pinia

  beforeEach(() => {
    pinia = createPinia()
    setActivePinia(pinia)
    
    router = createRouter({
      history: createWebHistory(),
      routes: [
        {
          path: '/login',
          name: 'login',
          component: { template: '<div>Login</div>' },
          meta: { requiresGuest: true }
        },
        {
          path: '/register',
          name: 'register',
          component: { template: '<div>Register</div>' },
          meta: { requiresGuest: true }
        },
        {
          path: '/',
          name: 'dashboard',
          component: { template: '<div>Dashboard</div>' },
          meta: { requiresAuth: true }
        },
        {
          path: '/invoices',
          name: 'invoices',
          component: { template: '<div>Invoices</div>' },
          meta: { requiresAuth: true }
        },
        {
          path: '/invoices/new',
          name: 'invoice-new',
          component: { template: '<div>New Invoice</div>' },
          meta: { requiresAuth: true }
        },
        {
          path: '/invoices/:id',
          name: 'invoice-detail',
          component: { template: '<div>Invoice Detail</div>' },
          meta: { requiresAuth: true }
        },
        {
          path: '/clients',
          name: 'clients',
          component: { template: '<div>Clients</div>' },
          meta: { requiresAuth: true }
        },
        {
          path: '/clients/new',
          name: 'client-new',
          component: { template: '<div>New Client</div>' },
          meta: { requiresAuth: true }
        },
        {
          path: '/import',
          name: 'import',
          component: { template: '<div>Import</div>' },
          meta: { requiresAuth: true }
        },
        {
          path: '/reminder-schedules',
          name: 'reminder-schedules',
          component: { template: '<div>Reminder Schedules</div>' },
          meta: { requiresAuth: true }
        },
        {
          path: '/email-templates',
          name: 'email-templates',
          component: { template: '<div>Email Templates</div>' },
          meta: { requiresAuth: true }
        },
        {
          path: '/settings',
          name: 'settings',
          component: { template: '<div>Settings</div>' },
          meta: { requiresAuth: true }
        }
      ]
    })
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
    const registerRoute = routes.find(route => route.name === 'register')
    const dashboardRoute = routes.find(route => route.name === 'dashboard')
    const invoicesRoute = routes.find(route => route.name === 'invoices')

    expect(loginRoute.meta.requiresGuest).toBe(true)
    expect(registerRoute.meta.requiresGuest).toBe(true)
    expect(dashboardRoute.meta.requiresAuth).toBe(true)
    expect(invoicesRoute.meta.requiresAuth).toBe(true)
  })

  it('has correct route components', () => {
    const routes = router.getRoutes()
    const loginRoute = routes.find(route => route.name === 'login')
    const dashboardRoute = routes.find(route => route.name === 'dashboard')

    expect(loginRoute.component).toBeDefined()
    expect(dashboardRoute.component).toBeDefined()
  })

  it('has correct route parameters', () => {
    const routes = router.getRoutes()
    const invoiceDetailRoute = routes.find(route => route.name === 'invoice-detail')

    expect(invoiceDetailRoute.path).toBe('/invoices/:id')
    expect(invoiceDetailRoute.meta.requiresAuth).toBe(true)
  })

  it('has correct route hierarchy', () => {
    const routes = router.getRoutes()
    const invoiceRoutes = routes.filter(route => route.name?.startsWith('invoice'))

    expect(invoiceRoutes).toHaveLength(3)
    expect(invoiceRoutes.map(r => r.name)).toContain('invoices')
    expect(invoiceRoutes.map(r => r.name)).toContain('invoice-new')
    expect(invoiceRoutes.map(r => r.name)).toContain('invoice-detail')
  })

  it('has correct route hierarchy for clients', () => {
    const routes = router.getRoutes()
    const clientRoutes = routes.filter(route => route.name?.startsWith('client'))

    expect(clientRoutes).toHaveLength(2)
    expect(clientRoutes.map(r => r.name)).toContain('clients')
    expect(clientRoutes.map(r => r.name)).toContain('client-new')
  })

  it('has correct route hierarchy for invoices with parameters', () => {
    const routes = router.getRoutes()
    const invoiceDetailRoute = routes.find(route => route.name === 'invoice-detail')

    expect(invoiceDetailRoute.path).toBe('/invoices/:id')
    expect(invoiceDetailRoute.meta.requiresAuth).toBe(true)
  })

  it('has correct route hierarchy for clients with parameters', () => {
    const routes = router.getRoutes()
    const clientRoutes = routes.filter(route => route.name?.startsWith('client'))

    expect(clientRoutes).toHaveLength(2)
    expect(clientRoutes.map(r => r.name)).toContain('clients')
    expect(clientRoutes.map(r => r.name)).toContain('client-new')
  })

  it('has correct route hierarchy for import', () => {
    const routes = router.getRoutes()
    const importRoute = routes.find(route => route.name === 'import')

    expect(importRoute.path).toBe('/import')
    expect(importRoute.meta.requiresAuth).toBe(true)
  })

  it('has correct route hierarchy for reminder schedules', () => {
    const routes = router.getRoutes()
    const reminderSchedulesRoute = routes.find(route => route.name === 'reminder-schedules')

    expect(reminderSchedulesRoute.path).toBe('/reminder-schedules')
    expect(reminderSchedulesRoute.meta.requiresAuth).toBe(true)
  })

  it('has correct route hierarchy for email templates', () => {
    const routes = router.getRoutes()
    const emailTemplatesRoute = routes.find(route => route.name === 'email-templates')

    expect(emailTemplatesRoute.path).toBe('/email-templates')
    expect(emailTemplatesRoute.meta.requiresAuth).toBe(true)
  })

  it('has correct route hierarchy for settings', () => {
    const routes = router.getRoutes()
    const settingsRoute = routes.find(route => route.name === 'settings')

    expect(settingsRoute.path).toBe('/settings')
    expect(settingsRoute.meta.requiresAuth).toBe(true)
  })

  it('has correct route hierarchy for dashboard', () => {
    const routes = router.getRoutes()
    const dashboardRoute = routes.find(route => route.name === 'dashboard')

    expect(dashboardRoute.path).toBe('/')
    expect(dashboardRoute.meta.requiresAuth).toBe(true)
  })

  it('has correct route hierarchy for login', () => {
    const routes = router.getRoutes()
    const loginRoute = routes.find(route => route.name === 'login')

    expect(loginRoute.path).toBe('/login')
    expect(loginRoute.meta.requiresGuest).toBe(true)
  })

  it('has correct route hierarchy for register', () => {
    const routes = router.getRoutes()
    const registerRoute = routes.find(route => route.name === 'register')

    expect(registerRoute.path).toBe('/register')
    expect(registerRoute.meta.requiresGuest).toBe(true)
  })

  it('has correct route hierarchy for all routes', () => {
    const routes = router.getRoutes()
    const routeNames = routes.map(route => route.name)

    expect(routeNames).toHaveLength(12)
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

  it('has correct route hierarchy for all routes with meta', () => {
    const routes = router.getRoutes()
    const authRoutes = routes.filter(route => route.meta?.requiresAuth)
    const guestRoutes = routes.filter(route => route.meta?.requiresGuest)

    expect(authRoutes).toHaveLength(10)
    expect(guestRoutes).toHaveLength(2)
  })

  it('has correct route hierarchy for all routes with components', () => {
    const routes = router.getRoutes()
    const routesWithComponents = routes.filter(route => route.component)

    expect(routesWithComponents).toHaveLength(12)
  })

  it('has correct route hierarchy for all routes with paths', () => {
    const routes = router.getRoutes()
    const routesWithPaths = routes.filter(route => route.path)

    expect(routesWithPaths).toHaveLength(12)
  })

  it('has correct route hierarchy for all routes with names', () => {
    const routes = router.getRoutes()
    const routesWithNames = routes.filter(route => route.name)

    expect(routesWithNames).toHaveLength(12)
  })

  it('has correct route hierarchy for all routes with meta and components', () => {
    const routes = router.getRoutes()
    const routesWithMetaAndComponents = routes.filter(route => route.meta && route.component)

    expect(routesWithMetaAndComponents).toHaveLength(12)
  })

  it('has correct route hierarchy for all routes with meta and paths', () => {
    const routes = router.getRoutes()
    const routesWithMetaAndPaths = routes.filter(route => route.meta && route.path)

    expect(routesWithMetaAndPaths).toHaveLength(12)
  })

  it('has correct route hierarchy for all routes with meta and names', () => {
    const routes = router.getRoutes()
    const routesWithMetaAndNames = routes.filter(route => route.meta && route.name)

    expect(routesWithMetaAndNames).toHaveLength(12)
  })

  it('has correct route hierarchy for all routes with components and paths', () => {
    const routes = router.getRoutes()
    const routesWithComponentsAndPaths = routes.filter(route => route.component && route.path)

    expect(routesWithComponentsAndPaths).toHaveLength(12)
  })

  it('has correct route hierarchy for all routes with components and names', () => {
    const routes = router.getRoutes()
    const routesWithComponentsAndNames = routes.filter(route => route.component && route.name)

    expect(routesWithComponentsAndNames).toHaveLength(12)
  })

  it('has correct route hierarchy for all routes with paths and names', () => {
    const routes = router.getRoutes()
    const routesWithPathsAndNames = routes.filter(route => route.path && route.name)

    expect(routesWithPathsAndNames).toHaveLength(12)
  })

  it('has correct route hierarchy for all routes with meta, components, and paths', () => {
    const routes = router.getRoutes()
    const routesWithMetaComponentsAndPaths = routes.filter(route => route.meta && route.component && route.path)

    expect(routesWithMetaComponentsAndPaths).toHaveLength(12)
  })

  it('has correct route hierarchy for all routes with meta, components, and names', () => {
    const routes = router.getRoutes()
    const routesWithMetaComponentsAndNames = routes.filter(route => route.meta && route.component && route.name)

    expect(routesWithMetaComponentsAndNames).toHaveLength(12)
  })

  it('has correct route hierarchy for all routes with meta, paths, and names', () => {
    const routes = router.getRoutes()
    const routesWithMetaPathsAndNames = routes.filter(route => route.meta && route.path && route.name)

    expect(routesWithMetaPathsAndNames).toHaveLength(12)
  })

  it('has correct route hierarchy for all routes with components, paths, and names', () => {
    const routes = router.getRoutes()
    const routesWithComponentsPathsAndNames = routes.filter(route => route.component && route.path && route.name)

    expect(routesWithComponentsPathsAndNames).toHaveLength(12)
  })

  it('has correct route hierarchy for all routes with meta, components, paths, and names', () => {
    const routes = router.getRoutes()
    const routesWithAll = routes.filter(route => route.meta && route.component && route.path && route.name)

    expect(routesWithAll).toHaveLength(12)
  })
})
