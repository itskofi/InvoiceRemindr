<template>
  <AppLayout>
    <div class="space-y-6">
      <!-- Header -->
      <div class="sm:flex sm:items-center sm:justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Reminder Schedules</h1>
          <p class="mt-1 text-sm text-gray-500">
            Configure when to send payment reminders relative to invoice due dates
          </p>
        </div>
        <div class="mt-4 sm:mt-0">
          <button
            @click="createSchedule"
            class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
          >
            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            New Schedule
          </button>
        </div>
      </div>

      <!-- Info Box -->
      <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex">
          <div class="flex-shrink-0">
            <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
            </svg>
          </div>
          <div class="ml-3">
            <h3 class="text-sm font-medium text-blue-800">How Reminder Schedules Work</h3>
            <div class="mt-2 text-sm text-blue-700">
              <p>Create schedules with multiple reminder offsets. Each offset defines when a reminder should be sent:</p>
              <ul class="list-disc list-inside mt-2 space-y-1">
                <li><strong>Negative days:</strong> Send before due date (e.g., -7 = 7 days before)</li>
                <li><strong>Zero days:</strong> Send on the due date</li>
                <li><strong>Positive days:</strong> Send after due date (e.g., +3 = 3 days after)</li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="isLoading" class="bg-white shadow rounded-lg p-8">
        <div class="flex justify-center items-center">
          <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          <span class="ml-3 text-gray-600">Loading schedules...</span>
        </div>
      </div>

      <!-- Schedules List -->
      <div v-else-if="schedules.length === 0" class="bg-white shadow rounded-lg p-12 text-center">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <h3 class="mt-4 text-lg font-medium text-gray-900">No reminder schedules</h3>
        <p class="mt-2 text-sm text-gray-500">Get started by creating your first reminder schedule.</p>
        <div class="mt-6">
          <button
            @click="createSchedule"
            class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700"
          >
            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            New Schedule
          </button>
        </div>
      </div>

      <div v-else class="space-y-4">
        <div
          v-for="schedule in schedules"
          :key="schedule.id"
          class="bg-white shadow rounded-lg overflow-hidden"
        >
          <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
              <div class="flex-1">
                <div class="flex items-center space-x-3">
                  <h3 class="text-lg font-medium text-gray-900">{{ schedule.name }}</h3>
                  <span
                    v-if="schedule.is_default"
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800"
                  >
                    Default
                  </span>
                  <span
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                    :class="schedule.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'"
                  >
                    {{ schedule.is_active ? 'Active' : 'Inactive' }}
                  </span>
                </div>
                <p v-if="schedule.description" class="mt-1 text-sm text-gray-500">{{ schedule.description }}</p>
              </div>
              <div class="flex items-center space-x-2">
                <button
                  @click="editSchedule(schedule)"
                  class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
                >
                  <svg class="-ml-0.5 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                  </svg>
                  Edit
                </button>
                <button
                  @click="deleteSchedule(schedule.id)"
                  :disabled="schedule.is_default"
                  class="inline-flex items-center px-3 py-2 border border-red-300 shadow-sm text-sm leading-4 font-medium rounded-md text-red-700 bg-white hover:bg-red-50 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  <svg class="-ml-0.5 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                  </svg>
                  Delete
                </button>
              </div>
            </div>
          </div>

          <div class="px-6 py-5">
            <h4 class="text-sm font-medium text-gray-900 mb-3">Reminder Offsets</h4>
            <div class="space-y-2">
              <div
                v-for="offset in schedule.offsets"
                :key="offset.id"
                class="flex items-center justify-between py-2 px-3 bg-gray-50 rounded-md"
              >
                <div class="flex items-center space-x-3">
                  <div class="flex-shrink-0">
                    <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center">
                      <span class="text-sm font-medium text-indigo-700">
                        {{ offset.offset_days > 0 ? '+' : '' }}{{ offset.offset_days }}
                      </span>
                    </div>
                  </div>
                  <div>
                    <p class="text-sm font-medium text-gray-900">
                      {{ formatOffsetDescription(offset.offset_days) }}
                    </p>
                    <p class="text-xs text-gray-500">
                      Template: {{ offset.email_template?.name || 'Default' }}
                    </p>
                  </div>
                </div>
                <div class="flex items-center text-xs text-gray-500">
                  <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                  {{ offset.time_of_day || '09:00' }}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Create/Edit Modal -->
      <div v-if="showModal" class="fixed z-10 inset-0 overflow-y-auto">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
          <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="closeModal"></div>
          
          <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
            <form @submit.prevent="saveSchedule">
              <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                  {{ editingSchedule ? 'Edit Schedule' : 'Create Schedule' }}
                </h3>
                
                <div class="space-y-4">
                  <!-- Name -->
                  <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">
                      Name <span class="text-red-500">*</span>
                    </label>
                    <input
                      id="name"
                      v-model="scheduleForm.name"
                      type="text"
                      required
                      class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                      placeholder="Standard Schedule"
                    />
                  </div>

                  <!-- Description -->
                  <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">
                      Description
                    </label>
                    <textarea
                      id="description"
                      v-model="scheduleForm.description"
                      rows="2"
                      class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                      placeholder="Describe when reminders will be sent..."
                    ></textarea>
                  </div>

                  <!-- Active -->
                  <div class="flex items-start">
                    <div class="flex items-center h-5">
                      <input
                        id="is_active"
                        v-model="scheduleForm.is_active"
                        type="checkbox"
                        class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                      />
                    </div>
                    <div class="ml-3 text-sm">
                      <label for="is_active" class="font-medium text-gray-700">Active</label>
                      <p class="text-gray-500">Enable this schedule for use</p>
                    </div>
                  </div>

                  <!-- Offsets -->
                  <div>
                    <div class="flex items-center justify-between mb-2">
                      <label class="block text-sm font-medium text-gray-700">
                        Reminder Offsets
                      </label>
                      <button
                        type="button"
                        @click="addOffset"
                        class="inline-flex items-center px-2 py-1 border border-transparent text-xs font-medium rounded text-indigo-700 bg-indigo-100 hover:bg-indigo-200"
                      >
                        <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Add Offset
                      </button>
                    </div>
                    
                    <div class="space-y-2">
                      <div
                        v-for="(offset, index) in scheduleForm.offsets"
                        :key="index"
                        class="flex items-center space-x-2 p-3 bg-gray-50 rounded-md"
                      >
                        <input
                          v-model.number="offset.offset_days"
                          type="number"
                          placeholder="Days"
                          required
                          class="block w-20 border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                        />
                        <span class="text-sm text-gray-500">days</span>
                        <input
                          v-model="offset.time_of_day"
                          type="time"
                          class="block w-28 border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                        />
                        <button
                          type="button"
                          @click="removeOffset(index)"
                          class="p-2 text-red-600 hover:text-red-900"
                        >
                          <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                          </svg>
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button
                  type="submit"
                  :disabled="isSaving"
                  class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50"
                >
                  {{ isSaving ? 'Saving...' : 'Save' }}
                </button>
                <button
                  type="button"
                  @click="closeModal"
                  class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm"
                >
                  Cancel
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import AppLayout from '@/components/AppLayout.vue'

const schedules = ref([])
const isLoading = ref(true)
const isSaving = ref(false)
const showModal = ref(false)
const editingSchedule = ref(null)

const scheduleForm = reactive({
  name: '',
  description: '',
  is_active: true,
  offsets: []
})

const formatOffsetDescription = (days) => {
  if (days === 0) return 'On due date'
  if (days < 0) return `${Math.abs(days)} days before due date`
  return `${days} days after due date`
}

const createSchedule = () => {
  editingSchedule.value = null
  scheduleForm.name = ''
  scheduleForm.description = ''
  scheduleForm.is_active = true
  scheduleForm.offsets = [{ offset_days: -7, time_of_day: '09:00' }]
  showModal.value = true
}

const editSchedule = (schedule) => {
  editingSchedule.value = schedule
  scheduleForm.name = schedule.name
  scheduleForm.description = schedule.description || ''
  scheduleForm.is_active = schedule.is_active
  scheduleForm.offsets = schedule.offsets.map(o => ({
    offset_days: o.offset_days,
    time_of_day: o.time_of_day || '09:00'
  }))
  showModal.value = true
}

const closeModal = () => {
  showModal.value = false
  editingSchedule.value = null
}

const addOffset = () => {
  scheduleForm.offsets.push({ offset_days: 0, time_of_day: '09:00' })
}

const removeOffset = (index) => {
  scheduleForm.offsets.splice(index, 1)
}

const saveSchedule = async () => {
  isSaving.value = true
  try {
    // TODO: Implement API call
    console.log('Saving schedule:', scheduleForm)
    
    await new Promise(resolve => setTimeout(resolve, 1000))
    
    closeModal()
    // Reload schedules
    alert('Schedule saved successfully!')
  } catch (error) {
    console.error('Failed to save schedule:', error)
    alert('Failed to save schedule')
  } finally {
    isSaving.value = false
  }
}

const deleteSchedule = async (scheduleId) => {
  if (confirm('Are you sure you want to delete this schedule?')) {
    try {
      // TODO: Implement API call
      console.log('Deleting schedule:', scheduleId)
      schedules.value = schedules.value.filter(s => s.id !== scheduleId)
    } catch (error) {
      console.error('Failed to delete schedule:', error)
      alert('Failed to delete schedule')
    }
  }
}

onMounted(async () => {
  try {
    // TODO: Fetch schedules from API
    setTimeout(() => {
      schedules.value = [
        {
          id: 1,
          name: 'Standard Schedule',
          description: 'Default reminder schedule for all invoices',
          is_active: true,
          is_default: true,
          offsets: [
            { id: 1, offset_days: -7, time_of_day: '09:00', email_template: { name: 'Before Due Date' } },
            { id: 2, offset_days: 0, time_of_day: '09:00', email_template: { name: 'On Due Date' } },
            { id: 3, offset_days: 7, time_of_day: '09:00', email_template: { name: 'After Due Date' } }
          ]
        },
        {
          id: 2,
          name: 'Aggressive Follow-up',
          description: 'More frequent reminders for high-priority invoices',
          is_active: true,
          is_default: false,
          offsets: [
            { id: 4, offset_days: -3, time_of_day: '09:00', email_template: { name: 'Before Due Date' } },
            { id: 5, offset_days: 0, time_of_day: '09:00', email_template: { name: 'On Due Date' } },
            { id: 6, offset_days: 1, time_of_day: '09:00', email_template: { name: 'After Due Date' } },
            { id: 7, offset_days: 3, time_of_day: '09:00', email_template: { name: 'After Due Date' } },
            { id: 8, offset_days: 7, time_of_day: '09:00', email_template: { name: 'After Due Date' } }
          ]
        }
      ]
      isLoading.value = false
    }, 1000)
  } catch (error) {
    console.error('Failed to load schedules:', error)
    isLoading.value = false
  }
})
</script>
