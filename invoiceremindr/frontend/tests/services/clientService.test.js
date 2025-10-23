import { describe, it, expect, vi, beforeEach } from 'vitest'
import clientService from '@/services/clientService'
import api from '@/services/api'

// Mock the API service
vi.mock('@/services/api')

describe('Client Service', () => {
  beforeEach(() => {
    vi.clearAllMocks()
  })

  it('fetchClients calls API with correct endpoint and parameters', async () => {
    const mockResponse = {
      data: {
        data: [
          { id: 1, name: 'John Doe', email: 'john@example.com' },
          { id: 2, name: 'Jane Smith', email: 'jane@example.com' },
        ],
        current_page: 1,
        last_page: 1,
        total: 2,
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await clientService.fetchClients(1, 'john')

    expect(api.get).toHaveBeenCalledWith('/clients?page=1&search=john')
    expect(result).toEqual(mockResponse)
  })

  it('fetchClients calls API with default parameters', async () => {
    const mockResponse = {
      data: {
        data: [],
        current_page: 1,
        last_page: 1,
        total: 0,
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await clientService.fetchClients()

    expect(api.get).toHaveBeenCalledWith('/clients?page=1&search=')
    expect(result).toEqual(mockResponse)
  })

  it('getClient calls API with correct endpoint', async () => {
    const mockResponse = {
      data: {
        id: 1,
        name: 'John Doe',
        email: 'john@example.com',
        company_name: 'Acme Corp',
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await clientService.getClient(1)

    expect(api.get).toHaveBeenCalledWith('/clients/1')
    expect(result).toEqual(mockResponse)
  })

  it('createClient calls API with correct endpoint and data', async () => {
    const clientData = {
      name: 'John Doe',
      email: 'john@example.com',
      company_name: 'Acme Corp',
      language: 'en',
    }
    const mockResponse = {
      data: {
        id: 1,
        name: 'John Doe',
        email: 'john@example.com',
        company_name: 'Acme Corp',
        language: 'en',
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await clientService.createClient(clientData)

    expect(api.post).toHaveBeenCalledWith('/clients', clientData)
    expect(result).toEqual(mockResponse)
  })

  it('updateClient calls API with correct endpoint and data', async () => {
    const clientData = {
      name: 'John Doe Updated',
      email: 'john@example.com',
      company_name: 'Acme Corp Updated',
      language: 'en',
    }
    const mockResponse = {
      data: {
        id: 1,
        name: 'John Doe Updated',
        email: 'john@example.com',
        company_name: 'Acme Corp Updated',
        language: 'en',
      },
    }

    api.put.mockResolvedValue(mockResponse)

    const result = await clientService.updateClient(1, clientData)

    expect(api.put).toHaveBeenCalledWith('/clients/1', clientData)
    expect(result).toEqual(mockResponse)
  })

  it('deleteClient calls API with correct endpoint', async () => {
    const mockResponse = {
      status: 204,
    }

    api.delete.mockResolvedValue(mockResponse)

    const result = await clientService.deleteClient(1)

    expect(api.delete).toHaveBeenCalledWith('/clients/1')
    expect(result).toEqual(mockResponse)
  })

  it('handles API errors', async () => {
    const error = new Error('Network error')

    api.get.mockRejectedValue(error)

    await expect(clientService.fetchClients()).rejects.toThrow('Network error')
  })

  it('handles validation errors', async () => {
    const clientData = {
      name: '',
      email: 'invalid-email',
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
            language: ['The selected language is invalid.'],
          },
        },
      },
    }

    api.post.mockRejectedValue(error)

    await expect(clientService.createClient(clientData)).rejects.toThrow()
  })

  it('handles not found errors', async () => {
    const error = {
      response: {
        status: 404,
        data: {
          message: 'Client not found',
        },
      },
    }

    api.get.mockRejectedValue(error)

    await expect(clientService.getClient(999)).rejects.toThrow()
  })

  it('handles unauthorized errors', async () => {
    const error = {
      response: {
        status: 401,
        data: {
          message: 'Unauthorized',
        },
      },
    }

    api.get.mockRejectedValue(error)

    await expect(clientService.fetchClients()).rejects.toThrow()
  })

  it('handles forbidden errors', async () => {
    const error = {
      response: {
        status: 403,
        data: {
          message: 'Forbidden',
        },
      },
    }

    api.delete.mockRejectedValue(error)

    await expect(clientService.deleteClient(1)).rejects.toThrow()
  })

  it('handles server errors', async () => {
    const error = {
      response: {
        status: 500,
        data: {
          message: 'Internal Server Error',
        },
      },
    }

    api.get.mockRejectedValue(error)

    await expect(clientService.fetchClients()).rejects.toThrow()
  })

  it('handles timeout errors', async () => {
    const error = new Error('timeout of 5000ms exceeded')

    api.get.mockRejectedValue(error)

    await expect(clientService.fetchClients()).rejects.toThrow('timeout of 5000ms exceeded')
  })

  it('handles network errors', async () => {
    const error = new Error('Network Error')

    api.get.mockRejectedValue(error)

    await expect(clientService.fetchClients()).rejects.toThrow('Network Error')
  })

  it('handles maintenance mode', async () => {
    const error = {
      response: {
        status: 503,
        data: {
          message: 'Service Unavailable',
        },
      },
    }

    api.get.mockRejectedValue(error)

    await expect(clientService.fetchClients()).rejects.toThrow()
  })

  it('handles rate limiting', async () => {
    const error = {
      response: {
        status: 429,
        data: {
          message: 'Too Many Requests',
        },
      },
    }

    api.get.mockRejectedValue(error)

    await expect(clientService.fetchClients()).rejects.toThrow()
  })

  it('handles empty response', async () => {
    const mockResponse = {
      data: {
        data: [],
        current_page: 1,
        last_page: 1,
        total: 0,
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await clientService.fetchClients()

    expect(result.data.data).toEqual([])
    expect(result.data.total).toBe(0)
  })

  it('handles large datasets', async () => {
    const mockResponse = {
      data: {
        data: Array.from({ length: 100 }, (_, i) => ({
          id: i + 1,
          name: `Client ${i + 1}`,
          email: `client${i + 1}@example.com`,
        })),
        current_page: 1,
        last_page: 10,
        total: 1000,
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await clientService.fetchClients()

    expect(result.data.data).toHaveLength(100)
    expect(result.data.total).toBe(1000)
  })

  it('handles special characters in client data', async () => {
    const clientData = {
      name: 'John & Jane Doe',
      email: 'john.jane@example.com',
      company_name: 'Acme Corp. (Ltd.)',
      language: 'en',
    }
    const mockResponse = {
      data: {
        id: 1,
        name: 'John & Jane Doe',
        email: 'john.jane@example.com',
        company_name: 'Acme Corp. (Ltd.)',
        language: 'en',
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await clientService.createClient(clientData)

    expect(result.data.name).toBe('John & Jane Doe')
    expect(result.data.company_name).toBe('Acme Corp. (Ltd.)')
  })

  it('handles different languages', async () => {
    const clientData = {
      name: 'Hans Müller',
      email: 'hans@example.com',
      company_name: 'Müller GmbH',
      language: 'de',
    }
    const mockResponse = {
      data: {
        id: 1,
        name: 'Hans Müller',
        email: 'hans@example.com',
        company_name: 'Müller GmbH',
        language: 'de',
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await clientService.createClient(clientData)

    expect(result.data.language).toBe('de')
    expect(result.data.name).toBe('Hans Müller')
  })

  it('handles search with special characters', async () => {
    const mockResponse = {
      data: {
        data: [
          { id: 1, name: 'John & Jane Doe', email: 'john@example.com' },
        ],
        current_page: 1,
        last_page: 1,
        total: 1,
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await clientService.fetchClients(1, 'John & Jane')

    expect(api.get).toHaveBeenCalledWith('/clients?page=1&search=John & Jane')
    expect(result.data.data).toHaveLength(1)
  })
})
