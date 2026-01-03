# Service Factory Usage Examples

The `serviceFactory.js` module provides a factory function `createCrudService()` that auto-generates standard CRUD methods, significantly reducing boilerplate code.

## Basic Usage

### Before (invoiceService.js - old pattern)
```js
import api from './api'

const invoiceService = {
  async fetchInvoices(page = 1, filters = {}) {
    let query = `page=${page}`
    if (filters.is_paid !== undefined) query += `&is_paid=${filters.is_paid}`
    if (filters.search !== undefined) query += `&search=${encodeURIComponent(filters.search)}`
    // ... more filter handling
    return api.get(`/invoices?${query}`)
  },
  async getInvoice(id) {
    return api.get(`/invoices/${id}`)
  },
  async createInvoice(data) {
    return api.post('/invoices', data)
  },
  async updateInvoice(id, data) {
    return api.put(`/invoices/${id}`, data)
  },
  async deleteInvoice(id) {
    return api.delete(`/invoices/${id}`)
  },
  // ... custom methods
}
export default invoiceService
```

### After (with serviceFactory - new pattern)
```js
import { createCrudService } from '../utils/serviceFactory'
import api from './api'

export default createCrudService('/invoices', {
  // Custom methods for invoice-specific actions
  markPaid: (id) => api.patch(`/invoices/${id}/mark-paid`),
  sendReminder: (id, options = {}) => api.post(`/invoices/${id}/send-reminder`, options),
  sendTestReminder: (id) => api.post(`/invoices/${id}/send-test-reminder`),
  getEmailPreview: (id) => api.get(`/invoices/${id}/email-preview`),
  getReminders: (id) => api.get(`/invoices/${id}/reminders`),
})
```

**Benefits:**
- Reduced from 50+ lines to 10 lines
- Standard CRUD methods auto-generated with proper filter handling
- URLSearchParams used for clean query string building
- Same API as before (backward compatible with filters object)

---

## Generated Methods

When you call `createCrudService('/invoices')`, it automatically generates:

### `fetchAll(page = 1, filters = {})`
Fetches paginated list with optional filters.

```js
// Fetch first page
const response = await invoiceService.fetchAll()

// Fetch with pagination
const page2 = await invoiceService.fetchAll(2)

// Fetch with filters
const filtered = await invoiceService.fetchAll(1, {
  is_paid: false,
  overdue: true,
  search: 'client name',
  client_id: 5,
})

// Request becomes: GET /invoices?page=1&is_paid=0&overdue=1&search=client+name&client_id=5
```

Filter handling:
- Empty strings, null, and undefined values are skipped
- URLSearchParams automatically handles URL encoding
- Works with any filter keys (no hardcoding needed)

### `getOne(id)`
Fetch single record by ID.

```js
const invoice = await invoiceService.getOne(123)
// Request: GET /invoices/123
```

### `create(data)`
Create new record.

```js
const newInvoice = await invoiceService.create({
  client_id: 1,
  amount: 500,
  due_date: '2024-02-15',
})
// Request: POST /invoices with body
```

### `update(id, data)`
Update existing record.

```js
const updated = await invoiceService.update(123, {
  amount: 600,
  due_date: '2024-03-01',
})
// Request: PUT /invoices/123 with body
```

### `delete(id)`
Delete record.

```js
await invoiceService.delete(123)
// Request: DELETE /invoices/123
```

---

## Advanced: Custom Methods

Add service-specific methods by passing them as the second argument.

### Example 1: Email Templates
```js
// emailTemplateService.js
import { createCrudService } from '../utils/serviceFactory'
import api from './api'

export default createCrudService('/email-templates', {
  // Custom: fetch by language
  fetchByLanguage: (language) =>
    api.get(`/email-templates?language=${language}`),

  // Custom: preview template
  preview: (data) =>
    api.post('/email-templates/preview', data),

  // Custom: send test email
  sendTest: (data) =>
    api.post('/email-templates/send-test', data),
})

// Usage
const enTemplates = await emailTemplateService.fetchByLanguage('en')
const preview = await emailTemplateService.preview({ body: '...' })
```

### Example 2: Clients
```js
// clientService.js
import { createCrudService } from '../utils/serviceFactory'

export default createCrudService('/clients')

// The factory auto-generates:
// - fetchAll(page, filters) ✓
// - getOne(id) ✓
// - create(data) ✓
// - update(id, data) ✓
// - delete(id) ✓
```

### Example 3: Reminder Schedules
```js
// reminderScheduleService.js
import { createCrudService } from '../utils/serviceFactory'
import api from './api'

export default createCrudService('/reminder-schedules', {
  // Custom: test schedule
  testSchedule: (id, invoiceId) =>
    api.post(`/reminder-schedules/${id}/test`, { invoice_id: invoiceId }),
})
```

---

## Method Overriding

Custom methods can override default methods if needed.

```js
// Only override if you need special behavior
export default createCrudService('/special-endpoint', {
  // Override fetchAll with custom logic
  fetchAll: (page = 1, filters = {}) => {
    // Custom implementation...
    return api.get(`/special-endpoint?custom=logic`)
  },
})
```

---

## Error Handling

The factory methods include validation:

```js
// Will throw error: ID is required
await invoiceService.getOne()

// Will throw error: Data object is required
await invoiceService.create(null)

// Will throw error: basePath must be a non-empty string
createCrudService()
```

API errors are handled by the api.js interceptors (401 redirects to login, etc).

---

## Refactoring Checklist

To refactor an existing service:

1. Import `createCrudService`
2. Replace service object with `createCrudService(basePath, {...})`
3. Move custom methods to the customMethods object
4. Test that filters still work (any filter object works now)
5. Update component calls if method names changed (optional backwards-compat layer can be added)

**Notes:**
- `fetchAll()` and `fetchInvoices()` names differ - update imports/calls
- If method names must stay the same, create wrapper aliases:
  ```js
  const service = createCrudService('/invoices', { ... })
  export default {
    ...service,
    fetchInvoices: service.fetchAll,  // Alias
  }
  ```

---

## Performance Considerations

- **Minimal overhead**: Factory just merges objects, runs once at module load
- **Same API calls**: Generated code is identical to manual implementations
- **No runtime cost**: All logic is standard HTTP calls via axios
- **Testable**: Custom methods can be unit tested like regular services
