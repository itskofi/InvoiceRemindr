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

    <!-- Select Field -->
    <select
      :id="id"
      :value="modelValue"
      :disabled="disabled"
      :required="required"
      @change="emit('update:modelValue', $event.target.value)"
      :class="[
        'block w-full px-3 py-2.5 text-sm',
        'bg-white dark:bg-dark-700',
        'text-neutral-900 dark:text-neutral-50',
        'border rounded-lg',
        'focus:outline-none focus:ring-2 transition-all',
        'disabled:opacity-50 disabled:cursor-not-allowed',
        'appearance-none',
        'cursor-pointer',
        error
          ? 'border-danger-500 focus:border-danger-600 focus:ring-danger-500'
          : 'border-neutral-300 dark:border-dark-600 focus:border-primary-500 focus:ring-primary-500'
      ]"
      :style="{ backgroundImage: `url('data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 24 24%22 stroke=%22currentColor%22><path stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%222%22 d=%22M19 14l-7 7m0 0l-7-7m7 7V3%22/></svg>')`, backgroundRepeat: 'no-repeat', backgroundPosition: 'right 0.75rem center', backgroundSize: '1.25rem', paddingRight: '2.5rem' }"
    >
      <option v-if="placeholder" value="" disabled selected>{{ placeholder }}</option>
      <slot />
    </select>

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
    default: () => `select-${Math.random().toString(36).substr(2, 9)}`,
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
})

const emit = defineEmits(['update:modelValue'])
</script>
