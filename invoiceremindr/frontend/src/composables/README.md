# Composables Directory

This directory contains reusable Vue 3 Composition API composables for common functionality.

## Available Composables

### `useForm.js`
Form state management composable for handling reactive form data, dirty tracking, and field updates.

**Key Features:**
- Reactive form data with `ref`
- Automatic dirty state tracking (detects changes from initial state)
- Field-level updates: `setField(fieldName, value)`
- Bulk field updates: `setFields({ field1: value1, field2: value2 })`
- Form reset to initial state: `resetForm()`
- Form data snapshot: `getFormData()`

**Usage:**
```js
import { useForm } from '@/composables/useForm'

const { formData, isDirty, setField, setFields, resetForm } = useForm({
  email: '',
  password: ''
})
```

### `useFormValidation.js`
Form validation state management for handling field-level and form-level errors.

**Key Features:**
- Field-level error storage (supports multiple errors per field)
- Set single or multiple errors: `setError(field, message)`, `setErrors({})`
- Clear errors: `clearError(field)`, `clearAllErrors()`
- Query errors: `getErrors(field)`, `getFirstError(field)`, `hasFieldError(field)`
- Form-level error check: `hasErrors` computed property

**Usage:**
```js
import { useFormValidation } from '@/composables/useFormValidation'

const { errors, hasErrors, setError, clearError, getFirstError } = useFormValidation()
```

### `useDarkMode.js`
Dark mode theme management with localStorage persistence and system preference detection.

### `useCrudStore.js`
Composable factory for creating Pinia stores with standard CRUD operations, pagination, and loading states.

### `useConfirm.js`
Confirmation dialog/modal management.

### `useFilters.js`
URL query parameter and filter state management.

### `useModal.js`
Modal/dialog visibility and state management.

### `usePagination.js`
Pagination state and navigation helpers.

## Combined Usage Example

See [FORM_COMPOSABLES_USAGE.md](./FORM_COMPOSABLES_USAGE.md) for comprehensive examples of using `useForm` and `useFormValidation` together.

## Quick Start with Forms

```vue
<template>
  <form @submit.prevent="handleSubmit">
    <Input
      :model-value="formData.email"
      @update:model-value="setField('email', $event)"
      :error="getFirstError('email')"
    />

    <Button type="submit" :disabled="hasErrors">Submit</Button>
    <Button type="button" @click="resetForm" :disabled="!isDirty">Reset</Button>
  </form>
</template>

<script setup>
import { useForm } from '@/composables/useForm'
import { useFormValidation } from '@/composables/useFormValidation'

const { formData, isDirty, setField, resetForm } = useForm({ email: '' })
const { hasErrors, setError, getFirstError } = useFormValidation()

const handleSubmit = async () => {
  if (!formData.email) {
    setError('email', 'Email is required')
    return
  }
  // Submit form
}
</script>
```

## Best Practices

1. **Always initialize all expected fields** - even if empty
2. **Clear errors before re-validating** - prevents stale error states
3. **Use `isDirty` for form state** - prevent unnecessary submissions, warn about unsaved changes
4. **Handle server validation responses** - use `setErrors()` to populate field errors from API
5. **Validate before submitting** - combine local and server validation
6. **Use `getFirstError()` in templates** - displays one error per field
7. **Group related updates** - use `setFields()` for multiple field changes

## Architecture Notes

- All composables follow Vue 3 Composition API patterns
- Use `ref` for mutable state, `computed` for derived state
- Return plain objects with methods and reactive properties
- Support tree-shaking and optimal bundling
- Compatible with TypeScript through JSDoc annotations

See individual composable files for detailed documentation and examples.
