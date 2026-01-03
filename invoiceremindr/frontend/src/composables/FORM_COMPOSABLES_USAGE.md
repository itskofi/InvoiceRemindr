# Form Composables Usage Guide

This guide demonstrates how to use `useForm` and `useFormValidation` composables together for efficient form management in Vue 3 Composition API components.

## Overview

### `useForm.js`
Manages form state and reactivity:
- Reactive form data with initial state tracking
- Dirty state tracking (detects if form has been modified)
- Field-level and bulk field updates
- Form reset functionality

### `useFormValidation.js`
Manages validation state and error messages:
- Field-level error storage (multiple errors per field)
- Form-level error checking
- Error setting and clearing
- Helper methods for error querying

## Basic Usage

### Simple Form

```vue
<template>
  <form @submit.prevent="handleSubmit">
    <Input
      :model-value="formData.email"
      @update:model-value="setField('email', $event)"
      label="Email"
      :error="getFirstError('email')"
    />

    <Input
      :model-value="formData.password"
      @update:model-value="setField('password', $event)"
      label="Password"
      type="password"
      :error="getFirstError('password')"
    />

    <Button
      type="submit"
      :disabled="isLoading"
    >
      Sign in
    </Button>
  </form>
</template>

<script setup>
import { ref } from 'vue'
import { useForm } from '@/composables/useForm'
import { useFormValidation } from '@/composables/useFormValidation'

const isLoading = ref(false)

const { formData, setField, resetForm, isDirty } = useForm({
  email: '',
  password: '',
})

const { errors, setError, hasErrors, clearAllErrors } = useFormValidation()

const handleSubmit = async () => {
  clearAllErrors()
  isLoading.value = true

  try {
    // Validate locally
    if (!formData.email) {
      setError('email', 'Email is required')
    }
    if (!formData.password) {
      setError('password', 'Password is required')
    }

    if (hasErrors.value) {
      return
    }

    // API call
    await authStore.login(formData)

  } catch (err) {
    // Handle server validation errors
    if (err.response?.data?.errors) {
      setErrors(err.response.data.errors)
    } else {
      setError('email', err.response?.data?.message || 'Login failed')
    }
  } finally {
    isLoading.value = false
  }
}
</script>
```

## Advanced Usage

### Complex Form with Multiple Sections

```vue
<template>
  <form @submit.prevent="handleSubmit">
    <!-- Personal Section -->
    <fieldset>
      <legend>Personal Information</legend>

      <Input
        :model-value="formData.firstName"
        @update:model-value="setField('firstName', $event)"
        label="First Name"
        :error="getFirstError('firstName')"
      />

      <Input
        :model-value="formData.lastName"
        @update:model-value="setField('lastName', $event)"
        label="Last Name"
        :error="getFirstError('lastName')"
      />
    </fieldset>

    <!-- Address Section -->
    <fieldset>
      <legend>Address</legend>

      <Input
        :model-value="formData.street"
        @update:model-value="setField('street', $event)"
        label="Street"
        :error="getFirstError('street')"
      />

      <Input
        :model-value="formData.city"
        @update:model-value="setField('city', $event)"
        label="City"
        :error="getFirstError('city')"
      />
    </fieldset>

    <!-- Actions -->
    <div class="flex gap-2">
      <Button
        type="submit"
        :disabled="isLoading"
      >
        Save
      </Button>

      <Button
        type="button"
        variant="secondary"
        @click="resetForm"
        :disabled="!isDirty"
      >
        Reset
      </Button>
    </div>
  </form>
</template>

<script setup>
import { ref } from 'vue'
import { useForm } from '@/composables/useForm'
import { useFormValidation } from '@/composables/useFormValidation'

const isLoading = ref(false)

const { formData, setField, resetForm, isDirty } = useForm({
  firstName: '',
  lastName: '',
  street: '',
  city: '',
  country: '',
})

const { setError, setErrors, clearAllErrors, hasErrors, getFirstError } = useFormValidation()

const validateForm = () => {
  clearAllErrors()

  if (!formData.firstName.trim()) {
    setError('firstName', 'First name is required')
  }
  if (!formData.lastName.trim()) {
    setError('lastName', 'Last name is required')
  }
  if (!formData.street.trim()) {
    setError('street', 'Street is required')
  }
  if (!formData.city.trim()) {
    setError('city', 'City is required')
  }

  return !hasErrors.value
}

const handleSubmit = async () => {
  if (!validateForm()) {
    return
  }

  isLoading.value = true

  try {
    await userService.updateProfile(formData)
    // Success feedback
  } catch (err) {
    // Server-side validation errors
    if (err.response?.data?.errors) {
      setErrors(err.response.data.errors)
    }
  } finally {
    isLoading.value = false
  }
}
</script>
```

### Bulk Field Updates

```js
// Update multiple fields at once
setFields({
  email: 'user@example.com',
  firstName: 'John',
  lastName: 'Doe',
})

// Set multiple errors at once (useful for server responses)
setErrors({
  email: 'Email already exists',
  password: ['Too short', 'Must contain a number'],
})
```

### Error Querying

```js
// Check if form has any errors
if (hasErrors.value) {
  console.log('Form has validation errors')
}

// Get all errors for a field
const emailErrors = getErrors('email')
console.log(emailErrors) // ['Invalid format', 'Already in use']

// Get first error only (useful for display)
const firstError = getFirstError('email')
console.log(firstError) // 'Invalid format'

// Check if specific field has errors
if (hasFieldError('password')) {
  console.log('Password field has errors')
}
```

### Dirty Tracking

```vue
<template>
  <form>
    <!-- Form fields -->

    <!-- Show indicator when form has unsaved changes -->
    <div v-if="isDirty" class="warning-banner">
      You have unsaved changes
    </div>

    <!-- Disable submit if not dirty -->
    <Button
      type="submit"
      :disabled="!isDirty"
    >
      Save Changes
    </Button>

    <!-- Disable reset if not dirty -->
    <Button
      type="button"
      @click="resetForm"
      :disabled="!isDirty"
    >
      Discard Changes
    </Button>
  </form>
</template>

<script setup>
import { useForm } from '@/composables/useForm'

const { formData, isDirty, setField, resetForm } = useForm({
  name: 'John',
  email: 'john@example.com',
})
</script>
```

### Server Validation Error Handling

```js
const handleSubmit = async () => {
  clearAllErrors()

  try {
    await api.updateUser(formData)
  } catch (err) {
    // Server returns validation errors like:
    // {
    //   errors: {
    //     email: ['Email is invalid', 'Email already in use'],
    //     password: 'Password too weak'
    //   }
    // }

    if (err.response?.data?.errors) {
      // setErrors handles both string and array values
      setErrors(err.response.data.errors)
    } else {
      // Fall back to single error
      setError('general', err.response?.data?.message || 'An error occurred')
    }
  }
}
```

## Integration with UI Components

### With Input Component

```vue
<Input
  :model-value="formData.email"
  @update:model-value="setField('email', $event)"
  label="Email Address"
  placeholder="user@example.com"
  :error="getFirstError('email')"
  :invalid="hasFieldError('email')"
  autocomplete="email"
/>
```

### With Select Component

```vue
<Select
  :model-value="formData.category"
  @update:model-value="setField('category', $event)"
  label="Category"
  :options="categories"
  :error="getFirstError('category')"
/>
```

### With Textarea Component

```vue
<Textarea
  :model-value="formData.description"
  @update:model-value="setField('description', $event)"
  label="Description"
  :error="getFirstError('description')"
  rows="4"
/>
```

## Best Practices

1. **Initialize with All Fields**: Define all expected form fields in the initial state, even if empty:
   ```js
   const { formData } = useForm({
     name: '',
     email: '',
     phone: '',
     message: '',
   })
   ```

2. **Validate Before Submit**: Always validate before submitting to the server:
   ```js
   const handleSubmit = async () => {
     if (!validateForm()) return
     // Proceed with submission
   }
   ```

3. **Handle Server Errors**: Use `setErrors()` to populate field errors from server validation:
   ```js
   if (err.response?.data?.errors) {
     setErrors(err.response.data.errors)
   }
   ```

4. **Clear Errors Before Validation**: Always clear previous errors before re-validating:
   ```js
   clearAllErrors()
   // ... then validate
   ```

5. **Use Dirty Tracking**: Prevent unnecessary submissions and warn about unsaved changes:
   ```js
   <Button type="submit" :disabled="!isDirty">
     Save Changes
   </Button>
   ```

6. **Group Related Fields**: Use `setFields()` to update multiple related fields:
   ```js
   setFields({
     firstName: 'John',
     lastName: 'Doe',
     email: 'john@example.com',
   })
   ```

## Common Patterns

### Auto-clearing Field Errors

Clear a field's errors when user starts typing:

```vue
<Input
  :model-value="formData.email"
  @update:model-value="(val) => { setField('email', val); clearError('email') }"
  :error="getFirstError('email')"
/>
```

### Conditional Field Validation

Only validate certain fields under conditions:

```js
const validateForm = () => {
  clearAllErrors()

  if (!formData.name) setError('name', 'Name is required')

  // Only validate phone if user selected phone contact method
  if (formData.contactMethod === 'phone' && !formData.phone) {
    setError('phone', 'Phone is required')
  }

  return !hasErrors.value
}
```

### Pre-filling Forms

Use `setFields()` to pre-fill forms with existing data:

```js
onMounted(async () => {
  const user = await userService.getUser(userId)
  setFields(user)
})
```

## API Reference

### useForm(initialState)

Returns:
- `formData` (ref) - Reactive form data object
- `isDirty` (computed) - Boolean indicating unsaved changes
- `setField(fieldName, value)` - Update single field
- `setFields(fieldsObject)` - Update multiple fields
- `resetForm()` - Reset to initial state
- `getFormData()` - Get snapshot of current form data

### useFormValidation()

Returns:
- `errors` (ref) - Object mapping field names to error arrays
- `hasErrors` (computed) - Boolean indicating any errors exist
- `setError(fieldName, message|messages)` - Set field error(s)
- `setErrors(errorsObject)` - Set multiple field errors
- `clearError(fieldName)` - Clear specific field errors
- `clearAllErrors()` - Clear all errors
- `getErrors(fieldName)` - Get all errors for field
- `hasFieldError(fieldName)` - Check if field has errors
- `getFirstError(fieldName)` - Get first error for field
