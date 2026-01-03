# Date Helpers Utilities

A comprehensive set of date formatting and timezone utilities for the InvoiceRemindr frontend. These utilities provide consistent date handling with timezone support, matching the backend's UTC storage and user timezone scheduling.

## Overview

The InvoiceRemindr backend:
- Stores all dates in UTC
- Uses user timezones for reminder scheduling
- Sends due dates and timestamps as ISO strings

This module provides utilities to:
- Parse dates from various formats
- Format dates for display in multiple formats
- Calculate days until due/overdue status
- Handle timezone conversions for user-specific display
- Compare dates correctly at the day level

## Installation

No additional dependencies required - uses native JavaScript Date API and Intl API.

```javascript
import {
  formatDate,
  isOverdue,
  getDaysUntilDue,
  toUserTimezone
} from '@/utils/dateHelpers'
```

## Core Functions

### Parsing

#### `parseDate(input)`
Parse a date string or number into a Date object. Handles ISO strings, timestamps, and various formats.

```javascript
parseDate('2024-01-15') // Date object
parseDate(1705276800000) // Date object from timestamp
parseDate(new Date()) // Returns Date as-is
parseDate(null) // null
parseDate('invalid') // null
```

#### `parseDateInput(input)`
Parse user input into a Date object. Handles common date formats.

```javascript
parseDateInput('2024-01-15') // YYYY-MM-DD
parseDateInput('01/15/2024') // MM/DD/YYYY
parseDateInput('15.01.2024') // DD.MM.YYYY
parseDateInput('invalid') // null
```

### Formatting

#### `formatDate(date, format = 'YYYY-MM-DD')`
Format a date with customizable pattern.

```javascript
formatDate('2024-01-15') // '2024-01-15'
formatDate('2024-01-15', 'MM/DD/YYYY') // '01/15/2024'
formatDate('2024-01-15', 'DD.MM.YYYY') // '15.01.2024'
formatDate(null) // ''
```

Supported tokens: `YYYY`, `MM`, `DD`

#### `formatDateTime(date, format = 'YYYY-MM-DD HH:mm')`
Format a date with time.

```javascript
formatDateTime('2024-01-15T14:30:00') // '2024-01-15 14:30'
formatDateTime('2024-01-15T14:30:45', 'DD/MM/YYYY HH:mm:ss')
// '15/01/2024 14:30:45'
```

Supported tokens: `YYYY`, `MM`, `DD`, `HH`, `mm`, `ss`

#### `formatRelative(date)`
Format a date relative to now for human-friendly display.

```javascript
formatRelative(new Date()) // 'just now'
formatRelative(new Date(Date.now() - 2 * 24 * 60 * 60 * 1000)) // '2 days ago'
formatRelative(new Date(Date.now() + 3 * 60 * 60 * 1000)) // 'in 3 hours'
```

### Date Calculations

#### `isOverdue(dueDate)`
Check if a date is in the past (overdue). Compares at day level.

```javascript
isOverdue('2024-01-10') // true (if today is 2024-01-15)
isOverdue('2024-01-20') // false
isOverdue(null) // false
```

#### `getDaysUntilDue(dueDate)`
Calculate days until due date. Positive = future, negative = overdue.

```javascript
getDaysUntilDue('2024-01-20') // 5 (if today is 2024-01-15)
getDaysUntilDue('2024-01-10') // -5 (overdue)
getDaysUntilDue('2024-01-15') // 0 (today)
getDaysUntilDue(null) // 0
```

#### `isSameDay(date1, date2)`
Check if two dates are the same calendar day.

```javascript
isSameDay('2024-01-15T09:00:00', '2024-01-15T14:00:00') // true
isSameDay('2024-01-15', '2024-01-16') // false
```

### Day Boundaries

#### `getStartOfDay(date)`
Get the start of a day (00:00:00.000).

```javascript
getStartOfDay('2024-01-15T14:30:00') // 2024-01-15T00:00:00.000
```

#### `getEndOfDay(date)`
Get the end of a day (23:59:59.999).

```javascript
getEndOfDay('2024-01-15T14:30:00') // 2024-01-15T23:59:59.999
```

### Timezone Handling

#### `toUserTimezone(date, timezone)`
Convert a UTC date to display time in a user's timezone.

```javascript
const utcDate = new Date('2024-01-15T14:00:00Z')
const localDate = toUserTimezone(utcDate, 'America/New_York')
// Will display as 9:00 AM EST when formatted
```

**Note:** JavaScript Date objects always store UTC internally. This function adjusts the display representation. Use the result with formatting functions.

#### `toUTC(date, timezone)`
Convert from a user's timezone to UTC for storage/API usage.

```javascript
const localDate = new Date('2024-01-15T09:00:00') // 9 AM EST
const utcDate = toUTC(localDate, 'America/New_York')
// utcDate will be 2024-01-15T14:00:00Z
```

#### `formatDateInTimezone(date, timezone, options)`
Format a date with specific timezone display.

```javascript
formatDateInTimezone('2024-01-15T14:00:00Z', 'America/New_York')
// '1/15/2024, 9:00:00 AM'

formatDateInTimezone(
  '2024-01-15T14:00:00Z',
  'Europe/Berlin',
  { month: 'short', day: 'numeric' }
)
// 'Jan 15, 2024, 3:00 PM'
```

## Common Use Cases

### Display Invoice Due Date

```javascript
// In a Vue component
<template>
  <div>
    <p>Due: {{ formatDate(invoice.due_date) }}</p>
    <p v-if="isOverdue(invoice.due_date)" class="text-red-600">
      Overdue by {{ Math.abs(getDaysUntilDue(invoice.due_date)) }} days
    </p>
  </div>
</template>

<script setup>
import { formatDate, isOverdue, getDaysUntilDue } from '@/utils/dateHelpers'

const props = defineProps({
  invoice: Object
})
</script>
```

### Activity Feed with Relative Dates

```javascript
// In dashboard/ActivityFeed.vue
<template>
  <ul>
    <li v-for="activity in activities" :key="activity.id">
      {{ activity.description }}
      <time>{{ formatRelative(activity.created_at) }}</time>
    </li>
  </ul>
</template>

<script setup>
import { formatRelative } from '@/utils/dateHelpers'
</script>
```

### Invoice Status Badges

```javascript
// In InvoiceCard.vue
const statusClass = computed(() => {
  if (invoice.is_paid) return 'bg-green-100'
  if (isOverdue(invoice.due_date)) return 'bg-red-100'
  if (getDaysUntilDue(invoice.due_date) <= 7) return 'bg-yellow-100'
  return 'bg-gray-100'
})

const statusText = computed(() => {
  if (invoice.is_paid) return 'Paid'
  if (isOverdue(invoice.due_date)) return 'Overdue'
  const days = getDaysUntilDue(invoice.due_date)
  return days === 0 ? 'Due Today' : `Due in ${days} days`
})
```

### User Timezone Display

```javascript
// In settings/UserTimezone.vue
// Assuming user has stored timezone preference
const userTimezone = useUserStore().timezone // 'America/New_York'

const displayTime = computed(() => {
  return formatDateInTimezone(
    serverDate.value,
    userTimezone,
    {
      year: 'numeric',
      month: '2-digit',
      day: '2-digit',
      hour: '2-digit',
      minute: '2-digit',
      timeZone: userTimezone
    }
  )
})
```

### Date Input Validation

```javascript
// In invoice/InvoiceForm.vue
const handleDateInput = (input) => {
  const parsed = parseDateInput(input)
  if (parsed) {
    invoice.due_date = formatDate(parsed) // Store as ISO string
  } else {
    error.value = 'Invalid date format'
  }
}
```

### Reminder Schedule Calculations

```javascript
// Backend schedules reminders at offsets (days before/after due date)
// Frontend needs to calculate when the next reminder is due

const daysUntilReminder = computed(() => {
  const offset = reminderSchedule.offset // e.g., -7 (7 days before)
  const dueDateOffset = new Date(invoice.due_date)
  dueDateOffset.setDate(dueDateOffset.getDate() + offset)

  return getDaysUntilDue(dueDateOffset)
})
```

## Timezone Strings

Valid IANA timezone strings (used in `toUserTimezone`, `toUTC`, `formatDateInTimezone`):

**Common North American:**
- `America/New_York`
- `America/Chicago`
- `America/Denver`
- `America/Los_Angeles`
- `America/Toronto`
- `America/Vancouver`

**Common European:**
- `Europe/London`
- `Europe/Berlin`
- `Europe/Paris`
- `Europe/Madrid`
- `Europe/Rome`
- `Europe/Amsterdam`

**Other:**
- `Asia/Tokyo`
- `Asia/Shanghai`
- `Asia/Singapore`
- `Australia/Sydney`
- `Australia/Melbourne`
- `UTC`

See [IANA Timezone Database](https://www.iana.org/time-zones) for complete list.

## Error Handling

All functions handle null/undefined gracefully:

```javascript
formatDate(null) // '' (empty string)
getDaysUntilDue(undefined) // 0
isOverdue(null) // false
parseDate('invalid') // null
```

Invalid timezone strings in timezone functions fallback to returning the original date.

## Performance Considerations

- Functions use native Date API - no external dependencies
- Timezone conversions use Intl API (built-in browser support)
- All functions are pure (no side effects)
- Results can be safely memoized in Vue computed properties

## Testing

```javascript
// Example tests
describe('dateHelpers', () => {
  it('formats date correctly', () => {
    expect(formatDate('2024-01-15')).toBe('2024-01-15')
  })

  it('detects overdue invoices', () => {
    expect(isOverdue('2024-01-10')).toBe(true)
  })

  it('calculates days until due', () => {
    const tomorrow = new Date(Date.now() + 24 * 60 * 60 * 1000)
      .toISOString()
      .split('T')[0]
    expect(getDaysUntilDue(tomorrow)).toBe(1)
  })
})
```

## Migration from Old Code

Before:
```javascript
// Inconsistent date formatting scattered through components
const formattedDate = new Date(invoice.due_date).toLocaleDateString('en-US', {
  year: 'numeric',
  month: 'short',
  day: 'numeric'
})
```

After:
```javascript
// Centralized, reusable formatting
import { formatDate } from '@/utils/dateHelpers'
const formattedDate = formatDate(invoice.due_date, 'YYYY-MM-DD')
```

## Related Modules

- `stores/invoices.js` - Uses date comparisons for filtering
- `stores/reminderSchedules.js` - Handles reminder timing calculations
- Components throughout app - Use these utilities for consistent display
