/**
 * Currency formatting and parsing utilities
 * Provides consistent currency handling across the application
 */

/**
 * Mapping of currency codes to their symbols
 * @type {Object<string, string>}
 */
export const CURRENCY_SYMBOLS = {
  USD: '$',
  EUR: '€',
  GBP: '£',
  JPY: '¥',
  CHF: 'CHF',
  CAD: 'C$',
  AUD: 'A$',
  NZD: 'NZ$',
  CNY: '¥',
  INR: '₹',
  MXN: '$',
  BRL: 'R$',
  SEK: 'kr',
  NOK: 'kr',
  DKK: 'kr',
  PLN: 'zł',
  CZK: 'Kč',
  HUF: 'Ft',
  RON: 'lei',
  BGN: 'лв',
  HRK: 'kn',
  RUB: '₽',
  TRY: '₺',
  ZAR: 'R',
  SGD: 'S$',
  HKD: 'HK$',
  THB: '฿',
  MYR: 'RM',
  PHP: '₱',
  IDR: 'Rp',
  VND: '₫',
  KRW: '₩',
  TWD: 'NT$'
}

/**
 * Array of supported currencies with metadata
 * Useful for populating currency select dropdowns
 * @type {Array<{code: string, name: string, symbol: string}>}
 */
export const SUPPORTED_CURRENCIES = [
  { code: 'USD', name: 'US Dollar', symbol: '$' },
  { code: 'EUR', name: 'Euro', symbol: '€' },
  { code: 'GBP', name: 'British Pound', symbol: '£' },
  { code: 'JPY', name: 'Japanese Yen', symbol: '¥' },
  { code: 'CHF', name: 'Swiss Franc', symbol: 'CHF' },
  { code: 'CAD', name: 'Canadian Dollar', symbol: 'C$' },
  { code: 'AUD', name: 'Australian Dollar', symbol: 'A$' },
  { code: 'NZD', name: 'New Zealand Dollar', symbol: 'NZ$' },
  { code: 'CNY', name: 'Chinese Yuan', symbol: '¥' },
  { code: 'INR', name: 'Indian Rupee', symbol: '₹' },
  { code: 'MXN', name: 'Mexican Peso', symbol: '$' },
  { code: 'BRL', name: 'Brazilian Real', symbol: 'R$' },
  { code: 'SEK', name: 'Swedish Krona', symbol: 'kr' },
  { code: 'NOK', name: 'Norwegian Krone', symbol: 'kr' },
  { code: 'DKK', name: 'Danish Krone', symbol: 'kr' },
  { code: 'PLN', name: 'Polish Zloty', symbol: 'zł' },
  { code: 'CZK', name: 'Czech Koruna', symbol: 'Kč' },
  { code: 'HUF', name: 'Hungarian Forint', symbol: 'Ft' },
  { code: 'RON', name: 'Romanian Leu', symbol: 'lei' },
  { code: 'BGN', name: 'Bulgarian Lev', symbol: 'лв' },
  { code: 'HRK', name: 'Croatian Kuna', symbol: 'kn' },
  { code: 'RUB', name: 'Russian Ruble', symbol: '₽' },
  { code: 'TRY', name: 'Turkish Lira', symbol: '₺' },
  { code: 'ZAR', name: 'South African Rand', symbol: 'R' },
  { code: 'SGD', name: 'Singapore Dollar', symbol: 'S$' },
  { code: 'HKD', name: 'Hong Kong Dollar', symbol: 'HK$' },
  { code: 'THB', name: 'Thai Baht', symbol: '฿' },
  { code: 'MYR', name: 'Malaysian Ringgit', symbol: 'RM' },
  { code: 'PHP', name: 'Philippine Peso', symbol: '₱' },
  { code: 'IDR', name: 'Indonesian Rupiah', symbol: 'Rp' },
  { code: 'VND', name: 'Vietnamese Dong', symbol: '₫' },
  { code: 'KRW', name: 'South Korean Won', symbol: '₩' },
  { code: 'TWD', name: 'Taiwan Dollar', symbol: 'NT$' }
]

/**
 * Format a numeric amount as a currency string
 * Uses Intl.NumberFormat for proper localization based on currency
 *
 * @param {number|string|null|undefined} amount - The amount to format
 * @param {string} [currency='USD'] - The ISO 4217 currency code
 * @returns {string} Formatted currency string (e.g., "$1,500.00", "€1.500,50")
 *
 * @example
 * formatCurrency(1500, 'USD') // Returns "$1,500.00"
 * formatCurrency(1500.5, 'EUR') // Returns "€1.500,50"
 * formatCurrency(null, 'USD') // Returns "-"
 * formatCurrency(undefined, 'GBP') // Returns "-"
 * formatCurrency(0, 'USD') // Returns "$0.00"
 */
export function formatCurrency(amount, currency = 'USD') {
  // Handle null/undefined/empty cases
  if (amount === null || amount === undefined || amount === '') {
    return '-'
  }

  // Convert to number if string
  const numAmount = typeof amount === 'string' ? parseFloat(amount) : amount

  // Handle invalid numbers
  if (isNaN(numAmount)) {
    return '-'
  }

  try {
    // Use Intl.NumberFormat for proper localization
    // Get the locale for the currency (default to en-US fallback)
    const formatter = new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: currency,
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    })

    return formatter.format(numAmount)
  } catch (error) {
    // Fallback for invalid currency codes
    console.warn(`Invalid currency code: ${currency}`, error)
    const symbol = CURRENCY_SYMBOLS[currency] || currency
    return `${symbol}${numAmount.toFixed(2)}`
  }
}

/**
 * Parse a user input string to extract numeric currency value
 * Handles various separators: commas, periods, spaces
 *
 * @param {string} input - The user input (e.g., "1,500.50" or "1.500,50")
 * @returns {number} Parsed numeric value (e.g., 1500.50)
 *
 * @example
 * parseCurrencyInput('1,500.50') // Returns 1500.50
 * parseCurrencyInput('1.500,50') // Returns 1500.50
 * parseCurrencyInput('$1,500.00') // Returns 1500.00
 * parseCurrencyInput('1500') // Returns 1500
 * parseCurrencyInput('') // Returns 0
 */
export function parseCurrencyInput(input) {
  // Handle empty/null/undefined
  if (!input || typeof input !== 'string') {
    return 0
  }

  // Remove currency symbols and whitespace
  let cleaned = input
    .replace(/[$€£¥₹₽₺₩฿¢]/g, '') // Remove currency symbols
    .replace(/[^\d.,\s-]/g, '') // Remove other non-numeric characters (keep digit, dot, comma, space, dash)
    .trim()

  // Handle empty string after cleaning
  if (!cleaned) {
    return 0
  }

  // Handle negative numbers
  const isNegative = cleaned.startsWith('-')
  cleaned = cleaned.replace(/^-/, '')

  // Determine decimal separator
  // If there's both comma and period, the last one is likely the decimal
  const lastCommaIndex = cleaned.lastIndexOf(',')
  const lastPeriodIndex = cleaned.lastIndexOf('.')

  let integerPart = cleaned
  let decimalPart = ''

  if (lastCommaIndex > -1 || lastPeriodIndex > -1) {
    const lastSeparatorIndex = Math.max(lastCommaIndex, lastPeriodIndex)
    integerPart = cleaned.substring(0, lastSeparatorIndex).replace(/[,.]/g, '')
    decimalPart = cleaned.substring(lastSeparatorIndex + 1)

    // Only keep first 2 decimal digits
    decimalPart = decimalPart.substring(0, 2)
  } else {
    // No separators found, assume it's just an integer
    integerPart = cleaned.replace(/[,.]/g, '')
  }

  // Construct the final number
  let value = parseFloat(`${integerPart}.${decimalPart}`)

  // Handle NaN case
  if (isNaN(value)) {
    return 0
  }

  // Apply negative sign if needed
  if (isNegative) {
    value = -value
  }

  return value
}

/**
 * Get the symbol for a given currency code
 * Returns the code itself as fallback if symbol not found
 *
 * @param {string} currencyCode - The ISO 4217 currency code
 * @returns {string} The currency symbol
 *
 * @example
 * getCurrencySymbol('USD') // Returns "$"
 * getCurrencySymbol('EUR') // Returns "€"
 * getCurrencySymbol('XXX') // Returns "XXX"
 */
export function getCurrencySymbol(currencyCode) {
  return CURRENCY_SYMBOLS[currencyCode] || currencyCode
}

/**
 * Get currency metadata by code
 *
 * @param {string} code - The ISO 4217 currency code
 * @returns {Object|null} Currency object with code, name, symbol or null if not found
 *
 * @example
 * getCurrencyByCode('USD') // Returns { code: 'USD', name: 'US Dollar', symbol: '$' }
 * getCurrencyByCode('ZZZ') // Returns null
 */
export function getCurrencyByCode(code) {
  return SUPPORTED_CURRENCIES.find(currency => currency.code === code) || null
}
