<template>
  <Card title="SMTP Configuration" class="animate-fade-in-up">
    <form @submit.prevent="$emit('save')" class="space-y-6">
      <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
        <Input
          :model-value="form.host"
          @update:model-value="$emit('update:form', { ...form, host: $event })"
          label="SMTP Host"
          type="text"
          placeholder="smtp.example.com"
          required
        >
          <template #icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"></path>
            </svg>
          </template>
        </Input>

        <Input
          :model-value="form.port"
          @update:model-value="$emit('update:form', { ...form, port: $event })"
          label="SMTP Port"
          type="number"
          placeholder="587"
          required
        >
          <template #icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
            </svg>
          </template>
        </Input>

        <Input
          :model-value="form.username"
          @update:model-value="$emit('update:form', { ...form, username: $event })"
          label="SMTP Username"
          type="text"
          placeholder="your@email.com"
        >
          <template #icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
            </svg>
          </template>
        </Input>

        <Input
          :model-value="form.password"
          @update:model-value="$emit('update:form', { ...form, password: $event })"
          label="SMTP Password"
          type="password"
          placeholder="••••••••"
        >
          <template #icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
          </template>
        </Input>

        <Input
          :model-value="form.from_email"
          @update:model-value="$emit('update:form', { ...form, from_email: $event })"
          label="From Email"
          type="email"
          placeholder="noreply@example.com"
          required
        />

        <Input
          :model-value="form.from_name"
          @update:model-value="$emit('update:form', { ...form, from_name: $event })"
          label="From Name"
          type="text"
          placeholder="InvoiceRemindr"
          required
        />
      </div>

      <div>
        <label for="encryption" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Encryption</label>
        <select
          id="encryption"
          :value="form.encryption"
          @change="$emit('update:form', { ...form, encryption: $event.target.value })"
          class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all"
        >
          <option value="tls">TLS</option>
          <option value="ssl">SSL</option>
          <option value="">None</option>
        </select>
      </div>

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
import Input from '@/components/ui/Input.vue'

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
