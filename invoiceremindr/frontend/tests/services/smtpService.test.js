import { describe, it, expect, vi, beforeEach } from 'vitest'
import smtpService from '@/services/smtpService'
import api from '@/services/api'

// Mock the API service
vi.mock('@/services/api')

describe('SMTP Service', () => {
  beforeEach(() => {
    vi.clearAllMocks()
  })

  it('getSettings calls API with correct endpoint', async () => {
    const mockResponse = {
      data: {
        smtp_host: 'smtp.gmail.com',
        smtp_port: 587,
        smtp_username: 'user@gmail.com',
        smtp_encryption: 'tls',
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await smtpService.getSettings()

    expect(api.get).toHaveBeenCalledWith('/smtp-settings')
    expect(result).toEqual(mockResponse)
  })

  it('updateSettings calls API with correct endpoint and data', async () => {
    const settingsData = {
      smtp_host: 'smtp.gmail.com',
      smtp_port: 587,
      smtp_username: 'user@gmail.com',
      smtp_password: 'password123',
      smtp_encryption: 'tls',
    }
    const mockResponse = {
      data: {
        message: 'SMTP settings updated successfully',
        smtp_host: 'smtp.gmail.com',
        smtp_port: 587,
        smtp_username: 'user@gmail.com',
        smtp_encryption: 'tls',
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await smtpService.updateSettings(settingsData)

    expect(api.post).toHaveBeenCalledWith('/smtp-settings', settingsData)
    expect(result).toEqual(mockResponse)
  })

  it('testSettings calls API with correct endpoint and data', async () => {
    const testData = {
      smtp_host: 'smtp.gmail.com',
      smtp_port: 587,
      smtp_username: 'user@gmail.com',
      smtp_password: 'password123',
      smtp_encryption: 'tls',
    }
    const mockResponse = {
      data: {
        message: 'Test email sent successfully!',
        status: 'success',
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await smtpService.testSettings(testData)

    expect(api.post).toHaveBeenCalledWith('/smtp-settings/test', testData)
    expect(result).toEqual(mockResponse)
  })

  it('handles API errors', async () => {
    const error = new Error('Network error')

    api.get.mockRejectedValue(error)

    await expect(smtpService.getSettings()).rejects.toThrow('Network error')
  })

  it('handles validation errors', async () => {
    const settingsData = {
      smtp_host: '',
      smtp_port: 'invalid',
      smtp_username: '',
      smtp_password: '',
      smtp_encryption: 'invalid',
    }
    const error = {
      response: {
        status: 422,
        data: {
          message: 'The given data was invalid.',
          errors: {
            smtp_host: ['The smtp host field is required.'],
            smtp_port: ['The smtp port must be an integer.'],
            smtp_username: ['The smtp username field is required.'],
            smtp_password: ['The smtp password field is required.'],
            smtp_encryption: ['The selected smtp encryption is invalid.'],
          },
        },
      },
    }

    api.post.mockRejectedValue(error)

    await expect(smtpService.updateSettings(settingsData)).rejects.toThrow()
  })

  it('handles not found errors', async () => {
    const error = {
      response: {
        status: 404,
        data: {
          message: 'SMTP settings not found',
        },
      },
    }

    api.get.mockRejectedValue(error)

    await expect(smtpService.getSettings()).rejects.toThrow()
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

    await expect(smtpService.getSettings()).rejects.toThrow()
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

    api.post.mockRejectedValue(error)

    await expect(smtpService.updateSettings({})).rejects.toThrow()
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

    await expect(smtpService.getSettings()).rejects.toThrow()
  })

  it('handles timeout errors', async () => {
    const error = new Error('timeout of 5000ms exceeded')

    api.get.mockRejectedValue(error)

    await expect(smtpService.getSettings()).rejects.toThrow('timeout of 5000ms exceeded')
  })

  it('handles network errors', async () => {
    const error = new Error('Network Error')

    api.get.mockRejectedValue(error)

    await expect(smtpService.getSettings()).rejects.toThrow('Network Error')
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

    await expect(smtpService.getSettings()).rejects.toThrow()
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

    await expect(smtpService.getSettings()).rejects.toThrow()
  })

  it('handles empty response', async () => {
    const mockResponse = {
      data: {
        smtp_host: '',
        smtp_port: 587,
        smtp_username: '',
        smtp_encryption: 'tls',
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await smtpService.getSettings()

    expect(result.data.smtp_host).toBe('')
    expect(result.data.smtp_username).toBe('')
  })

  it('handles different SMTP providers', async () => {
    const providers = [
      {
        name: 'Gmail',
        host: 'smtp.gmail.com',
        port: 587,
        encryption: 'tls',
      },
      {
        name: 'Outlook',
        host: 'smtp.outlook.com',
        port: 587,
        encryption: 'tls',
      },
      {
        name: 'Yahoo',
        host: 'smtp.mail.yahoo.com',
        port: 587,
        encryption: 'tls',
      },
      {
        name: 'Custom',
        host: 'smtp.custom.com',
        port: 465,
        encryption: 'ssl',
      },
    ]

    for (const provider of providers) {
      const mockResponse = {
        data: {
          smtp_host: provider.host,
          smtp_port: provider.port,
          smtp_username: `user@${provider.name.toLowerCase()}.com`,
          smtp_encryption: provider.encryption,
        },
      }

      api.get.mockResolvedValueOnce(mockResponse)

      const result = await smtpService.getSettings()

      expect(result.data.smtp_host).toBe(provider.host)
      expect(result.data.smtp_port).toBe(provider.port)
      expect(result.data.smtp_encryption).toBe(provider.encryption)
    }
  })

  it('handles test email success', async () => {
    const testData = {
      smtp_host: 'smtp.gmail.com',
      smtp_port: 587,
      smtp_username: 'user@gmail.com',
      smtp_password: 'password123',
      smtp_encryption: 'tls',
    }
    const mockResponse = {
      data: {
        message: 'Test email sent successfully!',
        status: 'success',
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await smtpService.testSettings(testData)

    expect(result.data.status).toBe('success')
    expect(result.data.message).toBe('Test email sent successfully!')
  })

  it('handles test email failure', async () => {
    const testData = {
      smtp_host: 'smtp.gmail.com',
      smtp_port: 587,
      smtp_username: 'user@gmail.com',
      smtp_password: 'wrongpassword',
      smtp_encryption: 'tls',
    }
    const mockResponse = {
      data: {
        message: 'Failed to send test email: Invalid credentials',
        status: 'error',
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await smtpService.testSettings(testData)

    expect(result.data.status).toBe('error')
    expect(result.data.message).toBe('Failed to send test email: Invalid credentials')
  })

  it('handles test email network error', async () => {
    const testData = {
      smtp_host: 'smtp.gmail.com',
      smtp_port: 587,
      smtp_username: 'user@gmail.com',
      smtp_password: 'password123',
      smtp_encryption: 'tls',
    }
    const error = {
      response: {
        status: 400,
        data: {
          message: 'Failed to send test email: SMTP connection timeout',
          status: 'error',
        },
      },
    }

    api.post.mockRejectedValue(error)

    await expect(smtpService.testSettings(testData)).rejects.toThrow()
  })

  it('handles SSL encryption', async () => {
    const settingsData = {
      smtp_host: 'smtp.gmail.com',
      smtp_port: 465,
      smtp_username: 'user@gmail.com',
      smtp_password: 'password123',
      smtp_encryption: 'ssl',
    }
    const mockResponse = {
      data: {
        message: 'SMTP settings updated successfully',
        smtp_host: 'smtp.gmail.com',
        smtp_port: 465,
        smtp_username: 'user@gmail.com',
        smtp_encryption: 'ssl',
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await smtpService.updateSettings(settingsData)

    expect(result.data.smtp_encryption).toBe('ssl')
    expect(result.data.smtp_port).toBe(465)
  })

  it('handles TLS encryption', async () => {
    const settingsData = {
      smtp_host: 'smtp.gmail.com',
      smtp_port: 587,
      smtp_username: 'user@gmail.com',
      smtp_password: 'password123',
      smtp_encryption: 'tls',
    }
    const mockResponse = {
      data: {
        message: 'SMTP settings updated successfully',
        smtp_host: 'smtp.gmail.com',
        smtp_port: 587,
        smtp_username: 'user@gmail.com',
        smtp_encryption: 'tls',
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await smtpService.updateSettings(settingsData)

    expect(result.data.smtp_encryption).toBe('tls')
    expect(result.data.smtp_port).toBe(587)
  })

  it('handles special characters in credentials', async () => {
    const settingsData = {
      smtp_host: 'smtp.gmail.com',
      smtp_port: 587,
      smtp_username: 'user+test@gmail.com',
      smtp_password: 'p@ssw0rd!@#',
      smtp_encryption: 'tls',
    }
    const mockResponse = {
      data: {
        message: 'SMTP settings updated successfully',
        smtp_host: 'smtp.gmail.com',
        smtp_port: 587,
        smtp_username: 'user+test@gmail.com',
        smtp_encryption: 'tls',
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await smtpService.updateSettings(settingsData)

    expect(result.data.smtp_username).toBe('user+test@gmail.com')
  })

  it('handles different port numbers', async () => {
    const ports = [25, 465, 587, 2525]
    const mockResponses = ports.map(port => ({
      data: {
        smtp_host: 'smtp.gmail.com',
        smtp_port: port,
        smtp_username: 'user@gmail.com',
        smtp_encryption: port === 465 ? 'ssl' : 'tls',
      },
    }))

    for (let i = 0; i < ports.length; i++) {
      api.get.mockResolvedValueOnce(mockResponses[i])

      const result = await smtpService.getSettings()

      expect(result.data.smtp_port).toBe(ports[i])
    }
  })

  it('handles empty settings', async () => {
    const mockResponse = {
      data: {
        smtp_host: null,
        smtp_port: null,
        smtp_username: null,
        smtp_encryption: null,
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await smtpService.getSettings()

    expect(result.data.smtp_host).toBeNull()
    expect(result.data.smtp_port).toBeNull()
    expect(result.data.smtp_username).toBeNull()
    expect(result.data.smtp_encryption).toBeNull()
  })
})
