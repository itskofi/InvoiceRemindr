<template>
  <div class="mb-6">
    <Card class="animate-fade-in-down shadow-lg">
      <div class="grid grid-cols-1 gap-4 lg:grid-cols-6">
        <!-- Search -->
        <div class="lg:col-span-2">
          <Input
            :model-value="modelValue.search"
            @update:model-value="updateFilter('search', $event)"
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
          <label for="status" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Status</label>
          <select
            id="status"
            :value="modelValue.is_paid"
            @change="updateFilter('is_paid', $event.target.value === 'null' ? null : $event.target.value === 'true')"
            class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all"
          >
            <option value="null">All</option>
            <option value="false">Unpaid</option>
            <option value="true">Paid</option>
          </select>
        </div>

        <!-- Client Filter -->
        <div>
          <label for="client" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Client</label>
          <select
            id="client"
            :value="modelValue.client_id"
            @change="updateFilter('client_id', $event.target.value === 'null' ? null : Number($event.target.value))"
            class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all"
          >
            <option value="null">All Clients</option>
            <option v-for="client in clients" :key="client.id" :value="client.id">
              {{ client.name }}
            </option>
          </select>
        </div>

        <!-- Due Date From -->
        <div>
          <label for="due_from" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Due From</label>
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="w-5 h-5 text-neutral-400 dark:text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
            </div>
            <input
              id="due_from"
              :value="modelValue.due_from"
              @input="updateFilter('due_from', $event.target.value)"
              type="date"
              class="block w-full pl-10 pr-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all dark:[color-scheme:dark]"
            />
          </div>
        </div>

        <!-- Due Date To -->
        <div>
          <label for="due_to" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Due To</label>
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="w-5 h-5 text-neutral-400 dark:text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
            </div>
            <input
              id="due_to"
              :value="modelValue.due_to"
              @input="updateFilter('due_to', $event.target.value)"
              type="date"
              class="block w-full pl-10 pr-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all dark:[color-scheme:dark]"
            />
          </div>
        </div>
      </div>

      <!-- Second Row: Amount Range, Overdue, Actions -->
      <div class="grid grid-cols-1 gap-4 lg:grid-cols-6 mt-4">
        <!-- Amount Min -->
        <div>
          <label for="amount_min" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Min Amount</label>
          <input
            id="amount_min"
            :value="modelValue.amount_min"
            @input="updateFilter('amount_min', $event.target.value ? Number($event.target.value) : null)"
            type="number"
            step="0.01"
            placeholder="0.00"
            class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all"
          />
        </div>

        <!-- Amount Max -->
        <div>
          <label for="amount_max" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Max Amount</label>
          <input
            id="amount_max"
            :value="modelValue.amount_max"
            @input="updateFilter('amount_max', $event.target.value ? Number($event.target.value) : null)"
            type="number"
            step="0.01"
            placeholder="999999.99"
            class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all"
          />
        </div>

        <!-- Overdue Only -->
        <div class="flex items-end">
          <label class="flex items-center cursor-pointer h-10">
            <input
              :checked="modelValue.overdue"
              @change="updateFilter('overdue', $event.target.checked)"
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
import Card from '../ui/Card.vue'
import Input from '../ui/Input.vue'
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

const updateFilter = (key, value) => {
  emit('update:modelValue', {
    ...props.modelValue,
    [key]: value
  })
}

const handleApply = () => {
  emit('apply')
}

const handleReset = () => {
  emit('reset')
}
</script>
