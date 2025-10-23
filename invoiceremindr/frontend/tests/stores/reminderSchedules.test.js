import { describe, it, expect, vi, beforeEach } from 'vitest'
import { setActivePinia, createPinia } from 'pinia'
import { useReminderScheduleStore } from '@/stores/reminderSchedules'
import reminderScheduleService from '@/services/reminderScheduleService'

// Mock the reminder schedule service
vi.mock('@/services/reminderScheduleService')

describe('ReminderSchedule Store', () => {
  beforeEach(() => {
    setActivePinia(createPinia())
    vi.clearAllMocks()
  })

  it('initializes with default state', () => {
    const store = useReminderScheduleStore()
    
    expect(store.schedules).toEqual([])
    expect(store.pagination).toEqual({})
    expect(store.currentSchedule).toBeNull()
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('fetchSchedules updates state with data', async () => {
    const mockSchedules = [
      {
        id: 1,
        name: 'Default Schedule',
        is_default: true,
        offsets: [
          { day_offset: -7, template_type: 'before_due' },
          { day_offset: 0, template_type: 'on_due' },
        ],
      },
      {
        id: 2,
        name: 'Custom Schedule',
        is_default: false,
        offsets: [
          { day_offset: -14, template_type: 'before_due' },
          { day_offset: -7, template_type: 'before_due' },
          { day_offset: 0, template_type: 'on_due' },
          { day_offset: 7, template_type: 'overdue' },
        ],
      },
    ]
    const mockPagination = {
      current_page: 1,
      last_page: 1,
      total: 2,
    }

    reminderScheduleService.fetchSchedules.mockResolvedValue({
      data: {
        data: mockSchedules,
        current_page: 1,
        last_page: 1,
        total: 2,
      },
    })

    const store = useReminderScheduleStore()
    await store.fetchSchedules()

    expect(store.schedules).toEqual(mockSchedules)
    expect(store.pagination).toEqual(mockPagination)
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('fetchSchedules handles errors', async () => {
    const errorMessage = 'Network error'
    reminderScheduleService.fetchSchedules.mockRejectedValue(new Error(errorMessage))

    const store = useReminderScheduleStore()
    await store.fetchSchedules()

    expect(store.error).toBe(errorMessage)
    expect(store.loading).toBe(false)
  })

  it('fetchSchedule updates currentSchedule', async () => {
    const mockSchedule = {
      id: 1,
      name: 'Default Schedule',
      is_default: true,
      offsets: [
        { day_offset: -7, template_type: 'before_due' },
        { day_offset: 0, template_type: 'on_due' },
      ],
    }

    reminderScheduleService.getSchedule.mockResolvedValue({ data: mockSchedule })

    const store = useReminderScheduleStore()
    await store.fetchSchedule(1)

    expect(store.currentSchedule).toEqual(mockSchedule)
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('createSchedule returns created schedule', async () => {
    const mockSchedule = {
      id: 1,
      name: 'New Schedule',
      is_default: false,
      offsets: [
        { day_offset: -7, template_type: 'before_due' },
        { day_offset: 0, template_type: 'on_due' },
      ],
    }
    const scheduleData = {
      name: 'New Schedule',
      is_default: false,
      offsets: [
        { day_offset: -7, template_type: 'before_due' },
        { day_offset: 0, template_type: 'on_due' },
      ],
    }
    
    reminderScheduleService.createSchedule.mockResolvedValue({ data: mockSchedule })

    const store = useReminderScheduleStore()
    const result = await store.createSchedule(scheduleData)

    expect(result).toEqual(mockSchedule)
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('createSchedule handles errors', async () => {
    const errorMessage = 'Validation error'
    reminderScheduleService.createSchedule.mockRejectedValue(new Error(errorMessage))

    const store = useReminderScheduleStore()
    
    await expect(store.createSchedule({})).rejects.toThrow(errorMessage)
    expect(store.error).toBe(errorMessage)
    expect(store.loading).toBe(false)
  })

  it('updateSchedule returns updated schedule', async () => {
    const mockSchedule = {
      id: 1,
      name: 'Updated Schedule',
      is_default: false,
      offsets: [
        { day_offset: -14, template_type: 'before_due' },
        { day_offset: 0, template_type: 'on_due' },
      ],
    }
    const scheduleData = {
      name: 'Updated Schedule',
      is_default: false,
      offsets: [
        { day_offset: -14, template_type: 'before_due' },
        { day_offset: 0, template_type: 'on_due' },
      ],
    }
    
    reminderScheduleService.updateSchedule.mockResolvedValue({ data: mockSchedule })

    const store = useReminderScheduleStore()
    const result = await store.updateSchedule(1, scheduleData)

    expect(result).toEqual(mockSchedule)
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('deleteSchedule removes schedule from store', async () => {
    reminderScheduleService.deleteSchedule.mockResolvedValue({})

    const store = useReminderScheduleStore()
    store.schedules = [
      { id: 1, name: 'Schedule 1' },
      { id: 2, name: 'Schedule 2' },
    ]

    await store.deleteSchedule(1)

    expect(store.schedules).toEqual([{ id: 2, name: 'Schedule 2' }])
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('deleteSchedule handles errors', async () => {
    const errorMessage = 'Schedule not found'
    reminderScheduleService.deleteSchedule.mockRejectedValue(new Error(errorMessage))

    const store = useReminderScheduleStore()
    
    await expect(store.deleteSchedule(999)).rejects.toThrow(errorMessage)
    expect(store.error).toBe(errorMessage)
    expect(store.loading).toBe(false)
  })

  it('sets loading state during operations', async () => {
    let resolvePromise
    const promise = new Promise(resolve => {
      resolvePromise = resolve
    })
    
    reminderScheduleService.fetchSchedules.mockReturnValue(promise)

    const store = useReminderScheduleStore()
    const fetchPromise = store.fetchSchedules()

    expect(store.loading).toBe(true)

    resolvePromise({ data: { data: [], current_page: 1, last_page: 1, total: 0 } })
    await fetchPromise

    expect(store.loading).toBe(false)
  })

  it('clears error on successful operations', async () => {
    const store = useReminderScheduleStore()
    store.error = 'Previous error'

    reminderScheduleService.fetchSchedules.mockResolvedValue({
      data: { data: [], current_page: 1, last_page: 1, total: 0 },
    })

    await store.fetchSchedules()

    expect(store.error).toBeNull()
  })

  it('maintains error state on failed operations', async () => {
    const store = useReminderScheduleStore()
    store.error = 'Previous error'

    reminderScheduleService.fetchSchedules.mockRejectedValue(new Error('New error'))

    await store.fetchSchedules()

    expect(store.error).toBe('New error')
  })

  it('handles schedule with no offsets', async () => {
    const mockSchedule = {
      id: 1,
      name: 'Empty Schedule',
      is_default: false,
      offsets: [],
    }

    reminderScheduleService.getSchedule.mockResolvedValue({ data: mockSchedule })

    const store = useReminderScheduleStore()
    await store.fetchSchedule(1)

    expect(store.currentSchedule).toEqual(mockSchedule)
    expect(store.currentSchedule.offsets).toEqual([])
  })

  it('handles schedule with many offsets', async () => {
    const mockSchedule = {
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
    }

    reminderScheduleService.getSchedule.mockResolvedValue({ data: mockSchedule })

    const store = useReminderScheduleStore()
    await store.fetchSchedule(1)

    expect(store.currentSchedule).toEqual(mockSchedule)
    expect(store.currentSchedule.offsets).toHaveLength(7)
  })
})
