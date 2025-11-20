<template>
  <div>
    <h3 class="text-xl font-semibold text-neutral-900 dark:text-neutral-50 mb-2">Map CSV Columns</h3>
    <p class="text-sm text-neutral-600 dark:text-neutral-400 mb-6">Map your CSV columns to the required fields</p>

    <div class="space-y-4">
      <div
        v-for="field in requiredFields"
        :key="field.key"
        class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center p-4 bg-neutral-50 dark:bg-dark-700 rounded-lg"
      >
        <div>
          <label class="block text-sm font-semibold text-neutral-900 dark:text-neutral-50">
            {{ field.label }}
            <span v-if="field.required" class="text-danger-500 dark:text-danger-400">*</span>
          </label>
          <p class="text-xs text-neutral-600 dark:text-neutral-400 mt-1">{{ field.description }}</p>
        </div>
        <div>
          <select
            :value="columnMapping[field.key]"
            @change="updateMapping(field.key, $event.target.value)"
            :required="field.required"
            class="block w-full bg-white dark:bg-dark-800 border border-neutral-300 dark:border-dark-600 text-neutral-900 dark:text-neutral-50 rounded-lg py-2.5 px-3 focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all text-sm"
          >
            <option value="">-- Select Column --</option>
            <option v-for="col in csvColumns" :key="col" :value="col">
              {{ col }}
            </option>
          </select>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  requiredFields: {
    type: Array,
    required: true
  },
  columnMapping: {
    type: Object,
    required: true
  },
  csvColumns: {
    type: Array,
    required: true
  }
})

const emit = defineEmits(['update:columnMapping'])

const updateMapping = (key, value) => {
  emit('update:columnMapping', key, value)
}
</script>
