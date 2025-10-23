import { describe, it, expect, vi, beforeEach } from 'vitest'
import emailTemplateService from '@/services/emailTemplateService'
import api from '@/services/api'

// Mock the API service
vi.mock('@/services/api')

describe('Email Template Service', () => {
  beforeEach(() => {
    vi.clearAllMocks()
  })

  it('fetchTemplates calls API with correct endpoint and parameters', async () => {
    const mockResponse = {
      data: {
        data: [
          {
            id: 1,
            language: 'en',
            template_type: 'before_due',
            subject: 'Payment Reminder: {{invoice_number}}',
            body: 'Dear {{client_name}}, your invoice {{invoice_number}} is due on {{due_date}}.',
          },
        ],
        current_page: 1,
        last_page: 1,
        total: 1,
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await emailTemplateService.fetchTemplates('en')

    expect(api.get).toHaveBeenCalledWith('/email-templates?language=en')
    expect(result).toEqual(mockResponse)
  })

  it('fetchTemplates calls API with default parameters', async () => {
    const mockResponse = {
      data: {
        data: [],
        current_page: 1,
        last_page: 1,
        total: 0,
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await emailTemplateService.fetchTemplates()

    expect(api.get).toHaveBeenCalledWith('/email-templates?language=')
    expect(result).toEqual(mockResponse)
  })

  it('getTemplate calls API with correct endpoint', async () => {
    const mockResponse = {
      data: {
        id: 1,
        language: 'en',
        template_type: 'before_due',
        subject: 'Payment Reminder: {{invoice_number}}',
        body: 'Dear {{client_name}}, your invoice {{invoice_number}} is due on {{due_date}}.',
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await emailTemplateService.getTemplate(1)

    expect(api.get).toHaveBeenCalledWith('/email-templates/1')
    expect(result).toEqual(mockResponse)
  })

  it('createTemplate calls API with correct endpoint and data', async () => {
    const templateData = {
      language: 'en',
      template_type: 'before_due',
      subject: 'Payment Reminder: {{invoice_number}}',
      body: 'Dear {{client_name}}, your invoice {{invoice_number}} is due on {{due_date}}.',
    }
    const mockResponse = {
      data: {
        id: 1,
        language: 'en',
        template_type: 'before_due',
        subject: 'Payment Reminder: {{invoice_number}}',
        body: 'Dear {{client_name}}, your invoice {{invoice_number}} is due on {{due_date}}.',
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await emailTemplateService.createTemplate(templateData)

    expect(api.post).toHaveBeenCalledWith('/email-templates', templateData)
    expect(result).toEqual(mockResponse)
  })

  it('updateTemplate calls API with correct endpoint and data', async () => {
    const templateData = {
      language: 'en',
      template_type: 'before_due',
      subject: 'Updated Payment Reminder: {{invoice_number}}',
      body: 'Dear {{client_name}}, your invoice {{invoice_number}} is due on {{due_date}}.',
    }
    const mockResponse = {
      data: {
        id: 1,
        language: 'en',
        template_type: 'before_due',
        subject: 'Updated Payment Reminder: {{invoice_number}}',
        body: 'Dear {{client_name}}, your invoice {{invoice_number}} is due on {{due_date}}.',
      },
    }

    api.put.mockResolvedValue(mockResponse)

    const result = await emailTemplateService.updateTemplate(1, templateData)

    expect(api.put).toHaveBeenCalledWith('/email-templates/1', templateData)
    expect(result).toEqual(mockResponse)
  })

  it('deleteTemplate calls API with correct endpoint', async () => {
    const mockResponse = {
      status: 204,
    }

    api.delete.mockResolvedValue(mockResponse)

    const result = await emailTemplateService.deleteTemplate(1)

    expect(api.delete).toHaveBeenCalledWith('/email-templates/1')
    expect(result).toEqual(mockResponse)
  })

  it('previewTemplate calls API with correct endpoint and data', async () => {
    const templateData = {
      language: 'en',
      template_type: 'before_due',
      subject: 'Payment Reminder: {{invoice_number}}',
      body: 'Dear {{client_name}}, your invoice {{invoice_number}} is due on {{due_date}}.',
    }
    const mockResponse = {
      data: {
        subject: 'Payment Reminder: INV-2024-001',
        body: 'Dear John Doe, your invoice INV-2024-001 is due on 2024-02-15.',
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await emailTemplateService.previewTemplate(templateData)

    expect(api.post).toHaveBeenCalledWith('/email-templates/preview', templateData)
    expect(result).toEqual(mockResponse)
  })

  it('handles API errors', async () => {
    const error = new Error('Network error')

    api.get.mockRejectedValue(error)

    await expect(emailTemplateService.fetchTemplates()).rejects.toThrow('Network error')
  })

  it('handles validation errors', async () => {
    const templateData = {
      language: 'invalid',
      template_type: 'invalid',
      subject: '',
      body: '',
    }
    const error = {
      response: {
        status: 422,
        data: {
          message: 'The given data was invalid.',
          errors: {
            language: ['The selected language is invalid.'],
            template_type: ['The selected template type is invalid.'],
            subject: ['The subject field is required.'],
            body: ['The body field is required.'],
          },
        },
      },
    }

    api.post.mockRejectedValue(error)

    await expect(emailTemplateService.createTemplate(templateData)).rejects.toThrow()
  })

  it('handles not found errors', async () => {
    const error = {
      response: {
        status: 404,
        data: {
          message: 'Email template not found',
        },
      },
    }

    api.get.mockRejectedValue(error)

    await expect(emailTemplateService.getTemplate(999)).rejects.toThrow()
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

    await expect(emailTemplateService.fetchTemplates()).rejects.toThrow()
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

    await expect(emailTemplateService.deleteTemplate(1)).rejects.toThrow()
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

    await expect(emailTemplateService.fetchTemplates()).rejects.toThrow()
  })

  it('handles timeout errors', async () => {
    const error = new Error('timeout of 5000ms exceeded')

    api.get.mockRejectedValue(error)

    await expect(emailTemplateService.fetchTemplates()).rejects.toThrow('timeout of 5000ms exceeded')
  })

  it('handles network errors', async () => {
    const error = new Error('Network Error')

    api.get.mockRejectedValue(error)

    await expect(emailTemplateService.fetchTemplates()).rejects.toThrow('Network Error')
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

    await expect(emailTemplateService.fetchTemplates()).rejects.toThrow()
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

    await expect(emailTemplateService.fetchTemplates()).rejects.toThrow()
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

    const result = await emailTemplateService.fetchTemplates()

    expect(result.data.data).toEqual([])
    expect(result.data.total).toBe(0)
  })

  it('handles large datasets', async () => {
    const mockResponse = {
      data: {
        data: Array.from({ length: 100 }, (_, i) => ({
          id: i + 1,
          language: 'en',
          template_type: 'before_due',
          subject: `Template ${i + 1}: {{invoice_number}}`,
          body: `Template ${i + 1} body for {{client_name}}`,
        })),
        current_page: 1,
        last_page: 10,
        total: 1000,
      },
    }

    api.get.mockResolvedValue(mockResponse)

    const result = await emailTemplateService.fetchTemplates()

    expect(result.data.data).toHaveLength(100)
    expect(result.data.total).toBe(1000)
  })

  it('handles special characters in templates', async () => {
    const templateData = {
      language: 'de',
      template_type: 'overdue',
      subject: 'Zahlungserinnerung: {{invoice_number}}',
      body: 'Sehr geehrte/r {{client_name}},\n\nIhre Rechnung {{invoice_number}} über {{amount}} {{currency}} war am {{due_date}} fällig.\n\nMit freundlichen Grüßen',
    }
    const mockResponse = {
      data: {
        id: 1,
        language: 'de',
        template_type: 'overdue',
        subject: 'Zahlungserinnerung: {{invoice_number}}',
        body: 'Sehr geehrte/r {{client_name}},\n\nIhre Rechnung {{invoice_number}} über {{amount}} {{currency}} war am {{due_date}} fällig.\n\nMit freundlichen Grüßen',
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await emailTemplateService.createTemplate(templateData)

    expect(result.data.subject).toBe('Zahlungserinnerung: {{invoice_number}}')
    expect(result.data.body).toContain('Sehr geehrte/r')
  })

  it('handles HTML content in templates', async () => {
    const templateData = {
      language: 'en',
      template_type: 'before_due',
      subject: 'Payment Reminder: {{invoice_number}}',
      body: '<p>Dear {{client_name}},</p><p>Your invoice <strong>{{invoice_number}}</strong> is due on {{due_date}}.</p><p>Thank you!</p>',
    }
    const mockResponse = {
      data: {
        id: 1,
        language: 'en',
        template_type: 'before_due',
        subject: 'Payment Reminder: {{invoice_number}}',
        body: '<p>Dear {{client_name}},</p><p>Your invoice <strong>{{invoice_number}}</strong> is due on {{due_date}}.</p><p>Thank you!</p>',
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await emailTemplateService.createTemplate(templateData)

    expect(result.data.body).toContain('<p>')
    expect(result.data.body).toContain('<strong>')
  })

  it('handles different template types', async () => {
    const templateTypes = ['before_due', 'on_due', 'overdue']
    const mockResponses = templateTypes.map((type, index) => ({
      data: {
        id: index + 1,
        language: 'en',
        template_type: type,
        subject: `${type} template: {{invoice_number}}`,
        body: `${type} template body for {{client_name}}`,
      },
    }))

    for (let i = 0; i < templateTypes.length; i++) {
      api.post.mockResolvedValueOnce(mockResponses[i])

      const templateData = {
        language: 'en',
        template_type: templateTypes[i],
        subject: `${templateTypes[i]} template: {{invoice_number}}`,
        body: `${templateTypes[i]} template body for {{client_name}}`,
      }

      const result = await emailTemplateService.createTemplate(templateData)

      expect(result.data.template_type).toBe(templateTypes[i])
    }
  })

  it('handles different languages', async () => {
    const languages = ['en', 'de']
    const mockResponses = languages.map((lang, index) => ({
      data: {
        id: index + 1,
        language: lang,
        template_type: 'before_due',
        subject: lang === 'en' ? 'Payment Reminder: {{invoice_number}}' : 'Zahlungserinnerung: {{invoice_number}}',
        body: lang === 'en' ? 'Dear {{client_name}}' : 'Sehr geehrte/r {{client_name}}',
      },
    }))

    for (let i = 0; i < languages.length; i++) {
      api.post.mockResolvedValueOnce(mockResponses[i])

      const templateData = {
        language: languages[i],
        template_type: 'before_due',
        subject: languages[i] === 'en' ? 'Payment Reminder: {{invoice_number}}' : 'Zahlungserinnerung: {{invoice_number}}',
        body: languages[i] === 'en' ? 'Dear {{client_name}}' : 'Sehr geehrte/r {{client_name}}',
      }

      const result = await emailTemplateService.createTemplate(templateData)

      expect(result.data.language).toBe(languages[i])
    }
  })

  it('handles template preview with placeholders', async () => {
    const templateData = {
      language: 'en',
      template_type: 'before_due',
      subject: 'Payment Reminder: {{invoice_number}}',
      body: 'Dear {{client_name}}, your invoice {{invoice_number}} for {{amount}} {{currency}} is due on {{due_date}}.',
    }
    const mockResponse = {
      data: {
        subject: 'Payment Reminder: INV-2024-001',
        body: 'Dear John Doe, your invoice INV-2024-001 for 1,500.00 EUR is due on 2024-02-15.',
      },
    }

    api.post.mockResolvedValue(mockResponse)

    const result = await emailTemplateService.previewTemplate(templateData)

    expect(result.data.subject).toBe('Payment Reminder: INV-2024-001')
    expect(result.data.body).toBe('Dear John Doe, your invoice INV-2024-001 for 1,500.00 EUR is due on 2024-02-15.')
  })
})
