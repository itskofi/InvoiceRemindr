<template>
  <Card class="bg-gradient-to-r from-primary-50 to-secondary-50 dark:from-primary-900/20 dark:to-secondary-900/20 border-primary-200 dark:border-primary-800">
    <div class="flex items-start space-x-4">
      <div class="flex-shrink-0">
        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-primary-500 to-secondary-500 flex items-center justify-center">
          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
        </div>
      </div>
      <div class="flex-1">
        <h3 class="text-base font-semibold text-neutral-900 dark:text-neutral-50 mb-1">
          How Reminder Schedules Work
        </h3>
        <p class="text-sm text-neutral-600 dark:text-neutral-400">
          Reminder schedules automate your invoice follow-ups. Each schedule contains reminder offsets that determine when emails are sent relative to the invoice due date. For example, a "-7 days" offset sends a reminder 7 days before the due date, while "+3 days" sends one 3 days after.
        </p>
      </div>
    </div>
  </Card>
</template>

<script setup>
import Card from '@/components/ui/Card.vue'
</script>
