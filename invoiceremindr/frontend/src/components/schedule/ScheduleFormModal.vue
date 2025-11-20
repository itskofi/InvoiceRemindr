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
          :error="errors.name"
        />
        <div>
          <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1.5">
            Description (optional)
          </label>
          <textarea
            v-model="formData.description"
            rows="2"
            class="block w-full px-3 py-2.5 text-sm bg-white dark:bg-dark-700 text-neutral-900 dark:text-neutral-50 border border-neutral-300 dark:border-dark-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-500 resize-none"
            placeholder="Describe when this schedule should be used"
          ></textarea>
        </div>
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

        <p v-if="errors.offsets" class="text-sm text-danger-600 dark:text-danger-400">
          {{ errors.offsets }}
        </p>
      </div>

      <!-- Set as Default -->
      <div class="flex items-center space-x-2">
        <input
          id="is_default"
          v-model="formData.is_default"
          type="checkbox"
          class="w-4 h-4 text-secondary-600 border-neutral-300 dark:border-dark-600 rounded focus:ring-2 focus:ring-secondary-500"
        />
        <label for="is_default" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 cursor-pointer">
          Set as default schedule
        </label>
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
import Modal from '@/components/ui/Modal.vue'
import Input from '@/components/ui/Input.vue'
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

const isEditing = computed(() => !!props.schedule)
const isSubmitting = ref(false)
const errors = ref({})

const formData = ref({
  name: '',
  description: '',
  offsets: [],
  is_default: false
})

const resetForm = () => {
  formData.value = {
    name: '',
    description: '',
    offsets: [],
    is_default: false
  }
  errors.value = {}
}

// Watch for schedule changes to populate form
watch(() => props.schedule, (newSchedule) => {
  if (newSchedule) {
    formData.value = {
      name: newSchedule.name || '',
      description: newSchedule.description || '',
      offsets: newSchedule.offsets ? [...newSchedule.offsets] : [],
      is_default: newSchedule.is_default || false
    }
  } else {
    resetForm()
  }
}, { immediate: true })

// Watch for modal close to reset form
watch(() => props.show, (newShow) => {
  if (!newShow && !props.schedule) {
    resetForm()
  }
})

const addOffset = () => {
  formData.value.offsets.push({
    days: 0,
    tone: 'friendly'
  })
}

const updateOffset = (index, updatedOffset) => {
  formData.value.offsets[index] = updatedOffset
}

const removeOffset = (index) => {
  formData.value.offsets.splice(index, 1)
}

const validate = () => {
  errors.value = {}

  if (!formData.value.name?.trim()) {
    errors.value.name = 'Schedule name is required'
  }

  if (formData.value.offsets.length === 0) {
    errors.value.offsets = 'At least one reminder is required'
  }

  return Object.keys(errors.value).length === 0
}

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
