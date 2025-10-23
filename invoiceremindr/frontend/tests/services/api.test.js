import { describe, it, expect, vi, beforeEach } from 'vitest'
import axios from 'axios'
import api from '@/services/api'

// Mock axios
vi.mock('axios')
const mockedAxios = vi.mocked(axios)

describe('API Service', () => {
  beforeEach(() => {
    vi.clearAllMocks()
  })

  it('creates axios instance with correct base URL', () => {
    expect(mockedAxios.create).toHaveBeenCalledWith({
      baseURL: '/api',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
    })
  })

  it('adds authorization header when token exists', () => {
    const mockToken = 'test-token'
    const mockConfig = { headers: {} }
    
    // Mock the auth store
    vi.doMock('@/stores/auth', () => ({
      useAuthStore: () => ({
        token: mockToken,
      }),
    }))

    // Mock the request interceptor
    const requestInterceptor = mockedAxios.create.mock.results[0].value.interceptors.request.use
    const requestHandler = requestInterceptor.mock.calls[0][0]
    
    const result = requestHandler(mockConfig)
    
    expect(result.headers.Authorization).toBe(`Bearer ${mockToken}`)
  })

  it('does not add authorization header when no token', () => {
    const mockConfig = { headers: {} }
    
    // Mock the auth store with no token
    vi.doMock('@/stores/auth', () => ({
      useAuthStore: () => ({
        token: null,
      }),
    }))

    // Mock the request interceptor
    const requestInterceptor = mockedAxios.create.mock.results[0].value.interceptors.request.use
    const requestHandler = requestInterceptor.mock.calls[0][0]
    
    const result = requestHandler(mockConfig)
    
    expect(result.headers.Authorization).toBeUndefined()
  })

  it('handles 401 responses by logging out user', () => {
    const mockError = {
      response: {
        status: 401,
      },
    }
    
    const mockLogout = vi.fn()
    const mockPush = vi.fn()
    
    // Mock the auth store
    vi.doMock('@/stores/auth', () => ({
      useAuthStore: () => ({
        isAuthenticated: true,
        logout: mockLogout,
      }),
    }))

    // Mock the router
    vi.doMock('@/router', () => ({
      default: {
        push: mockPush,
      },
    }))

    // Mock the response interceptor
    const responseInterceptor = mockedAxios.create.mock.results[0].value.interceptors.response.use
    const errorHandler = responseInterceptor.mock.calls[1][1]
    
    errorHandler(mockError)
    
    expect(mockLogout).toHaveBeenCalled()
    expect(mockPush).toHaveBeenCalledWith('/login')
  })

  it('does not handle non-401 errors', () => {
    const mockError = {
      response: {
        status: 500,
      },
    }
    
    const mockLogout = vi.fn()
    
    // Mock the auth store
    vi.doMock('@/stores/auth', () => ({
      useAuthStore: () => ({
        isAuthenticated: true,
        logout: mockLogout,
      }),
    }))

    // Mock the response interceptor
    const responseInterceptor = mockedAxios.create.mock.results[0].value.interceptors.response.use
    const errorHandler = responseInterceptor.mock.calls[1][1]
    
    errorHandler(mockError)
    
    expect(mockLogout).not.toHaveBeenCalled()
  })

  it('does not handle errors when user is not authenticated', () => {
    const mockError = {
      response: {
        status: 401,
      },
    }
    
    const mockLogout = vi.fn()
    
    // Mock the auth store with unauthenticated user
    vi.doMock('@/stores/auth', () => ({
      useAuthStore: () => ({
        isAuthenticated: false,
        logout: mockLogout,
      }),
    }))

    // Mock the response interceptor
    const responseInterceptor = mockedAxios.create.mock.results[0].value.interceptors.response.use
    const errorHandler = responseInterceptor.mock.calls[1][1]
    
    errorHandler(mockError)
    
    expect(mockLogout).not.toHaveBeenCalled()
  })

  it('handles errors without response object', () => {
    const mockError = new Error('Network error')
    
    const mockLogout = vi.fn()
    
    // Mock the auth store
    vi.doMock('@/stores/auth', () => ({
      useAuthStore: () => ({
        isAuthenticated: true,
        logout: mockLogout,
      }),
    }))

    // Mock the response interceptor
    const responseInterceptor = mockedAxios.create.mock.results[0].value.interceptors.response.use
    const errorHandler = responseInterceptor.mock.calls[1][1]
    
    errorHandler(mockError)
    
    expect(mockLogout).not.toHaveBeenCalled()
  })

  it('passes through successful responses', () => {
    const mockResponse = { data: { success: true } }
    
    // Mock the response interceptor
    const responseInterceptor = mockedAxios.create.mock.results[0].value.interceptors.response.use
    const successHandler = responseInterceptor.mock.calls[0][0]
    
    const result = successHandler(mockResponse)
    
    expect(result).toBe(mockResponse)
  })

  it('handles request interceptor errors', () => {
    const mockError = new Error('Request error')
    
    // Mock the request interceptor
    const requestInterceptor = mockedAxios.create.mock.results[0].value.interceptors.request.use
    const errorHandler = requestInterceptor.mock.calls[1][1]
    
    const result = errorHandler(mockError)
    
    expect(result).rejects.toThrow('Request error')
  })
})
