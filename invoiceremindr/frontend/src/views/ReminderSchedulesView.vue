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
          <Button @click="showPresets = !showPresets" variant="ghost" size="lg">
            <template #icon>
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
              </svg>
            </template>
            Use Preset
          </Button>
          <Button @click="createSchedule" variant="secondary" size="lg">
            <template #icon>
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
              </svg>
            </template>
            New Schedule
          </Button>
        </div>
      </div>

      <!-- Preset Templates -->
      <div v-if="showPresets" class="grid grid-cols-1 gap-4 md:grid-cols-3 animate-fade-in">
        <SchedulePresetCard
          v-for="preset in schedulePresets"
          :key="preset.id"
          :preset="preset"
          @select="createFromPreset"
        />
      </div>

      <!-- Info Box -->
      <ScheduleInfoBanner />

      <!-- Loading State -->
      <Card v-if="isLoading" padding="lg">
        <Spinner size="lg" centered label="Loading schedules..." />
      </Card>

      <!-- Empty State -->
      <EmptyState
        v-else-if="schedules.length === 0"
        icon="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
        title="No reminder schedules"
        description="Get started by creating your first reminder schedule."
        cta-text="New Schedule"
        @cta-click="createSchedule"
      />

      <!-- Schedules List -->
      <div v-else class="space-y-4">
        <ScheduleCard
          v-for="schedule in schedules"
          :key="schedule.id"
          :schedule="schedule"
          @edit="editSchedule"
          @delete="deleteSchedule"
          @set-default="setAsDefault"
        />
      </div>

      <!-- Create/Edit Modal -->
      <ScheduleFormModal
        :show="showModal"
        @update:show="showModal = $event"
        :schedule="editingSchedule"
        @submit="saveSchedule"
      />
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import AppLayout from '@/components/AppLayout.vue'
import Card from '@/components/ui/Card.vue'
import Button from '@/components/ui/Button.vue'
import Spinner from '@/components/ui/Spinner.vue'
import EmptyState from '@/components/common/EmptyState.vue'
import SchedulePresetCard from '@/components/schedule/SchedulePresetCard.vue'
import ScheduleInfoBanner from '@/components/schedule/ScheduleInfoBanner.vue'
import ScheduleCard from '@/components/schedule/ScheduleCard.vue'
import ScheduleFormModal from '@/components/schedule/ScheduleFormModal.vue'
import { useReminderScheduleStore } from '@/stores/reminderSchedules'
import { useNotificationStore } from '@/stores/notifications'

const reminderScheduleStore = useReminderScheduleStore()
const notificationStore = useNotificationStore()

const schedules = ref([])
const isLoading = ref(true)
const showModal = ref(false)
const editingSchedule = ref(null)
const showPresets = ref(false)

const schedulePresets = [
  {
    id: 'gentle',
    name: 'Gentle Approach',
    description: 'Polite reminders with more buffer time. Best for long-term clients.',
    colorClass: 'bg-gradient-to-br from-success-500 to-success-600',
    icon: 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
    offsets: [
      { days: -7, tone: 'friendly' },
      { days: 0, tone: 'friendly' },
      { days: 7, tone: 'professional' }
    ]
  },
  {
    id: 'balanced',
    name: 'Balanced Schedule',
    description: 'Standard reminder cadence. Works for most invoicing scenarios.',
    colorClass: 'bg-gradient-to-br from-primary-500 to-primary-600',
    icon: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
    offsets: [
      { days: -3, tone: 'friendly' },
      { days: 0, tone: 'professional' },
      { days: 3, tone: 'professional' },
      { days: 7, tone: 'urgent' }
    ]
  },
  {
    id: 'firm',
    name: 'Firm Follow-Up',
    description: 'Aggressive reminder schedule. Best for quick payment expectations.',
    colorClass: 'bg-gradient-to-br from-danger-500 to-danger-600',
    icon: 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z',
    offsets: [
      { days: -3, tone: 'professional' },
      { days: 0, tone: 'professional' },
      { days: 1, tone: 'urgent' },
      { days: 3, tone: 'urgent' },
      { days: 7, tone: 'urgent' }
    ]
  }
]

const createFromPreset = (preset) => {
  editingSchedule.value = {
    name: preset.name,
    description: preset.description,
    offsets: preset.offsets.map(offset => ({ ...offset }))
  }
  showModal.value = true
  showPresets.value = false
}

const createSchedule = () => {
  editingSchedule.value = null
  showModal.value = true
}

const editSchedule = (schedule) => {
  // Convert from backend format to UI format for editing
  editingSchedule.value = {
    ...schedule,
    offsets: schedule.offsets.map(o => ({
      days: o.day_offset,
      tone: o.tone || 'friendly'
    }))
  }
  showModal.value = true
}

const saveSchedule = async (formData) => {
  try {
    // Convert from UI format to backend format
    const backendData = {
      name: formData.name,
      description: formData.description,
      is_default: formData.is_default,
      offsets: formData.offsets.map(o => ({
        day_offset: o.days,
        tone: o.tone
      }))
    }

    if (formData.id) {
      await reminderScheduleStore.updateSchedule(formData.id, backendData)
      notificationStore.success('Schedule updated successfully!')
    } else {
      await reminderScheduleStore.createSchedule(backendData)
      notificationStore.success('Schedule created successfully!')
    }

    schedules.value = reminderScheduleStore.schedules
    showModal.value = false
    editingSchedule.value = null
  } catch (error) {
    console.error('Failed to save schedule:', error)
    const errorMessage = error.response?.data?.message || 'Failed to save schedule'
    notificationStore.error(errorMessage)
    throw error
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

const setAsDefault = async (scheduleId) => {
  try {
    await reminderScheduleStore.setDefaultSchedule(scheduleId)
    schedules.value = reminderScheduleStore.schedules
    notificationStore.success('Default schedule updated!')
  } catch (error) {
    console.error('Failed to set default schedule:', error)
    notificationStore.error('Failed to set default schedule')
  }
}

onMounted(async () => {
  isLoading.value = true
  try {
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
