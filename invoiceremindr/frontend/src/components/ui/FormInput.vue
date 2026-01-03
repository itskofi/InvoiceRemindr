<template>
  <div class="relative">
    <!-- Label -->
    <label
      v-if="label"
      :for="id"
      class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5 transition-colors"
      :class="{ 'text-danger-600 dark:text-danger-400': error }"
    >
      {{ label }}
      <span v-if="required" class="text-danger-500">*</span>
    </label>

    <!-- Input Field -->
    <input
      :id="id"
      :type="type"
      :value="modelValue"
      :placeholder="placeholder"
      :disabled="disabled"
      :required="required"
      :step="step"
      :min="min"
      :max="max"
      @input="emit('update:modelValue', $event.target.value)"
      :class="[
        'block w-full px-3 py-2.5 text-sm',
        'bg-white dark:bg-dark-700',
        'text-neutral-900 dark:text-neutral-50',
        'placeholder-neutral-400 dark:placeholder-neutral-500',
        'border rounded-lg',
        'focus:outline-none focus:ring-2 transition-all',
        'disabled:opacity-50 disabled:cursor-not-allowed',
        error
          ? 'border-danger-500 focus:border-danger-600 focus:ring-danger-500'
          : 'border-neutral-300 dark:border-dark-600 focus:border-primary-500 focus:ring-primary-500'
      ]"
    />

    <!-- Error Message -->
    <p v-if="error" class="mt-1.5 text-sm text-danger-600 dark:text-danger-400">
      {{ error }}
    </p>
  </div>
</template>

<script setup>
import { computed } from 'vue'

defineProps({
  id: {
    type: String,
    default: () => `input-${Math.random().toString(36).substr(2, 9)}`,
  },
  modelValue: {
    type: [String, Number],
    default: '',
  },
  type: {
    type: String,
    default: 'text',
  },
  label: {
    type: String,
    default: '',
  },
  placeholder: {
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
  step: {
    type: [String, Number],
    default: undefined,
  },
  min: {
    type: [String, Number],
    default: undefined,
  },
  max: {
    type: [String, Number],
    default: undefined,
  },
})

const emit = defineEmits(['update:modelValue'])
</script>
