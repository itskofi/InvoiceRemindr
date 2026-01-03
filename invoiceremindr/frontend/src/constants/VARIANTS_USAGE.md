# UI Variants Constants - Usage Guide

This document explains how to use the centralized variant definitions from `variants.js` to maintain consistency across UI components.

## Available Exports

### 1. BUTTON_VARIANTS
Button color schemes with gradient and hover effects.

**Available variants:** `primary`, `secondary`, `ghost`, `danger`, `success`

**Usage in Button.vue:**
```javascript
import { BUTTON_VARIANTS } from '@/constants/variants'

const buttonClasses = computed(() => {
  const classes = []
  classes.push(BUTTON_VARIANTS[props.variant])
  classes.push(SIZES.button[props.size])

  if (props.fullWidth) {
    classes.push('w-full')
  }

  return classes.join(' ')
})
```

### 2. SIZES
Size definitions for buttons, badges, and other components.

**Structure:**
```javascript
{
  button: { sm: '...', md: '...', lg: '...' },
  badge: { sm: '...', md: '...', lg: '...' }
}
```

**Usage:**
```javascript
import { SIZES } from '@/constants/variants'

// For buttons
const buttonSize = SIZES.button[props.size] // 'px-4 py-2.5 text-sm rounded-lg'

// For badges
const badgeSize = SIZES.badge[props.size] // 'px-2.5 py-1 text-sm'
```

### 3. SHADOWS
Shadow elevation levels for cards and elevated components.

**Available shadows:** `none`, `soft`, `soft-lg`, `soft-xl`

**Usage in Card.vue:**
```javascript
import { SHADOWS } from '@/constants/variants'

const cardClasses = computed(() => {
  const classes = []

  if (props.shadow !== 'none') {
    classes.push(SHADOWS[props.shadow])
  }

  return classes.join(' ')
})
```

### 4. BADGE_VARIANTS
Badge-specific styling with filled and outlined options.

**Structure:**
```javascript
{
  filled: {
    default: '...',
    primary: '...',
    secondary: '...',
    success: '...',
    warning: '...',
    danger: '...',
    info: '...'
  },
  outlined: { /* same keys */ }
}
```

**Usage in Badge.vue:**
```javascript
import { BADGE_VARIANTS, getBadgeVariantClass } from '@/constants/variants'

const badgeClasses = computed(() => {
  const classes = []

  // Option 1: Direct access
  const variantType = props.outlined ? 'outlined' : 'filled'
  classes.push(BADGE_VARIANTS[variantType][props.variant])

  // Option 2: Use helper function
  classes.push(getBadgeVariantClass(props.variant, props.outlined))

  return classes.join(' ')
})
```

### 5. SEMANTIC_COLORS
Hex color codes for the design system, organized by light/dark modes.

**Available colors:**
- Primary shades: `primary`, `primaryLight`, `primaryDark`
- Secondary shades: `secondary`, `secondaryLight`, `secondaryDark`
- Status colors: `success`, `warning`, `danger`, `info`
- Neutrals: `neutral50` through `neutral900`
- Dark mode: `dark700`, `dark800`, `dark900`

**Usage for charts and custom styling:**
```javascript
import { SEMANTIC_COLORS } from '@/constants/variants'

// Light mode
const primaryColor = SEMANTIC_COLORS.light.primary // '#6366f1'

// Dark mode - automatically synced with chartConfig.js
const successColor = SEMANTIC_COLORS.light.success // '#10b981'
```

### 6. BADGE_PULSE_COLORS
Animated pulse indicator colors for urgent badge states.

**Usage:**
```javascript
import { BADGE_PULSE_COLORS } from '@/constants/variants'

const pulseColor = computed(() => {
  return BADGE_PULSE_COLORS[props.variant] // e.g., 'bg-danger-500'
})
```

## Helper Functions

### getBadgeVariantClass(variant, outlined)
Simplifies badge variant class selection.

```javascript
import { getBadgeVariantClass } from '@/constants/variants'

// Instead of:
const variantType = props.outlined ? 'outlined' : 'filled'
const classes = BADGE_VARIANTS[variantType][props.variant]

// Use:
const classes = getBadgeVariantClass(props.variant, props.outlined)
```

### getButtonSizeClass(size)
Gets button size classes with fallback to default.

```javascript
import { getButtonSizeClass } from '@/constants/variants'

const sizeClass = getButtonSizeClass('md') // 'px-4 py-2.5 text-sm rounded-lg'
```

### getBadgeSizeClass(size)
Gets badge size classes with fallback to default.

```javascript
import { getBadgeSizeClass } from '@/constants/variants'

const sizeClass = getBadgeSizeClass('lg') // 'px-3 py-1.5 text-base'
```

### getShadowClass(shadow)
Gets shadow classes with fallback to 'soft'.

```javascript
import { getShadowClass } from '@/constants/variants'

const shadowClass = getShadowClass('soft-lg') // 'shadow-soft-lg'
```

## Refactoring Components

### Before (Button.vue)
```javascript
const variants = {
  primary: `bg-gradient-to-r from-primary-500 to-primary-600 ...`,
  secondary: `bg-gradient-to-r from-secondary-500 ...`,
  // ... repeated in multiple components
}

const sizes = {
  sm: 'px-3 py-1.5 text-sm rounded-lg',
  md: 'px-4 py-2.5 text-sm rounded-lg',
  lg: 'px-6 py-3 text-base rounded-xl',
}
```

### After (Button.vue)
```javascript
import { BUTTON_VARIANTS, SIZES, getButtonSizeClass } from '@/constants/variants'

const buttonClasses = computed(() => {
  return [
    BUTTON_VARIANTS[props.variant],
    getButtonSizeClass(props.size),
    props.fullWidth ? 'w-full' : ''
  ].filter(Boolean).join(' ')
})
```

## Benefits

1. **Single Source of Truth**: Design tokens defined once, used everywhere
2. **Consistency**: All components automatically stay in sync
3. **Maintainability**: Update colors/sizes in one place
4. **Dark Mode**: Variants include dark mode support out of the box
5. **Type Safety**: Clear export names and structure for IDE autocomplete
6. **Reduced Duplication**: Eliminates repeated variant definitions across components

## Migration Checklist

- [ ] Update Button.vue to use BUTTON_VARIANTS and SIZES
- [ ] Update Badge.vue to use BADGE_VARIANTS and SIZES.badge
- [ ] Update Card.vue to use SHADOWS
- [ ] Update any custom components using color variants
- [ ] Replace chartConfig.js colors with SEMANTIC_COLORS where appropriate
- [ ] Remove duplicate variant definitions from component files
- [ ] Test all components in light and dark modes
