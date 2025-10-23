<template>
  <AppLayout>
    <div class="max-w-3xl mx-auto">
      <!-- Header -->
      <div class="mb-6">
        <div class="flex items-center">
          <router-link
            to="/clients"
            class="mr-4 text-gray-400 hover:text-gray-600"
          >
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
          </router-link>
          <div>
            <h1 class="text-2xl font-bold text-gray-900">
              {{ isEdit ? 'Edit Client' : 'Add Client' }}
            </h1>
            <p class="mt-1 text-sm text-gray-500">
              {{ isEdit ? 'Update client information' : 'Create a new client' }}
            </p>
          </div>
        </div>
      </div>

      <!-- Form -->
      <form @submit.prevent="handleSubmit" class="space-y-6">
        <div class="bg-white shadow rounded-lg">
          <!-- Basic Information -->
          <div class="px-6 py-5 border-b border-gray-200">
            <h3 class="text-lg font-medium leading-6 text-gray-900">Basic Information</h3>
            <p class="mt-1 text-sm text-gray-500">Client contact details</p>
          </div>
          
          <div class="px-6 py-5 space-y-6">
            <!-- Name -->
            <div>
              <label for="name" class="block text-sm font-medium text-gray-700">
                Full Name <span class="text-red-500">*</span>
              </label>
              <input
                id="name"
                v-model="form.name"
                type="text"
                required
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                placeholder="John Doe"
              />
              <p v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name }}</p>
            </div>

            <!-- Email -->
            <div>
              <label for="email" class="block text-sm font-medium text-gray-700">
                Email Address <span class="text-red-500">*</span>
              </label>
              <input
                id="email"
                v-model="form.email"
                type="email"
                required
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                placeholder="john@example.com"
              />
              <p v-if="errors.email" class="mt-1 text-sm text-red-600">{{ errors.email }}</p>
            </div>

            <!-- Language -->
            <div>
              <label for="language" class="block text-sm font-medium text-gray-700">
                Language <span class="text-red-500">*</span>
              </label>
              <select
                id="language"
                v-model="form.language"
                required
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              >
                <option value="">Select a language</option>
                <option v-for="lang in languageOptions" :key="lang.value" :value="lang.value">
                  {{ lang.label }}
                </option>
              </select>
              <p v-if="errors.language" class="mt-1 text-sm text-red-600">{{ errors.language }}</p>
            </div>

            <!-- Phone -->
            <div>
              <label for="phone" class="block text-sm font-medium text-gray-700">
                Phone Number
              </label>
              <input
                id="phone"
                v-model="form.phone"
                type="tel"
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                placeholder="+1 234 567 890"
              />
              <p v-if="errors.phone" class="mt-1 text-sm text-red-600">{{ errors.phone }}</p>
            </div>

            <!-- Company -->
            <div>
              <label for="company" class="block text-sm font-medium text-gray-700">
                Company Name
              </label>
              <input
                id="company"
                v-model="form.company_name"
                type="text"
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                placeholder="Acme Corporation"
              />
            </div>
          </div>
        </div>

        <!-- Address Information -->
        <div class="bg-white shadow rounded-lg">
          <div class="px-6 py-5 border-b border-gray-200">
            <h3 class="text-lg font-medium leading-6 text-gray-900">Address Information</h3>
            <p class="mt-1 text-sm text-gray-500">Physical address (optional)</p>
          </div>
          
          <div class="px-6 py-5 space-y-6">
            <!-- Street Address -->
            <div>
              <label for="address" class="block text-sm font-medium text-gray-700">
                Street Address
              </label>
              <input
                id="address"
                v-model="form.address"
                type="text"
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                placeholder="123 Main Street"
              />
            </div>

            <!-- City, State, Zip -->
            <div class="grid grid-cols-6 gap-6">
              <div class="col-span-6 sm:col-span-3">
                <label for="city" class="block text-sm font-medium text-gray-700">
                  City
                </label>
                <input
                  id="city"
                  v-model="form.city"
                  type="text"
                  class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                  placeholder="New York"
                />
              </div>

              <div class="col-span-6 sm:col-span-2">
                <label for="state" class="block text-sm font-medium text-gray-700">
                  State / Province
                </label>
                <input
                  id="state"
                  v-model="form.state"
                  type="text"
                  class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                  placeholder="NY"
                />
              </div>

              <div class="col-span-6 sm:col-span-1">
                <label for="zip" class="block text-sm font-medium text-gray-700">
                  ZIP / Postal
                </label>
                <input
                  id="zip"
                  v-model="form.zip"
                  type="text"
                  class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                  placeholder="10001"
                />
              </div>
            </div>

            <!-- Country -->
            <div>
              <label for="country" class="block text-sm font-medium text-gray-700">
                Country
              </label>
              <select
                id="country"
                v-model="form.country"
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              >
                <option value="">Select a country</option>
                <option v-for="country in countryOptions" :key="country.value" :value="country.value">
                  {{ country.label }}
                </option>
              </select>
            </div>
          </div>
        </div>

        <!-- Additional Information -->
        <div class="bg-white shadow rounded-lg">
          <div class="px-6 py-5 border-b border-gray-200">
            <h3 class="text-lg font-medium leading-6 text-gray-900">Additional Information</h3>
            <p class="mt-1 text-sm text-gray-500">Other details (optional)</p>
          </div>
          
          <div class="px-6 py-5 space-y-6">
            <!-- Notes -->
            <div>
              <label for="notes" class="block text-sm font-medium text-gray-700">
                Notes
              </label>
              <textarea
                id="notes"
                v-model="form.notes"
                rows="4"
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                placeholder="Any additional information about this client..."
              ></textarea>
            </div>
          </div>
        </div>

        <!-- Form Actions -->
        <div class="flex justify-end space-x-3">
          <router-link
            to="/clients"
            class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
          >
            Cancel
          </router-link>
          <button
            type="submit"
            :disabled="isSubmitting"
            class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <svg v-if="isSubmitting" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            {{ isSubmitting ? 'Saving...' : (isEdit ? 'Update Client' : 'Create Client') }}
          </button>
        </div>

        <!-- Error Alert -->
        <div v-if="formError" class="rounded-md bg-red-50 p-4">
          <div class="flex">
            <div class="flex-shrink-0">
              <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
              </svg>
            </div>
            <div class="ml-3">
              <h3 class="text-sm font-medium text-red-800">{{ formError }}</h3>
            </div>
          </div>
        </div>
      </form>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import AppLayout from '@/components/AppLayout.vue'
import { useClientStore } from '@/stores/clients'

const route = useRoute()
const router = useRouter()
const clientStore = useClientStore()

const isEdit = ref(false)
const isSubmitting = ref(false)
const formError = ref('')
const errors = ref({})

const languageOptions = [
  { value: 'en', label: 'English' },
  { value: 'de', label: 'German (Deutsch)' },
  /*{ value: 'fr', label: 'French (Français)' },
  { value: 'es', label: 'Spanish (Español)' },
  { value: 'it', label: 'Italian (Italiano)' },
  { value: 'pt', label: 'Portuguese (Português)' },
  { value: 'nl', label: 'Dutch (Nederlands)' },
  { value: 'pl', label: 'Polish (Polski)' },
  { value: 'ru', label: 'Russian (Русский)' },
  { value: 'zh', label: 'Chinese (中文)' },
  { value: 'ja', label: 'Japanese (日本語)' },
  { value: 'ko', label: 'Korean (한국어)' }*/
]

const countryOptions = [
  { value: 'USA', label: 'United States' },
  { value: 'CAN', label: 'Canada' },
  { value: 'GBR', label: 'United Kingdom' },
  { value: 'DEU', label: 'Germany' },
  { value: 'FRA', label: 'France' },
  { value: 'ESP', label: 'Spain' },
  { value: 'ITA', label: 'Italy' },
  { value: 'NLD', label: 'Netherlands' },
  { value: 'AUT', label: 'Austria' },
  { value: 'CHE', label: 'Switzerland' },
  { value: 'BEL', label: 'Belgium' },
  { value: 'SWE', label: 'Sweden' },
  { value: 'NOR', label: 'Norway' },
  { value: 'DNK', label: 'Denmark' },
  { value: 'FIN', label: 'Finland' },
  { value: 'POL', label: 'Poland' },
  { value: 'IRL', label: 'Ireland' },
  { value: 'PRT', label: 'Portugal' },
  { value: 'GRC', label: 'Greece' },
  { value: 'CZE', label: 'Czech Republic' },
  { value: 'AUS', label: 'Australia' },
  { value: 'NZL', label: 'New Zealand' },
  { value: 'JPN', label: 'Japan' },
  { value: 'KOR', label: 'South Korea' },
  { value: 'CHN', label: 'China' },
  { value: 'IND', label: 'India' },
  { value: 'BRA', label: 'Brazil' },
  { value: 'MEX', label: 'Mexico' },
  { value: 'ARG', label: 'Argentina' },
  { value: 'ZAF', label: 'South Africa' }
]

const form = ref({
  name: '',
  email: '',
  language: 'en',
  phone: '',
  company_name: '',
  address: '',
  city: '',
  state: '',
  zip: '',
  country: '',
  notes: ''
})



const handleSubmit = async () => {
  isSubmitting.value = true
  formError.value = ''
  errors.value = {}

  try {
    if (isEdit.value) {
      // Update client
      await clientStore.updateClient(route.params.id, form.value)
    } else {
      // Create client
      await clientStore.createClient(form.value)
    }
    
    // Redirect to clients list
    router.push('/clients')
  } catch (error) {
    console.error('Failed to save client:', error)
    formError.value = error.response?.data?.message || 'Failed to save client. Please try again.'
    
    if (error.response?.data?.errors) {
      errors.value = error.response.data.errors
    }
  } finally {
    isSubmitting.value = false
  }
}

onMounted(async () => {
  const clientId = route.params.id
  
  if (clientId && clientId !== 'new') {
    isEdit.value = true
    
    try {
      await clientStore.fetchClient(clientId)
      const client = clientStore.currentClient
      
      if (client) {
        form.value = {
          name: client.name || '',
          email: client.email || '',
          language: client.language || 'en',
          phone: client.phone || '',
          company_name: client.company_name || '',
          address: client.address || '',
          city: client.city || '',
          state: client.state || '',
          zip: client.zip || '',
          country: client.country || '',
          notes: client.notes || ''
        }
      }
    } catch (error) {
      console.error('Failed to load client:', error)
      formError.value = 'Failed to load client data'
    }
  }
})
</script>
