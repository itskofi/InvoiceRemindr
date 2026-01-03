/**
 * Date/Time Formatting Utilities with Timezone Support
 *
 * These utilities provide consistent date formatting and timezone handling
 * for the InvoiceRemindr frontend. The backend stores dates in UTC and uses
 * user timezones for reminder scheduling, so these helpers ensure proper
 * conversion and display.
 *
 * @module dateHelpers
 */

/**
 * Parse a date string or number into a Date object
 * Handles ISO strings, timestamps, and various formats
 *
 * @param {string|number|Date|null|undefined} input - Date value to parse
 * @returns {Date|null} Parsed Date object or null if input is invalid
 *
 * @example
 * parseDate('2024-01-15') // returns Date object
 * parseDate(1705276800000) // returns Date object
 * parseDate(null) // returns null
 */
export function parseDate(input) {
  if (input === null || input === undefined) {
    return null
  }

  if (input instanceof Date) {
    return input
  }

  const date = new Date(input)

  // Check if date is valid
  if (isNaN(date.getTime())) {
    return null
  }

  return date
}

/**
 * Format a date with customizable format pattern
 * Uses Intl API for locale-aware formatting with fallback to pattern-based formatting
 *
 * @param {string|number|Date|null|undefined} date - Date to format
 * @param {string} format - Format pattern (default: 'YYYY-MM-DD')
 *   Supported tokens: YYYY (4-digit year), MM (2-digit month), DD (2-digit day)
 * @returns {string} Formatted date string or empty string if date is invalid
 *
 * @example
 * formatDate('2024-01-15') // '2024-01-15'
 * formatDate('2024-01-15', 'MM/DD/YYYY') // '01/15/2024'
 * formatDate(new Date(), 'DD.MM.YYYY') // '15.01.2024'
 * formatDate(null) // ''
 */
export function formatDate(date, format = 'YYYY-MM-DD') {
  const parsed = parseDate(date)
  if (!parsed) return ''

  const year = parsed.getFullYear()
  const month = String(parsed.getMonth() + 1).padStart(2, '0')
  const day = String(parsed.getDate()).padStart(2, '0')

  return format
    .replace('YYYY', year)
    .replace('MM', month)
    .replace('DD', day)
}

/**
 * Format a date with time using customizable format pattern
 *
 * @param {string|number|Date|null|undefined} date - Date to format
 * @param {string} format - Format pattern (default: 'YYYY-MM-DD HH:mm')
 *   Supported tokens: YYYY, MM, DD, HH (hours), mm (minutes), ss (seconds)
 * @returns {string} Formatted datetime string or empty string if date is invalid
 *
 * @example
 * formatDateTime('2024-01-15T14:30:00') // '2024-01-15 14:30'
 * formatDateTime('2024-01-15T14:30:45', 'DD/MM/YYYY HH:mm:ss') // '15/01/2024 14:30:45'
 * formatDateTime(null) // ''
 */
export function formatDateTime(date, format = 'YYYY-MM-DD HH:mm') {
  const parsed = parseDate(date)
  if (!parsed) return ''

  const year = parsed.getFullYear()
  const month = String(parsed.getMonth() + 1).padStart(2, '0')
  const day = String(parsed.getDate()).padStart(2, '0')
  const hours = String(parsed.getHours()).padStart(2, '0')
  const minutes = String(parsed.getMinutes()).padStart(2, '0')
  const seconds = String(parsed.getSeconds()).padStart(2, '0')

  return format
    .replace('YYYY', year)
    .replace('MM', month)
    .replace('DD', day)
    .replace('HH', hours)
    .replace('mm', minutes)
    .replace('ss', seconds)
}

/**
 * Format a date relative to now (e.g., "2 days ago", "in 3 hours")
 * Uses locale-aware formatting
 *
 * @param {string|number|Date|null|undefined} date - Date to format
 * @returns {string} Relative date string or empty string if date is invalid
 *
 * @example
 * formatRelative(new Date()) // 'just now'
 * formatRelative(new Date(Date.now() - 2 * 24 * 60 * 60 * 1000)) // '2 days ago'
 * formatRelative(new Date(Date.now() + 3 * 60 * 60 * 1000)) // 'in 3 hours'
 * formatRelative(null) // ''
 */
export function formatRelative(date) {
  const parsed = parseDate(date)
  if (!parsed) return ''

  const now = new Date()
  const diffMs = now.getTime() - parsed.getTime()
  const diffSecs = Math.round(diffMs / 1000)
  const diffMins = Math.round(diffSecs / 60)
  const diffHours = Math.round(diffMins / 60)
  const diffDays = Math.round(diffHours / 24)

  // Future dates
  if (diffMs < 0) {
    const absDiffSecs = Math.abs(diffSecs)
    const absDiffMins = Math.round(absDiffSecs / 60)
    const absDiffHours = Math.round(absDiffMins / 60)
    const absDiffDays = Math.round(absDiffHours / 24)

    if (absDiffSecs < 60) return 'in a moment'
    if (absDiffMins < 60) return `in ${absDiffMins} minute${absDiffMins === 1 ? '' : 's'}`
    if (absDiffHours < 24) return `in ${absDiffHours} hour${absDiffHours === 1 ? '' : 's'}`
    return `in ${absDiffDays} day${absDiffDays === 1 ? '' : 's'}`
  }

  // Past dates
  if (diffSecs < 60) return 'just now'
  if (diffMins < 60) return `${diffMins} minute${diffMins === 1 ? '' : 's'} ago`
  if (diffHours < 24) return `${diffHours} hour${diffHours === 1 ? '' : 's'} ago`
  if (diffDays < 7) return `${diffDays} day${diffDays === 1 ? '' : 's'} ago`

  // For dates older than a week, fall back to formatted date
  return formatDate(parsed)
}

/**
 * Check if a date is in the past (overdue)
 * Compares at the day level (ignores time)
 *
 * @param {string|number|Date|null|undefined} dueDate - Date to check
 * @returns {boolean} True if date is in the past, false otherwise
 *
 * @example
 * isOverdue('2024-01-10') // true (if today is 2024-01-15)
 * isOverdue('2024-01-20') // false (if today is 2024-01-15)
 * isOverdue(null) // false
 */
export function isOverdue(dueDate) {
  const parsed = parseDate(dueDate)
  if (!parsed) return false

  const today = new Date()
  // Compare at day level: set both to start of day
  const dueDateStart = new Date(parsed.getFullYear(), parsed.getMonth(), parsed.getDate())
  const todayStart = new Date(today.getFullYear(), today.getMonth(), today.getDate())

  return dueDateStart < todayStart
}

/**
 * Calculate the number of days until a due date
 * Positive numbers = days in the future
 * Negative numbers = days in the past (overdue)
 * Returns 0 for today
 *
 * @param {string|number|Date|null|undefined} dueDate - Due date to calculate against
 * @returns {number} Number of days until due date (negative if overdue)
 *
 * @example
 * getDaysUntilDue('2024-01-20') // 5 (if today is 2024-01-15)
 * getDaysUntilDue('2024-01-10') // -5 (if today is 2024-01-15)
 * getDaysUntilDue('2024-01-15') // 0 (if today is 2024-01-15)
 * getDaysUntilDue(null) // 0
 */
export function getDaysUntilDue(dueDate) {
  const parsed = parseDate(dueDate)
  if (!parsed) return 0

  const today = new Date()

  // Create dates at start of day for accurate calculation
  const dueDateStart = new Date(parsed.getFullYear(), parsed.getMonth(), parsed.getDate())
  const todayStart = new Date(today.getFullYear(), today.getMonth(), today.getDate())

  const diffTime = dueDateStart.getTime() - todayStart.getTime()
  const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24))

  return diffDays
}

/**
 * Parse user input into a Date object
 * Handles common formats: YYYY-MM-DD, MM/DD/YYYY, DD.MM.YYYY, etc.
 *
 * @param {string|null|undefined} input - User input string to parse
 * @returns {Date|null} Parsed Date object or null if format is invalid
 *
 * @example
 * parseDateInput('2024-01-15') // Date object for 2024-01-15
 * parseDateInput('01/15/2024') // Date object for 2024-01-15
 * parseDateInput('15.01.2024') // Date object for 2024-01-15
 * parseDateInput('invalid') // null
 */
export function parseDateInput(input) {
  if (!input || typeof input !== 'string') return null

  // Try ISO format first (YYYY-MM-DD)
  let match = input.match(/^(\d{4})-(\d{1,2})-(\d{1,2})$/)
  if (match) {
    const [, year, month, day] = match
    const date = new Date(parseInt(year), parseInt(month) - 1, parseInt(day))
    return isNaN(date.getTime()) ? null : date
  }

  // Try MM/DD/YYYY format
  match = input.match(/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/)
  if (match) {
    const [, month, day, year] = match
    const date = new Date(parseInt(year), parseInt(month) - 1, parseInt(day))
    return isNaN(date.getTime()) ? null : date
  }

  // Try DD.MM.YYYY format
  match = input.match(/^(\d{1,2})\.(\d{1,2})\.(\d{4})$/)
  if (match) {
    const [, day, month, year] = match
    const date = new Date(parseInt(year), parseInt(month) - 1, parseInt(day))
    return isNaN(date.getTime()) ? null : date
  }

  // Try generic Date constructor
  const date = new Date(input)
  return isNaN(date.getTime()) ? null : date
}

/**
 * Convert a UTC date to a user's timezone
 * Note: This creates a visual representation of what time it is in that timezone
 * but doesn't actually change the Date object's underlying UTC time
 *
 * @param {string|number|Date|null|undefined} date - UTC date to convert
 * @param {string} timezone - IANA timezone string (e.g., 'America/New_York', 'Europe/Berlin')
 * @returns {Date} Date object representing the time in the specified timezone
 *   The Date still stores UTC internally but formatted output will show local time
 *
 * @example
 * const utcDate = new Date('2024-01-15T14:00:00Z')
 * const localDate = toUserTimezone(utcDate, 'America/New_York')
 * // localDate when formatted will show 09:00 (EST)
 *
 * @note
 * This function uses Intl API for timezone handling. The returned Date object
 * still stores UTC time internally. Use with toLocaleString() for display.
 */
export function toUserTimezone(date, timezone) {
  const parsed = parseDate(date)
  if (!parsed) return new Date()

  // JavaScript Date objects always store UTC time internally
  // To work with a specific timezone, we format and parse
  try {
    const formatter = new Intl.DateTimeFormat('en-CA', {
      year: 'numeric',
      month: '2-digit',
      day: '2-digit',
      hour: '2-digit',
      minute: '2-digit',
      second: '2-digit',
      timeZone: timezone
    })

    const parts = formatter.formatToParts(parsed)
    const values = {}

    for (const part of parts) {
      if (part.type !== 'literal') {
        values[part.type] = part.value
      }
    }

    // Create a new date in the target timezone
    const localDate = new Date(
      parseInt(values.year),
      parseInt(values.month) - 1,
      parseInt(values.day),
      parseInt(values.hour),
      parseInt(values.minute),
      parseInt(values.second)
    )

    // Calculate offset between UTC and target timezone
    const utcTime = parsed.getTime()
    const localTime = localDate.getTime()
    const offset = localTime - utcTime

    // Return adjusted date
    return new Date(utcTime + offset)
  } catch (e) {
    // If timezone is invalid, return original date
    return parsed
  }
}

/**
 * Convert a date from a user's timezone to UTC
 * Inverse operation of toUserTimezone()
 *
 * @param {string|number|Date|null|undefined} date - Local date in user's timezone
 * @param {string} timezone - IANA timezone string (e.g., 'America/New_York', 'Europe/Berlin')
 * @returns {Date} Date object representing the UTC time
 *
 * @example
 * const localDate = new Date('2024-01-15T09:00:00') // 9 AM EST
 * const utcDate = toUTC(localDate, 'America/New_York')
 * // utcDate will be 2024-01-15T14:00:00Z (2 PM UTC)
 *
 * @note
 * This function assumes the input Date represents local time in the specified timezone
 * and converts it to UTC for storage/API usage.
 */
export function toUTC(date, timezone) {
  const parsed = parseDate(date)
  if (!parsed) return new Date()

  try {
    // Create formatter for the target timezone
    const formatter = new Intl.DateTimeFormat('en-CA', {
      year: 'numeric',
      month: '2-digit',
      day: '2-digit',
      hour: '2-digit',
      minute: '2-digit',
      second: '2-digit',
      timeZone: timezone
    })

    // Format the UTC date in the target timezone
    const parts = formatter.formatToParts(parsed)
    const values = {}

    for (const part of parts) {
      if (part.type !== 'literal') {
        values[part.type] = part.value
      }
    }

    // Create local date from parsed values
    const localDate = new Date(
      parseInt(values.year),
      parseInt(values.month) - 1,
      parseInt(values.day),
      parseInt(values.hour),
      parseInt(values.minute),
      parseInt(values.second)
    )

    // Calculate offset
    const utcTime = parsed.getTime()
    const localTime = localDate.getTime()
    const offset = localTime - utcTime

    // Return date adjusted to UTC
    return new Date(utcTime - offset)
  } catch (e) {
    // If timezone is invalid, return original date
    return parsed
  }
}

/**
 * Format a date for a specific timezone display
 * Returns a localized string showing the time in that timezone
 *
 * @param {string|number|Date|null|undefined} date - Date to format
 * @param {string} timezone - IANA timezone string
 * @param {Object} options - Intl.DateTimeFormat options
 * @returns {string} Formatted datetime string in target timezone or empty string if invalid
 *
 * @example
 * formatDateInTimezone('2024-01-15T14:00:00Z', 'America/New_York')
 * // '1/15/2024, 9:00:00 AM'
 *
 * formatDateInTimezone('2024-01-15T14:00:00Z', 'Europe/Berlin', {
 *   year: 'numeric',
 *   month: 'short',
 *   day: 'numeric',
 *   hour: '2-digit',
 *   minute: '2-digit'
 * })
 * // 'Jan 15, 2024, 03:00 PM'
 */
export function formatDateInTimezone(date, timezone, options = {}) {
  const parsed = parseDate(date)
  if (!parsed) return ''

  const defaultOptions = {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit',
    second: '2-digit',
    timeZone: timezone,
    ...options
  }

  try {
    return new Intl.DateTimeFormat('en-US', defaultOptions).format(parsed)
  } catch (e) {
    return ''
  }
}

/**
 * Check if two dates are the same day (ignoring time)
 *
 * @param {string|number|Date|null|undefined} date1 - First date
 * @param {string|number|Date|null|undefined} date2 - Second date
 * @returns {boolean} True if both dates are the same calendar day
 *
 * @example
 * isSameDay('2024-01-15T09:00:00', '2024-01-15T14:00:00') // true
 * isSameDay('2024-01-15', '2024-01-16') // false
 */
export function isSameDay(date1, date2) {
  const d1 = parseDate(date1)
  const d2 = parseDate(date2)

  if (!d1 || !d2) return false

  return (
    d1.getFullYear() === d2.getFullYear() &&
    d1.getMonth() === d2.getMonth() &&
    d1.getDate() === d2.getDate()
  )
}

/**
 * Get the start of a day (00:00:00.000)
 *
 * @param {string|number|Date|null|undefined} date - Date to get start of day
 * @returns {Date} Date at midnight or null if input is invalid
 *
 * @example
 * getStartOfDay('2024-01-15T14:30:00') // 2024-01-15T00:00:00.000
 */
export function getStartOfDay(date) {
  const parsed = parseDate(date)
  if (!parsed) return null

  return new Date(parsed.getFullYear(), parsed.getMonth(), parsed.getDate())
}

/**
 * Get the end of a day (23:59:59.999)
 *
 * @param {string|number|Date|null|undefined} date - Date to get end of day
 * @returns {Date} Date at 23:59:59.999 or null if input is invalid
 *
 * @example
 * getEndOfDay('2024-01-15T14:30:00') // 2024-01-15T23:59:59.999
 */
export function getEndOfDay(date) {
  const parsed = parseDate(date)
  if (!parsed) return null

  const endDate = new Date(parsed.getFullYear(), parsed.getMonth(), parsed.getDate())
  endDate.setHours(23, 59, 59, 999)
  return endDate
}

export default {
  parseDate,
  formatDate,
  formatDateTime,
  formatRelative,
  isOverdue,
  getDaysUntilDue,
  parseDateInput,
  toUserTimezone,
  toUTC,
  formatDateInTimezone,
  isSameDay,
  getStartOfDay,
  getEndOfDay
}
