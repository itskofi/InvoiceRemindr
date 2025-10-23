import { describe, it, expect, vi, beforeEach } from 'vitest'
import { setActivePinia, createPinia } from 'pinia'
import { useAuthStore } from '@/stores/auth'
import authService from '@/services/authService'

// Mock the auth service
vi.mock('@/services/authService')
vi.mock('@/router', () => ({
  default: {
    push: vi.fn(),
  },
}))

describe('Auth Store', () => {
  beforeEach(() => {
    setActivePinia(createPinia())
    vi.clearAllMocks()
    localStorage.clear()
  })

  it('initializes with default state', () => {
    const store = useAuthStore()
    
    expect(store.user).toBeNull()
    expect(store.token).toBeNull()
    expect(store.isAuthenticated).toBe(false)
  })

  it('initializes with token from localStorage', () => {
    localStorage.setItem('authToken', 'test-token')
    
    const store = useAuthStore()
    
    expect(store.token).toBe('test-token')
    expect(store.isAuthenticated).toBe(true)
  })

  it('login updates state and stores token', async () => {
    const mockUser = { id: 1, name: 'John Doe', email: 'john@example.com' }
    const mockToken = 'test-token'
    
    authService.login.mockResolvedValue({
      data: {
        user: mockUser,
        token: mockToken,
      },
    })

    const store = useAuthStore()
    await store.login({ email: 'john@example.com', password: 'password' })

    expect(store.user).toEqual(mockUser)
    expect(store.token).toBe(mockToken)
    expect(store.isAuthenticated).toBe(true)
    expect(localStorage.getItem('authToken')).toBe(mockToken)
  })

  it('login handles errors', async () => {
    authService.login.mockRejectedValue(new Error('Invalid credentials'))

    const store = useAuthStore()
    
    await expect(store.login({ email: 'john@example.com', password: 'wrong' }))
      .rejects.toThrow('Invalid credentials')

    expect(store.user).toBeNull()
    expect(store.token).toBeNull()
    expect(store.isAuthenticated).toBe(false)
    expect(localStorage.getItem('authToken')).toBeNull()
  })

  it('register updates state and stores token', async () => {
    const mockUser = { id: 1, name: 'John Doe', email: 'john@example.com' }
    const mockToken = 'test-token'
    
    authService.register.mockResolvedValue({
      data: {
        user: mockUser,
        token: mockToken,
      },
    })

    const store = useAuthStore()
    await store.register({
      name: 'John Doe',
      email: 'john@example.com',
      password: 'password',
      password_confirmation: 'password',
    })

    expect(store.user).toEqual(mockUser)
    expect(store.token).toBe(mockToken)
    expect(store.isAuthenticated).toBe(true)
    expect(localStorage.getItem('authToken')).toBe(mockToken)
  })

  it('logout clears state and removes token', async () => {
    authService.logout.mockResolvedValue({})

    const store = useAuthStore()
    store.user = { id: 1, name: 'John Doe' }
    store.token = 'test-token'
    store.isAuthenticated = true
    localStorage.setItem('authToken', 'test-token')

    await store.logout()

    expect(store.user).toBeNull()
    expect(store.token).toBeNull()
    expect(store.isAuthenticated).toBe(false)
    expect(localStorage.getItem('authToken')).toBeNull()
  })

  it('logout handles errors gracefully', async () => {
    authService.logout.mockRejectedValue(new Error('Network error'))

    const store = useAuthStore()
    store.user = { id: 1, name: 'John Doe' }
    store.token = 'test-token'
    store.isAuthenticated = true

    await store.logout()

    // Should still clear state even if logout fails
    expect(store.user).toBeNull()
    expect(store.token).toBeNull()
    expect(store.isAuthenticated).toBe(false)
  })

  it('initializeAuth fetches user data if token exists', async () => {
    const mockUser = { id: 1, name: 'John Doe', email: 'john@example.com' }
    
    authService.getUser.mockResolvedValue({
      data: mockUser,
    })

    const store = useAuthStore()
    store.token = 'test-token'
    
    await store.initializeAuth()

    expect(store.user).toEqual(mockUser)
    expect(store.isAuthenticated).toBe(true)
  })

  it('initializeAuth logs out if token is invalid', async () => {
    authService.getUser.mockRejectedValue(new Error('Invalid token'))

    const store = useAuthStore()
    store.token = 'invalid-token'
    
    const logoutSpy = vi.spyOn(store, 'logout')
    
    await store.initializeAuth()

    expect(logoutSpy).toHaveBeenCalled()
  })

  it('initializeAuth does nothing if no token', async () => {
    const store = useAuthStore()
    store.token = null
    
    const logoutSpy = vi.spyOn(store, 'logout')
    
    await store.initializeAuth()

    expect(logoutSpy).not.toHaveBeenCalled()
  })
})
