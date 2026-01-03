# Component Refactoring Examples

This file shows how to refactor existing components to use the centralized `variants.js` constants.

## Button.vue Refactoring

### Current Implementation (Duplicated)
```vue
<script setup>
const variants = {
  primary: `bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white shadow-soft focus:ring-primary-500 hover:scale-105 active:scale-95 hover:shadow-lg`,
  secondary: `bg-gradient-to-r from-secondary-500 to-secondary-600 hover:from-secondary-600 hover:to-secondary-700 text-white shadow-soft focus:ring-secondary-500 hover:scale-105 active:scale-95 hover:shadow-lg`,
  ghost: 'bg-transparent hover:bg-neutral-100 dark:hover:bg-dark-700 text-neutral-700 dark:text-neutral-200 focus:ring-neutral-500',
  danger: `bg-gradient-to-r from-danger-500 to-danger-600 hover:from-danger-600 hover:to-danger-700 text-white shadow-soft focus:ring-danger-500 hover:scale-105 active:scale-95 hover:shadow-lg`,
  success: `bg-gradient-to-r from-success-500 to-success-600 hover:from-success-600 hover:to-success-700 text-white shadow-soft focus:ring-success-500 hover:scale-105 active:scale-95 hover:shadow-lg`,
}

const sizes = {
  sm: 'px-3 py-1.5 text-sm rounded-lg',
  md: 'px-4 py-2.5 text-sm rounded-lg',
  lg: 'px-6 py-3 text-base rounded-xl',
}

const buttonClasses = computed(() => {
  const classes = []
  classes.push(variants[props.variant])
  classes.push(sizes[props.size])
  if (props.fullWidth) {
    classes.push('w-full')
  }
  return classes.join(' ')
})
</script>
```

### Refactored with variants.js
```vue
<script setup>
import { computed } from 'vue'
import { BUTTON_VARIANTS, SIZES } from '@/constants/variants'

const props = defineProps({
  variant: {
    type: String,
    default: 'primary',
    validator: (value) => Object.keys(BUTTON_VARIANTS).includes(value),
  },
  size: {
    type: String,
    default: 'md',
    validator: (value) => Object.keys(SIZES.button).includes(value),
  },
  // ... other props
})

const buttonClasses = computed(() => {
  const classes = [
    BUTTON_VARIANTS[props.variant],
    SIZES.button[props.size],
    props.fullWidth ? 'w-full' : ''
  ]
  return classes.filter(Boolean).join(' ')
})
</script>
```

**Benefits:**
- Removes 20+ lines of duplication
- Validators now reference the actual sources
- Single point of maintenance

---

## Badge.vue Refactoring

### Current Implementation (Duplicated)
```vue
<script setup>
import { computed } from 'vue'

const props = defineProps({
  variant: {
    type: String,
    default: 'default',
    validator: (value) => ['default', 'primary', 'secondary', 'success', 'warning', 'danger', 'info'].includes(value),
  },
  size: {
    type: String,
    default: 'md',
    validator: (value) => ['sm', 'md', 'lg'].includes(value),
  },
  outlined: {
    type: Boolean,
    default: false,
  },
})

const badgeClasses = computed(() => {
  const sizes = {
    sm: 'px-2 py-0.5 text-xs',
    md: 'px-2.5 py-1 text-sm',
    lg: 'px-3 py-1.5 text-base',
  }

  const variants = props.outlined ? {
    default: 'bg-transparent border border-neutral-300 dark:border-neutral-600 text-neutral-700 dark:text-neutral-300',
    primary: 'bg-transparent border border-primary-500 text-primary-600 dark:text-primary-400',
    secondary: 'bg-transparent border border-secondary-500 text-secondary-600 dark:text-secondary-400',
    success: 'bg-transparent border border-success-500 text-success-600 dark:text-success-400',
    warning: 'bg-transparent border border-warning-500 text-warning-600 dark:text-warning-400',
    danger: 'bg-transparent border border-danger-500 text-danger-600 dark:text-danger-400',
    info: 'bg-transparent border border-blue-500 text-blue-600 dark:text-blue-400',
  } : {
    default: 'bg-neutral-100 dark:bg-neutral-700 text-neutral-700 dark:text-neutral-300',
    primary: 'bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300',
    secondary: 'bg-secondary-100 dark:bg-secondary-900/30 text-secondary-700 dark:text-secondary-300',
    success: 'bg-success-100 dark:bg-success-900/30 text-success-700 dark:text-success-300',
    warning: 'bg-warning-100 dark:bg-warning-900/30 text-warning-700 dark:text-warning-300',
    danger: 'bg-danger-100 dark:bg-danger-900/30 text-danger-700 dark:text-danger-300',
    info: 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300',
  }

  return [sizes[props.size], variants[props.variant]].join(' ')
})

const pulseColor = computed(() => {
  const colors = {
    default: 'bg-neutral-400',
    primary: 'bg-primary-500',
    secondary: 'bg-secondary-500',
    success: 'bg-success-500',
    warning: 'bg-warning-500',
    danger: 'bg-danger-500',
    info: 'bg-blue-500',
  }
  return colors[props.variant]
})
</script>
```

### Refactored with variants.js
```vue
<script setup>
import { computed } from 'vue'
import { SIZES, BADGE_VARIANTS, BADGE_PULSE_COLORS, getBadgeVariantClass } from '@/constants/variants'

const props = defineProps({
  variant: {
    type: String,
    default: 'default',
    validator: (value) => Object.keys(BADGE_VARIANTS.filled).includes(value),
  },
  size: {
    type: String,
    default: 'md',
    validator: (value) => Object.keys(SIZES.badge).includes(value),
  },
  outlined: {
    type: Boolean,
    default: false,
  },
})

const badgeClasses = computed(() => {
  return [
    SIZES.badge[props.size],
    getBadgeVariantClass(props.variant, props.outlined)
  ].join(' ')
})

const pulseColor = computed(() => {
  return BADGE_PULSE_COLORS[props.variant] || BADGE_PULSE_COLORS.default
})
</script>
```

**Benefits:**
- Reduces code from ~60 lines to ~25 lines
- Uses helper function for cleaner logic
- Pulses colors centralized
- Type validators reference actual constant keys

---

## Card.vue Refactoring

### Current Implementation (Duplicated)
```vue
<script setup>
import { computed } from 'vue'

const props = defineProps({
  shadow: {
    type: String,
    default: 'soft',
    validator: (value) => ['none', 'soft', 'soft-lg', 'soft-xl'].includes(value),
  },
})

const cardClasses = computed(() => {
  const classes = []

  // Shadow
  if (props.shadow !== 'none') {
    classes.push(`shadow-${props.shadow}`)
  }

  return classes.join(' ')
})
</script>
```

### Refactored with variants.js
```vue
<script setup>
import { computed } from 'vue'
import { SHADOWS } from '@/constants/variants'

const props = defineProps({
  shadow: {
    type: String,
    default: 'soft',
    validator: (value) => Object.keys(SHADOWS).includes(value),
  },
})

const cardClasses = computed(() => {
  const classes = []

  const shadowClass = SHADOWS[props.shadow]
  if (shadowClass) {
    classes.push(shadowClass)
  }

  return classes.join(' ')
})
</script>
```

**Benefits:**
- Centralizes shadow definitions
- Type validator references actual constant
- Future shadow changes affect all cards automatically

---

## Using Colors in Custom Components

### Example: Custom Status Indicator

**Before:**
```vue
<script setup>
const statusColors = {
  primary: '#6366f1',
  secondary: '#8b5cf6',
  success: '#10b981',
  warning: '#f59e0b',
  danger: '#ef4444',
  info: '#3b82f6',
}

const getColor = (status) => statusColors[status]
</script>
```

**After:**
```vue
<script setup>
import { SEMANTIC_COLORS } from '@/constants/variants'

const isDark = useDark() // or your dark mode detection

const getColor = (status) => {
  const mode = isDark.value ? 'dark' : 'light'
  return SEMANTIC_COLORS[mode][status]
}
</script>
```

---

## Migration Path

1. **Phase 1**: Create variants.js (DONE)
2. **Phase 2**: Refactor UI components (Button, Badge, Card)
3. **Phase 3**: Update custom components using colors
4. **Phase 4**: Update chartConfig.js to import from variants.js
5. **Phase 5**: Remove duplication from component files

---

## Testing the Refactored Components

After refactoring, ensure:

```bash
# Run component tests
npm run test:unit

# Verify all variants still work
# - Button: primary, secondary, ghost, danger, success
# - Badge: all 7 variants + outlined option
# - Card: all shadow levels

# Check dark mode styling
# Toggle dark mode in browser dev tools

# Visual regression testing
# Compare screenshots before/after refactoring
```
