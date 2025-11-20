<template>
  <Card hoverable class="group">
    <div class="flex items-start gap-4">
      <div class="flex-shrink-0">
        <div class="h-12 w-12 rounded-full bg-gradient-to-br from-secondary-400 to-secondary-600 flex items-center justify-center shadow-soft group-hover:scale-105 transition-transform">
          <span class="text-white font-semibold">{{ initials }}</span>
        </div>
      </div>

      <div class="flex-1 min-w-0">
        <div class="flex items-center justify-between">
          <div class="truncate">
            <h3 class="font-semibold text-neutral-900 dark:text-neutral-50 truncate">{{ client.name }}</h3>
            <p v-if="client.company" class="text-sm text-neutral-600 dark:text-neutral-400 truncate">{{ client.company }}</p>
          </div>
          <div class="ml-3 flex items-center gap-2">
            <Button @click="emitEdit" variant="ghost" size="sm">Edit</Button>
            <Button @click="emitDelete" variant="danger" size="sm">Delete</Button>
          </div>
        </div>

        <div class="mt-3 text-sm text-neutral-600 dark:text-neutral-400 space-y-1">
          <div>{{ client.email }}</div>
          <div v-if="client.phone">{{ client.phone }}</div>
        </div>
      </div>
    </div>
  </Card>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import Card from '@/components/ui/Card.vue'
import Button from '@/components/ui/Button.vue'

interface Client {
  id: number | string
  name: string
  email?: string
  phone?: string
  company?: string
}

const props = defineProps<{
  client: Client
}>()

const emit = defineEmits<{
  (e: 'edit', id: Client['id']): void
  (e: 'delete', id: Client['id']): void
  (e: 'view', id: Client['id']): void
}>()

const initials = computed(() => {
  if (!props.client || !props.client.name) return '?'
  const parts = props.client.name.split(' ')
  if (parts.length >= 2) return (parts[0][0] + parts[1][0]).toUpperCase()
  return props.client.name.slice(0, 2).toUpperCase()
})

const emitEdit = () => emit('edit', props.client.id)
const emitDelete = () => emit('delete', props.client.id)
</script>

<style scoped></style>
