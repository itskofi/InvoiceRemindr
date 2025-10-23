import { describe, it, expect, vi } from 'vitest'
import { mount } from '@vue/test-utils'
import InvoiceCard from '@/components/InvoiceCard.vue'

describe('InvoiceCard', () => {
  const mockInvoice = {
    id: 1,
    invoice_number: 'INV-2024-001',
    amount: '1500.00',
    currency: 'EUR',
    due_date: '2024-02-15',
    is_paid: false,
    client: {
      name: 'John Doe',
      email: 'john@example.com',
    },
  }

  it('renders invoice information correctly', () => {
    const wrapper = mount(InvoiceCard, {
      props: {
        invoice: mockInvoice,
      },
    })

    expect(wrapper.text()).toContain('INV-2024-001')
    expect(wrapper.text()).toContain('John Doe')
    expect(wrapper.text()).toContain('1,500.00 EUR')
    expect(wrapper.text()).toContain('2024-02-15')
  })

  it('shows unpaid status badge', () => {
    const wrapper = mount(InvoiceCard, {
      props: {
        invoice: mockInvoice,
      },
    })

    const statusBadge = wrapper.find('[data-testid="status-badge"]')
    expect(statusBadge.exists()).toBe(true)
    expect(statusBadge.text()).toContain('Unpaid')
  })

  it('shows paid status badge for paid invoices', () => {
    const paidInvoice = { ...mockInvoice, is_paid: true }
    const wrapper = mount(InvoiceCard, {
      props: {
        invoice: paidInvoice,
      },
    })

    const statusBadge = wrapper.find('[data-testid="status-badge"]')
    expect(statusBadge.text()).toContain('Paid')
  })

  it('emits mark-paid event when mark paid button is clicked', async () => {
    const wrapper = mount(InvoiceCard, {
      props: {
        invoice: mockInvoice,
      },
    })

    const markPaidButton = wrapper.find('[data-testid="mark-paid-button"]')
    await markPaidButton.trigger('click')

    expect(wrapper.emitted('mark-paid')).toBeTruthy()
    expect(wrapper.emitted('mark-paid')[0]).toEqual([mockInvoice.id])
  })

  it('emits edit event when edit button is clicked', async () => {
    const wrapper = mount(InvoiceCard, {
      props: {
        invoice: mockInvoice,
      },
    })

    const editButton = wrapper.find('[data-testid="edit-button"]')
    await editButton.trigger('click')

    expect(wrapper.emitted('edit')).toBeTruthy()
    expect(wrapper.emitted('edit')[0]).toEqual([mockInvoice.id])
  })

  it('emits delete event when delete button is clicked', async () => {
    const wrapper = mount(InvoiceCard, {
      props: {
        invoice: mockInvoice,
      },
    })

    const deleteButton = wrapper.find('[data-testid="delete-button"]')
    await deleteButton.trigger('click')

    expect(wrapper.emitted('delete')).toBeTruthy()
    expect(wrapper.emitted('delete')[0]).toEqual([mockInvoice.id])
  })

  it('shows overdue styling for overdue invoices', () => {
    const overdueInvoice = {
      ...mockInvoice,
      due_date: '2024-01-01', // Past date
    }
    
    const wrapper = mount(InvoiceCard, {
      props: {
        invoice: overdueInvoice,
      },
    })

    const card = wrapper.find('[data-testid="invoice-card"]')
    expect(card.classes()).toContain('border-red-200')
  })

  it('shows upcoming styling for upcoming invoices', () => {
    const upcomingInvoice = {
      ...mockInvoice,
      due_date: new Date(Date.now() + 3 * 24 * 60 * 60 * 1000).toISOString().split('T')[0], // 3 days from now
    }
    
    const wrapper = mount(InvoiceCard, {
      props: {
        invoice: upcomingInvoice,
      },
    })

    const card = wrapper.find('[data-testid="invoice-card"]')
    expect(card.classes()).toContain('border-yellow-200')
  })

  it('formats currency correctly', () => {
    const wrapper = mount(InvoiceCard, {
      props: {
        invoice: mockInvoice,
      },
    })

    expect(wrapper.text()).toContain('1,500.00 EUR')
  })

  it('formats date correctly', () => {
    const wrapper = mount(InvoiceCard, {
      props: {
        invoice: mockInvoice,
      },
    })

    expect(wrapper.text()).toContain('Feb 15, 2024')
  })
})
