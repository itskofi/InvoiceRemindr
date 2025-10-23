import { describe, it, expect, vi, beforeEach } from 'vitest'
import { createRouter, createWebHistory } from 'vue-router'
import { createPinia, setActivePinia } from 'pinia'
import { useAuthStore } from '@/stores/auth'

// Mock the auth store
vi.mock('@/stores/auth')

describe('Navigation Guards', () => {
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
          path: '/dashboard',
          name: 'dashboard',
          component: { template: '<div>Dashboard</div>' },
          meta: { requiresAuth: true }
        },
        {
          path: '/public',
          name: 'public',
          component: { template: '<div>Public</div>' }
        }
      ]
    })
  })

  it('allows access to public routes for unauthenticated users', async () => {
    const mockAuthStore = {
      isAuthenticated: false,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    await router.push('/public')
    expect(router.currentRoute.value.name).toBe('public')
  })

  it('allows access to guest routes for unauthenticated users', async () => {
    const mockAuthStore = {
      isAuthenticated: false,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    await router.push('/login')
    expect(router.currentRoute.value.name).toBe('login')
  })

  it('redirects authenticated users from guest routes to dashboard', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    const next = vi.fn()
    const to = { name: 'login', meta: { requiresGuest: true } }
    const from = { name: 'dashboard' }

    // Mock the navigation guard
    const guard = router.beforeEach
    if (guard) {
      await guard(to, from, next)
    }

    expect(next).toHaveBeenCalledWith('/dashboard')
  })

  it('allows access to protected routes for authenticated users', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    await router.push('/dashboard')
    expect(router.currentRoute.value.name).toBe('dashboard')
  })

  it('redirects unauthenticated users from protected routes to login', async () => {
    const mockAuthStore = {
      isAuthenticated: false,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    const next = vi.fn()
    const to = { name: 'dashboard', meta: { requiresAuth: true } }
    const from = { name: 'login' }

    // Mock the navigation guard
    const guard = router.beforeEach
    if (guard) {
      await guard(to, from, next)
    }

    expect(next).toHaveBeenCalledWith('/login')
  })

  it('allows access to routes without meta requirements', async () => {
    const mockAuthStore = {
      isAuthenticated: false,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    const next = vi.fn()
    const to = { name: 'public' }
    const from = { name: 'login' }

    // Mock the navigation guard
    const guard = router.beforeEach
    if (guard) {
      await guard(to, from, next)
    }

    expect(next).toHaveBeenCalledWith()
  })

  it('handles route changes with query parameters', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    await router.push('/dashboard?tab=invoices&page=2')
    expect(router.currentRoute.value.name).toBe('dashboard')
    expect(router.currentRoute.value.query.tab).toBe('invoices')
    expect(router.currentRoute.value.query.page).toBe('2')
  })

  it('handles route changes with hash fragments', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    await router.push('/dashboard#section1')
    expect(router.currentRoute.value.name).toBe('dashboard')
    expect(router.currentRoute.value.hash).toBe('#section1')
  })

  it('handles route changes with parameters', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    // Add a route with parameters
    router.addRoute({
      path: '/invoices/:id',
      name: 'invoice-detail',
      component: { template: '<div>Invoice Detail</div>' },
      meta: { requiresAuth: true }
    })

    await router.push('/invoices/123')
    expect(router.currentRoute.value.name).toBe('invoice-detail')
    expect(router.currentRoute.value.params.id).toBe('123')
  })

  it('handles navigation to non-existent routes', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    await router.push('/non-existent-route')
    expect(router.currentRoute.value.name).toBeUndefined()
  })

  it('handles navigation with replace option', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    await router.push('/dashboard')
    await router.replace('/login')
    expect(router.currentRoute.value.name).toBe('login')
  })

  it('handles navigation with back option', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    await router.push('/dashboard')
    await router.push('/login')
    await router.back()
    expect(router.currentRoute.value.name).toBe('dashboard')
  })

  it('handles navigation with forward option', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    await router.push('/dashboard')
    await router.push('/login')
    await router.back()
    await router.forward()
    expect(router.currentRoute.value.name).toBe('login')
  })

  it('handles navigation with go option', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    await router.push('/dashboard')
    await router.push('/login')
    await router.push('/public')
    await router.go(-2)
    expect(router.currentRoute.value.name).toBe('dashboard')
  })

  it('handles navigation with go option forward', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    await router.push('/dashboard')
    await router.push('/login')
    await router.go(-1)
    await router.go(1)
    expect(router.currentRoute.value.name).toBe('login')
  })

  it('handles navigation with go option to specific position', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    await router.push('/dashboard')
    await router.push('/login')
    await router.push('/public')
    await router.go(0)
    expect(router.currentRoute.value.name).toBe('public')
  })

  it('handles navigation with go option beyond history', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    await router.push('/dashboard')
    await router.go(100)
    expect(router.currentRoute.value.name).toBe('dashboard')
  })

  it('handles navigation with go option before history', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    await router.push('/dashboard')
    await router.go(-100)
    expect(router.currentRoute.value.name).toBe('dashboard')
  })

  it('handles navigation with go option to current position', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    await router.push('/dashboard')
    await router.go(0)
    expect(router.currentRoute.value.name).toBe('dashboard')
  })

  it('handles navigation with go option to first position', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    await router.push('/dashboard')
    await router.push('/login')
    await router.push('/public')
    await router.go(-2)
    expect(router.currentRoute.value.name).toBe('dashboard')
  })

  it('handles navigation with go option to last position', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    await router.push('/dashboard')
    await router.push('/login')
    await router.push('/public')
    await router.go(2)
    expect(router.currentRoute.value.name).toBe('public')
  })

  it('handles navigation with go option to middle position', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    await router.push('/dashboard')
    await router.push('/login')
    await router.push('/public')
    await router.go(-1)
    expect(router.currentRoute.value.name).toBe('login')
  })

  it('handles navigation with go option to next position', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    await router.push('/dashboard')
    await router.push('/login')
    await router.go(-1)
    await router.go(1)
    expect(router.currentRoute.value.name).toBe('login')
  })

  it('handles navigation with go option to previous position', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    await router.push('/dashboard')
    await router.push('/login')
    await router.go(-1)
    expect(router.currentRoute.value.name).toBe('dashboard')
  })

  it('handles navigation with go option to current position after back', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    await router.push('/dashboard')
    await router.push('/login')
    await router.back()
    await router.go(0)
    expect(router.currentRoute.value.name).toBe('dashboard')
  })

  it('handles navigation with go option to current position after forward', async () => {
    const mockAuthStore = {
      isAuthenticated: true,
    }
    useAuthStore.mockReturnValue(mockAuthStore)

    await router.push('/dashboard')
    await router.push('/login')
    await router.back()
    await router.forward()
    await router.go(0)
    expect(router.currentRoute.value.name).toBe('login')
  })
})
