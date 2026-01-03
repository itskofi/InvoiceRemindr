/**
 * Validation utilities for form inputs
 * All validators return { valid: boolean, message?: string }
 */

/**
 * Check if value is not empty
 * @param {*} value - Value to validate
 * @param {string} fieldName - Field name for error message
 * @returns {Object} { valid: boolean, message?: string }
 */
export function required(value, fieldName = 'This field') {
  if (value === null || value === undefined || value === '' || (Array.isArray(value) && value.length === 0)) {
    return {
      valid: false,
      message: `${fieldName} is required`
    }
  }
  return { valid: true }
}

/**
 * Validate email format
 * @param {string} value - Email to validate
 * @returns {Object} { valid: boolean, message?: string }
 */
export function email(value) {
  // Standard email regex pattern
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/

  if (!value) {
    return {
      valid: false,
      message: 'Email is required'
    }
  }

  if (!emailRegex.test(value)) {
    return {
      valid: false,
      message: 'Please enter a valid email address'
    }
  }

  return { valid: true }
}

/**
 * Check minimum length
 * @param {string|Array} value - Value to validate
 * @param {number} min - Minimum length required
 * @returns {Object} { valid: boolean, message?: string }
 */
export function minLength(value, min) {
  const length = value ? value.length : 0

  if (length < min) {
    return {
      valid: false,
      message: `Must be at least ${min} characters`
    }
  }

  return { valid: true }
}

/**
 * Check maximum length
 * @param {string|Array} value - Value to validate
 * @param {number} max - Maximum length allowed
 * @returns {Object} { valid: boolean, message?: string }
 */
export function maxLength(value, max) {
  const length = value ? value.length : 0

  if (length > max) {
    return {
      valid: false,
      message: `Must be no more than ${max} characters`
    }
  }

  return { valid: true }
}

/**
 * Validate numeric format
 * @param {*} value - Value to validate
 * @returns {Object} { valid: boolean, message?: string }
 */
export function numeric(value) {
  if (value === '' || value === null || value === undefined) {
    return {
      valid: false,
      message: 'Please enter a number'
    }
  }

  const num = Number(value)

  if (isNaN(num)) {
    return {
      valid: false,
      message: 'Please enter a valid number'
    }
  }

  return { valid: true }
}

/**
 * Validate positive number (for amounts, quantities, etc.)
 * @param {*} value - Value to validate
 * @returns {Object} { valid: boolean, message?: string }
 */
export function positiveNumber(value) {
  if (value === '' || value === null || value === undefined) {
    return {
      valid: false,
      message: 'Please enter an amount'
    }
  }

  const num = Number(value)

  if (isNaN(num)) {
    return {
      valid: false,
      message: 'Please enter a valid number'
    }
  }

  if (num <= 0) {
    return {
      valid: false,
      message: 'Amount must be greater than zero'
    }
  }

  return { valid: true }
}

/**
 * Validate date format
 * @param {string} value - Date string to validate
 * @param {string} format - Expected format (default: 'YYYY-MM-DD')
 * @returns {Object} { valid: boolean, message?: string }
 */
export function dateFormat(value, format = 'YYYY-MM-DD') {
  if (!value) {
    return {
      valid: false,
      message: 'Date is required'
    }
  }

  // Convert format pattern to regex
  // Supports: YYYY-MM-DD, DD-MM-YYYY, MM/DD/YYYY, etc.
  let regexPattern = format
    .replace('YYYY', '\\d{4}')
    .replace('YY', '\\d{2}')
    .replace('MM', '\\d{2}')
    .replace('DD', '\\d{2}')

  const dateRegex = new RegExp(`^${regexPattern}$`)

  if (!dateRegex.test(value)) {
    return {
      valid: false,
      message: `Date must be in ${format} format`
    }
  }

  // Additional validation: check if it's a valid date
  const date = new Date(value)
  if (isNaN(date.getTime())) {
    return {
      valid: false,
      message: 'Please enter a valid date'
    }
  }

  return { valid: true }
}

/**
 * Validate URL format
 * @param {string} value - URL to validate
 * @returns {Object} { valid: boolean, message?: string }
 */
export function url(value) {
  if (!value) {
    return {
      valid: false,
      message: 'URL is required'
    }
  }

  try {
    new URL(value)
    return { valid: true }
  } catch {
    return {
      valid: false,
      message: 'Please enter a valid URL'
    }
  }
}

/**
 * Compose multiple validators to run sequentially
 * Stops at first validation failure
 * @param {...Function} validators - Validator functions to compose
 * @returns {Function} Combined validator function
 */
export function composeValidators(...validators) {
  return (value) => {
    for (const validator of validators) {
      const result = validator(value)
      if (!result.valid) {
        return result
      }
    }
    return { valid: true }
  }
}
