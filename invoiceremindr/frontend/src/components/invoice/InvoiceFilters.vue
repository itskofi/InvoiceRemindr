<template>
  <div class="mb-6">
    <Card class="animate-fade-in-down shadow-lg">
      <div class="grid grid-cols-1 gap-4 lg:grid-cols-6">
        <!-- Search -->
        <div class="lg:col-span-2">
          <Input
            :model-value="pendingFilters.search"
            @update:model-value="setFilter('search', $event)"
            type="text"
            label="Search"
            placeholder="Search by invoice number or client name..."
          >
            <template #icon>
              <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
            </template>
          </Input>
        </div>

        <!-- Status -->
        <div>
          <FormSelect
            :model-value="pendingFilters.is_paid === null ? 'null' : String(pendingFilters.is_paid)"
            @update:model-value="setFilter('is_paid', $event === 'null' ? null : $event === 'true')"
            label="Status"
            id="status"
          >
            <option value="null">All</option>
            <option value="false">Unpaid</option>
            <option value="true">Paid</option>
          </FormSelect>
        </div>

        <!-- Client Filter -->
        <div>
          <FormSelect
            :model-value="pendingFilters.client_id === null ? 'null' : String(pendingFilters.client_id)"
            @update:model-value="setFilter('client_id', $event === 'null' ? null : Number($event))"
            label="Client"
            id="client"
          >
            <option value="null">All Clients</option>
            <option v-for="client in clients" :key="client.id" :value="client.id">
              {{ client.name }}
            </option>
          </FormSelect>
        </div>

        <!-- Due Date From -->
        <div>
          <Input
            :model-value="pendingFilters.due_from"
            @update:model-value="setFilter('due_from', $event)"
            type="date"
            label="Due From"
            id="due_from"
          >
            <template #icon>
              <svg class="w-5 h-5 text-neutral-400 dark:text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
            </template>
          </Input>
        </div>

        <!-- Due Date To -->
        <div>
          <Input
            :model-value="pendingFilters.due_to"
            @update:model-value="setFilter('due_to', $event)"
            type="date"
            label="Due To"
            id="due_to"
          >
            <template #icon>
              <svg class="w-5 h-5 text-neutral-400 dark:text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
            </template>
          </Input>
        </div>
      </div>

      <!-- Second Row: Amount Range, Overdue, Actions -->
      <div class="grid grid-cols-1 gap-4 lg:grid-cols-6 mt-4">
        <!-- Amount Min -->
        <div>
          <FormInput
            :model-value="pendingFilters.amount_min"
            @update:model-value="setFilter('amount_min', $event ? Number($event) : null)"
            type="number"
            step="0.01"
            label="Min Amount"
            placeholder="0.00"
            id="amount_min"
          />
        </div>

        <!-- Amount Max -->
        <div>
          <FormInput
            :model-value="pendingFilters.amount_max"
            @update:model-value="setFilter('amount_max', $event ? Number($event) : null)"
            type="number"
            step="0.01"
            label="Max Amount"
            placeholder="999999.99"
            id="amount_max"
          />
        </div>

        <!-- Overdue Only -->
        <div class="flex items-end">
          <label class="flex items-center cursor-pointer h-10">
            <input
              :checked="pendingFilters.overdue"
              @change="setFilter('overdue', $event.target.checked)"
              type="checkbox"
              class="rounded border-neutral-300 dark:border-dark-600 text-primary-600 focus:ring-primary-500 transition-colors"
            />
            <span class="ml-2 text-sm text-neutral-700 dark:text-neutral-300">Overdue only</span>
          </label>
        </div>

        <!-- Spacer -->
        <div class="hidden lg:block"></div>

        <!-- Action Buttons -->
        <div class="lg:col-span-2 flex items-end gap-3">
          <Button @click="handleApply" variant="primary" class="flex-1">
            <template #icon>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
              </svg>
            </template>
            Apply
          </Button>
          <button
            @click="handleReset"
            class="group px-4 py-2.5 rounded-lg border-2 border-neutral-200 dark:border-dark-600 bg-white dark:bg-dark-700 text-neutral-700 dark:text-neutral-300 hover:border-danger-400 dark:hover:border-danger-500 hover:bg-danger-50 dark:hover:bg-danger-900/20 hover:text-danger-600 dark:hover:text-danger-400 transition-all duration-200 flex items-center gap-2 font-medium text-sm focus:outline-none focus:ring-2 focus:ring-danger-500 focus:ring-offset-2 dark:focus:ring-offset-dark-800 whitespace-nowrap"
            title="Clear all filters"
          >
            <svg class="w-4 h-4 transition-transform duration-200 group-hover:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
            <span>Reset</span>
          </button>
        </div>
      </div>
    </Card>
  </div>
</template>

<script setup>
import { watch } from 'vue'
import { useFilters } from '@/composables/useFilters'
import Card from '../ui/Card.vue'
import Input from '../ui/Input.vue'
import FormSelect from '../ui/FormSelect.vue'
import FormInput from '../ui/FormInput.vue'
import Button from '../ui/Button.vue'

const props = defineProps({
  modelValue: {
    type: Object,
    required: true
  },
  clients: {
    type: Array,
    default: () => []
  }
})

const emit = defineEmits(['update:modelValue', 'apply', 'reset'])

// Initialize useFilters composable with current filter values
const {
  pendingFilters,
  setFilter,
  applyFilters,
  resetFilters,
} = useFilters({
  search: props.modelValue.search || '',
  is_paid: props.modelValue.is_paid ?? null,
  client_id: props.modelValue.client_id ?? null,
  due_from: props.modelValue.due_from || '',
  due_to: props.modelValue.due_to || '',
  amount_min: props.modelValue.amount_min ?? null,
  amount_max: props.modelValue.amount_max ?? null,
  overdue: props.modelValue.overdue || false,
})

// Watch for external changes to modelValue (e.g., from parent component)
watch(() => props.modelValue, (newValue) => {
  Object.keys(newValue).forEach(key => {
    if (pendingFilters[key] !== newValue[key]) {
      pendingFilters[key] = newValue[key] ?? (key === 'overdue' ? false : (key === 'search' || key === 'due_from' || key === 'due_to' ? '' : null))
    }
  })
}, { deep: true })

const handleApply = () => {
  applyFilters()
  emit('update:modelValue', { ...pendingFilters })
  emit('apply')
}

const handleReset = () => {
  resetFilters()
  emit('update:modelValue', { ...pendingFilters })
  emit('reset')
}
</script>
