<template>
  <div class="bg-white dark:bg-dark-800 rounded-lg border border-neutral-200 dark:border-dark-700">
    <div class="px-6 py-4 border-b border-neutral-200 dark:border-dark-700">
      <h3 class="text-base font-semibold text-neutral-900 dark:text-neutral-50">Reminder Settings</h3>
      <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">Configure automatic payment reminders</p>
    </div>
    
    <div class="px-6 py-6 space-y-5">
      <!-- Reminder Schedule -->
      <div>
        <label for="reminder_schedule_id" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">
          Reminder Schedule
        </label>
        <select
          id="reminder_schedule_id"
          :value="modelValue"
          @change="$emit('update:modelValue', $event.target.value || null)"
          class="block w-full px-3 py-2.5 bg-white dark:bg-dark-900 border border-neutral-300 dark:border-dark-600 text-neutral-900 dark:text-neutral-50 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent sm:text-sm transition-shadow"
        >
          <option :value="null">No automatic reminders</option>
          <option v-for="schedule in reminderSchedules" :key="schedule.id" :value="schedule.id">
            {{ schedule.name }}
          </option>
        </select>
        <p class="mt-1.5 text-sm text-neutral-600 dark:text-neutral-400">
          Select a reminder schedule to automatically send payment reminders
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  modelValue: {
    type: [String, Number, null],
    default: null
  },
  reminderSchedules: {
    type: Array,
    required: true
  }
})

defineEmits(['update:modelValue'])
</script>
