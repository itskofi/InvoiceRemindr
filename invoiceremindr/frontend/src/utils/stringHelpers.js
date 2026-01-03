/**
 * String manipulation utilities for the frontend
 * Provides common string operations with graceful null/undefined handling
 */

/**
 * Truncate a string to a maximum length with optional suffix
 * @param {string|null|undefined} str - String to truncate
 * @param {number} maxLength - Maximum length before truncation
 * @param {string} [suffix='...'] - Suffix to append when truncated
 * @returns {string} Truncated string or empty string if input is falsy
 * @example
 * truncate('Hello World', 5) // 'He...'
 * truncate('Hi', 5) // 'Hi'
 * truncate(null, 5) // ''
 */
export function truncate(str, maxLength, suffix = '...') {
  if (!str || typeof str !== 'string') {
    return '';
  }

  if (str.length <= maxLength) {
    return str;
  }

  return str.slice(0, maxLength - suffix.length) + suffix;
}

/**
 * Capitalize the first letter of a string
 * @param {string|null|undefined} str - String to capitalize
 * @returns {string} Capitalized string or empty string if input is falsy
 * @example
 * capitalize('hello') // 'Hello'
 * capitalize('HELLO') // 'HELLO'
 * capitalize('') // ''
 */
export function capitalize(str) {
  if (!str || typeof str !== 'string') {
    return '';
  }

  return str.charAt(0).toUpperCase() + str.slice(1);
}

/**
 * Convert a string to kebab-case (lowercase with hyphens)
 * @param {string|null|undefined} str - String to convert
 * @returns {string} Kebab-cased string or empty string if input is falsy
 * @example
 * kebabCase('HelloWorld') // 'hello-world'
 * kebabCase('hello world') // 'hello-world'
 * kebabCase('hello_world') // 'hello-world'
 */
export function kebabCase(str) {
  if (!str || typeof str !== 'string') {
    return '';
  }

  return str
    .replace(/([a-z])([A-Z])/g, '$1-$2') // camelCase to kebab
    .replace(/[\s_]+/g, '-') // spaces and underscores to hyphens
    .toLowerCase();
}

/**
 * Convert a string to camelCase
 * @param {string|null|undefined} str - String to convert
 * @returns {string} Camel-cased string or empty string if input is falsy
 * @example
 * camelCase('hello-world') // 'helloWorld'
 * camelCase('hello world') // 'helloWorld'
 * camelCase('hello_world') // 'helloWorld'
 */
export function camelCase(str) {
  if (!str || typeof str !== 'string') {
    return '';
  }

  return str
    .replace(/[-_\s](.)/g, (_, c) => c.toUpperCase()) // Convert separator + next char to uppercase
    .replace(/^(.)/, (c) => c.toLowerCase()); // Ensure first letter is lowercase
}

/**
 * Convert a string to Title Case (capitalize each word)
 * @param {string|null|undefined} str - String to convert
 * @returns {string} Title-cased string or empty string if input is falsy
 * @example
 * titleCase('hello world') // 'Hello World'
 * titleCase('hello-world') // 'Hello-World'
 * titleCase('HELLO WORLD') // 'Hello World'
 */
export function titleCase(str) {
  if (!str || typeof str !== 'string') {
    return '';
  }

  return str
    .toLowerCase()
    .split(/[\s\-_]+/)
    .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
    .join(' ');
}

/**
 * Pluralize a word based on count
 * @param {number} count - Number to determine singular/plural
 * @param {string} singular - Singular form
 * @param {string} [plural] - Plural form (defaults to singular + 's')
 * @returns {string} Formatted string with count and appropriate plural form
 * @example
 * pluralize(1, 'item') // '1 item'
 * pluralize(2, 'item') // '2 items'
 * pluralize(5, 'item', 'pieces') // '5 pieces'
 * pluralize(0, 'item') // '0 items'
 */
export function pluralize(count, singular, plural) {
  if (typeof count !== 'number') {
    return '';
  }

  const pluralForm = plural || `${singular}s`;
  const form = count === 1 ? singular : pluralForm;

  return `${count} ${form}`;
}

/**
 * Extract initials from a name
 * @param {string|null|undefined} name - Full name
 * @returns {string} Initials in uppercase (up to 2 letters)
 * @example
 * initials('John Doe') // 'JD'
 * initials('John') // 'J'
 * initials('Mary Jane Watson') // 'MW'
 * initials('') // ''
 */
export function initials(name) {
  if (!name || typeof name !== 'string') {
    return '';
  }

  return name
    .trim()
    .split(/\s+/)
    .slice(0, 2) // Take first two words
    .map((word) => word.charAt(0).toUpperCase())
    .join('');
}

/**
 * Sanitize a filename by removing invalid characters
 * @param {string|null|undefined} filename - Filename to sanitize
 * @returns {string} Sanitized filename or empty string if input is falsy
 * @example
 * sanitizeFilename('my file (1).txt') // 'my_file_1.txt'
 * sanitizeFilename('invoice<2024>.pdf') // 'invoice2024.pdf'
 * sanitizeFilename('test/file\\name.csv') // 'testfilename.csv'
 */
export function sanitizeFilename(filename) {
  if (!filename || typeof filename !== 'string') {
    return '';
  }

  return filename
    .replace(/[<>:"|?*\\/]/g, '') // Remove invalid filename characters
    .replace(/\s+/g, '_') // Replace spaces with underscores
    .replace(/\(\d+\)/g, (match) => match.slice(1, -1)) // Convert (1) to 1
    .replace(/_+/g, '_') // Collapse multiple underscores
    .toLowerCase();
}

/**
 * Generate a URL-friendly slug from a string
 * @param {string|null|undefined} str - String to convert to slug
 * @returns {string} URL-friendly slug or empty string if input is falsy
 * @example
 * generateSlug('Hello World') // 'hello-world'
 * generateSlug('Invoice #2024-001') // 'invoice-2024-001'
 * generateSlug('Test & Demo') // 'test-demo'
 */
export function generateSlug(str) {
  if (!str || typeof str !== 'string') {
    return '';
  }

  return str
    .toLowerCase()
    .trim()
    .replace(/[^\w\s-]/g, '') // Remove special characters except spaces and hyphens
    .replace(/[\s_-]+/g, '-') // Replace spaces, underscores with single hyphen
    .replace(/^-+|-+$/g, ''); // Remove leading/trailing hyphens
}

/**
 * Strip HTML tags from a string
 * @param {string|null|undefined} html - HTML string to strip
 * @returns {string} Plain text without HTML tags or empty string if input is falsy
 * @example
 * stripHtml('<p>Hello <strong>World</strong></p>') // 'Hello World'
 * stripHtml('<div>Test</div>') // 'Test'
 * stripHtml('Plain text') // 'Plain text'
 */
export function stripHtml(html) {
  if (!html || typeof html !== 'string') {
    return '';
  }

  return html
    .replace(/<[^>]*>/g, '') // Remove HTML tags
    .replace(/&nbsp;/g, ' ') // Replace non-breaking spaces with regular spaces
    .replace(/&lt;/g, '<') // Decode HTML entities
    .replace(/&gt;/g, '>')
    .replace(/&amp;/g, '&')
    .replace(/&quot;/g, '"')
    .replace(/&#39;/g, "'")
    .trim();
}
