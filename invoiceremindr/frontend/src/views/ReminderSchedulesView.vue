<template>
  <AppLayout>
    <div class="space-y-6">
      <!-- Header -->
      <div class="sm:flex sm:items-center sm:justify-between">
        <div>
          <h1 class="text-3xl font-bold text-neutral-900 dark:text-neutral-50 mb-2">Reminder Schedules</h1>
          <p class="text-neutral-600 dark:text-neutral-400">
            Configure when to send payment reminders relative to invoice due dates
          </p>
        </div>
        <div class="mt-4 sm:mt-0 flex gap-3">
          <button
            @click="showPresets = !showPresets"
            class="inline-flex items-center px-4 py-2.5 border border-neutral-300 dark:border-dark-600 rounded-lg shadow-soft text-base font-semibold text-neutral-700 dark:text-neutral-300 bg-white dark:bg-dark-700 hover:bg-neutral-50 dark:hover:bg-dark-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors"
          >
            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
            </svg>
            Use Preset
          </button>
          <button
            @click="createSchedule"
            class="inline-flex items-center px-4 py-2.5 border border-transparent rounded-lg shadow-soft text-base font-semibold text-white bg-primary hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors"
          >
            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            New Schedule
          </button>
        </div>
      </div>

      <!-- Preset Templates -->
      <div v-if="showPresets" class="grid grid-cols-1 gap-4 md:grid-cols-3 animate-fade-in">
        <div
          v-for="preset in schedulePresets"
          :key="preset.id"
          @click="createFromPreset(preset)"
          class="bg-white dark:bg-dark-800 border-2 border-neutral-200 dark:border-dark-700 rounded-xl p-6 hover:border-primary dark:hover:border-primary hover:shadow-glow transition-all cursor-pointer group"
        >
          <div class="flex items-start justify-between mb-3">
            <h3 class="text-lg font-bold text-neutral-900 dark:text-neutral-50 group-hover:text-primary transition-colors">
              {{ preset.name }}
            </h3>
            <div class="flex-shrink-0 w-8 h-8 bg-gradient-to-br" :class="preset.colorClass + ' rounded-lg flex items-center justify-center shadow-soft'">
              <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
              </svg>
            </div>
          </div>
          <p class="text-sm text-neutral-600 dark:text-neutral-400 mb-4">{{ preset.description }}</p>
          <div class="space-y-2">
            <div class="flex items-center text-xs text-neutral-700 dark:text-neutral-300">
              <svg class="w-4 h-4 mr-1.5 text-success-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
              </svg>
              <span><strong>{{ preset.offsets.length }} reminders</strong> scheduled</span>
            </div>
            <div class="text-xs text-neutral-600 dark:text-neutral-400 ml-5.5">
              {{ formatPresetOffsets(preset.offsets) }}
            </div>
          </div>
        </div>
      </div>

      <!-- Info Box -->
      <div class="bg-gradient-to-r from-primary-50 to-secondary-50 dark:from-primary-900/20 dark:to-secondary-900/20 border border-primary-200 dark:border-primary-800 rounded-xl p-4">
        <div class="flex">
          <div class="flex-shrink-0">
            <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/40 rounded-lg flex items-center justify-center">
              <svg class="h-5 w-5 text-primary-600 dark:text-primary-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
              </svg>
            </div>
          </div>
          <div class="ml-4 flex-1">
            <h3 class="text-sm font-semibold text-primary-900 dark:text-primary-300 mb-2">How Reminder Schedules Work</h3>
            <div class="text-sm text-primary-800 dark:text-primary-400">
              <p class="mb-2">Create schedules with multiple reminder offsets. Select the timing type and enter the number of days:</p>
              <ul class="space-y-1">
                <li class="flex items-center">
                  <svg class="w-4 h-4 mr-2 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                  </svg>
                  <strong>Before Due:</strong>&nbsp;Send reminders before the due date (e.g., 7 days before)
                </li>
                <li class="flex items-center">
                  <svg class="w-4 h-4 mr-2 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                  </svg>
                  <strong>On Due Date:</strong>&nbsp;Send reminder exactly on the due date
                </li>
                <li class="flex items-center">
                  <svg class="w-4 h-4 mr-2 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                  </svg>
                  <strong>Overdue:</strong>&nbsp;Send reminders after the due date (e.g., 3 days after)
                </li>
                <li class="flex items-center">
                  <svg class="w-4 h-4 mr-2 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                  </svg>
                  <strong>Send Time:</strong>&nbsp;Set a default time for all reminders, or customize per offset (respects your timezone)
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="isLoading" class="bg-white dark:bg-dark-800 shadow-soft rounded-xl p-8">
        <div class="flex justify-center items-center">
          <svg class="animate-spin h-8 w-8 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          <span class="ml-3 text-neutral-600 dark:text-neutral-400">Loading schedules...</span>
        </div>
      </div>

      <!-- Schedules List -->
      <div v-else-if="schedules.length === 0" class="bg-white dark:bg-dark-800 shadow-soft rounded-xl p-12 text-center">
        <svg class="mx-auto h-12 w-12 text-neutral-400 dark:text-neutral-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <h3 class="mt-4 text-lg font-medium text-neutral-900 dark:text-neutral-50">No reminder schedules</h3>
        <p class="mt-2 text-sm text-neutral-500 dark:text-neutral-400">Get started by creating your first reminder schedule.</p>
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
          class="bg-white dark:bg-dark-800 shadow-soft rounded-xl overflow-hidden"
        >
          <div class="px-6 py-4 border-b border-neutral-200 dark:border-dark-700">
            <div class="flex items-center justify-between">
              <div class="flex-1">
                <div class="flex items-center space-x-3">
                  <h3 class="text-lg font-medium text-neutral-900 dark:text-neutral-50">{{ schedule.name }}</h3>
                  <span
                    v-if="schedule.is_default"
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 dark:bg-primary-900/30 text-primary-800 dark:text-primary-300"
                  >
                    Default
                  </span>
                  <span
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                    :class="schedule.is_active ? 'bg-success-100 dark:bg-success-900/30 text-success-800 dark:text-success-300' : 'bg-neutral-100 dark:bg-dark-700 text-neutral-800 dark:text-neutral-300'"
                  >
                    {{ schedule.is_active ? 'Active' : 'Inactive' }}
                  </span>
                </div>
                <p v-if="schedule.description" class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">{{ schedule.description }}</p>
              </div>
              <div class="flex items-center space-x-2">
                <button
                  @click="editSchedule(schedule)"
                  class="inline-flex items-center px-3 py-2 border border-neutral-300 dark:border-dark-600 shadow-soft text-sm leading-4 font-medium rounded-lg text-neutral-700 dark:text-neutral-300 bg-white dark:bg-dark-700 hover:bg-neutral-50 dark:hover:bg-dark-600 transition-colors"
                >
                  <svg class="-ml-0.5 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                  </svg>
                  Edit
                </button>
                <button
                  @click="deleteSchedule(schedule.id)"
                  :disabled="schedule.is_default"
                  class="inline-flex items-center px-3 py-2 border border-danger-300 dark:border-danger-800 shadow-soft text-sm leading-4 font-medium rounded-lg text-danger-700 dark:text-danger-400 bg-white dark:bg-dark-700 hover:bg-danger-50 dark:hover:bg-danger-900/20 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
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
            <h4 class="text-sm font-medium text-neutral-900 dark:text-neutral-50 mb-3">Reminder Offsets</h4>
            <div class="space-y-2">
              <div
                v-for="offset in schedule.offsets"
                :key="offset.id"
                class="flex items-center justify-between py-2 px-3 bg-neutral-50 dark:bg-dark-700 rounded-lg"
              >
                <div class="flex items-center space-x-3">
                  <div class="flex-shrink-0">
                    <div class="w-10 h-10 rounded-full bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
                      <span class="text-sm font-medium text-primary-700 dark:text-primary-400">
                        {{ offset.day_offset > 0 ? '+' : '' }}{{ offset.day_offset }}
                      </span>
                    </div>
                  </div>
                  <div>
                    <p class="text-sm font-medium text-neutral-900 dark:text-neutral-50">
                      {{ formatOffsetDescription(offset.day_offset) }}
                    </p>
                    <p class="text-xs text-neutral-500 dark:text-neutral-400">
                      Type: {{ formatTemplateType(offset.template_type) }} • 
                      Time: {{ offset.send_time ? offset.send_time.substring(0, 5) : (schedule.default_send_time ? schedule.default_send_time.substring(0, 5) : '09:00') }}
                      <span v-if="!offset.send_time" class="text-primary-500 dark:text-primary-400">(default)</span>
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
          <div class="fixed inset-0 bg-neutral-500 dark:bg-neutral-900 bg-opacity-75 dark:bg-opacity-75 transition-opacity" @click="closeModal"></div>
          
          <div class="inline-block align-bottom bg-white dark:bg-dark-800 rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
            <form @submit.prevent="saveSchedule">
              <div class="bg-white dark:bg-dark-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <h3 class="text-lg leading-6 font-medium text-neutral-900 dark:text-neutral-50 mb-4">
                  {{ editingSchedule ? 'Edit Schedule' : 'Create Schedule' }}
                </h3>
                
                <div class="space-y-4">
                  <!-- Name -->
                  <div>
                    <label for="name" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">
                      Name <span class="text-danger-500 dark:text-danger-400">*</span>
                    </label>
                    <input
                      id="name"
                      v-model="scheduleForm.name"
                      type="text"
                      required
                      class="mt-1 block w-full bg-white dark:bg-dark-900 border border-neutral-300 dark:border-dark-600 text-neutral-900 dark:text-neutral-50 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm"
                      placeholder="Standard Schedule"
                    />
                  </div>

                  <!-- Description -->
                  <div>
                    <label for="description" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">
                      Description
                    </label>
                    <textarea
                      id="description"
                      v-model="scheduleForm.description"
                      rows="2"
                      class="mt-1 block w-full bg-white dark:bg-dark-900 border border-neutral-300 dark:border-dark-600 text-neutral-900 dark:text-neutral-50 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm"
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
                        class="h-4 w-4 text-primary focus:ring-primary border-neutral-300 dark:border-dark-600 rounded"
                      />
                    </div>
                    <div class="ml-3 text-sm">
                      <label for="is_active" class="font-medium text-neutral-700 dark:text-neutral-300">Active</label>
                      <p class="text-neutral-500 dark:text-neutral-400">Enable this schedule for use</p>
                    </div>
                  </div>

                  <!-- Send Time & Weekend Controls -->
                  <div class="grid grid-cols-2 gap-4 p-4 bg-gradient-to-r from-secondary-50 to-primary-50 dark:from-secondary-900/20 dark:to-primary-900/20 border border-secondary-200 dark:border-secondary-800 rounded-xl">
                    <div>
                      <label for="default_send_time" class="block text-sm font-medium text-secondary-900 dark:text-secondary-300 mb-1">
                        Default Send Time
                      </label>
                      <input
                        id="default_send_time"
                        v-model="scheduleForm.default_send_time"
                        type="time"
                        class="block w-full bg-white dark:bg-dark-900 border border-secondary-300 dark:border-secondary-700 text-neutral-900 dark:text-neutral-50 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary sm:text-sm dark:[color-scheme:dark]"
                      />
                      <p class="mt-1 text-xs text-secondary-600 dark:text-secondary-400">
                        Applies to all reminders unless overridden per offset
                      </p>
                    </div>
                    <div class="flex items-center">
                      <div class="flex items-start h-full pt-6">
                        <div class="flex items-center h-5">
                          <input
                            id="skip_weekends"
                            v-model="scheduleForm.skip_weekends"
                            type="checkbox"
                            class="h-4 w-4 text-secondary focus:ring-secondary border-secondary-300 dark:border-secondary-600 rounded"
                          />
                        </div>
                        <div class="ml-3 text-sm">
                          <label for="skip_weekends" class="font-medium text-secondary-900 dark:text-secondary-300">Skip Weekends</label>
                          <p class="text-secondary-600 dark:text-secondary-400 text-xs">Move to next Monday if scheduled on weekend</p>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Offsets -->
                  <div>
                    <div class="flex items-center justify-between mb-2">
                      <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">
                        Reminder Offsets
                      </label>
                      <button
                        type="button"
                        @click="addOffset"
                        class="inline-flex items-center px-2 py-1 border border-transparent text-xs font-medium rounded-lg text-primary-700 dark:text-primary-400 bg-primary-100 dark:bg-primary-900/30 hover:bg-primary-200 dark:hover:bg-primary-900/50 transition-colors"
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
                        class="flex items-start space-x-2 p-3 bg-neutral-50 dark:bg-dark-700 rounded-lg"
                      >
                        <div class="flex items-center space-x-2 flex-1">
                          <select
                            v-model="offset.template_type"
                            required
                            class="block w-36 bg-white dark:bg-dark-900 border border-neutral-300 dark:border-dark-600 text-neutral-900 dark:text-neutral-50 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm"
                          >
                            <option value="before_due">Before Due</option>
                            <option value="on_due">On Due Date</option>
                            <option value="overdue">Overdue</option>
                          </select>
                          <input
                            v-model.number="offset.days"
                            type="number"
                            placeholder="Days"
                            :required="offset.template_type !== 'on_due'"
                            :disabled="offset.template_type === 'on_due'"
                            min="0"
                            class="block w-20 bg-white dark:bg-dark-900 border border-neutral-300 dark:border-dark-600 text-neutral-900 dark:text-neutral-50 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm disabled:opacity-50 disabled:cursor-not-allowed"
                          />
                          <span class="text-sm text-neutral-500 dark:text-neutral-400 whitespace-nowrap">days at</span>
                          <div class="flex flex-col">
                            <div class="flex items-center space-x-2">
                              <input
                                v-model="offset.send_time"
                                type="time"
                                :placeholder="scheduleForm.default_send_time || '09:00'"
                                class="block w-28 bg-white dark:bg-dark-900 border border-neutral-300 dark:border-dark-600 text-neutral-900 dark:text-neutral-50 rounded-lg shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm dark:[color-scheme:dark]"
                                :class="{ 'border-primary-300 dark:border-primary-700': !offset.send_time }"
                              />
                            </div>
                            <span v-if="!offset.send_time" class="text-xs text-primary-600 dark:text-primary-400 mt-1">
                              Using default ({{ scheduleForm.default_send_time || '09:00' }})
                            </span>
                          </div>
                        </div>
                        <button
                          type="button"
                          @click="removeOffset(index)"
                          class="p-2 text-danger-600 dark:text-danger-400 hover:text-danger-900 dark:hover:text-danger-300 transition-colors"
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
              
              <div class="bg-neutral-50 dark:bg-dark-900 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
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
                  class="mt-3 w-full inline-flex justify-center rounded-lg border border-neutral-300 dark:border-dark-600 shadow-soft px-4 py-2 bg-white dark:bg-dark-700 text-base font-medium text-neutral-700 dark:text-neutral-300 hover:bg-neutral-50 dark:hover:bg-dark-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:mt-0 sm:w-auto sm:text-sm transition-colors"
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
import { useNotificationStore } from '@/stores/notifications'

const reminderScheduleStore = useReminderScheduleStore()
const notificationStore = useNotificationStore()

const schedules = ref([])
const isLoading = ref(true)
const isSaving = ref(false)
const showModal = ref(false)
const editingSchedule = ref(null)
const showPresets = ref(false)

const scheduleForm = reactive({
  name: '',
  description: '',
  is_active: true,
  default_send_time: '09:00',
  skip_weekends: false,
  offsets: []
})

const schedulePresets = [
  {
    id: 'gentle',
    name: 'Gentle Approach',
    description: 'Polite reminders with more buffer time. Best for long-term clients.',
    colorClass: 'from-success-500 to-success-600',
    offsets: [
      { days: 7, template_type: 'before_due', send_time: '' },
      { days: 0, template_type: 'on_due', send_time: '' },
      { days: 7, template_type: 'overdue', send_time: '' }
    ]
  },
  {
    id: 'balanced',
    name: 'Balanced Schedule',
    description: 'Standard reminder cadence. Works for most invoicing scenarios.',
    colorClass: 'from-primary-500 to-primary-600',
    offsets: [
      { days: 3, template_type: 'before_due', send_time: '' },
      { days: 0, template_type: 'on_due', send_time: '' },
      { days: 3, template_type: 'overdue', send_time: '' },
      { days: 7, template_type: 'overdue', send_time: '' }
    ]
  },
  {
    id: 'firm',
    name: 'Firm Follow-Up',
    description: 'Aggressive reminder schedule. Best for quick payment expectations.',
    colorClass: 'from-danger-500 to-danger-600',
    offsets: [
      { days: 3, template_type: 'before_due', send_time: '' },
      { days: 0, template_type: 'on_due', send_time: '' },
      { days: 1, template_type: 'overdue', send_time: '' },
      { days: 3, template_type: 'overdue', send_time: '' },
      { days: 7, template_type: 'overdue', send_time: '' }
    ]
  }
]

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

const formatPresetOffsets = (offsets) => {
  return offsets.map(o => {
    if (o.template_type === 'on_due') return 'On due date'
    if (o.template_type === 'before_due') return `${o.days}d before`
    return `${o.days}d after`
  }).join(', ')
}

const createFromPreset = (preset) => {
  editingSchedule.value = null
  scheduleForm.name = preset.name
  scheduleForm.description = preset.description
  scheduleForm.is_active = true
  scheduleForm.default_send_time = '09:00'
  scheduleForm.skip_weekends = false
  scheduleForm.offsets = JSON.parse(JSON.stringify(preset.offsets)) // Deep copy
  showModal.value = true
  showPresets.value = false
}

const createSchedule = () => {
  editingSchedule.value = null
  scheduleForm.name = ''
  scheduleForm.description = ''
  scheduleForm.is_active = true
  scheduleForm.default_send_time = '09:00'
  scheduleForm.skip_weekends = false
  scheduleForm.offsets = [{ days: 7, template_type: 'before_due', send_time: '' }]
  showModal.value = true
}

const editSchedule = (schedule) => {
  editingSchedule.value = schedule
  scheduleForm.name = schedule.name
  scheduleForm.description = schedule.description || ''
  scheduleForm.is_active = schedule.is_active
  scheduleForm.default_send_time = schedule.default_send_time?.substring(0, 5) || '09:00'
  scheduleForm.skip_weekends = schedule.skip_weekends || false
  // Convert from backend format (negative/positive offset) to UI format (positive days + type)
  scheduleForm.offsets = schedule.offsets.map(o => ({
    days: Math.abs(o.day_offset),
    template_type: o.template_type,
    send_time: o.send_time ? o.send_time.substring(0, 5) : '' // Convert HH:MM:SS to HH:MM, or empty to use default
  }))
  showModal.value = true
}

const closeModal = () => {
  showModal.value = false
  editingSchedule.value = null
}

const addOffset = () => {
  scheduleForm.offsets.push({ days: 1, template_type: 'before_due', send_time: '' })
}

const removeOffset = (index) => {
  scheduleForm.offsets.splice(index, 1)
}

const saveSchedule = async () => {
  isSaving.value = true
  try {
    // Convert from UI format (days + type + time) to backend format (day_offset + time)
    const backendData = {
      name: scheduleForm.name,
      description: scheduleForm.description,
      is_active: scheduleForm.is_active,
      default_send_time: scheduleForm.default_send_time + ':00', // Convert HH:MM to HH:MM:SS
      skip_weekends: scheduleForm.skip_weekends,
      offsets: scheduleForm.offsets.map(o => {
        let dayOffset
        if (o.template_type === 'before_due') {
          dayOffset = -Math.abs(o.days || 0)
        } else if (o.template_type === 'on_due') {
          dayOffset = 0
        } else { // overdue
          dayOffset = Math.abs(o.days || 0)
        }
        return {
          day_offset: dayOffset,
          template_type: o.template_type,
          send_time: o.send_time ? (o.send_time + ':00') : null // Convert HH:MM to HH:MM:SS, or null to use default
        }
      })
    }
    
    if (editingSchedule.value) {
      // Update existing schedule
      await reminderScheduleStore.updateSchedule(
        editingSchedule.value.id,
        backendData
      )
      
      // Sync with store
      schedules.value = reminderScheduleStore.schedules
      
      notificationStore.success('Schedule updated successfully!')
    } else {
      // Create new schedule
      await reminderScheduleStore.createSchedule(backendData)
      
      // Sync with store (store already adds the new schedule)
      schedules.value = reminderScheduleStore.schedules
      
      notificationStore.success('Schedule created successfully!')
    }
    
    closeModal()
  } catch (error) {
    console.error('Failed to save schedule:', error)
    const errorMessage = error.response?.data?.message || 'Failed to save schedule'
    notificationStore.error(errorMessage)
  } finally {
    isSaving.value = false
  }
}

const deleteSchedule = async (scheduleId) => {
  const confirmed = await notificationStore.confirm({
    title: 'Delete Schedule',
    message: 'Are you sure you want to delete this schedule?',
    description: 'This action cannot be undone.',
    variant: 'danger',
    confirmText: 'Delete',
    cancelText: 'Cancel'
  })
  
  if (confirmed) {
    try {
      await reminderScheduleStore.deleteSchedule(scheduleId)
      schedules.value = schedules.value.filter(s => s.id !== scheduleId)
      notificationStore.success('Schedule deleted successfully!')
    } catch (error) {
      console.error('Failed to delete schedule:', error)
      const errorMessage = error.response?.data?.message || 'Failed to delete schedule'
      notificationStore.error(errorMessage)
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
    notificationStore.error('Failed to load reminder schedules. Please try again.')
  } finally {
    isLoading.value = false
  }
})
</script>
