<template>
  <div class="bg-white dark:bg-dark-800 rounded-lg border border-neutral-200 dark:border-dark-700">
    <div class="px-6 py-4 border-b border-neutral-200 dark:border-dark-700">
      <h3 class="text-base font-semibold text-neutral-900 dark:text-neutral-50">Invoice Information</h3>
      <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">Basic invoice details</p>
    </div>

    <div class="px-6 py-6 space-y-5">
      <!-- Client Selection -->
      <div>
        <label for="client_id" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">
          Client <span class="text-danger-500 dark:text-danger-400">*</span>
        </label>
        <div class="flex rounded-lg">
          <select
            id="client_id"
            :value="form.client_id"
            @input="$emit('update:form', { ...form, client_id: $event.target.value })"
            required
            class="flex-1 block w-full px-3 py-2.5 bg-white dark:bg-dark-900 border border-neutral-300 dark:border-dark-600 text-neutral-900 dark:text-neutral-50 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent sm:text-sm transition-shadow"
          >
            <option value="">Select a client</option>
            <option v-for="client in clients" :key="client.id" :value="client.id">
              {{ client.name }} ({{ client.email }})
            </option>
          </select>
          <router-link
            to="/clients/new"
            class="inline-flex items-center px-3 border border-l-0 border-neutral-300 dark:border-dark-600 rounded-r-lg bg-neutral-50 dark:bg-dark-700 text-neutral-700 dark:text-neutral-300 hover:bg-neutral-100 dark:hover:bg-dark-600 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-0 transition-colors"
          >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
          </router-link>
        </div>
        <p v-if="errors.client_id" class="mt-1.5 text-sm text-danger-600 dark:text-danger-400">{{ errors.client_id }}</p>
      </div>

      <!-- Invoice Number and Date -->
      <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <FormInput
          id="invoice_number"
          :model-value="form.invoice_number"
          @update:model-value="$emit('update:form', { ...form, invoice_number: $event })"
          label="Invoice Number"
          placeholder="INV-2024-001"
          required
          :error="errors.invoice_number"
        />

        <FormInput
          id="invoice_date"
          type="date"
          :model-value="form.invoice_date"
          @update:model-value="$emit('update:form', { ...form, invoice_date: $event })"
          label="Invoice Date"
          required
          :error="errors.invoice_date"
        />
      </div>

      <!-- Due Date -->
      <FormInput
        id="due_date"
        type="date"
        :model-value="form.due_date"
        @update:model-value="$emit('update:form', { ...form, due_date: $event })"
        label="Due Date"
        required
        :error="errors.due_date"
      />

      <!-- Amount and Currency -->
      <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
        <div class="sm:col-span-2">
          <label for="amount" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">
            Amount <span class="text-danger-500 dark:text-danger-400">*</span>
          </label>
          <div class="relative">
            <input
              id="amount"
              :value="form.amount"
              @input="$emit('update:form', { ...form, amount: $event.target.value })"
              type="number"
              step="0.01"
              min="0"
              max="999999999.99"
              required
              class="block w-full px-3 py-2.5 pr-16 bg-white dark:bg-dark-900 border border-neutral-300 dark:border-dark-600 rounded-lg text-neutral-900 dark:text-neutral-50 placeholder-neutral-400 dark:placeholder-neutral-500 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent sm:text-sm transition-shadow"
              placeholder="0.00"
            />
            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
              <span class="text-neutral-500 dark:text-neutral-400 sm:text-sm">{{ form.currency }}</span>
            </div>
          </div>
          <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">Maximum: 999,999,999.99</p>
          <p v-if="errors.amount" class="mt-1.5 text-sm text-danger-600 dark:text-danger-400">{{ errors.amount }}</p>
        </div>

        <FormSelect
          id="currency"
          :model-value="form.currency"
          @update:model-value="$emit('update:form', { ...form, currency: $event })"
          label="Currency"
        >
          <option value="USD">USD</option>
        </FormSelect>
      </div>

      <!-- Description -->
      <FormTextarea
        id="description"
        :model-value="form.description"
        @update:model-value="$emit('update:form', { ...form, description: $event })"
        label="Description"
        placeholder="Invoice description or notes..."
        :rows="3"
      />

      <!-- Payment Status (Edit Mode Only) -->
      <div v-if="isEdit" class="flex items-start">
        <div class="flex items-center h-5">
          <input
            id="is_paid"
            :checked="form.is_paid"
            @change="$emit('update:form', { ...form, is_paid: $event.target.checked })"
            type="checkbox"
            class="h-4 w-4 text-primary focus:ring-primary border-neutral-300 dark:border-dark-600 rounded"
          />
        </div>
        <div class="ml-3">
          <label for="is_paid" class="text-sm font-medium text-neutral-700 dark:text-neutral-300">Mark as Paid</label>
          <p class="text-sm text-neutral-600 dark:text-neutral-400">Check this if the invoice has been paid</p>
        </div>
      </div>

      <!-- Paid Date (if paid) -->
      <FormInput
        v-if="form.is_paid"
        id="paid_date"
        type="date"
        :model-value="form.paid_date"
        @update:model-value="$emit('update:form', { ...form, paid_date: $event })"
        label="Paid Date"
      />
    </div>
  </div>
</template>

<script setup>
import FormInput from '@/components/ui/FormInput.vue'
import FormSelect from '@/components/ui/FormSelect.vue'
import FormTextarea from '@/components/ui/FormTextarea.vue'

defineProps({
  form: {
    type: Object,
    required: true
  },
  clients: {
    type: Array,
    required: true
  },
  errors: {
    type: Object,
    default: () => ({})
  },
  isEdit: {
    type: Boolean,
    default: false
  }
})

defineEmits(['update:form'])
</script>
