import { describe, it, expect, vi, beforeEach } from 'vitest'
import { setActivePinia, createPinia } from 'pinia'
import { useEmailTemplateStore } from '@/stores/emailTemplates'
import emailTemplateService from '@/services/emailTemplateService'

// Mock the email template service
vi.mock('@/services/emailTemplateService')

describe('EmailTemplate Store', () => {
  beforeEach(() => {
    setActivePinia(createPinia())
    vi.clearAllMocks()
  })

  it('initializes with default state', () => {
    const store = useEmailTemplateStore()
    
    expect(store.templates).toEqual([])
    expect(store.pagination).toEqual({})
    expect(store.currentTemplate).toBeNull()
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('fetchTemplates updates state with data', async () => {
    const mockTemplates = [
      {
        id: 1,
        language: 'en',
        template_type: 'before_due',
        subject: 'Payment Reminder: {{invoice_number}}',
        body: 'Dear {{client_name}}, your invoice {{invoice_number}} is due on {{due_date}}.',
      },
      {
        id: 2,
        language: 'en',
        template_type: 'on_due',
        subject: 'Payment Due Today: {{invoice_number}}',
        body: 'Dear {{client_name}}, your invoice {{invoice_number}} is due today.',
      },
    ]
    const mockPagination = {
      current_page: 1,
      last_page: 1,
      total: 2,
    }

    emailTemplateService.fetchTemplates.mockResolvedValue({
      data: {
        data: mockTemplates,
        current_page: 1,
        last_page: 1,
        total: 2,
      },
    })

    const store = useEmailTemplateStore()
    await store.fetchTemplates()

    expect(store.templates).toEqual(mockTemplates)
    expect(store.pagination).toEqual(mockPagination)
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('fetchTemplates handles errors', async () => {
    const errorMessage = 'Network error'
    emailTemplateService.fetchTemplates.mockRejectedValue(new Error(errorMessage))

    const store = useEmailTemplateStore()
    await store.fetchTemplates()

    expect(store.error).toBe(errorMessage)
    expect(store.loading).toBe(false)
  })

  it('fetchTemplates passes language filter', async () => {
    emailTemplateService.fetchTemplates.mockResolvedValue({
      data: { data: [], current_page: 1, last_page: 1, total: 0 },
    })

    const store = useEmailTemplateStore()
    await store.fetchTemplates('de')

    expect(emailTemplateService.fetchTemplates).toHaveBeenCalledWith('de')
  })

  it('fetchTemplate updates currentTemplate', async () => {
    const mockTemplate = {
      id: 1,
      language: 'en',
      template_type: 'before_due',
      subject: 'Payment Reminder: {{invoice_number}}',
      body: 'Dear {{client_name}}, your invoice {{invoice_number}} is due on {{due_date}}.',
    }

    emailTemplateService.getTemplate.mockResolvedValue({ data: mockTemplate })

    const store = useEmailTemplateStore()
    await store.fetchTemplate(1)

    expect(store.currentTemplate).toEqual(mockTemplate)
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('createTemplate returns created template', async () => {
    const mockTemplate = {
      id: 1,
      language: 'en',
      template_type: 'before_due',
      subject: 'New Template: {{invoice_number}}',
      body: 'New template body for {{client_name}}.',
    }
    const templateData = {
      language: 'en',
      template_type: 'before_due',
      subject: 'New Template: {{invoice_number}}',
      body: 'New template body for {{client_name}}.',
    }
    
    emailTemplateService.createTemplate.mockResolvedValue({ data: mockTemplate })

    const store = useEmailTemplateStore()
    const result = await store.createTemplate(templateData)

    expect(result).toEqual(mockTemplate)
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('createTemplate handles errors', async () => {
    const errorMessage = 'Validation error'
    emailTemplateService.createTemplate.mockRejectedValue(new Error(errorMessage))

    const store = useEmailTemplateStore()
    
    await expect(store.createTemplate({})).rejects.toThrow(errorMessage)
    expect(store.error).toBe(errorMessage)
    expect(store.loading).toBe(false)
  })

  it('updateTemplate returns updated template', async () => {
    const mockTemplate = {
      id: 1,
      language: 'en',
      template_type: 'before_due',
      subject: 'Updated Template: {{invoice_number}}',
      body: 'Updated template body for {{client_name}}.',
    }
    const templateData = {
      language: 'en',
      template_type: 'before_due',
      subject: 'Updated Template: {{invoice_number}}',
      body: 'Updated template body for {{client_name}}.',
    }
    
    emailTemplateService.updateTemplate.mockResolvedValue({ data: mockTemplate })

    const store = useEmailTemplateStore()
    const result = await store.updateTemplate(1, templateData)

    expect(result).toEqual(mockTemplate)
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('deleteTemplate removes template from store', async () => {
    emailTemplateService.deleteTemplate.mockResolvedValue({})

    const store = useEmailTemplateStore()
    store.templates = [
      { id: 1, subject: 'Template 1' },
      { id: 2, subject: 'Template 2' },
    ]

    await store.deleteTemplate(1)

    expect(store.templates).toEqual([{ id: 2, subject: 'Template 2' }])
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('deleteTemplate handles errors', async () => {
    const errorMessage = 'Template not found'
    emailTemplateService.deleteTemplate.mockRejectedValue(new Error(errorMessage))

    const store = useEmailTemplateStore()
    
    await expect(store.deleteTemplate(999)).rejects.toThrow(errorMessage)
    expect(store.error).toBe(errorMessage)
    expect(store.loading).toBe(false)
  })

  it('previewTemplate returns rendered template', async () => {
    const mockPreview = {
      subject: 'Payment Reminder: INV-2024-001',
      body: 'Dear John Doe, your invoice INV-2024-001 is due on 2024-02-15.',
    }
    const templateData = {
      language: 'en',
      template_type: 'before_due',
      subject: 'Payment Reminder: {{invoice_number}}',
      body: 'Dear {{client_name}}, your invoice {{invoice_number}} is due on {{due_date}}.',
    }
    
    emailTemplateService.previewTemplate.mockResolvedValue({ data: mockPreview })

    const store = useEmailTemplateStore()
    const result = await store.previewTemplate(templateData)

    expect(result).toEqual(mockPreview)
    expect(store.loading).toBe(false)
    expect(store.error).toBeNull()
  })

  it('previewTemplate handles errors', async () => {
    const errorMessage = 'Template rendering error'
    emailTemplateService.previewTemplate.mockRejectedValue(new Error(errorMessage))

    const store = useEmailTemplateStore()
    
    await expect(store.previewTemplate({})).rejects.toThrow(errorMessage)
    expect(store.error).toBe(errorMessage)
    expect(store.loading).toBe(false)
  })

  it('sets loading state during operations', async () => {
    let resolvePromise
    const promise = new Promise(resolve => {
      resolvePromise = resolve
    })
    
    emailTemplateService.fetchTemplates.mockReturnValue(promise)

    const store = useEmailTemplateStore()
    const fetchPromise = store.fetchTemplates()

    expect(store.loading).toBe(true)

    resolvePromise({ data: { data: [], current_page: 1, last_page: 1, total: 0 } })
    await fetchPromise

    expect(store.loading).toBe(false)
  })

  it('clears error on successful operations', async () => {
    const store = useEmailTemplateStore()
    store.error = 'Previous error'

    emailTemplateService.fetchTemplates.mockResolvedValue({
      data: { data: [], current_page: 1, last_page: 1, total: 0 },
    })

    await store.fetchTemplates()

    expect(store.error).toBeNull()
  })

  it('maintains error state on failed operations', async () => {
    const store = useEmailTemplateStore()
    store.error = 'Previous error'

    emailTemplateService.fetchTemplates.mockRejectedValue(new Error('New error'))

    await store.fetchTemplates()

    expect(store.error).toBe('New error')
  })

  it('handles template with special characters', async () => {
    const mockTemplate = {
      id: 1,
      language: 'de',
      template_type: 'overdue',
      subject: 'Zahlungserinnerung: {{invoice_number}}',
      body: 'Sehr geehrte/r {{client_name}},\n\nIhre Rechnung {{invoice_number}} über {{amount}} {{currency}} war am {{due_date}} fällig.\n\nMit freundlichen Grüßen',
    }

    emailTemplateService.getTemplate.mockResolvedValue({ data: mockTemplate })

    const store = useEmailTemplateStore()
    await store.fetchTemplate(1)

    expect(store.currentTemplate).toEqual(mockTemplate)
    expect(store.currentTemplate.subject).toContain('Zahlungserinnerung')
    expect(store.currentTemplate.body).toContain('Sehr geehrte/r')
  })

  it('handles template with HTML content', async () => {
    const mockTemplate = {
      id: 1,
      language: 'en',
      template_type: 'before_due',
      subject: 'Payment Reminder: {{invoice_number}}',
      body: '<p>Dear {{client_name}},</p><p>Your invoice <strong>{{invoice_number}}</strong> is due on {{due_date}}.</p><p>Thank you!</p>',
    }

    emailTemplateService.getTemplate.mockResolvedValue({ data: mockTemplate })

    const store = useEmailTemplateStore()
    await store.fetchTemplate(1)

    expect(store.currentTemplate).toEqual(mockTemplate)
    expect(store.currentTemplate.body).toContain('<p>')
    expect(store.currentTemplate.body).toContain('<strong>')
  })
})
