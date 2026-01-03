# Variants Constants - Verification Guide

Use this guide to verify that the constants implementation is working correctly.

## Verification Checklist

### 1. File Existence Check
```bash
# Verify all files exist
ls -la /Users/kofi/Documents/invoiceremindr/InvoiceRemindr/invoiceremindr/frontend/src/constants/

# Expected files:
# - variants.js (main file)
# - index.js (barrel export)
# - QUICK_REFERENCE.md
# - VARIANTS_USAGE.md
# - REFACTOR_EXAMPLES.md
# - ARCHITECTURE.md
# - VERIFICATION.md
```

### 2. Import Verification
```javascript
// Test barrel export works
import {
  BUTTON_VARIANTS,
  SIZES,
  SHADOWS,
  BADGE_VARIANTS,
  BADGE_PULSE_COLORS,
  SEMANTIC_COLORS,
  getBadgeVariantClass,
  getButtonSizeClass,
  getBadgeSizeClass,
  getShadowClass
} from '@/constants'

// Check all exports exist
console.log('BUTTON_VARIANTS:', Object.keys(BUTTON_VARIANTS))
  // Should output: ['primary', 'secondary', 'ghost', 'danger', 'success']

console.log('SIZES:', Object.keys(SIZES))
  // Should output: ['button', 'badge']

console.log('SHADOWS:', Object.keys(SHADOWS))
  // Should output: ['none', 'soft', 'soft-lg', 'soft-xl']
```

### 3. Data Structure Verification
```javascript
// Verify BUTTON_VARIANTS structure
const primaryButtonClass = BUTTON_VARIANTS.primary
console.assert(
  primaryButtonClass.includes('bg-gradient-to-r'),
  'Primary button should have gradient'
)
console.assert(
  primaryButtonClass.includes('text-white'),
  'Primary button should have white text'
)

// Verify SIZES.button
console.assert(
  SIZES.button.sm !== SIZES.button.md,
  'Button sizes should be different'
)

// Verify SHADOWS
console.assert(
  SHADOWS.none === '',
  'none shadow should be empty string'
)
console.assert(
  SHADOWS.soft === 'shadow-soft',
  'soft shadow should be shadow-soft'
)

// Verify BADGE_VARIANTS structure
console.assert(
  BADGE_VARIANTS.filled !== undefined,
  'BADGE_VARIANTS should have filled property'
)
console.assert(
  BADGE_VARIANTS.outlined !== undefined,
  'BADGE_VARIANTS should have outlined property'
)

// Verify SEMANTIC_COLORS
console.assert(
  SEMANTIC_COLORS.light.primary === '#6366f1',
  'Primary color should match'
)
```

### 4. Helper Function Verification
```javascript
import {
  getBadgeVariantClass,
  getButtonSizeClass,
  getBadgeSizeClass,
  getShadowClass
} from '@/constants'

// Test getBadgeVariantClass
const filledClass = getBadgeVariantClass('primary', false)
console.assert(
  filledClass.includes('bg-primary-100'),
  'Filled primary badge should have bg-primary-100'
)

const outlinedClass = getBadgeVariantClass('primary', true)
console.assert(
  outlinedClass.includes('border'),
  'Outlined badge should have border'
)

// Test getButtonSizeClass
const buttonSize = getButtonSizeClass('md')
console.assert(
  buttonSize === 'px-4 py-2.5 text-sm rounded-lg',
  'Medium button size should match'
)

// Test with invalid size (should fallback)
const fallbackSize = getButtonSizeClass('invalid')
console.assert(
  fallbackSize === SIZES.button.md,
  'Invalid size should fallback to md'
)

// Test getShadowClass
const shadowClass = getShadowClass('soft-lg')
console.assert(
  shadowClass === 'shadow-soft-lg',
  'Shadow class should match'
)

// Test with none shadow
const noShadow = getShadowClass('none')
console.assert(
  noShadow === '',
  'None shadow should be empty string'
)
```

### 5. Integration Test in Vue Component
```vue
<script setup>
import { BUTTON_VARIANTS, SIZES } from '@/constants'
import { computed } from 'vue'

const props = defineProps({
  variant: {
    type: String,
    default: 'primary',
    // This validator should now reference actual keys
    validator: (value) => Object.keys(BUTTON_VARIANTS).includes(value),
  },
  size: {
    type: String,
    default: 'md',
    validator: (value) => Object.keys(SIZES.button).includes(value),
  },
})

// Verify computed property works
const buttonClasses = computed(() => {
  return [
    BUTTON_VARIANTS[props.variant],
    SIZES.button[props.size]
  ].filter(Boolean).join(' ')
})

// Should produce Tailwind classes
console.assert(
  buttonClasses.value.includes('bg-gradient'),
  'Should contain gradient class'
)
</script>
```

### 6. Dark Mode Verification
```javascript
import { SEMANTIC_COLORS } from '@/constants'

// Verify light mode colors
const lightPrimary = SEMANTIC_COLORS.light.primary
console.assert(
  lightPrimary === '#6366f1',
  'Light primary color should be #6366f1'
)

// Verify dark mode colors
const darkPrimary = SEMANTIC_COLORS.dark.primary
console.assert(
  darkPrimary === '#6366f1',
  'Dark primary color should be #6366f1'
)

// Verify dark-specific colors
const dark700 = SEMANTIC_COLORS.dark.dark700
console.assert(
  dark700 === '#1f2937',
  'Dark700 should be #1f2937'
)

// Verify no null/undefined values
Object.values(SEMANTIC_COLORS.light).forEach((color, idx) => {
  console.assert(
    color !== null && color !== undefined,
    `Color at index ${idx} should not be null`
  )
})
```

### 7. Variant Count Verification
```javascript
import { BUTTON_VARIANTS, BADGE_VARIANTS, SIZES, SHADOWS } from '@/constants'

// Verify expected counts
console.assert(
  Object.keys(BUTTON_VARIANTS).length === 5,
  'Should have 5 button variants'
)

console.assert(
  Object.keys(BADGE_VARIANTS.filled).length === 7,
  'Should have 7 filled badge variants'
)

console.assert(
  Object.keys(BADGE_VARIANTS.outlined).length === 7,
  'Should have 7 outlined badge variants'
)

console.assert(
  Object.keys(SIZES.button).length === 3,
  'Should have 3 button sizes'
)

console.assert(
  Object.keys(SIZES.badge).length === 3,
  'Should have 3 badge sizes'
)

console.assert(
  Object.keys(SHADOWS).length === 4,
  'Should have 4 shadow levels'
)
```

### 8. Tailwind Class Validation
```javascript
import { BUTTON_VARIANTS, SIZES, BADGES_VARIANTS, SHADOWS } from '@/constants'

// All button variants should contain valid Tailwind classes
Object.entries(BUTTON_VARIANTS).forEach(([name, classes]) => {
  console.assert(
    typeof classes === 'string' && classes.length > 0,
    `${name} button variant should be non-empty string`
  )
  // Should contain specific Tailwind patterns
  if (name !== 'ghost') {
    console.assert(
      classes.includes('bg-gradient'),
      `${name} should have gradient`
    )
  }
})

// All size classes should be valid
Object.values(SIZES.button).forEach((sizeClass) => {
  console.assert(
    sizeClass.includes('px-') && sizeClass.includes('py-'),
    'Size class should include padding'
  )
})

// Shadow classes should start with 'shadow-' or be empty
Object.entries(SHADOWS).forEach(([name, shadowClass]) => {
  console.assert(
    shadowClass === '' || shadowClass.startsWith('shadow-'),
    `${name} shadow should be empty or start with 'shadow-'`
  )
})
```

### 9. Performance Check
```javascript
// Measure import performance
console.time('Import constants')
import { BUTTON_VARIANTS, SIZES } from '@/constants'
console.timeEnd('Import constants')
// Should be < 5ms

// Measure object access
console.time('Object access')
for (let i = 0; i < 10000; i++) {
  const _ = BUTTON_VARIANTS.primary
  const __ = SIZES.button.md
}
console.timeEnd('Object access')
// Should be < 10ms for 10000 accesses
```

### 10. Bundle Size Check
```bash
# Check if constants are properly tree-shakeable
npm run build

# Verify bundle size hasn't increased significantly
# Constants should be < 5KB gzipped

# If using Vite, check:
# npm run build -- --lib
```

## Manual Testing in Browser

### Test 1: Import in DevTools Console
```javascript
// Open browser DevTools console
import { BUTTON_VARIANTS } from '@/constants'
BUTTON_VARIANTS
// Should display object with 5 keys

Object.keys(BUTTON_VARIANTS)
// Should output: ['primary', 'secondary', 'ghost', 'danger', 'success']
```

### Test 2: Component Usage
```javascript
// In any component:
import { BUTTON_VARIANTS, SIZES } from '@/constants'

// Should be able to use in templates:
// <button :class="BUTTON_VARIANTS.primary" />

// Should be able to use in computed:
const classes = computed(() => BUTTON_VARIANTS[props.variant])
```

### Test 3: Dark Mode
1. Open application
2. Toggle dark mode
3. Verify Badge colors change with BADGE_VARIANTS
4. Verify background/text colors use SEMANTIC_COLORS correctly

## Automated Test Template

```javascript
// test/constants.spec.js
import { describe, it, expect } from 'vitest'
import {
  BUTTON_VARIANTS,
  SIZES,
  SHADOWS,
  BADGE_VARIANTS,
  SEMANTIC_COLORS,
  getBadgeVariantClass,
  getButtonSizeClass,
  getBadgeSizeClass,
  getShadowClass
} from '@/constants'

describe('Variants Constants', () => {
  describe('BUTTON_VARIANTS', () => {
    it('should have 5 variants', () => {
      expect(Object.keys(BUTTON_VARIANTS)).toHaveLength(5)
    })

    it('should have correct variant names', () => {
      expect(Object.keys(BUTTON_VARIANTS)).toEqual([
        'primary', 'secondary', 'ghost', 'danger', 'success'
      ])
    })

    it('each variant should be a non-empty string', () => {
      Object.values(BUTTON_VARIANTS).forEach(variant => {
        expect(typeof variant).toBe('string')
        expect(variant.length).toBeGreaterThan(0)
      })
    })
  })

  describe('Helper Functions', () => {
    it('getBadgeVariantClass should return correct classes', () => {
      const result = getBadgeVariantClass('primary', false)
      expect(result).toContain('bg-primary-100')
    })

    it('getButtonSizeClass should have fallback', () => {
      const result = getButtonSizeClass('invalid')
      expect(result).toBe(SIZES.button.md)
    })
  })

  describe('SEMANTIC_COLORS', () => {
    it('should have light and dark modes', () => {
      expect(SEMANTIC_COLORS).toHaveProperty('light')
      expect(SEMANTIC_COLORS).toHaveProperty('dark')
    })

    it('primary color should be hex format', () => {
      expect(SEMANTIC_COLORS.light.primary).toMatch(/^#[0-9a-f]{6}$/i)
    })
  })
})
```

## Troubleshooting

### Import Not Working
**Problem**: `import { BUTTON_VARIANTS } from '@/constants'` fails

**Solution**:
1. Verify `/src/constants/index.js` exists
2. Verify exports are present in both files
3. Check that `@` alias is configured in vite.config.js
4. Restart dev server

### Variants Not Applying
**Problem**: Tailwind classes not being applied in component

**Solution**:
1. Verify component is importing from `@/constants`
2. Check that Tailwind CSS is properly configured
3. Verify class string is being applied to element
4. Check browser inspector for actual classes applied

### Type Errors
**Problem**: TypeScript errors when using constants

**Solution**:
1. Verify TypeScript is configured
2. Consider adding `.d.ts` file for types (optional)
3. Use `as const` assertion if needed

## Sign-Off

Once all verification checks pass, the implementation is confirmed working:

- [x] Files exist and are accessible
- [x] Imports work correctly
- [x] Data structures are correct
- [x] Helper functions work as expected
- [x] Dark mode support is functional
- [x] Tailwind classes are valid
- [x] Performance is acceptable
- [x] Components can use constants
- [x] No breaking changes introduced

**Status**: Ready for component refactoring
