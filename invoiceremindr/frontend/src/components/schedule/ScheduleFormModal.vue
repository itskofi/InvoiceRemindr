<template>
  <Modal
    :model-value="show"
    @update:model-value="$emit('update:show', $event)"
    :title="isEditing ? 'Edit Reminder Schedule' : 'Create Reminder Schedule'"
    size="lg"
  >
    <form @submit.prevent="handleSubmit" class="space-y-6">
      <!-- Basic Info -->
      <div class="space-y-4">
        <Input
          v-model="formData.name"
          label="Schedule Name"
          placeholder="e.g., Standard Follow-up"
          required
          :error="getFirstError('name')"
        />
        <FormTextarea
          v-model="formData.description"
          label="Description (optional)"
          placeholder="Describe when this schedule should be used"
          :rows="2"
          :error="getFirstError('description')"
        />
      </div>

      <!-- Reminder Offsets -->
      <div class="space-y-3">
        <div class="flex items-center justify-between">
          <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">
            Reminder Schedule
          </label>
          <Button
            @click="addOffset"
            type="button"
            variant="ghost"
            size="sm"
          >
            <template #icon>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
              </svg>
            </template>
            Add Reminder
          </Button>
        </div>

        <div v-if="formData.offsets.length === 0" class="text-center py-8 bg-neutral-50 dark:bg-dark-800 rounded-lg">
          <p class="text-sm text-neutral-600 dark:text-neutral-400 mb-3">
            No reminders configured yet
          </p>
          <Button
            @click="addOffset"
            type="button"
            variant="secondary"
            size="sm"
          >
            <template #icon>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
              </svg>
            </template>
            Add First Reminder
          </Button>
        </div>

        <div v-else class="space-y-3">
          <ScheduleOffsetItem
            v-for="(offset, index) in formData.offsets"
            :key="index"
            :offset="offset"
            :index="index"
            @update="updateOffset(index, $event)"
            @remove="removeOffset(index)"
          />
        </div>

        <p v-if="getFirstError('offsets')" class="text-sm text-danger-600 dark:text-danger-400">
          {{ getFirstError('offsets') }}
        </p>
      </div>

      <!-- Actions -->
      <div class="flex items-center justify-end space-x-3 pt-4 border-t border-neutral-200 dark:border-dark-700">
        <Button
          @click="$emit('update:show', false)"
          type="button"
          variant="ghost"
        >
          Cancel
        </Button>
        <Button
          type="submit"
          variant="secondary"
          :disabled="isSubmitting"
        >
          <template v-if="isSubmitting" #icon>
            <Spinner size="sm" />
          </template>
          {{ isEditing ? 'Update Schedule' : 'Create Schedule' }}
        </Button>
      </div>
    </form>
  </Modal>
</template>

<script setup>
import { ref, watch, computed } from 'vue'
import { useForm } from '@/composables/useForm'
import { useFormValidation } from '@/composables/useFormValidation'
import Modal from '@/components/ui/Modal.vue'
import Input from '@/components/ui/Input.vue'
import FormTextarea from '@/components/ui/FormTextarea.vue'
import Button from '@/components/ui/Button.vue'
import Spinner from '@/components/ui/Spinner.vue'
import ScheduleOffsetItem from './ScheduleOffsetItem.vue'

const props = defineProps({
  show: {
    type: Boolean,
    required: true
  },
  schedule: {
    type: Object,
    default: null
  }
})

const emit = defineEmits(['update:show', 'submit'])

// Form state management
const { formData, setFields, resetForm: resetFormData } = useForm({
  name: '',
  description: '',
  offsets: [],
  is_default: false
})

// Form validation
const { setError, clearAllErrors, getFirstError, hasErrors } = useFormValidation()

// Computed properties
const isEditing = computed(() => !!props.schedule)
const isSubmitting = ref(false)

/**
 * Reset form to initial state and clear errors
 */
const resetForm = () => {
  resetFormData()
  clearAllErrors()
}

/**
 * Populate form with schedule data
 */
const populateForm = (schedule) => {
  if (schedule) {
    setFields({
      name: schedule.name || '',
      description: schedule.description || '',
      offsets: schedule.offsets ? [...schedule.offsets] : [],
      is_default: schedule.is_default || false
    })
  } else {
    resetForm()
  }
}

// Watch for schedule changes to populate form
watch(() => props.schedule, populateForm, { immediate: true })

// Watch for modal close to reset form
watch(() => props.show, (newShow) => {
  if (!newShow && !props.schedule) {
    resetForm()
  }
})

/**
 * Add a new offset to the schedule
 */
const addOffset = () => {
  formData.value.offsets.push({
    days: 0,
    tone: 'friendly'
  })
}

/**
 * Update an existing offset
 */
const updateOffset = (index, updatedOffset) => {
  formData.value.offsets[index] = updatedOffset
}

/**
 * Remove an offset from the schedule
 */
const removeOffset = (index) => {
  formData.value.offsets.splice(index, 1)
}

/**
 * Validate form data
 */
const validate = () => {
  clearAllErrors()

  if (!formData.value.name?.trim()) {
    setError('name', 'Schedule name is required')
  }

  if (formData.value.offsets.length === 0) {
    setError('offsets', 'At least one reminder is required')
  }

  return !hasErrors.value
}

/**
 * Handle form submission
 */
const handleSubmit = async () => {
  if (!validate()) {
    return
  }

  isSubmitting.value = true
  try {
    await emit('submit', {
      ...formData.value,
      id: props.schedule?.id
    })
    resetForm()
  } finally {
    isSubmitting.value = false
  }
}
</script>
