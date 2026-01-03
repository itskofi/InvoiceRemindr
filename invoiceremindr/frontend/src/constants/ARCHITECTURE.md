# Constants Architecture

## Directory Structure

```
/src/
├── constants/
│   ├── index.js                 (10 lines)   ← Barrel export for cleaner imports
│   ├── variants.js              (185 lines)  ← Main constants file
│   ├── QUICK_REFERENCE.md       ← Quick lookup guide
│   ├── VARIANTS_USAGE.md        ← Complete documentation
│   ├── REFACTOR_EXAMPLES.md     ← Before/after code samples
│   └── ARCHITECTURE.md          ← This file
│
├── components/
│   ├── ui/
│   │   ├── Button.vue           (Will import from @/constants)
│   │   ├── Badge.vue            (Will import from @/constants)
│   │   ├── Card.vue             (Will import from @/constants)
│   │   └── ...
│   └── ...
│
├── utils/
│   └── chartConfig.js           (May reference SEMANTIC_COLORS)
│
└── ...
```

## Dependency Flow

```
variants.js (Source of Truth)
    |
    ├─────> index.js (Barrel Export)
    |           |
    |           └─> @/constants import path
    |
    └─────> Components (Button, Badge, Card, etc.)
                └─> Use: BUTTON_VARIANTS, SIZES, SHADOWS, etc.
```

## Data Structure Hierarchy

```
Constants Layer
├── BUTTON_VARIANTS (5 variants)
│   ├── primary: gradient + effects
│   ├── secondary: gradient + effects
│   ├── ghost: transparent state
│   ├── danger: gradient + effects
│   └── success: gradient + effects
│
├── SIZES (Grouped by component type)
│   ├── button: {sm, md, lg}
│   └── badge: {sm, md, lg}
│
├── SHADOWS (4 elevation levels)
│   ├── none: ''
│   ├── soft: shadow-soft
│   ├── soft-lg: shadow-soft-lg
│   └── soft-xl: shadow-soft-xl
│
├── BADGE_VARIANTS (Filled + Outlined)
│   ├── filled:
│   │   ├── default, primary, secondary
│   │   ├── success, warning, danger, info
│   └── outlined:
│       ├── default, primary, secondary
│       ├── success, warning, danger, info
│
├── BADGE_PULSE_COLORS (7 color mappings)
│   ├── default → bg-neutral-400
│   ├── primary → bg-primary-500
│   ├── ... (5 more)
│
└── SEMANTIC_COLORS (Light + Dark modes)
    ├── light:
    │   ├── primary shades (3)
    │   ├── secondary shades (3)
    │   ├── status colors (4)
    │   ├── neutral shades (9)
    │   └── Total: 19 colors
    │
    └── dark:
        ├── status colors (4)
        ├── dark theme colors (3)
        └── Total: 22 colors
```

## Import Tree

### Level 1: Barrel Export
```
@/constants (index.js)
├── BUTTON_VARIANTS
├── SIZES
├── SHADOWS
├── BADGE_VARIANTS
├── BADGE_PULSE_COLORS
├── SEMANTIC_COLORS
├── getBadgeVariantClass()
├── getButtonSizeClass()
├── getBadgeSizeClass()
└── getShadowClass()
```

### Level 2: Component Usage
```
Button.vue
├── import { BUTTON_VARIANTS, SIZES }
├── validator: Object.keys(BUTTON_VARIANTS)
├── validator: Object.keys(SIZES.button)
└── computed: buttonClasses = BUTTON_VARIANTS[variant] + SIZES.button[size]

Badge.vue
├── import { SIZES, BADGE_VARIANTS, BADGE_PULSE_COLORS, getBadgeVariantClass }
├── validator: Object.keys(BADGE_VARIANTS.filled)
├── validator: Object.keys(SIZES.badge)
├── computed: badgeClasses = getBadgeVariantClass(variant, outlined) + SIZES.badge[size]
└── computed: pulseColor = BADGE_PULSE_COLORS[variant]

Card.vue
├── import { SHADOWS }
├── validator: Object.keys(SHADOWS)
└── computed: cardClasses = SHADOWS[shadow]

CustomChart.vue
├── import { SEMANTIC_COLORS }
└── computed: colors = SEMANTIC_COLORS.light|dark
```

## Type System

```javascript
// BUTTON_VARIANTS
type ButtonVariant = 'primary' | 'secondary' | 'ghost' | 'danger' | 'success'
type ButtonVariantValue = string (Tailwind classes)

// SIZES
type SizeType = 'button' | 'badge'
type SizeKey = 'sm' | 'md' | 'lg'
type SizeValue = string (Tailwind classes)

// SHADOWS
type ShadowLevel = 'none' | 'soft' | 'soft-lg' | 'soft-xl'
type ShadowValue = string (Tailwind class or empty)

// BADGE_VARIANTS
type BadgeStyle = 'filled' | 'outlined'
type BadgeVariant = 'default' | 'primary' | 'secondary' | 'success' | 'warning' | 'danger' | 'info'
type BadgeVariantValue = string (Tailwind classes)

// SEMANTIC_COLORS
type ColorMode = 'light' | 'dark'
type ColorName = 'primary' | 'secondary' | 'success' | 'warning' | 'danger' | 'info' | ... (20+ colors)
type ColorValue = string (hex code #XXXXXX)
```

## Sync Points with Other Files

### chartConfig.js
```
SEMANTIC_COLORS (variants.js)
    ↕ (Synchronized)
colors object (chartConfig.js)
```

**Colors that should be kept in sync:**
- primary, primaryLight, primaryDark
- secondary, secondaryLight, secondaryDark
- success, successLight, successDark
- warning, warningLight, warningDark
- danger, dangerLight, dangerDark
- info, infoLight, infoDark

### Future Sync Opportunities
- tailwind.config.js (theme colors)
- CSS custom properties (--color-primary, etc.)
- Component theme props

## Data Flow Examples

### Button Component Flow
```
Button.vue Component
    ↓
Props: variant='primary', size='md'
    ↓
Validator checks against Object.keys(BUTTON_VARIANTS)
Validator checks against Object.keys(SIZES.button)
    ↓
buttonClasses computed property
    ├─ BUTTON_VARIANTS['primary'] → gradient + effects
    ├─ SIZES.button['md'] → padding + text + radius
    └─ fullWidth prop → w-full
    ↓
Rendered: <button class="bg-gradient-to-r ... px-4 py-2.5 ...">
```

### Badge Component Flow
```
Badge.vue Component
    ↓
Props: variant='primary', size='md', outlined=false
    ↓
Validators check constants
    ↓
badgeClasses computed property
    ├─ getBadgeVariantClass('primary', false) → bg-primary-100 ...
    ├─ SIZES.badge['md'] → px-2.5 py-1 text-sm
    ├─ pulseColor = BADGE_PULSE_COLORS['primary'] → bg-primary-500
    └─ Merge all classes
    ↓
Rendered: <span class="bg-primary-100 ... px-2.5 py-1 ...">
```

### Card Component Flow
```
Card.vue Component
    ↓
Props: shadow='soft'
    ↓
Validator checks Object.keys(SHADOWS)
    ↓
cardClasses computed property
    ├─ SHADOWS['soft'] → shadow-soft
    └─ Add to classes array
    ↓
Rendered: <div class="shadow-soft ...">
```

## Maintenance Model

### Adding New Button Variant
1. Add to BUTTON_VARIANTS in variants.js
2. Re-export via index.js (automatic)
3. Button.vue validators automatically accept it
4. No component changes needed

### Updating Color
1. Update SEMANTIC_COLORS in variants.js
2. Update corresponding color in chartConfig.js
3. All components using that color update automatically
4. Dark mode automatically applies correct variant

### Adding New Size
1. Add to SIZES.button or SIZES.badge
2. Re-export via index.js (automatic)
3. Component validators automatically accept it
4. Helper functions handle the lookup

## Performance Considerations

- **Bundle Size**: Constants are static and tree-shakeable
- **Tree Shaking**: Only imported constants are included in bundle
- **Import Cost**: Single import statement covers all needed constants
- **Computed Properties**: Class strings are evaluated once per prop change
- **Memory**: Objects are shared across all component instances

## Testing Strategy

```
Unit Tests:
├── Constant exports exist
├── All keys are valid
├── All values are valid Tailwind classes
├── Helper functions return correct values
└── No missing variant/size combinations

Integration Tests:
├── Button renders with correct classes
├── Badge renders with correct classes
├── Card renders with correct classes
├── Dark mode variants apply correctly
└── Hover/active states work

Visual Tests:
├── All button variants display correctly
├── All badge variants (filled + outlined)
├── All card shadows render properly
├── Color palette is visually accurate
└── Dark mode colors are accessible
```

## Migration Tracking

### Phase 1: Infrastructure (DONE)
- [x] Create variants.js
- [x] Create index.js barrel export
- [x] Write documentation
- [x] Create refactoring examples

### Phase 2: Component Refactoring (TODO)
- [ ] Refactor Button.vue
- [ ] Refactor Badge.vue
- [ ] Refactor Card.vue
- [ ] Test all components

### Phase 3: Sync Other Files (TODO)
- [ ] Update chartConfig.js to import colors
- [ ] Update validators to use Object.keys()
- [ ] Remove duplicate definitions

### Phase 4: Validation (TODO)
- [ ] Run full test suite
- [ ] Visual testing in light mode
- [ ] Visual testing in dark mode
- [ ] Check hover/active states
