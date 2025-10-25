<template>
  <AppLayout>
    <div class="space-y-6">
      <!-- Header -->
      <div class="sm:flex sm:items-center sm:justify-between">
        <div>
          <h1 class="text-2xl font-bold text-slate-900">Reminder Schedules</h1>
          <p class="mt-1 text-sm text-slate-500">
            Configure when to send payment reminders relative to invoice due dates
          </p>
        </div>
        <div class="mt-4 sm:mt-0">
          <button
            @click="createSchedule"
            class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg shadow-soft text-sm font-medium text-white bg-primary hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors"
          >
            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            New Schedule
          </button>
        </div>
      </div>

      <!-- Info Box -->
      <div class="bg-primary-50 border border-primary-200 rounded-xl p-4">
        <div class="flex">
          <div class="flex-shrink-0">
            <svg class="h-5 w-5 text-primary-500" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
            </svg>
          </div>
          <div class="ml-3">
            <h3 class="text-sm font-medium text-primary-800">How Reminder Schedules Work</h3>
            <div class="mt-2 text-sm text-primary-700">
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
      <div v-if="isLoading" class="bg-white shadow-soft rounded-xl p-8">
        <div class="flex justify-center items-center">
          <svg class="animate-spin h-8 w-8 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          <span class="ml-3 text-slate-600">Loading schedules...</span>
        </div>
      </div>

      <!-- Schedules List -->
      <div v-else-if="schedules.length === 0" class="bg-white shadow-soft rounded-xl p-12 text-center">
        <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <h3 class="mt-4 text-lg font-medium text-slate-900">No reminder schedules</h3>
        <p class="mt-2 text-sm text-slate-500">Get started by creating your first reminder schedule.</p>
        <div class="mt-6">
          <button
            @click="createSchedule"
            class="inline-flex items-center px-4 py-2 border border-transparent shadow-soft text-sm font-medium rounded-lg text-white bg-primary hover:bg-primary-600 transition-colors"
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
          class="bg-white shadow-soft rounded-xl overflow-hidden"
        >
          <div class="px-6 py-4 border-b border-slate-200">
            <div class="flex items-center justify-between">
              <div class="flex-1">
                <div class="flex items-center space-x-3">
                  <h3 class="text-lg font-medium text-slate-900">{{ schedule.name }}</h3>
                  <span
                    v-if="schedule.is_default"
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-800"
                  >
                    Default
                  </span>
                  <span
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                    :class="schedule.is_active ? 'bg-success-100 text-success-800' : 'bg-slate-100 text-slate-800'"
                  >
                    {{ schedule.is_active ? 'Active' : 'Inactive' }}
                  </span>
                </div>
                <p v-if="schedule.description" class="mt-1 text-sm text-slate-500">{{ schedule.description }}</p>
              </div>
              <div class="flex items-center space-x-2">
                <button
                  @click="editSchedule(schedule)"
                  class="inline-flex items-center px-3 py-2 border border-slate-300 shadow-soft text-sm leading-4 font-medium rounded-lg text-slate-700 bg-white hover:bg-slate-50 transition-colors"
                >
                  <svg class="-ml-0.5 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                  </svg>
                  Edit
                </button>
                <button
                  @click="deleteSchedule(schedule.id)"
                  :disabled="schedule.is_default"
                  class="inline-flex items-center px-3 py-2 border border-danger-300 shadow-soft text-sm leading-4 font-medium rounded-lg text-danger-700 bg-white hover:bg-danger-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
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
            <h4 class="text-sm font-medium text-slate-900 mb-3">Reminder Offsets</h4>
            <div class="space-y-2">
              <div
                v-for="offset in schedule.offsets"
                :key="offset.id"
                class="flex items-center justify-between py-2 px-3 bg-slate-50 rounded-lg"
              >
                <div class="flex items-center space-x-3">
                  <div class="flex-shrink-0">
                    <div class="w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center">
                      <span class="text-sm font-medium text-primary-700">
                        {{ offset.day_offset > 0 ? '+' : '' }}{{ offset.day_offset }}
                      </span>
                    </div>
                  </div>
                  <div>
                    <p class="text-sm font-medium text-slate-900">
                      {{ formatOffsetDescription(offset.day_offset) }}
                    </p>
                    <p class="text-xs text-slate-500">
                      Type: {{ formatTemplateType(offset.template_type) }}
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Create/Edit Modal -->
      <div v-if="showModal" class="fixed z-10 inset-0 overflow-y-auto">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
          <div class="fixed inset-0 bg-slate-500 bg-opacity-75 transition-opacity" @click="closeModal"></div>
          
          <div class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
            <form @submit.prevent="saveSchedule">
              <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <h3 class="text-lg leading-6 font-medium text-slate-900 mb-4">
                  {{ editingSchedule ? 'Edit Schedule' : 'Create Schedule' }}
                </h3>
                
                <div class="space-y-4">
                  <!-- Name -->
                  <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">
                      Name <span class="text-danger-500">*</span>
                    </label>
                    <input
                      id="name"
                      v-model="scheduleForm.name"
                      type="text"
                      required
                      class="mt-1 block w-full border border-slate-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm"
                      placeholder="Standard Schedule"
                    />
                  </div>

                  <!-- Description -->
                  <div>
                    <label for="description" class="block text-sm font-medium text-slate-700">
                      Description
                    </label>
                    <textarea
                      id="description"
                      v-model="scheduleForm.description"
                      rows="2"
                      class="mt-1 block w-full border border-slate-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm"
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
                        class="h-4 w-4 text-primary focus:ring-primary border-slate-300 rounded"
                      />
                    </div>
                    <div class="ml-3 text-sm">
                      <label for="is_active" class="font-medium text-slate-700">Active</label>
                      <p class="text-slate-500">Enable this schedule for use</p>
                    </div>
                  </div>

                  <!-- Offsets -->
                  <div>
                    <div class="flex items-center justify-between mb-2">
                      <label class="block text-sm font-medium text-slate-700">
                        Reminder Offsets
                      </label>
                      <button
                        type="button"
                        @click="addOffset"
                        class="inline-flex items-center px-2 py-1 border border-transparent text-xs font-medium rounded-lg text-primary-700 bg-primary-100 hover:bg-primary-200 transition-colors"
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
                        class="flex items-center space-x-2 p-3 bg-slate-50 rounded-lg"
                      >
                        <input
                          v-model.number="offset.day_offset"
                          type="number"
                          placeholder="Days"
                          required
                          @input="updateTemplateType(offset)"
                          class="block w-20 border border-slate-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm"
                        />
                        <span class="text-sm text-slate-500">days</span>
                        <select
                          v-model="offset.template_type"
                          required
                          class="block flex-1 border border-slate-300 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm"
                        >
                          <option value="before_due">Before Due</option>
                          <option value="on_due">On Due Date</option>
                          <option value="overdue">Overdue</option>
                        </select>
                        <button
                          type="button"
                          @click="removeOffset(index)"
                          class="p-2 text-danger-600 hover:text-danger-900 transition-colors"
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
              
              <div class="bg-slate-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button
                  type="submit"
                  :disabled="isSaving"
                  class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-soft px-4 py-2 bg-primary text-base font-medium text-white hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50 transition-colors"
                >
                  {{ isSaving ? 'Saving...' : 'Save' }}
                </button>
                <button
                  type="button"
                  @click="closeModal"
                  class="mt-3 w-full inline-flex justify-center rounded-lg border border-slate-300 shadow-soft px-4 py-2 bg-white text-base font-medium text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:mt-0 sm:w-auto sm:text-sm transition-colors"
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
import { useReminderScheduleStore } from '@/stores/reminderSchedules'

const reminderScheduleStore = useReminderScheduleStore()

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

const formatTemplateType = (type) => {
  const types = {
    'before_due': 'Before Due',
    'on_due': 'On Due Date',
    'overdue': 'Overdue'
  }
  return types[type] || type
}

const getTemplateType = (days) => {
  if (days < 0) return 'before_due'
  if (days === 0) return 'on_due'
  return 'overdue'
}

const createSchedule = () => {
  editingSchedule.value = null
  scheduleForm.name = ''
  scheduleForm.description = ''
  scheduleForm.is_active = true
  scheduleForm.offsets = [{ day_offset: -7, template_type: 'before_due' }]
  showModal.value = true
}

const editSchedule = (schedule) => {
  editingSchedule.value = schedule
  scheduleForm.name = schedule.name
  scheduleForm.description = schedule.description || ''
  scheduleForm.is_active = schedule.is_active
  scheduleForm.offsets = schedule.offsets.map(o => ({
    day_offset: o.day_offset,
    template_type: o.template_type
  }))
  showModal.value = true
}

const closeModal = () => {
  showModal.value = false
  editingSchedule.value = null
}

const addOffset = () => {
  scheduleForm.offsets.push({ day_offset: 0, template_type: 'on_due' })
}

const removeOffset = (index) => {
  scheduleForm.offsets.splice(index, 1)
}

const updateTemplateType = (offset) => {
  // Auto-update template type based on day_offset
  if (offset.day_offset < 0) {
    offset.template_type = 'before_due'
  } else if (offset.day_offset === 0) {
    offset.template_type = 'on_due'
  } else {
    offset.template_type = 'overdue'
  }
}

const saveSchedule = async () => {
  isSaving.value = true
  try {
    if (editingSchedule.value) {
      // Update existing schedule
      const updatedSchedule = await reminderScheduleStore.updateSchedule(
        editingSchedule.value.id,
        scheduleForm
      )
      
      // Update local schedules list
      const index = schedules.value.findIndex(s => s.id === editingSchedule.value.id)
      if (index !== -1) {
        schedules.value[index] = updatedSchedule
      }
    } else {
      // Create new schedule
      const newSchedule = await reminderScheduleStore.createSchedule(scheduleForm)
      schedules.value.push(newSchedule)
    }
    
    closeModal()
  } catch (error) {
    console.error('Failed to save schedule:', error)
    const errorMessage = error.response?.data?.message || 'Failed to save schedule'
    alert(errorMessage)
  } finally {
    isSaving.value = false
  }
}

const deleteSchedule = async (scheduleId) => {
  if (confirm('Are you sure you want to delete this schedule?')) {
    try {
      await reminderScheduleStore.deleteSchedule(scheduleId)
      schedules.value = schedules.value.filter(s => s.id !== scheduleId)
      alert('Schedule deleted successfully!')
    } catch (error) {
      console.error('Failed to delete schedule:', error)
      const errorMessage = error.response?.data?.message || 'Failed to delete schedule'
      alert(errorMessage)
    }
  }
}

onMounted(async () => {
  isLoading.value = true
  try {
    // Fetch schedules from API
    await reminderScheduleStore.fetchSchedules()
    schedules.value = reminderScheduleStore.schedules
  } catch (error) {
    console.error('Failed to load schedules:', error)
    alert('Failed to load reminder schedules. Please try again.')
  } finally {
    isLoading.value = false
  }
})
</script>
