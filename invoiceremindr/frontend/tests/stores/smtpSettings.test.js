import { describe, it, expect, vi, beforeEach } from 'vitest'
import { setActivePinia, createPinia } from 'pinia'
import { useSmtpSettingsStore } from '@/stores/smtpSettings'
import smtpService from '@/services/smtpService'

// Mock the SMTP service
vi.mock('@/services/smtpService')

describe('SMTP Settings Store', () => {
  beforeEach(() => {
    setActivePinia(createPinia())
    vi.clearAllMocks()
  })

  it('initializes with default state', () => {
    const store = useSmtpSettingsStore()
    
    expect(store.settings).toEqual({
      smtp_host: '',
      smtp_port: 587,
      smtp_username: '',
      smtp_encryption: 'tls',
    })
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
    expect(store.testResult).toBeNull()
  })

  it('fetchSettings updates state with data', async () => {
    const mockSettings = {
      smtp_host: 'smtp.gmail.com',
      smtp_port: 587,
      smtp_username: 'user@gmail.com',
      smtp_encryption: 'tls',
    }

    smtpService.getSettings.mockResolvedValue({ data: mockSettings })

    const store = useSmtpSettingsStore()
    await store.fetchSettings()

    expect(store.settings).toEqual(mockSettings)
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('fetchSettings handles errors', async () => {
    const errorMessage = 'Network error'
    smtpService.getSettings.mockRejectedValue(new Error(errorMessage))

    const store = useSmtpSettingsStore()
    await store.fetchSettings()

    expect(store.error).toBe(errorMessage)
    expect(store.loading).toBe(false)
  })

  it('updateSettings updates state with new data', async () => {
    const mockSettings = {
      smtp_host: 'smtp.gmail.com',
      smtp_port: 587,
      smtp_username: 'user@gmail.com',
      smtp_password: 'password123',
      smtp_encryption: 'tls',
    }
    const updatedSettings = {
      smtp_host: 'smtp.gmail.com',
      smtp_port: 587,
      smtp_username: 'user@gmail.com',
      smtp_encryption: 'tls',
    }

    smtpService.updateSettings.mockResolvedValue({ data: updatedSettings })

    const store = useSmtpSettingsStore()
    const result = await store.updateSettings(mockSettings)

    expect(result).toEqual(updatedSettings)
    expect(store.settings).toEqual(updatedSettings)
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('updateSettings handles errors', async () => {
    const errorMessage = 'Validation error'
    smtpService.updateSettings.mockRejectedValue(new Error(errorMessage))

    const store = useSmtpSettingsStore()
    
    await expect(store.updateSettings({})).rejects.toThrow(errorMessage)
    expect(store.error).toBe(errorMessage)
    expect(store.loading).toBe(false)
  })

  it('testSettings returns test result', async () => {
    const mockTestResult = {
      message: 'Test email sent successfully!',
      status: 'success',
    }
    const testSettings = {
      smtp_host: 'smtp.gmail.com',
      smtp_port: 587,
      smtp_username: 'user@gmail.com',
      smtp_password: 'password123',
      smtp_encryption: 'tls',
    }

    smtpService.testSettings.mockResolvedValue({ data: mockTestResult })

    const store = useSmtpSettingsStore()
    const result = await store.testSettings(testSettings)

    expect(result).toEqual(mockTestResult)
    expect(store.testResult).toEqual(mockTestResult)
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('testSettings handles errors', async () => {
    const errorMessage = 'SMTP connection failed'
    smtpService.testSettings.mockRejectedValue(new Error(errorMessage))

    const store = useSmtpSettingsStore()
    
    await expect(store.testSettings({})).rejects.toThrow(errorMessage)
    expect(store.error).toBe(errorMessage)
    expect(store.loading).toBe(false)
  })

  it('testSettings handles test failure response', async () => {
    const mockTestResult = {
      message: 'Failed to send test email: Invalid credentials',
      status: 'error',
    }
    const testSettings = {
      smtp_host: 'smtp.gmail.com',
      smtp_port: 587,
      smtp_username: 'user@gmail.com',
      smtp_password: 'wrongpassword',
      smtp_encryption: 'tls',
    }

    smtpService.testSettings.mockResolvedValue({ data: mockTestResult })

    const store = useSmtpSettingsStore()
    const result = await store.testSettings(testSettings)

    expect(result).toEqual(mockTestResult)
    expect(store.testResult).toEqual(mockTestResult)
    expect(store.testResult.status).toBe('error')
  })

  it('sets loading state during operations', async () => {
    let resolvePromise
    const promise = new Promise(resolve => {
      resolvePromise = resolve
    })
    
    smtpService.fetchSettings.mockReturnValue(promise)

    const store = useSmtpSettingsStore()
    const fetchPromise = store.fetchSettings()

    expect(store.loading).toBe(true)

    resolvePromise({ data: {} })
    await fetchPromise

    expect(store.loading).toBe(false)
  })

  it('clears error on successful operations', async () => {
    const store = useSmtpSettingsStore()
    store.error = 'Previous error'

    smtpService.fetchSettings.mockResolvedValue({ data: {} })

    await store.fetchSettings()

    expect(store.error).toBeNull()
  })

  it('maintains error state on failed operations', async () => {
    const store = useSmtpSettingsStore()
    store.error = 'Previous error'

    smtpService.fetchSettings.mockRejectedValue(new Error('New error'))

    await store.fetchSettings()

    expect(store.error).toBe('New error')
  })

  it('handles SSL encryption settings', async () => {
    const mockSettings = {
      smtp_host: 'smtp.gmail.com',
      smtp_port: 465,
      smtp_username: 'user@gmail.com',
      smtp_encryption: 'ssl',
    }

    smtpService.getSettings.mockResolvedValue({ data: mockSettings })

    const store = useSmtpSettingsStore()
    await store.fetchSettings()

    expect(store.settings.smtp_encryption).toBe('ssl')
    expect(store.settings.smtp_port).toBe(465)
  })

  it('handles TLS encryption settings', async () => {
    const mockSettings = {
      smtp_host: 'smtp.gmail.com',
      smtp_port: 587,
      smtp_username: 'user@gmail.com',
      smtp_encryption: 'tls',
    }

    smtpService.getSettings.mockResolvedValue({ data: mockSettings })

    const store = useSmtpSettingsStore()
    await store.fetchSettings()

    expect(store.settings.smtp_encryption).toBe('tls')
    expect(store.settings.smtp_port).toBe(587)
  })

  it('handles different SMTP providers', async () => {
    const mockSettings = {
      smtp_host: 'smtp.outlook.com',
      smtp_port: 587,
      smtp_username: 'user@outlook.com',
      smtp_encryption: 'tls',
    }

    smtpService.getSettings.mockResolvedValue({ data: mockSettings })

    const store = useSmtpSettingsStore()
    await store.fetchSettings()

    expect(store.settings.smtp_host).toBe('smtp.outlook.com')
    expect(store.settings.smtp_username).toBe('user@outlook.com')
  })

  it('clears test result when fetching new settings', async () => {
    const store = useSmtpSettingsStore()
    store.testResult = { message: 'Test successful', status: 'success' }

    smtpService.getSettings.mockResolvedValue({ data: {} })

    await store.fetchSettings()

    expect(store.testResult).toBeNull()
  })

  it('clears test result when updating settings', async () => {
    const store = useSmtpSettingsStore()
    store.testResult = { message: 'Test successful', status: 'success' }

    smtpService.updateSettings.mockResolvedValue({ data: {} })

    await store.updateSettings({})

    expect(store.testResult).toBeNull()
  })
})
