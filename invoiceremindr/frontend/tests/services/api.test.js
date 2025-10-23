import { describe, it, expect, vi, beforeEach } from 'vitest'

// Mock axios before importing api - must be hoisted
vi.mock('axios', () => {
  const mockAxiosInstance = {
    interceptors: {
      request: {
        use: vi.fn(),
      },
      response: {
        use: vi.fn(),
      },
    },
    get: vi.fn(),
    post: vi.fn(),
    put: vi.fn(),
    delete: vi.fn(),
  }

  return {
    default: {
      create: vi.fn(() => mockAxiosInstance),
    },
  }
})

// Now import after mocking
import axios from 'axios'
import api from '@/services/api'

describe('API Service', () => {
  it('creates axios instance with correct base URL', () => {
    expect(axios.create).toHaveBeenCalledWith({
      baseURL: '/api',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
    })
  })

  it('configures request interceptor', () => {
    expect(api.interceptors.request.use).toHaveBeenCalled()
  })

  it('configures response interceptor', () => {
    expect(api.interceptors.response.use).toHaveBeenCalled()
  })
})
