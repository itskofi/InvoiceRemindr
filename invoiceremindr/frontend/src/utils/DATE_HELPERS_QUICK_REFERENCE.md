# Date Helpers - Quick Reference Card

## Import

```javascript
import {
  formatDate,
  formatDateTime,
  formatRelative,
  isOverdue,
  getDaysUntilDue,
  parseDate,
  parseDateInput,
  toUserTimezone,
  toUTC,
  formatDateInTimezone,
  isSameDay,
  getStartOfDay,
  getEndOfDay
} from '@/utils/dateHelpers'
```

## Most Common Functions

### Display a Date
```javascript
formatDate('2024-01-15')           // '2024-01-15'
formatDate('2024-01-15', 'MM/DD/YYYY')  // '01/15/2024'
```

### Check if Overdue
```javascript
if (isOverdue(invoice.due_date)) {
  // Show overdue badge
}
```

### Show "Days Until Due"
```javascript
const days = getDaysUntilDue(invoice.due_date)
// days = 5 (future), -5 (overdue), 0 (today)
```

### Show Relative Date ("2 days ago")
```javascript
formatRelative(activity.created_at)  // '2 days ago'
```

## Format Patterns

### formatDate() Tokens
| Token | Example | Output |
|-------|---------|--------|
| `YYYY` | Year | 2024 |
| `MM` | Month | 01 |
| `DD` | Day | 15 |

### formatDateTime() Tokens
| Token | Example | Output |
|-------|---------|--------|
| `YYYY`, `MM`, `DD` | Date tokens | 2024-01-15 |
| `HH` | Hours | 14 |
| `mm` | Minutes | 30 |
| `ss` | Seconds | 45 |

## Complete Examples by Use Case

### Vue Component - Invoice Card
```vue
<template>
  <div class="invoice-card">
    <p class="due-date">Due: {{ formatDate(invoice.due_date) }}</p>
    <span v-if="isOverdue(invoice.due_date)" class="badge-red">
      Overdue {{ Math.abs(getDaysUntilDue(invoice.due_date)) }} days
    </span>
    <span v-else class="badge-blue">
      {{ getDaysUntilDue(invoice.due_date) }} days remaining
    </span>
  </div>
</template>

<script setup>
import { formatDate, isOverdue, getDaysUntilDue } from '@/utils/dateHelpers'
</script>
```

### Activity Feed
```vue
<template>
  <ul class="activity-feed">
    <li v-for="activity in activities" :key="activity.id">
      {{ activity.description }}
      <small>{{ formatRelative(activity.created_at) }}</small>
    </li>
  </ul>
</template>

<script setup>
import { formatRelative } from '@/utils/dateHelpers'
</script>
```

### Pinia Store - Invoice Filtering
```javascript
import { isOverdue, getDaysUntilDue } from '@/utils/dateHelpers'

const overdueInvoices = computed(() =>
  state.invoices.filter(inv => isOverdue(inv.due_date) && !inv.is_paid)
)

const upcomingInvoices = computed(() =>
  state.invoices.filter(inv => {
    const days = getDaysUntilDue(inv.due_date)
    return days > 0 && days <= 7 && !inv.is_paid
  })
)
```

### Timezone Display
```javascript
const userTimezone = store.user.timezone // 'America/New_York'

// Display server time in user's timezone
const displayTime = formatDateInTimezone(
  serverDate,
  userTimezone
)

// Send user's local time as UTC to API
const apiDate = toUTC(userLocalDate, userTimezone)
```

### Date Input from User
```javascript
const handleDateInput = (input) => {
  const parsed = parseDateInput(input)
  if (parsed) {
    invoice.due_date = formatDate(parsed)  // Store as ISO
  } else {
    error.value = 'Invalid date format'
  }
}
```

## Null/Undefined Safety

All functions handle invalid/missing data:

```javascript
formatDate(null)           // ''
isOverdue(undefined)       // false
getDaysUntilDue(null)      // 0
parseDate('invalid')       // null
formatRelative(null)       // ''
parseDateInput('')         // null
```

## Common Timezones

**US/Canada:**
- `America/New_York` (EST/EDT)
- `America/Chicago` (CST/CDT)
- `America/Denver` (MST/MDT)
- `America/Los_Angeles` (PST/PDT)
- `America/Toronto` (EST/EDT - Canada)

**Europe:**
- `Europe/London` (GMT/BST)
- `Europe/Berlin` (CET/CEST)
- `Europe/Paris` (CET/CEST)
- `Europe/Madrid` (CET/CEST)
- `Europe/Rome` (CET/CEST)

**Asia/Pacific:**
- `Asia/Tokyo`
- `Asia/Shanghai`
- `Asia/Singapore`
- `Australia/Sydney`
- `Australia/Melbourne`

**Special:**
- `UTC` (no offset)

## Do's and Don'ts

### Do
```javascript
// Consistent date display
const dateStr = formatDate(invoice.due_date)

// Safe null handling
const days = getDaysUntilDue(invoice.due_date) || 0

// Timezone-aware display
const localTime = formatDateInTimezone(date, userTimezone)
```

### Don't
```javascript
// Scattered formatting
new Date(invoice.due_date).toLocaleDateString()

// Unsafe null access
getDaysUntilDue(invoice.due_date).toFixed(0)  // Can fail

// Hardcoded timezones
new Date(date).toLocaleString('en-US')  // Ignores user preference
```

## Return Values Quick Reference

| Function | Returns | Null/Invalid |
|----------|---------|--------------|
| `parseDate()` | `Date` | `null` |
| `formatDate()` | `string` | `''` (empty) |
| `formatDateTime()` | `string` | `''` (empty) |
| `formatRelative()` | `string` | `''` (empty) |
| `isOverdue()` | `boolean` | `false` |
| `getDaysUntilDue()` | `number` | `0` |
| `parseDateInput()` | `Date` | `null` |
| `toUserTimezone()` | `Date` | original date |
| `toUTC()` | `Date` | original date |
| `formatDateInTimezone()` | `string` | `''` (empty) |
| `isSameDay()` | `boolean` | `false` |
| `getStartOfDay()` | `Date` | `null` |
| `getEndOfDay()` | `Date` | `null` |

## Testing Tips

```javascript
// Use fixed dates for predictable tests
const refDate = '2024-01-15'

// Test overdue
expect(isOverdue('2024-01-10')).toBe(true)
expect(isOverdue('2024-01-20')).toBe(false)

// Test day calculations with controlled dates
const tomorrow = new Date(Date.now() + 24*60*60*1000)
  .toISOString()
  .split('T')[0]
expect(getDaysUntilDue(tomorrow)).toBe(1)

// Test formatting consistency
expect(formatDate(refDate)).toBe('2024-01-15')
expect(formatDate(refDate, 'MM/DD/YYYY')).toBe('01/15/2024')
```

## Performance Notes

- All functions are synchronous
- No external API calls
- Safe to use in computed properties
- Timezone conversions use native Intl API (compiled to machine code)
- No memory leaks (pure functions)

## Related Documentation

- Full reference: `DATE_HELPERS_USAGE.md`
- Implementation details: See root `DATE_HELPERS_IMPLEMENTATION.md`
- Source code: `dateHelpers.js`
