import { describe, it, expect, vi, beforeEach } from 'vitest'
import authService from '@/services/authService'
import api from '@/services/api'

// Mock the API service
vi.mock('@/services/api')

describe('Auth Service', () => {
  beforeEach(() => {
    vi.clearAllMocks()
  })

  it('login calls API with correct endpoint and data', async () => {
    const credentials = {
      email: 'john@example.com',
      password: 'password123',
    }
    const mockResponse = {
      data: {
        user: { id: 1, name: 'John Doe', email: 'john@example.com' },
        token: 'test-token',
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await authService.login(credentials)

    expect(api.post).toHaveBeenCalledWith('/auth/login', credentials)
    expect(result).toEqual(mockResponse)
  })

  it('register calls API with correct endpoint and data', async () => {
    const userData = {
      name: 'John Doe',
      email: 'john@example.com',
      password: 'password123',
      password_confirmation: 'password123',
      timezone: 'Europe/Berlin',
      language: 'en',
    }
    const mockResponse = {
      data: {
        user: { id: 1, name: 'John Doe', email: 'john@example.com' },
        token: 'test-token',
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await authService.register(userData)

    expect(api.post).toHaveBeenCalledWith('/auth/register', userData)
    expect(result).toEqual(mockResponse)
  })

  it('logout calls API with correct endpoint', async () => {
    const mockResponse = {
      data: {
        message: 'Successfully logged out',
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await authService.logout()

    expect(api.post).toHaveBeenCalledWith('/auth/logout')
    expect(result).toEqual(mockResponse)
  })

  it('getUser calls API with correct endpoint', async () => {
    const mockResponse = {
      data: {
        id: 1,
        name: 'John Doe',
        email: 'john@example.com',
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await authService.getUser()

    expect(api.get).toHaveBeenCalledWith('/auth/user')
    expect(result).toEqual(mockResponse)
  })

  it('login handles API errors', async () => {
    const credentials = {
      email: 'john@example.com',
      password: 'wrongpassword',
    }
    const error = new Error('Invalid credentials')

    api.post.mockRejectedValue(error)

    await expect(authService.login(credentials)).rejects.toThrow('Invalid credentials')
  })

  it('register handles API errors', async () => {
    const userData = {
      name: 'John Doe',
      email: 'john@example.com',
      password: 'password123',
      password_confirmation: 'password123',
      timezone: 'Europe/Berlin',
      language: 'en',
    }
    const error = new Error('Email already exists')

    api.post.mockRejectedValue(error)

    await expect(authService.register(userData)).rejects.toThrow('Email already exists')
  })

  it('logout handles API errors', async () => {
    const error = new Error('Network error')

    api.post.mockRejectedValue(error)

    await expect(authService.logout()).rejects.toThrow('Network error')
  })

  it('getUser handles API errors', async () => {
    const error = new Error('Unauthorized')

    api.get.mockRejectedValue(error)

    await expect(authService.getUser()).rejects.toThrow('Unauthorized')
  })

  it('login handles validation errors', async () => {
    const credentials = {
      email: 'invalid-email',
      password: 'short',
    }
    const error = {
      response: {
        status: 422,
        data: {
          message: 'The given data was invalid.',
          errors: {
            email: ['The email must be a valid email address.'],
            password: ['The password must be at least 8 characters.'],
          },
        },
      },
    }

    api.post.mockRejectedValue(error)

    await expect(authService.login(credentials)).rejects.toThrow()
  })

  it('register handles validation errors', async () => {
    const userData = {
      name: '',
      email: 'invalid-email',
      password: 'short',
      password_confirmation: 'different',
      timezone: 'invalid',
      language: 'invalid',
    }
    const error = {
      response: {
        status: 422,
        data: {
          message: 'The given data was invalid.',
          errors: {
            name: ['The name field is required.'],
            email: ['The email must be a valid email address.'],
            password: ['The password must be at least 8 characters.'],
            password_confirmation: ['The password confirmation does not match.'],
            timezone: ['The selected timezone is invalid.'],
            language: ['The selected language is invalid.'],
          },
        },
      },
    }

    api.post.mockRejectedValue(error)

    await expect(authService.register(userData)).rejects.toThrow()
  })

  it('handles network errors', async () => {
    const credentials = {
      email: 'john@example.com',
      password: 'password123',
    }
    const error = new Error('Network Error')

    api.post.mockRejectedValue(error)

    await expect(authService.login(credentials)).rejects.toThrow('Network Error')
  })

  it('handles timeout errors', async () => {
    const credentials = {
      email: 'john@example.com',
      password: 'password123',
    }
    const error = new Error('timeout of 5000ms exceeded')

    api.post.mockRejectedValue(error)

    await expect(authService.login(credentials)).rejects.toThrow('timeout of 5000ms exceeded')
  })

  it('handles server errors', async () => {
    const credentials = {
      email: 'john@example.com',
      password: 'password123',
    }
    const error = {
      response: {
        status: 500,
        data: {
          message: 'Internal Server Error',
        },
      },
    }

    api.post.mockRejectedValue(error)

    await expect(authService.login(credentials)).rejects.toThrow()
  })

  it('handles maintenance mode', async () => {
    const credentials = {
      email: 'john@example.com',
      password: 'password123',
    }
    const error = {
      response: {
        status: 503,
        data: {
          message: 'Service Unavailable',
        },
      },
    }

    api.post.mockRejectedValue(error)

    await expect(authService.login(credentials)).rejects.toThrow()
  })
})
