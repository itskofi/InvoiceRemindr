<template>
  <AppLayout>
    <!-- Header -->
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
      <div>
        <h1 class="text-2xl font-semibold text-slate-900">Clients</h1>
        <p class="mt-1 text-sm text-slate-600">
          Manage your client contacts and information
        </p>
      </div>
      <div class="mt-4 sm:mt-0">
        <router-link
          to="/clients/new"
          class="inline-flex items-center px-4 py-2.5 border border-transparent rounded-lg text-sm font-medium text-white bg-primary hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors"
        >
          <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
          </svg>
          New Client
        </router-link>
      </div>
    </div>

    <!-- Search and Filters -->
    <div class="bg-white rounded-lg border border-slate-200 p-5 mb-6">
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="sm:col-span-2">
          <label for="search" class="block text-sm font-medium text-slate-700 mb-1.5">Search</label>
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
            </div>
            <input
              id="search"
              v-model="searchQuery"
              @input="handleSearch"
              type="text"
              placeholder="Search by name, email, or company"
              class="block w-full pl-10 pr-3 py-2.5 border border-slate-300 rounded-lg text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent sm:text-sm transition-shadow"
            />
          </div>
        </div>
        <div>
          <label for="sort" class="block text-sm font-medium text-slate-700 mb-1.5">Sort by</label>
          <select
            id="sort"
            v-model="sortBy"
            @change="handleSort"
            class="block w-full px-3 py-2.5 border border-slate-300 bg-white rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent sm:text-sm transition-shadow"
          >
            <option value="name">Name (A-Z)</option>
            <option value="name_desc">Name (Z-A)</option>
            <option value="created_at">Newest First</option>
            <option value="created_at_desc">Oldest First</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="isLoading" class="bg-white rounded-lg border border-slate-200 p-12">
      <div class="flex justify-center items-center">
        <div class="animate-spin rounded-full h-10 w-10 border-2 border-primary border-t-transparent"></div>
        <span class="ml-3 text-slate-600">Loading clients...</span>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else-if="clients.length === 0" class="bg-white rounded-lg border border-slate-200 p-12 text-center">
      <div class="inline-flex items-center justify-center w-16 h-16 bg-slate-100 rounded-xl mb-4">
        <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
        </svg>
      </div>
      <h3 class="text-base font-medium text-slate-900">No clients found</h3>
      <p class="mt-2 text-sm text-slate-600">Get started by creating your first client.</p>
      <div class="mt-6">
        <router-link
          to="/clients/new"
          class="inline-flex items-center px-4 py-2.5 border border-transparent rounded-lg text-sm font-medium text-white bg-primary hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors"
        >
          <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
          </svg>
          Create Client
        </router-link>
      </div>
    </div>

    <!-- Clients Grid -->
    <div v-else class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
      <div
        v-for="client in clients"
        :key="client.id"
        class="bg-white rounded-lg border border-slate-200 hover:border-slate-300 transition-all duration-150"
      >
        <div class="p-6">
          <div class="flex items-start justify-between mb-4">
            <div class="flex items-center space-x-3 flex-1 min-w-0">
              <div class="flex-shrink-0">
                <div class="h-12 w-12 rounded-full bg-primary-100 flex items-center justify-center">
                  <span class="text-base font-medium text-primary-700">
                    {{ getInitials(client.name) }}
                  </span>
                </div>
              </div>
              <div class="flex-1 min-w-0">
                <h3 class="text-base font-medium text-slate-900 truncate">
                  {{ client.name }}
                </h3>
                <p v-if="client.company" class="text-sm text-slate-600 truncate">
                  {{ client.company }}
                </p>
              </div>
            </div>
          </div>

          <div class="space-y-2.5 text-sm mb-5">
            <div class="flex items-center text-slate-600">
              <svg class="flex-shrink-0 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
              </svg>
              <span class="truncate">{{ client.email }}</span>
            </div>
            <div v-if="client.phone" class="flex items-center text-slate-600">
              <svg class="flex-shrink-0 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
              </svg>
              <span>{{ client.phone }}</span>
            </div>
            <div v-if="client.address" class="flex items-start text-slate-600">
              <svg class="flex-shrink-0 mr-2 h-4 w-4 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
              </svg>
              <span class="line-clamp-2">{{ formatAddress(client) }}</span>
            </div>
          </div>

          <div class="pt-4 border-t border-slate-200 flex items-center justify-between">
            <div class="text-sm text-slate-600">
              <span class="font-medium text-slate-900">{{ client.invoices_count || 0 }}</span> invoices
            </div>
            <div class="flex items-center space-x-2">
              <router-link
                :to="`/clients/${client.id}/edit`"
                class="text-sm font-medium text-primary hover:text-primary-700 transition-colors"
              >
                Edit
              </router-link>
              <button
                @click="handleDelete(client.id)"
                class="text-sm font-medium text-danger-600 hover:text-danger-700 transition-colors"
              >
                Delete
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Pagination -->
    <div v-if="pagination && pagination.last_page > 1" class="mt-6 bg-white rounded-lg border border-slate-200 px-6 py-4">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm text-slate-600">
            Showing
            <span class="font-medium text-slate-900">{{ (pagination.current_page - 1) * pagination.per_page + 1 }}</span>
            to
            <span class="font-medium text-slate-900">{{ Math.min(pagination.current_page * pagination.per_page, pagination.total) }}</span>
            of
            <span class="font-medium text-slate-900">{{ pagination.total }}</span>
            clients
          </p>
        </div>
        <div class="flex items-center space-x-2">
          <button
            @click="previousPage"
            :disabled="pagination.current_page === 1"
            class="inline-flex items-center px-3 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
          >
            Previous
          </button>
          <button
            @click="nextPage"
            :disabled="pagination.current_page === pagination.last_page"
            class="inline-flex items-center px-3 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
          >
            Next
          </button>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useClientStore } from '@/stores/clients'
import AppLayout from '@/components/AppLayout.vue'

const clientStore = useClientStore()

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
  if (confirm('Are you sure you want to delete this client? This action cannot be undone.')) {
    try {
      await clientStore.deleteClient(clientId)
      await fetchClients(pagination.value?.current_page || 1)
    } catch (error) {
      alert('Failed to delete client')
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
