# Service Factory - Quick Start

Get up and running with the service factory in 5 minutes.

---

## The Problem

Look at how much boilerplate is repeated in every service:

```js
// Current pattern - lots of repetition
const invoiceService = {
  async fetchInvoices(page = 1, filters = {}) {
    let query = `page=${page}`
    // ... 10 more lines of filter handling ...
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
  // Custom methods...
}

export default invoiceService
```

**50+ lines of code for standard CRUD operations!**

---

## The Solution

Use the factory function:

```js
// With factory - clean and simple
import { createCrudService } from '../utils/serviceFactory'

export default createCrudService('/invoices')

// That's it! Automatically provides:
// - fetchAll(page, filters)
// - getOne(id)
// - create(data)
// - update(id, data)
// - delete(id)
```

**From 50+ lines to 4 lines. 5 standard CRUD methods included.**

---

## Real Examples

### Example 1: Client Service (Simple)

**Before:**
```js
import api from './api'

const clientService = {
  async fetchClients(page = 1, filters = {}) {
    const params = new URLSearchParams()
    params.append('page', page)
    if (filters.search) params.append('search', filters.search)
    if (filters.sort) params.append('sort', filters.sort)
    return api.get(`/clients?${params.toString()}`)
  },
  async getClient(id) {
    return api.get(`/clients/${id}`)
  },
  async createClient(clientData) {
    return api.post('/clients', clientData)
  },
  async updateClient(id, clientData) {
    return api.put(`/clients/${id}`, clientData)
  },
  async deleteClient(id) {
    return api.delete(`/clients/${id}`)
  }
}
export default clientService
```

**After:**
```js
import { createCrudService } from '../utils/serviceFactory'

export default createCrudService('/clients')
```

Done! 42 lines → 3 lines. Still works exactly the same.

---

### Example 2: Invoice Service (With Custom Methods)

**Before:**
```js
const invoiceService = {
  async fetchInvoices(page = 1, filters = {}) {
    let query = `page=${page}`
    if (filters.is_paid !== undefined) query += `&is_paid=${filters.is_paid}`
    if (filters.search) query += `&search=${encodeURIComponent(filters.search)}`
    // ... more filters ...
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
  async markPaid(id) {
    return api.patch(`/invoices/${id}/mark-paid`)
  },
  async sendReminder(id, options = {}) {
    return api.post(`/invoices/${id}/send-reminder`, options)
  }
}
export default invoiceService
```

**After:**
```js
import { createCrudService } from '../utils/serviceFactory'
import api from './api'

export default createCrudService('/invoices', {
  markPaid: (id) => api.patch(`/invoices/${id}/mark-paid`),
  sendReminder: (id, options = {}) => api.post(`/invoices/${id}/send-reminder`, options),
})
```

Done! 60+ lines → 10 lines. All functionality preserved, easier to read.

---

## How It Works

### Generated Methods

When you call `createCrudService('/invoices')`, you get these 5 methods:

```js
// Fetch paginated list (with filters)
await service.fetchAll(page = 1, filters = {})

// Fetch single record
await service.getOne(id)

// Create new record
await service.create(data)

// Update record
await service.update(id, data)

// Delete record
await service.delete(id)
```

### Smart Filter Handling

```js
// Filters automatically handled
await service.fetchAll(1, {
  is_paid: false,              // ✓ Included
  search: 'customer name',     // ✓ Included (URL encoded)
  category: null,              // ✗ Skipped (null)
  status: undefined,           // ✗ Skipped (undefined)
  empty: '',                   // ✗ Skipped (empty)
})

// Becomes: GET /invoices?page=1&is_paid=0&search=customer+name
```

---

## In Your Components

Use the service exactly the same way:

```js
// Vue component example
<script setup>
import { ref } from 'vue'
import invoiceService from '@/services/invoiceService'

const invoices = ref([])
const page = ref(1)
const filters = ref({ is_paid: false })

// Fetch using the service (works with factory!)
const fetchInvoices = async () => {
  const response = await invoiceService.fetchAll(page.value, filters.value)
  invoices.value = response.data
}

// Mark as paid using custom method
const handleMarkPaid = async (id) => {
  await invoiceService.markPaid(id)
  fetchInvoices() // Refresh list
}

fetchInvoices()
</script>
```

**No component changes needed!** The factory generates the same methods your components already use.

---

## Adding Custom Methods

Services often have custom actions beyond CRUD. Add them easily:

```js
import { createCrudService } from '../utils/serviceFactory'
import api from './api'

export default createCrudService('/invoices', {
  // CRUD methods: fetchAll, getOne, create, update, delete (auto-generated)

  // Custom action: mark paid
  markPaid: (id) => api.patch(`/invoices/${id}/mark-paid`),

  // Custom action: send reminder
  sendReminder: (id, options = {}) => api.post(`/invoices/${id}/send-reminder`, options),

  // Custom action: get email preview
  getEmailPreview: (id) => api.get(`/invoices/${id}/email-preview`),
})

// Usage:
await invoiceService.fetchAll()        // Auto-generated
await invoiceService.markPaid(5)       // Custom
await invoiceService.sendReminder(5)   // Custom
```

---

## Step-by-Step: Refactor Your First Service

### 1. Pick a Simple Service

Start with something basic like `clientService.js`:
- Has fetchAll, getOne, create, update, delete
- No complex filter logic
- Few custom methods

### 2. Create the Factory Version

Copy this template:
```js
import { createCrudService } from '../utils/serviceFactory'
import api from './api'  // Only if you have custom methods

export default createCrudService('/clients', {
  // Add custom methods here if any
})
```

### 3. Test It

Run the existing tests:
```bash
npm run test:unit
```

Everything should still pass!

### 4. Update Any Method Name Aliases

If components use `getClient` but factory generates `getOne`:

```js
const service = createCrudService('/clients')

export default {
  ...service,
  // Aliases for backward compatibility
  fetchClients: service.fetchAll,
  getClient: service.getOne,
  createClient: service.create,
  updateClient: service.update,
  deleteClient: service.delete,
}
```

---

## Complete File List

All the files you need:

1. **`serviceFactory.js`** - The main factory function (121 lines)
2. **`serviceFactory.spec.js`** - Tests (run to verify it works)
3. **`SERVICE_FACTORY_EXAMPLES.md`** - Detailed examples
4. **`SERVICE_FACTORY_IMPLEMENTATION.md`** - Complete guide
5. **`clientService.refactored.example.js`** - Real refactoring example

All in: `/invoiceremindr/frontend/src/utils/`

---

## Common Questions

### Q: Will my components break?
**A:** No! The factory generates the same methods. Only the service file changes.

### Q: Can I use custom methods?
**A:** Yes! Pass them as the second argument:
```js
createCrudService('/path', {
  customMethod: (id) => api.post(...)
})
```

### Q: What if I need different method names?
**A:** Use aliases:
```js
export default {
  ...createCrudService('/items'),
  getItems: service.fetchAll,
  getItem: service.getOne,
}
```

### Q: Is this only for Vue?
**A:** No! Any JavaScript app can use it (React, Vue, Svelte, vanilla JS).

### Q: How do filters work?
**A:** Any object works. Factory skips null/undefined/empty string values.

---

## Testing the Factory

Verify everything works:

```bash
# From invoiceremindr/frontend/
npm run test:unit -- serviceFactory.spec.js
```

You should see: **40+ tests passing**

---

## Next Steps

1. Read `SERVICE_FACTORY_EXAMPLES.md` for more examples
2. Review `clientService.refactored.example.js` to see a real refactoring
3. Pick a simple service to refactor (start with clients or templates)
4. Use `SERVICE_FACTORY_IMPLEMENTATION.md` as a detailed reference

---

## Get Help

- **Usage examples:** See `SERVICE_FACTORY_EXAMPLES.md`
- **Implementation guide:** See `SERVICE_FACTORY_IMPLEMENTATION.md`
- **Source code:** See `serviceFactory.js` (well-commented)
- **Tests:** See `serviceFactory.spec.js` (shows all features)
- **Real example:** See `clientService.refactored.example.js`
