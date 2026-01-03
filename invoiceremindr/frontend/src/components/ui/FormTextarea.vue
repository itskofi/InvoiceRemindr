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

    <!-- Textarea Field -->
    <textarea
      :id="id"
      :value="modelValue"
      :placeholder="placeholder"
      :disabled="disabled"
      :required="required"
      :rows="rows"
      @input="emit('update:modelValue', $event.target.value)"
      :class="[
        'block w-full px-3 py-2.5 text-sm',
        'bg-white dark:bg-dark-700',
        'text-neutral-900 dark:text-neutral-50',
        'placeholder-neutral-400 dark:placeholder-neutral-500',
        'border rounded-lg',
        'focus:outline-none focus:ring-2 transition-all',
        'disabled:opacity-50 disabled:cursor-not-allowed',
        'resize-none',
        error
          ? 'border-danger-500 focus:border-danger-600 focus:ring-danger-500'
          : 'border-neutral-300 dark:border-dark-600 focus:border-primary-500 focus:ring-primary-500',
        textareaClass
      ]"
    />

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
    default: () => `textarea-${Math.random().toString(36).substr(2, 9)}`,
  },
  modelValue: {
    type: [String, Number],
    default: '',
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
  rows: {
    type: Number,
    default: 3,
  },
  textareaClass: {
    type: String,
    default: '',
  },
})

const emit = defineEmits(['update:modelValue'])
</script>
