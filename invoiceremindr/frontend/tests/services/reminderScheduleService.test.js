import { describe, it, expect, vi, beforeEach } from 'vitest'
import reminderScheduleService from '@/services/reminderScheduleService'
import api from '@/services/api'

// Mock the API service
vi.mock('@/services/api')

describe('Reminder Schedule Service', () => {
  beforeEach(() => {
    vi.clearAllMocks()
  })

  it('fetchSchedules calls API with correct endpoint', async () => {
    const mockResponse = {
      data: {
        data: [
          {
            id: 1,
            name: 'Default Schedule',
            is_default: true,
            offsets: [
              { day_offset: -7, template_type: 'before_due' },
              { day_offset: 0, template_type: 'on_due' },
            ],
          },
        ],
        current_page: 1,
        last_page: 1,
        total: 1,
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await reminderScheduleService.fetchSchedules()

    expect(api.get).toHaveBeenCalledWith('/reminder-schedules')
    expect(result).toEqual(mockResponse)
  })

  it('getSchedule calls API with correct endpoint', async () => {
    const mockResponse = {
      data: {
        id: 1,
        name: 'Default Schedule',
        is_default: true,
        offsets: [
          { day_offset: -7, template_type: 'before_due' },
          { day_offset: 0, template_type: 'on_due' },
        ],
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await reminderScheduleService.getSchedule(1)

    expect(api.get).toHaveBeenCalledWith('/reminder-schedules/1')
    expect(result).toEqual(mockResponse)
  })

  it('createSchedule calls API with correct endpoint and data', async () => {
    const scheduleData = {
      name: 'Custom Schedule',
      is_default: false,
      offsets: [
        { day_offset: -14, template_type: 'before_due' },
        { day_offset: -7, template_type: 'before_due' },
        { day_offset: 0, template_type: 'on_due' },
        { day_offset: 7, template_type: 'overdue' },
      ],
    }
    const mockResponse = {
      data: {
        id: 1,
        name: 'Custom Schedule',
        is_default: false,
        offsets: [
          { day_offset: -14, template_type: 'before_due' },
          { day_offset: -7, template_type: 'before_due' },
          { day_offset: 0, template_type: 'on_due' },
          { day_offset: 7, template_type: 'overdue' },
        ],
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await reminderScheduleService.createSchedule(scheduleData)

    expect(api.post).toHaveBeenCalledWith('/reminder-schedules', scheduleData)
    expect(result).toEqual(mockResponse)
  })

  it('updateSchedule calls API with correct endpoint and data', async () => {
    const scheduleData = {
      name: 'Updated Schedule',
      is_default: false,
      offsets: [
        { day_offset: -7, template_type: 'before_due' },
        { day_offset: 0, template_type: 'on_due' },
      ],
    }
    const mockResponse = {
      data: {
        id: 1,
        name: 'Updated Schedule',
        is_default: false,
        offsets: [
          { day_offset: -7, template_type: 'before_due' },
          { day_offset: 0, template_type: 'on_due' },
        ],
      },
    }

    api.put.mockResolvedValue(mockResponse)

    const result = await reminderScheduleService.updateSchedule(1, scheduleData)

    expect(api.put).toHaveBeenCalledWith('/reminder-schedules/1', scheduleData)
    expect(result).toEqual(mockResponse)
  })

  it('deleteSchedule calls API with correct endpoint', async () => {
    const mockResponse = {
      status: 204,
    }

    api.delete.mockResolvedValue(mockResponse)

    const result = await reminderScheduleService.deleteSchedule(1)

    expect(api.delete).toHaveBeenCalledWith('/reminder-schedules/1')
    expect(result).toEqual(mockResponse)
  })

  it('handles API errors', async () => {
    const error = new Error('Network error')

    api.get.mockRejectedValue(error)

    await expect(reminderScheduleService.fetchSchedules()).rejects.toThrow('Network error')
  })

  it('handles validation errors', async () => {
    const scheduleData = {
      name: '',
      is_default: 'invalid',
      offsets: [],
    }
    const error = {
      response: {
        status: 422,
        data: {
          message: 'The given data was invalid.',
          errors: {
            name: ['The name field is required.'],
            is_default: ['The is default field must be true or false.'],
            offsets: ['The offsets field is required.'],
          },
        },
      },
    }

    api.post.mockRejectedValue(error)

    await expect(reminderScheduleService.createSchedule(scheduleData)).rejects.toThrow()
  })

  it('handles not found errors', async () => {
    const error = {
      response: {
        status: 404,
        data: {
          message: 'Reminder schedule not found',
        },
      },
    }

    api.get.mockRejectedValue(error)

    await expect(reminderScheduleService.getSchedule(999)).rejects.toThrow()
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

    await expect(reminderScheduleService.fetchSchedules()).rejects.toThrow()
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

    await expect(reminderScheduleService.deleteSchedule(1)).rejects.toThrow()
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

    await expect(reminderScheduleService.fetchSchedules()).rejects.toThrow()
  })

  it('handles timeout errors', async () => {
    const error = new Error('timeout of 5000ms exceeded')

    api.get.mockRejectedValue(error)

    await expect(reminderScheduleService.fetchSchedules()).rejects.toThrow('timeout of 5000ms exceeded')
  })

  it('handles network errors', async () => {
    const error = new Error('Network Error')

    api.get.mockRejectedValue(error)

    await expect(reminderScheduleService.fetchSchedules()).rejects.toThrow('Network Error')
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

    await expect(reminderScheduleService.fetchSchedules()).rejects.toThrow()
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

    await expect(reminderScheduleService.fetchSchedules()).rejects.toThrow()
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

    const result = await reminderScheduleService.fetchSchedules()

    expect(result.data.data).toEqual([])
    expect(result.data.total).toBe(0)
  })

  it('handles large datasets', async () => {
    const mockResponse = {
      data: {
        data: Array.from({ length: 100 }, (_, i) => ({
          id: i + 1,
          name: `Schedule ${i + 1}`,
          is_default: i === 0,
          offsets: [
            { day_offset: -7, template_type: 'before_due' },
            { day_offset: 0, template_type: 'on_due' },
          ],
        })),
        current_page: 1,
        last_page: 10,
        total: 1000,
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await reminderScheduleService.fetchSchedules()

    expect(result.data.data).toHaveLength(100)
    expect(result.data.total).toBe(1000)
  })

  it('handles special characters in schedule names', async () => {
    const scheduleData = {
      name: 'Custom Schedule & Template',
      is_default: false,
      offsets: [
        { day_offset: -7, template_type: 'before_due' },
        { day_offset: 0, template_type: 'on_due' },
      ],
    }
    const mockResponse = {
      data: {
        id: 1,
        name: 'Custom Schedule & Template',
        is_default: false,
        offsets: [
          { day_offset: -7, template_type: 'before_due' },
          { day_offset: 0, template_type: 'on_due' },
        ],
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await reminderScheduleService.createSchedule(scheduleData)

    expect(result.data.name).toBe('Custom Schedule & Template')
  })

  it('handles complex offset configurations', async () => {
    const scheduleData = {
      name: 'Complex Schedule',
      is_default: false,
      offsets: [
        { day_offset: -30, template_type: 'before_due' },
        { day_offset: -14, template_type: 'before_due' },
        { day_offset: -7, template_type: 'before_due' },
        { day_offset: 0, template_type: 'on_due' },
        { day_offset: 7, template_type: 'overdue' },
        { day_offset: 14, template_type: 'overdue' },
        { day_offset: 21, template_type: 'overdue' },
      ],
    }
    const mockResponse = {
      data: {
        id: 1,
        name: 'Complex Schedule',
        is_default: false,
        offsets: [
          { day_offset: -30, template_type: 'before_due' },
          { day_offset: -14, template_type: 'before_due' },
          { day_offset: -7, template_type: 'before_due' },
          { day_offset: 0, template_type: 'on_due' },
          { day_offset: 7, template_type: 'overdue' },
          { day_offset: 14, template_type: 'overdue' },
          { day_offset: 21, template_type: 'overdue' },
        ],
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await reminderScheduleService.createSchedule(scheduleData)

    expect(result.data.offsets).toHaveLength(7)
    expect(result.data.offsets[0].day_offset).toBe(-30)
    expect(result.data.offsets[6].day_offset).toBe(21)
  })

  it('handles default schedule creation', async () => {
    const scheduleData = {
      name: 'Default Schedule',
      is_default: true,
      offsets: [
        { day_offset: -7, template_type: 'before_due' },
        { day_offset: 0, template_type: 'on_due' },
      ],
    }
    const mockResponse = {
      data: {
        id: 1,
        name: 'Default Schedule',
        is_default: true,
        offsets: [
          { day_offset: -7, template_type: 'before_due' },
          { day_offset: 0, template_type: 'on_due' },
        ],
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await reminderScheduleService.createSchedule(scheduleData)

    expect(result.data.is_default).toBe(true)
  })

  it('handles non-default schedule creation', async () => {
    const scheduleData = {
      name: 'Custom Schedule',
      is_default: false,
      offsets: [
        { day_offset: -7, template_type: 'before_due' },
        { day_offset: 0, template_type: 'on_due' },
      ],
    }
    const mockResponse = {
      data: {
        id: 1,
        name: 'Custom Schedule',
        is_default: false,
        offsets: [
          { day_offset: -7, template_type: 'before_due' },
          { day_offset: 0, template_type: 'on_due' },
        ],
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await reminderScheduleService.createSchedule(scheduleData)

    expect(result.data.is_default).toBe(false)
  })
})
