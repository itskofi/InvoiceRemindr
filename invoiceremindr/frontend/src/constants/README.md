# UI Variants Constants

Centralized design tokens for InvoiceRemindr frontend components. Eliminates duplication across Button, Badge, Card, and other UI components.

## Quick Start

### Import Constants
```javascript
import { BUTTON_VARIANTS, SIZES, SHADOWS } from '@/constants'
```

### Use in Component
```vue
<script setup>
import { BUTTON_VARIANTS, SIZES } from '@/constants'
import { computed } from 'vue'

const buttonClasses = computed(() => [
  BUTTON_VARIANTS[props.variant],
  SIZES.button[props.size]
].filter(Boolean).join(' '))
</script>
```

## What's Included

### Constants (6)
- **BUTTON_VARIANTS** - 5 button color schemes with gradients
- **SIZES** - Sizing for buttons and badges
- **SHADOWS** - 4 elevation levels
- **BADGE_VARIANTS** - 7 variants in filled and outlined styles
- **BADGE_PULSE_COLORS** - Animated pulse colors
- **SEMANTIC_COLORS** - Complete color palette with light/dark modes

### Helper Functions (4)
- **getBadgeVariantClass()** - Get badge classes with outlined support
- **getButtonSizeClass()** - Get button size with fallback
- **getBadgeSizeClass()** - Get badge size with fallback
- **getShadowClass()** - Get shadow with fallback

## Documentation Files

| File | Purpose | Read Time |
|------|---------|-----------|
| **README.md** | This file - Overview | 2 min |
| **QUICK_REFERENCE.md** | Quick lookup tables and examples | 5 min |
| **VARIANTS_USAGE.md** | Complete feature documentation | 15 min |
| **REFACTOR_EXAMPLES.md** | Before/after code samples | 10 min |
| **ARCHITECTURE.md** | System design and data flows | 15 min |
| **VERIFICATION.md** | Testing and verification guide | 10 min |

## File Reference

### Implementation
- **variants.js** (185 lines) - Main constants file with all exports
- **index.js** (10 lines) - Barrel export for cleaner imports

## What's Exported

```javascript
// 6 Constants
export const BUTTON_VARIANTS
export const SIZES
export const SHADOWS
export const BADGE_VARIANTS
export const BADGE_PULSE_COLORS
export const SEMANTIC_COLORS

// 4 Helper Functions
export const getBadgeVariantClass
export const getButtonSizeClass
export const getBadgeSizeClass
export const getShadowClass
```

## Button Variants

```javascript
BUTTON_VARIANTS.primary    // Gradient blue
BUTTON_VARIANTS.secondary  // Gradient purple
BUTTON_VARIANTS.ghost      // Transparent
BUTTON_VARIANTS.danger     // Gradient red
BUTTON_VARIANTS.success    // Gradient green
```

## Sizes

```javascript
SIZES.button.sm   // Small button
SIZES.button.md   // Medium button (default)
SIZES.button.lg   // Large button

SIZES.badge.sm    // Small badge
SIZES.badge.md    // Medium badge (default)
SIZES.badge.lg    // Large badge
```

## Shadows

```javascript
SHADOWS.none      // No shadow
SHADOWS.soft      // Subtle shadow
SHADOWS['soft-lg'] // Medium shadow
SHADOWS['soft-xl'] // Large shadow
```

## Badge Variants

```javascript
// Filled (colored background)
BADGE_VARIANTS.filled.default
BADGE_VARIANTS.filled.primary
BADGE_VARIANTS.filled.secondary
BADGE_VARIANTS.filled.success
BADGE_VARIANTS.filled.warning
BADGE_VARIANTS.filled.danger
BADGE_VARIANTS.filled.info

// Outlined (colored border)
BADGE_VARIANTS.outlined.default
BADGE_VARIANTS.outlined.primary
// ... same for all 7 variants
```

## Colors

```javascript
// Light mode colors (hex codes)
SEMANTIC_COLORS.light.primary      // #6366f1
SEMANTIC_COLORS.light.success      // #10b981
SEMANTIC_COLORS.light.warning      // #f59e0b
SEMANTIC_COLORS.light.danger       // #ef4444
SEMANTIC_COLORS.light.info         // #3b82f6

// Dark mode support
SEMANTIC_COLORS.dark.primary       // #6366f1
SEMANTIC_COLORS.dark.dark800       // #111827
```

## Usage Examples

### Button Component
```vue
<template>
  <button :class="buttonClasses">Click me</button>
</template>

<script setup>
import { BUTTON_VARIANTS, SIZES } from '@/constants'

const props = defineProps({
  variant: {
    type: String,
    default: 'primary',
    validator: (v) => Object.keys(BUTTON_VARIANTS).includes(v)
  },
  size: {
    type: String,
    default: 'md',
    validator: (v) => Object.keys(SIZES.button).includes(v)
  }
})

const buttonClasses = computed(() => [
  BUTTON_VARIANTS[props.variant],
  SIZES.button[props.size]
].join(' '))
</script>
```

### Badge Component
```vue
<template>
  <span :class="badgeClasses">{{ label }}</span>
</template>

<script setup>
import { SIZES, getBadgeVariantClass, BADGE_PULSE_COLORS } from '@/constants'

const props = defineProps({
  variant: { type: String, default: 'default' },
  outlined: { type: Boolean, default: false },
  pulse: { type: Boolean, default: false }
})

const badgeClasses = computed(() => [
  SIZES.badge[props.size],
  getBadgeVariantClass(props.variant, props.outlined)
].join(' '))

const pulseColor = computed(() => BADGE_PULSE_COLORS[props.variant])
</script>
```

### Card Component
```vue
<template>
  <div :class="cardClasses">
    <slot />
  </div>
</template>

<script setup>
import { SHADOWS } from '@/constants'

const props = defineProps({
  shadow: {
    type: String,
    default: 'soft',
    validator: (v) => Object.keys(SHADOWS).includes(v)
  }
})

const cardClasses = computed(() => {
  const classes = []
  const shadowClass = SHADOWS[props.shadow]
  if (shadowClass) classes.push(shadowClass)
  return classes.join(' ')
})
</script>
```

### Custom Component with Colors
```vue
<script setup>
import { SEMANTIC_COLORS } from '@/constants'

// Use colors for custom styling
const isDark = useDark()
const colors = computed(() =>
  isDark.value ? SEMANTIC_COLORS.dark : SEMANTIC_COLORS.light
)

const chartColors = [
  colors.value.primary,
  colors.value.success,
  colors.value.warning,
  colors.value.danger
]
</script>
```

## Helper Functions

### getBadgeVariantClass(variant, outlined)
Get badge classes with filled/outlined support.

```javascript
// Filled badge
getBadgeVariantClass('primary', false)  // 'bg-primary-100 ... text-primary-700 ...'

// Outlined badge
getBadgeVariantClass('primary', true)   // 'bg-transparent border border-primary-500 ...'

// With fallback
getBadgeVariantClass('invalid', false)  // Falls back to 'default' variant
```

### getButtonSizeClass(size)
Get button size classes with fallback.

```javascript
getButtonSizeClass('md')       // 'px-4 py-2.5 text-sm rounded-lg'
getButtonSizeClass('invalid')  // Falls back to 'md'
```

### getBadgeSizeClass(size)
Get badge size classes with fallback.

```javascript
getBadgeSizeClass('lg')        // 'px-3 py-1.5 text-base'
getBadgeSizeClass('invalid')   // Falls back to 'md'
```

### getShadowClass(shadow)
Get shadow class with fallback.

```javascript
getShadowClass('soft-lg')      // 'shadow-soft-lg'
getShadowClass('none')         // ''
getShadowClass('invalid')      // Falls back to 'soft'
```

## Common Patterns

### Type-Safe Variant Selection
```javascript
// Bad: Hard-coded list
validator: (value) => ['primary', 'secondary', 'ghost', 'danger', 'success'].includes(value)

// Good: Reference actual source
validator: (value) => Object.keys(BUTTON_VARIANTS).includes(value)
```

### Computed Classes
```javascript
// Combine multiple constants
const allClasses = computed(() => [
  BUTTON_VARIANTS[props.variant],
  SIZES.button[props.size],
  props.fullWidth ? 'w-full' : '',
  props.disabled ? 'opacity-50' : ''
].filter(Boolean).join(' '))
```

### Conditional Colors
```javascript
const bgColor = computed(() => {
  const colors = isDark.value ? SEMANTIC_COLORS.dark : SEMANTIC_COLORS.light
  return colors[props.variant]
})
```

## Dark Mode

All constants include dark mode support:

```javascript
// Light mode (default)
const lightColors = SEMANTIC_COLORS.light

// Dark mode
const darkColors = SEMANTIC_COLORS.dark

// Smart selection
const colors = isDark.value ? SEMANTIC_COLORS.dark : SEMANTIC_COLORS.light
```

## Color Palette

### Primary (Indigo)
- primary: `#6366f1`
- primaryLight: `#818cf8`
- primaryDark: `#4f46e5`

### Secondary (Violet)
- secondary: `#8b5cf6`
- secondaryLight: `#a78bfa`
- secondaryDark: `#7c3aed`

### Status Colors
- success: `#10b981` (Emerald)
- warning: `#f59e0b` (Amber)
- danger: `#ef4444` (Red)
- info: `#3b82f6` (Blue)

### Neutral (Light Mode)
- neutral50 to neutral900 (9 shades)

### Dark Theme
- dark700: `#1f2937`
- dark800: `#111827`
- dark900: `#0f172a`

## Benefits

✓ **Single Source of Truth** - All tokens in one place
✓ **No Duplication** - Remove variants from components
✓ **Dark Mode Built-in** - Light and dark variants included
✓ **Type Safe** - IDE autocomplete and validation
✓ **Easy Maintenance** - Update once, applies everywhere
✓ **Cleaner Code** - 30-50 fewer lines per component
✓ **Consistent** - All components use same tokens

## Next Steps

1. **Review Documentation**
   - Start with QUICK_REFERENCE.md
   - Read VARIANTS_USAGE.md for details

2. **Test Implementation**
   - Follow VERIFICATION.md checklist
   - Run: `npm run test:unit`

3. **Refactor Components** (Optional)
   - Use REFACTOR_EXAMPLES.md as guide
   - Button.vue → Badge.vue → Card.vue

4. **Verify Results**
   - Test dark mode switching
   - Check all variants work
   - Verify no visual changes

## File Locations

```
/invoiceremindr/frontend/src/constants/
├── README.md                    ← You are here
├── variants.js                  ← Main file
├── index.js                     ← Exports
├── QUICK_REFERENCE.md
├── VARIANTS_USAGE.md
├── REFACTOR_EXAMPLES.md
├── ARCHITECTURE.md
└── VERIFICATION.md
```

## Support & Reference

- **Import examples**: See top of README or QUICK_REFERENCE.md
- **Usage in components**: See REFACTOR_EXAMPLES.md
- **Architecture details**: See ARCHITECTURE.md
- **Testing**: See VERIFICATION.md
- **Deep dive**: See VARIANTS_USAGE.md

## Status

Fully implemented and ready for use. No breaking changes. Can be integrated incrementally with existing components.

---

For more details, see the documentation files listed above.
