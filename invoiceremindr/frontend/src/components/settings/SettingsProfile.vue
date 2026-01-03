<template>
  <Card title="User Profile" class="animate-fade-in-up">
    <form @submit.prevent="$emit('save')" class="space-y-6">
      <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
        <FormInput
          :model-value="form.name"
          @update:model-value="$emit('update:form', { ...form, name: $event })"
          label="Full Name"
          type="text"
          placeholder="Your full name"
          required
        />

        <FormInput
          :model-value="form.email"
          @update:model-value="$emit('update:form', { ...form, email: $event })"
          label="Email Address"
          type="email"
          placeholder="you@example.com"
          required
        />

        <FormSelect
          :model-value="form.timezone"
          @update:model-value="$emit('update:form', { ...form, timezone: $event })"
          label="Timezone"
        >
          <option value="UTC">UTC</option>
        </FormSelect>

        <FormSelect
          :model-value="form.language"
          @update:model-value="$emit('update:form', { ...form, language: $event })"
          label="Language"
        >
          <option value="en">English</option>
        </FormSelect>
      </div>

      <div class="flex justify-end pt-4">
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
          Save Changes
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
  }
})

defineEmits(['update:form', 'save'])
</script>
