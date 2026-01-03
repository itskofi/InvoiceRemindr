import { describe, it, expect, vi, beforeEach } from 'vitest'
import { createCrudService } from './serviceFactory'

// Mock the api module
vi.mock('../services/api', () => ({
  default: {
    get: vi.fn(),
    post: vi.fn(),
    put: vi.fn(),
    patch: vi.fn(),
    delete: vi.fn(),
  },
}))

import api from '../services/api'

describe('serviceFactory', () => {
  beforeEach(() => {
    vi.clearAllMocks()
  })

  describe('createCrudService', () => {
    it('should throw error if basePath is not provided', () => {
      expect(() => createCrudService()).toThrow('basePath must be a non-empty string')
    })

    it('should throw error if basePath is empty string', () => {
      expect(() => createCrudService('')).toThrow('basePath must be a non-empty string')
    })

    it('should throw error if basePath is not a string', () => {
      expect(() => createCrudService(123)).toThrow('basePath must be a non-empty string')
    })

    it('should normalize basePath without leading slash', () => {
      const service = createCrudService('invoices')
      api.get.mockResolvedValue({ data: [] })

      service.fetchAll()
      expect(api.get).toHaveBeenCalledWith('/invoices?page=1')
    })

    it('should keep basePath with leading slash', () => {
      const service = createCrudService('/invoices')
      api.get.mockResolvedValue({ data: [] })

      service.fetchAll()
      expect(api.get).toHaveBeenCalledWith('/invoices?page=1')
    })
  })

  describe('fetchAll method', () => {
    let service

    beforeEach(() => {
      service = createCrudService('/items')
    })

    it('should fetch all items with default page 1', async () => {
      api.get.mockResolvedValue({ data: [] })

      await service.fetchAll()
      expect(api.get).toHaveBeenCalledWith('/items?page=1')
    })

    it('should fetch specific page', async () => {
      api.get.mockResolvedValue({ data: [] })

      await service.fetchAll(3)
      expect(api.get).toHaveBeenCalledWith('/items?page=3')
    })

    it('should include filters in query string', async () => {
      api.get.mockResolvedValue({ data: [] })

      await service.fetchAll(1, { status: 'active', sort: 'name' })
      expect(api.get).toHaveBeenCalledWith('/items?page=1&status=active&sort=name')
    })

    it('should skip null filters', async () => {
      api.get.mockResolvedValue({ data: [] })

      await service.fetchAll(1, { status: 'active', category: null })
      expect(api.get).toHaveBeenCalledWith('/items?page=1&status=active')
    })

    it('should skip undefined filters', async () => {
      api.get.mockResolvedValue({ data: [] })

      await service.fetchAll(1, { status: 'active', category: undefined })
      expect(api.get).toHaveBeenCalledWith('/items?page=1&status=active')
    })

    it('should skip empty string filters', async () => {
      api.get.mockResolvedValue({ data: [] })

      await service.fetchAll(1, { status: 'active', search: '' })
      expect(api.get).toHaveBeenCalledWith('/items?page=1&status=active')
    })

    it('should handle special characters in filters', async () => {
      api.get.mockResolvedValue({ data: [] })

      await service.fetchAll(1, { search: 'hello world & special' })
      const call = api.get.mock.calls[0][0]
      expect(call).toContain('search=hello%20world%20%26%20special')
    })

    it('should return api response', async () => {
      const mockData = { data: [{ id: 1 }] }
      api.get.mockResolvedValue(mockData)

      const result = await service.fetchAll()
      expect(result).toEqual(mockData)
    })

    it('should handle empty filters object', async () => {
      api.get.mockResolvedValue({ data: [] })

      await service.fetchAll(1, {})
      expect(api.get).toHaveBeenCalledWith('/items?page=1')
    })

    it('should handle zero as valid filter value', async () => {
      api.get.mockResolvedValue({ data: [] })

      await service.fetchAll(1, { count: 0 })
      expect(api.get).toHaveBeenCalledWith('/items?page=1&count=0')
    })

    it('should handle false as valid filter value', async () => {
      api.get.mockResolvedValue({ data: [] })

      await service.fetchAll(1, { is_paid: false })
      expect(api.get).toHaveBeenCalledWith('/items?page=1&is_paid=false')
    })
  })

  describe('getOne method', () => {
    let service

    beforeEach(() => {
      service = createCrudService('/items')
    })

    it('should fetch single item by ID', async () => {
      api.get.mockResolvedValue({ data: { id: 1 } })

      await service.getOne(1)
      expect(api.get).toHaveBeenCalledWith('/items/1')
    })

    it('should handle string IDs', async () => {
      api.get.mockResolvedValue({ data: {} })

      await service.getOne('abc-123')
      expect(api.get).toHaveBeenCalledWith('/items/abc-123')
    })

    it('should throw error if no ID provided', async () => {
      await expect(service.getOne()).rejects.toThrow('ID is required')
    })

    it('should throw error if ID is null', async () => {
      await expect(service.getOne(null)).rejects.toThrow('ID is required')
    })

    it('should throw error if ID is undefined', async () => {
      await expect(service.getOne(undefined)).rejects.toThrow('ID is required')
    })

    it('should return api response', async () => {
      const mockData = { data: { id: 1, name: 'Test' } }
      api.get.mockResolvedValue(mockData)

      const result = await service.getOne(1)
      expect(result).toEqual(mockData)
    })
  })

  describe('create method', () => {
    let service

    beforeEach(() => {
      service = createCrudService('/items')
    })

    it('should create new item', async () => {
      const payload = { name: 'New Item', value: 100 }
      api.post.mockResolvedValue({ data: { id: 1, ...payload } })

      await service.create(payload)
      expect(api.post).toHaveBeenCalledWith('/items', payload)
    })

    it('should throw error if no data provided', async () => {
      await expect(service.create()).rejects.toThrow('Data object is required')
    })

    it('should throw error if data is null', async () => {
      await expect(service.create(null)).rejects.toThrow('Data object is required')
    })

    it('should throw error if data is not an object', async () => {
      await expect(service.create('string')).rejects.toThrow('Data object is required')
    })

    it('should handle empty object', async () => {
      api.post.mockResolvedValue({ data: { id: 1 } })

      await service.create({})
      expect(api.post).toHaveBeenCalledWith('/items', {})
    })

    it('should return api response', async () => {
      const mockData = { data: { id: 1, name: 'Test' } }
      api.post.mockResolvedValue(mockData)

      const result = await service.create({ name: 'Test' })
      expect(result).toEqual(mockData)
    })
  })

  describe('update method', () => {
    let service

    beforeEach(() => {
      service = createCrudService('/items')
    })

    it('should update item', async () => {
      const payload = { name: 'Updated' }
      api.put.mockResolvedValue({ data: { id: 1, ...payload } })

      await service.update(1, payload)
      expect(api.put).toHaveBeenCalledWith('/items/1', payload)
    })

    it('should throw error if no ID provided', async () => {
      await expect(service.update(null, { name: 'Test' })).rejects.toThrow('ID is required')
    })

    it('should throw error if no data provided', async () => {
      await expect(service.update(1)).rejects.toThrow('Data object is required')
    })

    it('should throw error if data is null', async () => {
      await expect(service.update(1, null)).rejects.toThrow('Data object is required')
    })

    it('should throw error if data is not an object', async () => {
      await expect(service.update(1, 'string')).rejects.toThrow('Data object is required')
    })

    it('should handle string IDs', async () => {
      api.put.mockResolvedValue({ data: {} })

      await service.update('abc-123', { name: 'Test' })
      expect(api.put).toHaveBeenCalledWith('/items/abc-123', { name: 'Test' })
    })

    it('should return api response', async () => {
      const mockData = { data: { id: 1, name: 'Updated' } }
      api.put.mockResolvedValue(mockData)

      const result = await service.update(1, { name: 'Updated' })
      expect(result).toEqual(mockData)
    })
  })

  describe('delete method', () => {
    let service

    beforeEach(() => {
      service = createCrudService('/items')
    })

    it('should delete item', async () => {
      api.delete.mockResolvedValue({ data: null })

      await service.delete(1)
      expect(api.delete).toHaveBeenCalledWith('/items/1')
    })

    it('should throw error if no ID provided', async () => {
      await expect(service.delete()).rejects.toThrow('ID is required')
    })

    it('should throw error if ID is null', async () => {
      await expect(service.delete(null)).rejects.toThrow('ID is required')
    })

    it('should handle string IDs', async () => {
      api.delete.mockResolvedValue({ data: null })

      await service.delete('abc-123')
      expect(api.delete).toHaveBeenCalledWith('/items/abc-123')
    })

    it('should return api response', async () => {
      const mockData = { data: null }
      api.delete.mockResolvedValue(mockData)

      const result = await service.delete(1)
      expect(result).toEqual(mockData)
    })
  })

  describe('custom methods', () => {
    it('should include custom methods', () => {
      const customMethods = {
        archive: (id) => api.patch(`/items/${id}/archive`),
        restore: (id) => api.patch(`/items/${id}/restore`),
      }

      const service = createCrudService('/items', customMethods)

      expect(service.archive).toBeDefined()
      expect(service.restore).toBeDefined()
    })

    it('should allow custom methods to use default path', async () => {
      const service = createCrudService('/items', {
        markActive: (id) => api.patch(`/items/${id}/active`),
      })

      api.patch.mockResolvedValue({ data: {} })

      await service.markActive(5)
      expect(api.patch).toHaveBeenCalledWith('/items/5/active')
    })

    it('should override default methods with custom implementation', () => {
      const customFetchAll = vi.fn()
      const service = createCrudService('/items', {
        fetchAll: customFetchAll,
      })

      service.fetchAll()
      expect(customFetchAll).toHaveBeenCalled()
    })

    it('should support custom methods alongside default methods', async () => {
      const service = createCrudService('/items', {
        archive: (id) => api.patch(`/items/${id}/archive`),
      })

      api.get.mockResolvedValue({ data: [] })
      api.patch.mockResolvedValue({ data: {} })

      // Can still use default methods
      await service.fetchAll()
      expect(api.get).toHaveBeenCalled()

      // And custom methods
      await service.archive(1)
      expect(api.patch).toHaveBeenCalled()
    })
  })

  describe('edge cases', () => {
    let service

    beforeEach(() => {
      service = createCrudService('/api/v1/items')
    })

    it('should handle complex base paths', async () => {
      api.get.mockResolvedValue({ data: [] })

      await service.fetchAll()
      expect(api.get).toHaveBeenCalledWith('/api/v1/items?page=1')
    })

    it('should handle complex filter values', async () => {
      api.get.mockResolvedValue({ data: [] })

      await service.fetchAll(1, {
        status: 'pending,approved',
        dates: '2024-01-01,2024-12-31',
      })

      const call = api.get.mock.calls[0][0]
      expect(call).toContain('status=pending%2Capproved')
      expect(call).toContain('dates=2024-01-01%2C2024-12-31')
    })

    it('should preserve multiple filters with same value type', async () => {
      api.get.mockResolvedValue({ data: [] })

      await service.fetchAll(1, {
        amount_min: 100,
        amount_max: 500,
      })

      expect(api.get).toHaveBeenCalledWith('/items?page=1&amount_min=100&amount_max=500')
    })
  })
})
