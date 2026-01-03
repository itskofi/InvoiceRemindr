# Constants Quick Reference

## Import Styles

```javascript
// Recommended: Use barrel export
import { BUTTON_VARIANTS, SIZES, SHADOWS } from '@/constants'

// Alternative: Direct import
import { BUTTON_VARIANTS } from '@/constants/variants'
```

## Available Constants at a Glance

| Constant | Location | Purpose | Example Values |
|----------|----------|---------|-----------------|
| `BUTTON_VARIANTS` | variants.js | Button colors with gradients | primary, secondary, ghost, danger, success |
| `SIZES.button` | variants.js | Button sizing | sm, md, lg |
| `SIZES.badge` | variants.js | Badge sizing | sm, md, lg |
| `SHADOWS` | variants.js | Card elevation | none, soft, soft-lg, soft-xl |
| `BADGE_VARIANTS.filled` | variants.js | Filled badge styles | default, primary, secondary, success, warning, danger, info |
| `BADGE_VARIANTS.outlined` | variants.js | Outlined badge styles | default, primary, secondary, success, warning, danger, info |
| `BADGE_PULSE_COLORS` | variants.js | Pulse animation colors | Maps variants to bg-color classes |
| `SEMANTIC_COLORS.light` | variants.js | Light mode hex colors | primary, secondary, success, warning, danger, info, neutral shades |
| `SEMANTIC_COLORS.dark` | variants.js | Dark mode hex colors | Same as light, for dark theme |

## Helper Functions

| Function | Parameters | Returns | Example |
|----------|-----------|---------|---------|
| `getBadgeVariantClass` | variant, outlined | Tailwind classes | `getBadgeVariantClass('primary', false)` |
| `getButtonSizeClass` | size | Tailwind classes | `getButtonSizeClass('md')` |
| `getBadgeSizeClass` | size | Tailwind classes | `getBadgeSizeClass('lg')` |
| `getShadowClass` | shadow | Tailwind class | `getShadowClass('soft-lg')` |

## Component Usage Patterns

### Button
```javascript
import { BUTTON_VARIANTS, SIZES } from '@/constants'

const buttonClasses = computed(() => [
  BUTTON_VARIANTS[props.variant],
  SIZES.button[props.size]
].join(' '))
```

### Badge
```javascript
import { SIZES, getBadgeVariantClass, BADGE_PULSE_COLORS } from '@/constants'

const badgeClasses = computed(() => [
  SIZES.badge[props.size],
  getBadgeVariantClass(props.variant, props.outlined)
].join(' '))

const pulseColor = computed(() => BADGE_PULSE_COLORS[props.variant])
```

### Card
```javascript
import { SHADOWS } from '@/constants'

const cardClasses = computed(() => {
  const classes = []
  const shadowClass = SHADOWS[props.shadow]
  if (shadowClass) classes.push(shadowClass)
  return classes.join(' ')
})
```

### Custom Colors (Charts, etc.)
```javascript
import { SEMANTIC_COLORS } from '@/constants'

// Light mode
const primaryColor = SEMANTIC_COLORS.light.primary // '#6366f1'

// Dark mode
const successColor = SEMANTIC_COLORS.dark.success // '#10b981'

// With dark mode detection
const isDark = useDark()
const colors = isDark.value ? SEMANTIC_COLORS.dark : SEMANTIC_COLORS.light
const buttonColor = colors.primary
```

## Quick Refactoring Checklist

### Before (In Component)
```javascript
const variants = { primary: 'bg-gradient...', ... }
const sizes = { sm: 'px-3...', ... }
```

### After (Using Constants)
```javascript
import { BUTTON_VARIANTS, SIZES } from '@/constants'
// Remove local definitions, use imported constants
```

### Validation with Constants
```javascript
// Bad: Hard-coded list
validator: (value) => ['sm', 'md', 'lg'].includes(value)

// Good: Reference actual keys
validator: (value) => Object.keys(SIZES.button).includes(value)
```

## Color Palette Quick Lookup

### Primary Shades
- `primary: '#6366f1'` (Main)
- `primaryLight: '#818cf8'` (Lighter)
- `primaryDark: '#4f46e5'` (Darker)

### Status Colors
- `success: '#10b981'`
- `warning: '#f59e0b'`
- `danger: '#ef4444'`
- `info: '#3b82f6'`

### Secondary Shades
- `secondary: '#8b5cf6'`
- `secondaryLight: '#a78bfa'`
- `secondaryDark: '#7c3aed'`

### Neutrals (Light Mode)
- `neutral50: '#fafafa'` → `neutral900: '#171717'`

### Dark Theme
- `dark700: '#1f2937'`
- `dark800: '#111827'`
- `dark900: '#0f172a'`

## File Structure

```
/src/constants/
├── index.js                    # Barrel exports (use this!)
├── variants.js                 # Main constants file (185 lines)
├── QUICK_REFERENCE.md         # This file
├── VARIANTS_USAGE.md          # Full documentation
└── REFACTOR_EXAMPLES.md       # Before/after code samples
```

## Common Mistakes to Avoid

❌ **Don't**: Duplicate variants in multiple components
```javascript
// Bad: In Button.vue AND Badge.vue
const variants = { primary: '...', secondary: '...' }
```

✅ **Do**: Import from constants
```javascript
// Good: In all components
import { BUTTON_VARIANTS } from '@/constants'
```

❌ **Don't**: Hard-code color hex values
```javascript
// Bad: In component
const color = '#6366f1'
```

✅ **Do**: Use SEMANTIC_COLORS
```javascript
// Good: Use constants
const color = SEMANTIC_COLORS.light.primary
```

❌ **Don't**: Repeat size definitions
```javascript
// Bad: Same sizes in Button, Badge, Input
const sizes = { sm: 'px-2...', md: 'px-4...', lg: 'px-6...' }
```

✅ **Do**: Reference SIZES constants
```javascript
// Good: One place, used everywhere
SIZES.button.md // or SIZES.badge.md
```

## Testing After Refactoring

```bash
# Unit tests for all variants
npm run test:unit

# Type checking (if using TypeScript)
npm run type-check

# Visual inspection
# 1. Test all Button variants: primary, secondary, ghost, danger, success
# 2. Test all Button sizes: sm, md, lg
# 3. Test Badge variants filled and outlined
# 4. Test Badge sizes: sm, md, lg
# 5. Test Card shadows: none, soft, soft-lg, soft-xl
# 6. Toggle dark mode and verify colors
# 7. Check hover/active states on buttons
```

## Links to Full Documentation

- **Complete Usage Guide**: [VARIANTS_USAGE.md](./VARIANTS_USAGE.md)
- **Code Examples**: [REFACTOR_EXAMPLES.md](./REFACTOR_EXAMPLES.md)
- **Main File**: [variants.js](./variants.js)
