<template>
  <div class="relative" :class="{ 'animate-shake': showError }">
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
    
    <div class="relative">
      <!-- Icon (Left) -->
      <div v-if="$slots.icon" class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
        <slot name="icon" />
      </div>
      
      <!-- Input Field -->
      <input
        :id="id"
        :type="type"
        :value="modelValue"
        :placeholder="placeholder"
        :disabled="disabled"
        :readonly="readonly"
        :required="required"
        @input="handleInput"
        @blur="handleBlur"
        @focus="handleFocus"
        :class="[inputClasses, { 'dark:[color-scheme:dark]': type === 'date' }]"
        class="block w-full rounded-lg transition-all duration-200 focus:outline-none focus:ring-2 disabled:opacity-50 disabled:cursor-not-allowed"
      />
      
      <!-- Icon (Right) / Clear Button -->
      <div v-if="$slots.iconRight || (clearable && modelValue)" class="absolute inset-y-0 right-0 pr-3 flex items-center">
        <button
          v-if="clearable && modelValue"
          type="button"
          @click="handleClear"
          class="text-neutral-400 hover:text-neutral-600 dark:hover:text-neutral-200 transition-colors"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
        <slot v-else name="iconRight" />
      </div>
    </div>
    
    <!-- Helper Text / Error Message -->
    <p
      v-if="error || helperText"
      class="mt-1.5 text-sm transition-colors"
      :class="error ? 'text-danger-600 dark:text-danger-400' : 'text-neutral-500 dark:text-neutral-400'"
    >
      {{ error || helperText }}
    </p>
  </div>
</template>

<script setup>
import { computed, ref, useSlots } from 'vue'

const props = defineProps({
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
  helperText: {
    type: String,
    default: '',
  },
  disabled: {
    type: Boolean,
    default: false,
  },
  readonly: {
    type: Boolean,
    default: false,
  },
  required: {
    type: Boolean,
    default: false,
  },
  clearable: {
    type: Boolean,
    default: false,
  },
})

const emit = defineEmits(['update:modelValue', 'blur', 'focus', 'clear'])
const slots = useSlots()

const isFocused = ref(false)
const showError = ref(false)

const handleInput = (event) => {
  emit('update:modelValue', event.target.value)
  if (showError.value) {
    showError.value = false
  }
}

const handleBlur = (event) => {
  isFocused.value = false
  emit('blur', event)
  
  if (props.error) {
    showError.value = true
    setTimeout(() => {
      showError.value = false
    }, 400)
  }
}

const handleFocus = (event) => {
  isFocused.value = true
  emit('focus', event)
}

const handleClear = () => {
  emit('update:modelValue', '')
  emit('clear')
}

const inputClasses = computed(() => {
  const classes = []
  
  // Base styles
  classes.push('px-3 py-2.5 text-sm')
  classes.push('bg-white dark:bg-dark-700')
  classes.push('text-neutral-900 dark:text-neutral-50')
  classes.push('placeholder-neutral-400 dark:placeholder-neutral-500')
  
  // Icon padding
  if (slots.icon) {
    classes.push('pl-10')
  }
  if (slots.iconRight || (props.clearable && props.modelValue)) {
    classes.push('pr-10')
  }
  
  // Border and focus states
  if (props.error) {
    classes.push('border-2 border-danger-500 focus:border-danger-600 focus:ring-danger-500')
  } else if (isFocused.value) {
    classes.push('border-2 border-primary-500 focus:border-primary-600 focus:ring-primary-500 shadow-glow-sm')
  } else {
    classes.push('border border-neutral-300 dark:border-dark-600 focus:border-primary-500 focus:ring-primary-500')
  }
  
  return classes.join(' ')
})
</script>

