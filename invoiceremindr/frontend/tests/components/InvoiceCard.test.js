import { describe, it, expect, beforeEach } from 'vitest'
import { mount } from '@vue/test-utils'
import InvoiceCard from '@/components/InvoiceCard.vue'
import { createMockRouter } from '../helpers/test-utils'

describe('InvoiceCard', () => {
  let router

  beforeEach(() => {
    router = createMockRouter()
  })

  it('renders invoice information', () => {
    const invoice = {
      id: 1,
      invoice_number: 'INV-2024-001',
      client: { name: 'John Doe' },
      amount: 1500.00,
      currency: 'EUR',
      due_date: '2024-02-15',
      status: 'unpaid'
    }

    const wrapper = mount(InvoiceCard, {
      props: { invoice },
      global: { plugins: [router] }
    })

    expect(wrapper.text()).toContain('INV-2024-001')
    expect(wrapper.text()).toContain('John Doe')
    expect(wrapper.text()).toContain('1,500.00')
  })

  it('shows unpaid status badge', () => {
    const invoice = {
      id: 1,
      invoice_number: 'INV-2024-001',
      client: { name: 'John Doe' },
      amount: 1500.00,
      currency: 'EUR',
      due_date: '2024-01-15',
      status: 'unpaid'
    }

    const wrapper = mount(InvoiceCard, {
      props: { invoice },
      global: { plugins: [router] }
    })

    const statusBadge = wrapper.find('[data-testid="status-badge"]')
    expect(statusBadge.exists()).toBe(true)
    expect(statusBadge.text()).toContain('Overdue')
  })

  it('shows paid status badge', () => {
    const invoice = {
      id: 1,
      invoice_number: 'INV-2024-001',
      client: { name: 'John Doe' },
      amount: 1500.00,
      currency: 'EUR',
      due_date: '2025-12-15',
      is_paid: true  // Changed from status: 'paid' to is_paid: true
    }

    const wrapper = mount(InvoiceCard, {
      props: { invoice },
      global: { plugins: [router] }
    })

    const statusBadge = wrapper.find('[data-testid="status-badge"]')
    expect(statusBadge.exists()).toBe(true)
    expect(statusBadge.text()).toContain('Paid')
  })

  it('shows overdue styling for overdue invoices', () => {
    const invoice = {
      id: 1,
      invoice_number: 'INV-2024-001',
      client: { name: 'John Doe' },
      amount: 1500.00,
      currency: 'EUR',
      due_date: '2024-01-15',
      status: 'unpaid'
    }

    const wrapper = mount(InvoiceCard, {
      props: { invoice },
      global: { plugins: [router] }
    })

    expect(wrapper.vm.isOverdue).toBe(true)
  })

  it('shows upcoming styling for upcoming invoices', () => {
    const futureDate = new Date()
    futureDate.setDate(futureDate.getDate() + 5)
    
    const invoice = {
      id: 1,
      invoice_number: 'INV-2024-001',
      client: { name: 'John Doe' },
      amount: 1500.00,
      currency: 'EUR',
      due_date: futureDate.toISOString().split('T')[0],
      status: 'unpaid'
    }

    const wrapper = mount(InvoiceCard, {
      props: { invoice },
      global: { plugins: [router] }
    })

    expect(wrapper.vm.isOverdue).toBe(false)
  })

  it('formats date correctly', () => {
    const invoice = {
      id: 1,
      invoice_number: 'INV-2024-001',
      client: { name: 'John Doe' },
      amount: 1500.00,
      currency: 'EUR',
      due_date: '2024-02-15',
      status: 'unpaid'
    }

    const wrapper = mount(InvoiceCard, {
      props: { invoice },
      global: { plugins: [router] }
    })

    expect(wrapper.text()).toContain('2024-02-15')
  })
})
