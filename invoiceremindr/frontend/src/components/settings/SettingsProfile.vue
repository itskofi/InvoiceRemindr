<template>
  <Card title="User Profile" class="animate-fade-in-up">
    <form @submit.prevent="$emit('save')" class="space-y-6">
      <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
        <Input
          :model-value="form.name"
          @update:model-value="$emit('update:form', { ...form, name: $event })"
          label="Full Name"
          type="text"
          placeholder="Your full name"
          required
        >
          <template #icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
          </template>
        </Input>

        <Input
          :model-value="form.email"
          @update:model-value="$emit('update:form', { ...form, email: $event })"
          label="Email Address"
          type="email"
          placeholder="you@example.com"
          required
        >
          <template #icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
          </template>
        </Input>

        <div>
          <label for="timezone" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Timezone</label>
          <select
            id="timezone"
            :value="form.timezone"
            @change="$emit('update:form', { ...form, timezone: $event.target.value })"
            class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all"
          >
            <option value="UTC">UTC</option>
            <option value="Europe/Berlin">Europe/Berlin</option>
            <option value="Europe/London">Europe/London</option>
            <option value="America/New_York">America/New_York</option>
            <option value="America/Los_Angeles">America/Los_Angeles</option>
            <option value="Asia/Tokyo">Asia/Tokyo</option>
          </select>
        </div>

        <div>
          <label for="language" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Language</label>
          <select
            id="language"
            :value="form.language"
            @change="$emit('update:form', { ...form, language: $event.target.value })"
            class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all"
          >
            <option value="en">English</option>
            <option value="de">Deutsch</option>
          </select>
        </div>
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
import Input from '@/components/ui/Input.vue'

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
