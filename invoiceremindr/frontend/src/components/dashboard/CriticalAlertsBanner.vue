<template>
  <div v-if="shouldShow" class="mb-8 animate-fade-in-down">
    <Card padding="none" class="border-l-4 border-danger-500 bg-danger-50 dark:bg-danger-900/20">
      <div class="px-6 py-4">
        <div class="flex items-start">
          <div class="flex-shrink-0">
            <svg class="h-6 w-6 text-danger-600 dark:text-danger-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
            </svg>
          </div>
          <div class="ml-3 flex-1">
            <h3 class="text-sm font-semibold text-danger-800 dark:text-danger-300 mb-2">Action Required</h3>
            <ul class="space-y-2">
              <li v-if="overdueCount > 0" class="text-sm text-danger-700 dark:text-danger-400 flex items-center">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                </svg>
                <strong>{{ overdueCount }} overdue invoice{{ overdueCount !== 1 ? 's' : '' }}</strong>&nbsp;requiring attention
              </li>
              <li v-if="!smtpConfigured" class="text-sm text-danger-700 dark:text-danger-400 flex items-center">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                  <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                </svg>
                <router-link to="/settings" class="font-medium underline hover:text-danger-900 dark:hover:text-danger-200">Configure SMTP settings</router-link> to send reminders
              </li>
            </ul>
          </div>
          <button @click="handleDismiss" class="ml-3 flex-shrink-0 text-danger-400 hover:text-danger-600 dark:hover:text-danger-300">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>
      </div>
    </Card>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import Card from '../ui/Card.vue'

const props = defineProps({
  overdueCount: {
    type: Number,
    default: 0
  },
  smtpConfigured: {
    type: Boolean,
    default: true
  },
  dismissed: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['dismiss'])

const shouldShow = computed(() => {
  if (props.dismissed) return false
  return props.overdueCount > 0 || !props.smtpConfigured
})

const handleDismiss = () => {
  emit('dismiss')
}
</script>
