<template>
  <AppLayout>
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
      <div>
        <h1 class="text-3xl font-bold text-neutral-900 dark:text-neutral-50 mb-2">Clients</h1>
        <p class="text-neutral-600 dark:text-neutral-400">
          Manage your client contacts and information
        </p>
      </div>
      <router-link to="/clients/new">
        <Button variant="secondary" size="lg">
          <template #icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
          </template>
          New Client
        </Button>
      </router-link>
    </div>

    <!-- Search and Filters -->
    <Card class="mb-6 animate-fade-in-down">
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="sm:col-span-2">
          <Input
            v-model="searchQuery"
            @input="handleSearch"
            type="text"
            label="Search"
            placeholder="Search by name, email, or company"
          >
            <template #icon>
              <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
            </template>
          </Input>
        </div>
        <div>
          <label for="sort" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">Sort by</label>
          <select
            id="sort"
            v-model="sortBy"
            @change="handleSort"
            class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-500 transition-all"
          >
            <option value="name">Name (A-Z)</option>
            <option value="name_desc">Name (Z-A)</option>
            <option value="created_at">Newest First</option>
            <option value="created_at_desc">Oldest First</option>
          </select>
        </div>
      </div>
    </Card>

    <!-- Loading State -->
    <Card v-if="isLoading" padding="lg">
      <Spinner size="lg" centered label="Loading clients..." />
    </Card>

    <!-- Empty State -->
    <Card v-else-if="clients.length === 0" padding="lg">
      <div class="text-center py-12">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-secondary-100 to-primary-100 dark:from-secondary-900/20 dark:to-primary-900/20 rounded-2xl mb-6">
          <svg class="w-10 h-10 text-secondary-600 dark:text-secondary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
          </svg>
        </div>
        <h3 class="text-xl font-semibold text-neutral-900 dark:text-neutral-50 mb-2">No clients found</h3>
        <p class="text-neutral-600 dark:text-neutral-400 mb-6">Get started by creating your first client.</p>
        <router-link to="/clients/new">
          <Button variant="secondary" size="lg">
            <template #icon>
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
              </svg>
            </template>
            Create Client
          </Button>
        </router-link>
      </div>
    </Card>

    <!-- Clients Grid -->
    <div v-else class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 animate-fade-in">
      <Card
        v-for="(client, index) in clients"
        :key="client.id"
        hoverable
        class="group animate-fade-in-up"
        :style="{ animationDelay: `${index * 50}ms` }"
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
            <div v-if="client.address" class="flex items-start text-neutral-600 dark:text-neutral-400">
              <svg class="flex-shrink-0 mr-2.5 h-4 w-4 mt-0.5 text-neutral-400 dark:text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
              </svg>
              <span class="line-clamp-2">{{ formatAddress(client) }}</span>
            </div>
          </div>

          <!-- Footer -->
          <div class="pt-4 mt-4 border-t border-neutral-200 dark:border-dark-700 flex items-center justify-between">
            <div class="flex items-center space-x-2">
              <Badge variant="info">
                {{ client.invoices_count || 0 }} invoices
              </Badge>
              <Badge v-if="client.language" variant="secondary">
                {{ getLanguageFlag(client.language) }} {{ getLanguageLabel(client.language) }}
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
                @click="handleDelete(client.id)"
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
    </div>

    <!-- Pagination -->
    <Card v-if="pagination && pagination.last_page > 1" class="mt-6">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm text-neutral-600 dark:text-neutral-400">
            Showing
            <span class="font-semibold text-neutral-900 dark:text-neutral-50">{{ (pagination.current_page - 1) * pagination.per_page + 1 }}</span>
            to
            <span class="font-semibold text-neutral-900 dark:text-neutral-50">{{ Math.min(pagination.current_page * pagination.per_page, pagination.total) }}</span>
            of
            <span class="font-semibold text-neutral-900 dark:text-neutral-50">{{ pagination.total }}</span>
            clients
          </p>
        </div>
        <div class="flex items-center space-x-2">
          <Button
            @click="previousPage"
            :disabled="pagination.current_page === 1"
            variant="ghost"
            size="sm"
          >
            <template #icon>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
              </svg>
            </template>
            Previous
          </Button>
          <Button
            @click="nextPage"
            :disabled="pagination.current_page === pagination.last_page"
            variant="ghost"
            size="sm"
          >
            Next
            <template #iconRight>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
              </svg>
            </template>
          </Button>
        </div>
      </div>
    </Card>
  </AppLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useClientStore } from '@/stores/clients'
import { useNotificationStore } from '@/stores/notifications'
import AppLayout from '@/components/AppLayout.vue'
import Card from '@/components/ui/Card.vue'
import Badge from '@/components/ui/Badge.vue'
import Button from '@/components/ui/Button.vue'
import Input from '@/components/ui/Input.vue'
import Spinner from '@/components/ui/Spinner.vue'

const clientStore = useClientStore()
const notificationStore = useNotificationStore()

const clients = ref([])
const pagination = ref(null)
const isLoading = ref(false)
const searchQuery = ref('')
const sortBy = ref('name')
const openMenuId = ref(null)

const getInitials = (name) => {
  if (!name) return '?'
  const parts = name.split(' ')
  if (parts.length >= 2) {
    return (parts[0][0] + parts[1][0]).toUpperCase()
  }
  return name.substring(0, 2).toUpperCase()
}

const getLanguageFlag = (languageCode) => {
  const flags = {
    'en': '🇬🇧',
    'de': '🇩🇪',
    'fr': '🇫🇷',
    'es': '🇪🇸'
  }
  return flags[languageCode] || '🌐'
}

const getLanguageLabel = (languageCode) => {
  const labels = {
    'en': 'EN',
    'de': 'DE',
    'fr': 'FR',
    'es': 'ES'
  }
  return labels[languageCode] || languageCode.toUpperCase()
}

const formatAddress = (client) => {
  const parts = [
    client.address,
    client.city,
    client.state,
    client.zip,
    client.country
  ].filter(Boolean)
  return parts.join(', ')
}

const fetchClients = async (page = 1) => {
  isLoading.value = true
  try {
    const filters = {
      search: searchQuery.value,
      sort: sortBy.value
    }
    await clientStore.fetchClients(page, filters)
    clients.value = clientStore.clients
    pagination.value = clientStore.pagination
  } catch (error) {
    console.error('Failed to load clients:', error)
  } finally {
    isLoading.value = false
  }
}

const handleSearch = () => {
  fetchClients(1)
}

const handleSort = () => {
  fetchClients(1)
}

const handleDelete = async (clientId) => {
  const confirmed = await notificationStore.confirm({
    title: 'Delete Client',
    message: 'Are you sure you want to delete this client?',
    description: 'This action cannot be undone.',
    variant: 'danger',
    confirmText: 'Delete',
    cancelText: 'Cancel'
  })
  
  if (confirmed) {
    try {
      await clientStore.deleteClient(clientId)
      await fetchClients(pagination.value?.current_page || 1)
      notificationStore.success('Client deleted successfully!')
    } catch (error) {
      notificationStore.error('Failed to delete client')
    }
  }
}

const toggleMenu = (clientId) => {
  openMenuId.value = openMenuId.value === clientId ? null : clientId
}

const previousPage = () => {
  if (pagination.value && pagination.value.current_page > 1) {
    fetchClients(pagination.value.current_page - 1)
  }
}

const nextPage = () => {
  if (pagination.value && pagination.value.current_page < pagination.value.last_page) {
    fetchClients(pagination.value.current_page + 1)
  }
}

onMounted(() => {
  fetchClients()
})
</script>
