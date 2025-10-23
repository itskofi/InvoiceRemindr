import { describe, it, expect, vi, beforeEach } from 'vitest'
import { setActivePinia, createPinia } from 'pinia'
import { useClientStore } from '@/stores/clients'
import clientService from '@/services/clientService'

// Mock the client service
vi.mock('@/services/clientService')

describe('Client Store', () => {
  beforeEach(() => {
    setActivePinia(createPinia())
    vi.clearAllMocks()
  })

  it('initializes with default state', () => {
    const store = useClientStore()
    
    expect(store.clients).toEqual([])
    expect(store.pagination).toEqual({})
    expect(store.currentClient).toBeNull()
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('fetchClients updates state with data', async () => {
    const mockClients = [
      { id: 1, name: 'John Doe', email: 'john@example.com' },
      { id: 2, name: 'Jane Smith', email: 'jane@example.com' },
    ]
    const mockPagination = {
      current_page: 1,
      last_page: 2,
      total: 2,
    }

    clientService.fetchClients.mockResolvedValue({
      data: {
        data: mockClients,
        current_page: 1,
        last_page: 2,
        total: 2,
      },
    })

    const store = useClientStore()
    await store.fetchClients()

    expect(store.clients).toEqual(mockClients)
    expect(store.pagination).toEqual(mockPagination)
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('fetchClients handles errors', async () => {
    const errorMessage = 'Network error'
    clientService.fetchClients.mockRejectedValue(new Error(errorMessage))

    const store = useClientStore()
    await store.fetchClients()

    expect(store.error).toBe(errorMessage)
    expect(store.loading).toBe(false)
  })

  it('fetchClients passes search parameter', async () => {
    clientService.fetchClients.mockResolvedValue({
      data: { data: [], current_page: 1, last_page: 1, total: 0 },
    })

    const store = useClientStore()
    await store.fetchClients(1, 'john')

    expect(clientService.fetchClients).toHaveBeenCalledWith(1, 'john')
  })

  it('fetchClient updates currentClient', async () => {
    const mockClient = { id: 1, name: 'John Doe', email: 'john@example.com' }
    clientService.getClient.mockResolvedValue({ data: mockClient })

    const store = useClientStore()
    await store.fetchClient(1)

    expect(store.currentClient).toEqual(mockClient)
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('createClient returns created client', async () => {
    const mockClient = { id: 1, name: 'John Doe', email: 'john@example.com' }
    const clientData = { name: 'John Doe', email: 'john@example.com' }
    
    clientService.createClient.mockResolvedValue({ data: mockClient })

    const store = useClientStore()
    const result = await store.createClient(clientData)

    expect(result).toEqual(mockClient)
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('createClient handles errors', async () => {
    const errorMessage = 'Validation error'
    clientService.createClient.mockRejectedValue(new Error(errorMessage))

    const store = useClientStore()
    
    await expect(store.createClient({})).rejects.toThrow(errorMessage)
    expect(store.error).toBe(errorMessage)
    expect(store.loading).toBe(false)
  })

  it('updateClient returns updated client', async () => {
    const mockClient = { id: 1, name: 'John Doe Updated', email: 'john@example.com' }
    const clientData = { name: 'John Doe Updated', email: 'john@example.com' }
    
    clientService.updateClient.mockResolvedValue({ data: mockClient })

    const store = useClientStore()
    const result = await store.updateClient(1, clientData)

    expect(result).toEqual(mockClient)
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('deleteClient removes client from store', async () => {
    clientService.deleteClient.mockResolvedValue({})

    const store = useClientStore()
    store.clients = [
      { id: 1, name: 'John Doe' },
      { id: 2, name: 'Jane Smith' },
    ]

    await store.deleteClient(1)

    expect(store.clients).toEqual([{ id: 2, name: 'Jane Smith' }])
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('deleteClient handles errors', async () => {
    const errorMessage = 'Client not found'
    clientService.deleteClient.mockRejectedValue(new Error(errorMessage))

    const store = useClientStore()
    
    await expect(store.deleteClient(999)).rejects.toThrow(errorMessage)
    expect(store.error).toBe(errorMessage)
    expect(store.loading).toBe(false)
  })

  it('sets loading state during operations', async () => {
    let resolvePromise
    const promise = new Promise(resolve => {
      resolvePromise = resolve
    })
    
    clientService.fetchClients.mockReturnValue(promise)

    const store = useClientStore()
    const fetchPromise = store.fetchClients()

    expect(store.loading).toBe(true)

    resolvePromise({ data: { data: [], current_page: 1, last_page: 1, total: 0 } })
    await fetchPromise

    expect(store.loading).toBe(false)
  })

  it('clears error on successful operations', async () => {
    const store = useClientStore()
    store.error = 'Previous error'

    clientService.fetchClients.mockResolvedValue({
      data: { data: [], current_page: 1, last_page: 1, total: 0 },
    })

    await store.fetchClients()

    expect(store.error).toBeNull()
  })

  it('maintains error state on failed operations', async () => {
    const store = useClientStore()
    store.error = 'Previous error'

    clientService.fetchClients.mockRejectedValue(new Error('New error'))

    await store.fetchClients()

    expect(store.error).toBe('New error')
  })
})
