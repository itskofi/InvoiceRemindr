<template>
  <div class="relative">
    <div class="flex items-start">
      <!-- Checkbox Input -->
      <div class="flex items-center h-5">
        <input
          :id="id"
          type="checkbox"
          :checked="modelValue"
          :disabled="disabled"
          :required="required"
          @change="emit('update:modelValue', $event.target.checked)"
          :class="[
            'w-4 h-4 rounded',
            'border transition-all',
            'focus:outline-none focus:ring-2 focus:ring-offset-2',
            'disabled:opacity-50 disabled:cursor-not-allowed',
            'cursor-pointer',
            error
              ? 'border-danger-500 text-danger-600 focus:ring-danger-500'
              : 'border-neutral-300 dark:border-dark-600 text-primary-600 focus:ring-primary-500',
            'bg-white dark:bg-dark-700',
            'checked:bg-primary-600 checked:border-primary-600',
            'dark:checked:bg-primary-500 dark:checked:border-primary-500'
          ]"
        />
      </div>

      <!-- Label and Description -->
      <div class="ml-3 text-sm flex-1">
        <label
          v-if="label || $slots.label"
          :for="id"
          :class="[
            'font-medium transition-colors',
            'text-neutral-700 dark:text-neutral-300',
            error ? 'text-danger-600 dark:text-danger-400' : '',
            disabled ? 'cursor-not-allowed' : 'cursor-pointer'
          ]"
        >
          <!-- Slot for complex label content (like links) -->
          <slot name="label">
            {{ label }}
            <span v-if="required" class="text-danger-500">*</span>
          </slot>
        </label>

        <!-- Optional Description -->
        <p
          v-if="description"
          class="mt-0.5 text-neutral-500 dark:text-neutral-400"
        >
          {{ description }}
        </p>
      </div>
    </div>

    <!-- Error Message -->
    <p v-if="error" class="mt-1.5 text-sm text-danger-600 dark:text-danger-400">
      {{ error }}
    </p>
  </div>
</template>

<script setup>
defineProps({
  id: {
    type: String,
    default: () => `checkbox-${Math.random().toString(36).substr(2, 9)}`,
  },
  modelValue: {
    type: Boolean,
    default: false,
  },
  label: {
    type: String,
    default: '',
  },
  error: {
    type: String,
    default: '',
  },
  required: {
    type: Boolean,
    default: false,
  },
  disabled: {
    type: Boolean,
    default: false,
  },
  description: {
    type: String,
    default: '',
  },
})

const emit = defineEmits(['update:modelValue'])
</script>
