<template>
  <Card title="SMTP Configuration" class="animate-fade-in-up">
    <form @submit.prevent="$emit('save')" class="space-y-6">
      <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
        <FormInput
          :model-value="form.host"
          @update:model-value="$emit('update:form', { ...form, host: $event })"
          label="SMTP Host"
          type="text"
          placeholder="smtp.example.com"
          required
        />

        <FormInput
          :model-value="form.port"
          @update:model-value="$emit('update:form', { ...form, port: $event })"
          label="SMTP Port"
          type="number"
          placeholder="587"
          required
        />

        <FormInput
          :model-value="form.username"
          @update:model-value="$emit('update:form', { ...form, username: $event })"
          label="SMTP Username"
          type="text"
          placeholder="your@email.com"
        />

        <FormInput
          :model-value="form.password"
          @update:model-value="$emit('update:form', { ...form, password: $event })"
          label="SMTP Password"
          type="password"
          placeholder="••••••••"
        />

        <FormInput
          :model-value="form.from_email"
          @update:model-value="$emit('update:form', { ...form, from_email: $event })"
          label="From Email"
          type="email"
          placeholder="noreply@example.com"
          required
        />

        <FormInput
          :model-value="form.from_name"
          @update:model-value="$emit('update:form', { ...form, from_name: $event })"
          label="From Name"
          type="text"
          placeholder="InvoiceRemindr"
          required
        />
      </div>

      <FormSelect
        :model-value="form.encryption"
        @update:model-value="$emit('update:form', { ...form, encryption: $event })"
        label="Encryption"
      >
        <option value="tls">TLS</option>
        <option value="ssl">SSL</option>
        <option value="">None</option>
      </FormSelect>

      <div class="flex justify-between pt-4">
        <Button
          @click="$emit('test')"
          variant="secondary"
          :loading="isTesting"
          :disabled="isTesting"
        >
          <template #icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </template>
          Test Connection
        </Button>
        <Button
          type="submit"
          variant="primary"
          :loading="isSaving"
          :disabled="isSaving"
        >
          <template #icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
          </template>
          Save SMTP Settings
        </Button>
      </div>
    </form>
  </Card>
</template>

<script setup>
import Card from '@/components/ui/Card.vue'
import Button from '@/components/ui/Button.vue'
import FormInput from '@/components/ui/FormInput.vue'
import FormSelect from '@/components/ui/FormSelect.vue'

defineProps({
  form: {
    type: Object,
    required: true
  },
  isSaving: {
    type: Boolean,
    default: false
  },
  isTesting: {
    type: Boolean,
    default: false
  }
})

defineEmits(['update:form', 'save', 'test'])
</script>
