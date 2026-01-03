<template>
  <div class="bg-white dark:bg-dark-800 shadow-soft rounded-xl overflow-hidden">
    <!-- Table Wrapper -->
    <div class="overflow-x-auto">
      <table v-if="!loading && items.length > 0" class="w-full">
        <!-- Table Header -->
        <thead>
          <tr class="border-b border-neutral-200 dark:border-dark-700 bg-neutral-50 dark:bg-dark-900/50">
            <th
              v-for="column in columns"
              :key="column.key"
              :style="{ width: column.width }"
              :class="getHeaderCellClasses(column)"
              @click="handleSort(column)"
            >
              <div class="flex items-center gap-2">
                <span>{{ column.label }}</span>
                <component
                  v-if="column.sortable"
                  :is="'svg'"
                  class="w-4 h-4 text-neutral-400 dark:text-neutral-500 transition-transform"
                  :class="{
                    'rotate-180': sortKey === column.key && sortDirection === 'desc',
                    'opacity-100': sortKey === column.key,
                    'opacity-50 hover:opacity-75': sortKey !== column.key
                  }"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4" />
                </component>
              </div>
            </th>
            <th v-if="$slots.actions" class="px-6 py-3 text-left text-xs font-semibold text-neutral-600 dark:text-neutral-400 uppercase tracking-wider w-24">
              Actions
            </th>
          </tr>
        </thead>

        <!-- Table Body -->
        <tbody>
          <!-- Custom Row Slot -->
          <template v-if="$slots.row">
            <tr
              v-for="(item, index) in items"
              :key="getRowKey(item, index)"
              :class="getRowClasses(index)"
              class="border-b border-neutral-200 dark:border-dark-700 transition-colors duration-150"
            >
              <slot name="row" :item="item" :index="index" />
              <td v-if="$slots.actions" class="px-6 py-4 whitespace-nowrap">
                <slot name="actions" :item="item" />
              </td>
            </tr>
          </template>

          <!-- Default Row Template -->
          <template v-else>
            <tr
              v-for="(item, index) in items"
              :key="getRowKey(item, index)"
              :class="getRowClasses(index)"
              class="border-b border-neutral-200 dark:border-dark-700 transition-colors duration-150"
            >
              <td
                v-for="column in columns"
                :key="`${getRowKey(item, index)}-${column.key}`"
                :style="{ width: column.width }"
                :class="getCellClasses(column)"
              >
                <slot :name="`cell(${column.key})`" :item="item" :column="column">
                  {{ getCellValue(item, column.key) }}
                </slot>
              </td>
              <td v-if="$slots.actions" class="px-6 py-4 whitespace-nowrap">
                <slot name="actions" :item="item" />
              </td>
            </tr>
          </template>
        </tbody>
      </table>

      <!-- Loading State -->
      <table v-if="loading && items.length === 0" class="w-full">
        <thead>
          <tr class="border-b border-neutral-200 dark:border-dark-700 bg-neutral-50 dark:bg-dark-900/50">
            <th
              v-for="column in columns"
              :key="column.key"
              :style="{ width: column.width }"
              class="px-6 py-3 text-left text-xs font-semibold text-neutral-600 dark:text-neutral-400 uppercase tracking-wider"
            >
              <Skeleton height="1rem" width="60%" />
            </th>
            <th v-if="$slots.actions" class="px-6 py-3 text-left text-xs font-semibold text-neutral-600 dark:text-neutral-400 uppercase tracking-wider w-24">
              <Skeleton height="1rem" width="40%" />
            </th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="i in 5" :key="`skeleton-${i}`" class="border-b border-neutral-200 dark:border-dark-700">
            <td
              v-for="column in columns"
              :key="`skeleton-${i}-${column.key}`"
              :style="{ width: column.width }"
              class="px-6 py-4"
            >
              <Skeleton height="1rem" :width="`${Math.random() * 40 + 50}%`" />
            </td>
            <td v-if="$slots.actions" class="px-6 py-4 whitespace-nowrap">
              <Skeleton height="1rem" width="70%" />
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Empty State -->
    <div v-if="!loading && items.length === 0" class="px-6 py-12 text-center">
      <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-neutral-100 to-neutral-200 dark:from-dark-700 dark:to-dark-600 rounded-2xl mb-4">
        <svg class="w-8 h-8 text-neutral-400 dark:text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
      </div>
      <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">{{ emptyText }}</p>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import Skeleton from './Skeleton.vue'

const props = defineProps({
  /**
   * Array of column definitions
   * @type {Array<{ key: string, label: string, sortable?: boolean, width?: string, align?: 'left' | 'center' | 'right' }>}
   */
  columns: {
    type: Array,
    required: true,
    validator: (value) => {
      return Array.isArray(value) && value.every(col => col.key && col.label)
    }
  },

  /**
   * Array of data items to display in the table
   */
  items: {
    type: Array,
    default: () => []
  },

  /**
   * Whether the table is in loading state
   */
  loading: {
    type: Boolean,
    default: false
  },

  /**
   * Text to display when there are no items
   */
  emptyText: {
    type: String,
    default: 'No items found'
  },

  /**
   * Whether rows should have hover effect
   */
  hoverable: {
    type: Boolean,
    default: true
  },

  /**
   * Whether to alternate row background colors
   */
  striped: {
    type: Boolean,
    default: false
  },

  /**
   * Function to get a unique key for each row (default: use index)
   */
  rowKey: {
    type: Function,
    default: (item, index) => index
  }
})

const emit = defineEmits(['sort'])

// Sorting state
const sortKey = ref(null)
const sortDirection = ref('asc')

/**
 * Get classes for header cell based on column configuration
 */
const getHeaderCellClasses = (column) => {
  const classes = ['px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider']
  classes.push('text-neutral-600 dark:text-neutral-400')

  if (column.sortable) {
    classes.push('cursor-pointer hover:bg-neutral-100 dark:hover:bg-dark-800 transition-colors')
  }

  const alignMap = {
    left: 'text-left',
    center: 'text-center',
    right: 'text-right'
  }

  if (column.align && alignMap[column.align]) {
    classes.push(alignMap[column.align])
  }

  return classes.join(' ')
}

/**
 * Get classes for data cells
 */
const getCellClasses = (column) => {
  const classes = ['px-6 py-4']

  const alignMap = {
    left: 'text-left',
    center: 'text-center',
    right: 'text-right'
  }

  if (column.align && alignMap[column.align]) {
    classes.push(alignMap[column.align])
  }

  return classes.join(' ')
}

/**
 * Get classes for table rows
 */
const getRowClasses = (index) => {
  const classes = []

  if (props.hoverable) {
    classes.push('hover:bg-neutral-50 dark:hover:bg-dark-700/50')
  }

  if (props.striped && index % 2 !== 0) {
    classes.push('bg-neutral-50 dark:bg-dark-800/30')
  }

  return classes.join(' ')
}

/**
 * Get the value of a cell using dot notation
 */
const getCellValue = (item, key) => {
  return key.split('.').reduce((obj, path) => obj?.[path], item)
}

/**
 * Get a unique key for each row
 */
const getRowKey = (item, index) => {
  return props.rowKey(item, index)
}

/**
 * Handle column sorting
 */
const handleSort = (column) => {
  if (!column.sortable) return

  // Toggle direction if same column, otherwise set to ascending
  if (sortKey.value === column.key) {
    sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc'
  } else {
    sortKey.value = column.key
    sortDirection.value = 'asc'
  }

  // Emit sort event to parent
  emit('sort', {
    key: sortKey.value,
    direction: sortDirection.value
  })
}
</script>

<style scoped>
/* Smooth transitions for interactive elements */
table {
  @apply transition-all duration-200;
}

/* Ensure proper table layout */
table {
  @apply border-collapse w-full;
}

/* Header styling */
thead tr {
  @apply sticky top-0 z-10;
}

/* Body rows animation */
tbody tr {
  @apply animate-fade-in-up;
}
</style>
