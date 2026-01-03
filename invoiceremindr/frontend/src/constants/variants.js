/**
 * Centralized variant definitions for UI components
 * Provides a single source of truth for design tokens across the application
 * Used by Button.vue, Badge.vue, Card.vue, and other components
 */

/**
 * Button variant styles with gradient patterns and hover effects
 * Each variant includes base effects: scale transforms and shadow transitions
 */
export const BUTTON_VARIANTS = {
  primary: 'bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white shadow-soft focus:ring-primary-500 hover:scale-105 active:scale-95 hover:shadow-lg',
  secondary: 'bg-gradient-to-r from-secondary-500 to-secondary-600 hover:from-secondary-600 hover:to-secondary-700 text-white shadow-soft focus:ring-secondary-500 hover:scale-105 active:scale-95 hover:shadow-lg',
  ghost: 'bg-transparent hover:bg-neutral-100 dark:hover:bg-dark-700 text-neutral-700 dark:text-neutral-200 focus:ring-neutral-500',
  danger: 'bg-gradient-to-r from-danger-500 to-danger-600 hover:from-danger-600 hover:to-danger-700 text-white shadow-soft focus:ring-danger-500 hover:scale-105 active:scale-95 hover:shadow-lg',
  success: 'bg-gradient-to-r from-success-500 to-success-600 hover:from-success-600 hover:to-success-700 text-white shadow-soft focus:ring-success-500 hover:scale-105 active:scale-95 hover:shadow-lg',
}

/**
 * Size variants for buttons, badges, and other sized components
 * Includes padding, text size, and border radius
 */
export const SIZES = {
  // Button sizes
  button: {
    sm: 'px-3 py-1.5 text-sm rounded-lg',
    md: 'px-4 py-2.5 text-sm rounded-lg',
    lg: 'px-6 py-3 text-base rounded-xl',
  },
  // Badge sizes
  badge: {
    sm: 'px-2 py-0.5 text-xs',
    md: 'px-2.5 py-1 text-sm',
    lg: 'px-3 py-1.5 text-base',
  },
}

/**
 * Shadow elevation classes
 * Provides consistent shadow depth across cards and elevated components
 */
export const SHADOWS = {
  none: '',
  soft: 'shadow-soft',
  'soft-lg': 'shadow-soft-lg',
  'soft-xl': 'shadow-soft-xl',
}

/**
 * Badge-specific variant styles
 * Supports both filled (default) and outlined variants
 */
export const BADGE_VARIANTS = {
  filled: {
    default: 'bg-neutral-100 dark:bg-neutral-700 text-neutral-700 dark:text-neutral-300',
    primary: 'bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300',
    secondary: 'bg-secondary-100 dark:bg-secondary-900/30 text-secondary-700 dark:text-secondary-300',
    success: 'bg-success-100 dark:bg-success-900/30 text-success-700 dark:text-success-300',
    warning: 'bg-warning-100 dark:bg-warning-900/30 text-warning-700 dark:text-warning-300',
    danger: 'bg-danger-100 dark:bg-danger-900/30 text-danger-700 dark:text-danger-300',
    info: 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300',
  },
  outlined: {
    default: 'bg-transparent border border-neutral-300 dark:border-neutral-600 text-neutral-700 dark:text-neutral-300',
    primary: 'bg-transparent border border-primary-500 text-primary-600 dark:text-primary-400',
    secondary: 'bg-transparent border border-secondary-500 text-secondary-600 dark:text-secondary-400',
    success: 'bg-transparent border border-success-500 text-success-600 dark:text-success-400',
    warning: 'bg-transparent border border-warning-500 text-warning-600 dark:text-warning-400',
    danger: 'bg-transparent border border-danger-500 text-danger-600 dark:text-danger-400',
    info: 'bg-transparent border border-blue-500 text-blue-600 dark:text-blue-400',
  },
}

/**
 * Pulse indicator colors for badge urgent states
 * Maps variants to their animated pulse colors
 */
export const BADGE_PULSE_COLORS = {
  default: 'bg-neutral-400',
  primary: 'bg-primary-500',
  secondary: 'bg-secondary-500',
  success: 'bg-success-500',
  warning: 'bg-warning-500',
  danger: 'bg-danger-500',
  info: 'bg-blue-500',
}

/**
 * Semantic color palette
 * Provides both light and dark mode variants matching the design system
 * Hex codes synchronized with chartConfig.js for consistency
 */
export const SEMANTIC_COLORS = {
  light: {
    primary: '#6366f1',
    primaryLight: '#818cf8',
    primaryDark: '#4f46e5',
    secondary: '#8b5cf6',
    secondaryLight: '#a78bfa',
    secondaryDark: '#7c3aed',
    success: '#10b981',
    successLight: '#34d399',
    successDark: '#059669',
    warning: '#f59e0b',
    warningLight: '#fbbf24',
    warningDark: '#d97706',
    danger: '#ef4444',
    dangerLight: '#f87171',
    dangerDark: '#dc2626',
    info: '#3b82f6',
    infoLight: '#60a5fa',
    infoDark: '#2563eb',
    neutral50: '#fafafa',
    neutral100: '#f5f5f5',
    neutral200: '#e5e5e5',
    neutral300: '#d4d4d4',
    neutral400: '#a3a3a3',
    neutral500: '#737373',
    neutral600: '#525252',
    neutral700: '#404040',
    neutral800: '#262626',
    neutral900: '#171717',
  },
  dark: {
    primary: '#6366f1',
    primaryLight: '#818cf8',
    primaryDark: '#4f46e5',
    secondary: '#8b5cf6',
    secondaryLight: '#a78bfa',
    secondaryDark: '#7c3aed',
    success: '#10b981',
    successLight: '#34d399',
    successDark: '#059669',
    warning: '#f59e0b',
    warningLight: '#fbbf24',
    warningDark: '#d97706',
    danger: '#ef4444',
    dangerLight: '#f87171',
    dangerDark: '#dc2626',
    info: '#3b82f6',
    infoLight: '#60a5fa',
    infoDark: '#2563eb',
    dark700: '#1f2937',
    dark800: '#111827',
    dark900: '#0f172a',
  },
}

/**
 * Helper function to get badge variant class based on outlined prop
 * @param {string} variant - The variant name (default, primary, secondary, etc.)
 * @param {boolean} outlined - Whether the badge should be outlined
 * @returns {string} The complete Tailwind class string
 */
export const getBadgeVariantClass = (variant = 'default', outlined = false) => {
  const variantType = outlined ? 'outlined' : 'filled'
  return BADGE_VARIANTS[variantType][variant] || BADGE_VARIANTS[variantType].default
}

/**
 * Helper function to get button size classes
 * @param {string} size - The size variant (sm, md, lg)
 * @returns {string} The complete Tailwind class string
 */
export const getButtonSizeClass = (size = 'md') => {
  return SIZES.button[size] || SIZES.button.md
}

/**
 * Helper function to get badge size classes
 * @param {string} size - The size variant (sm, md, lg)
 * @returns {string} The complete Tailwind class string
 */
export const getBadgeSizeClass = (size = 'md') => {
  return SIZES.badge[size] || SIZES.badge.md
}

/**
 * Helper function to get shadow class
 * @param {string} shadow - The shadow variant (none, soft, soft-lg, soft-xl)
 * @returns {string} The shadow Tailwind class string
 */
export const getShadowClass = (shadow = 'soft') => {
  return SHADOWS[shadow] || SHADOWS.soft
}
