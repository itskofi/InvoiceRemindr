<template>
  <Card v-if="client" title="Client Information" class="animate-fade-in-up animation-delay-100">
    <div class="flex items-start space-x-4 mb-6">
      <div class="flex-shrink-0">
        <div class="h-16 w-16 rounded-full bg-gradient-to-br from-primary-400 to-secondary-600 flex items-center justify-center shadow-soft">
          <span class="text-xl font-semibold text-white">
            {{ clientInitial }}
          </span>
        </div>
      </div>
      <div class="flex-1">
        <h4 class="text-lg font-semibold text-neutral-900 dark:text-neutral-50">{{ client.name }}</h4>
        <p v-if="client.company" class="text-sm text-neutral-600 dark:text-neutral-400">{{ client.company }}</p>
      </div>
    </div>

    <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
      <!-- Email -->
      <div class="flex items-center space-x-3">
        <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
        </svg>
        <a
          :href="`mailto:${client.email}`"
          class="text-sm text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300 transition-colors"
        >
          {{ client.email }}
        </a>
      </div>

      <!-- Phone -->
      <div v-if="client.phone" class="flex items-center space-x-3">
        <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
        </svg>
        <a
          :href="`tel:${client.phone}`"
          class="text-sm text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300 transition-colors"
        >
          {{ client.phone }}
        </a>
      </div>

      <!-- Language -->
      <div v-if="client.language" class="flex items-center space-x-3">
        <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path>
        </svg>
        <span class="text-sm text-neutral-700 dark:text-neutral-300">{{ client.language.toUpperCase() }}</span>
      </div>

      <!-- Address -->
      <div v-if="formattedAddress" class="sm:col-span-2 flex items-start space-x-3">
        <svg class="w-5 h-5 text-neutral-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
        </svg>
        <span class="text-sm text-neutral-700 dark:text-neutral-300">{{ formattedAddress }}</span>
      </div>
    </dl>
  </Card>
</template>

<script setup>
import { computed } from 'vue'
import Card from '../ui/Card.vue'

const props = defineProps({
  client: {
    type: Object,
    required: true
  }
})

const clientInitial = computed(() => {
  return props.client?.name?.charAt(0).toUpperCase() || '?'
})

const formattedAddress = computed(() => {
  if (!props.client) return ''

  const parts = []
  if (props.client.address) parts.push(props.client.address)
  if (props.client.city) parts.push(props.client.city)
  if (props.client.postal_code) parts.push(props.client.postal_code)
  if (props.client.country) parts.push(props.client.country)

  return parts.filter(Boolean).join(', ')
})
</script>
