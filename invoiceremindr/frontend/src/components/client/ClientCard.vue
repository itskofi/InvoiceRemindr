<template>
  <Card
    hoverable
    class="group animate-fade-in-up"
    :style="{ animationDelay: `${animationDelay}ms` }"
  >
    <div class="space-y-4">
      <!-- Avatar and Name -->
      <div class="flex items-start space-x-4 mb-4">
        <div class="flex-shrink-0">
          <div class="h-14 w-14 rounded-full bg-gradient-to-br from-secondary-400 to-secondary-600 flex items-center justify-center shadow-soft group-hover:scale-110 transition-transform duration-300">
            <span class="text-lg font-semibold text-white">
              {{ getInitials(client.name) }}
            </span>
          </div>
        </div>
        <div class="flex-1 min-w-0">
          <h3 class="text-lg font-semibold text-neutral-900 dark:text-neutral-50 truncate mb-1">
            {{ client.name }}
          </h3>
          <p v-if="client.company" class="text-sm text-neutral-600 dark:text-neutral-400 truncate">
            {{ client.company }}
          </p>
        </div>
      </div>

      <!-- Contact Info -->
      <div class="space-y-2.5 text-sm">
        <div class="flex items-center text-neutral-600 dark:text-neutral-400">
          <svg class="flex-shrink-0 mr-2.5 h-4 w-4 text-neutral-400 dark:text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
          </svg>
          <span class="truncate">{{ client.email }}</span>
        </div>
        <div v-if="client.phone" class="flex items-center text-neutral-600 dark:text-neutral-400">
          <svg class="flex-shrink-0 mr-2.5 h-4 w-4 text-neutral-400 dark:text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
          </svg>
          <span>{{ client.phone }}</span>
        </div>
        <div v-if="formattedAddress" class="flex items-start text-neutral-600 dark:text-neutral-400">
          <svg class="flex-shrink-0 mr-2.5 h-4 w-4 mt-0.5 text-neutral-400 dark:text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
          </svg>
          <span class="line-clamp-2">{{ formattedAddress }}</span>
        </div>
      </div>

      <!-- Footer -->
      <div class="pt-4 mt-4 border-t border-neutral-200 dark:border-dark-700 flex items-center justify-between">
        <div class="flex items-center space-x-2">
          <Badge variant="info">
            {{ client.invoices_count || 0 }} invoices
          </Badge>
        </div>
        <div class="flex items-center space-x-2">
          <router-link :to="`/clients/${client.id}/edit`">
            <Button variant="ghost" size="sm">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
              </svg>
            </Button>
          </router-link>
          <Button
            @click="handleDelete"
            variant="danger"
            size="sm"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
            </svg>
          </Button>
        </div>
      </div>
    </div>
  </Card>
</template>

<script setup>
import { computed } from 'vue'
import Card from '../ui/Card.vue'
import Badge from '../ui/Badge.vue'
import Button from '../ui/Button.vue'

const props = defineProps({
  client: {
    type: Object,
    required: true
  },
  animationDelay: {
    type: Number,
    default: 0
  }
})

const emit = defineEmits(['delete'])

const getInitials = (name) => {
  if (!name) return '?'
  const parts = name.split(' ')
  if (parts.length >= 2) {
    return (parts[0][0] + parts[1][0]).toUpperCase()
  }
  return name.substring(0, 2).toUpperCase()
}

const formattedAddress = computed(() => {
  const parts = [
    props.client.address,
    props.client.city,
    props.client.state,
    props.client.zip,
    props.client.country
  ].filter(Boolean)
  return parts.length > 0 ? parts.join(', ') : null
})

const handleDelete = () => {
  emit('delete', props.client.id)
}
</script>
