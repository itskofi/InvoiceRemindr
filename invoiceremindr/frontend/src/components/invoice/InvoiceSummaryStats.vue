<template>
  <div class="grid grid-cols-1 gap-6 sm:grid-cols-3 mb-6">
    <StatCard
      label="Total Outstanding"
      :value="formatCurrency(stats.totalOutstanding, currency)"
      :icon="icons.totalOutstanding"
      variant="primary"
      layout="horizontal"
      hoverable
      class="animate-fade-in-up"
    />

    <StatCard
      label="Overdue"
      :value="stats.overdueCount"
      :icon="icons.overdue"
      variant="danger"
      layout="horizontal"
      hoverable
      :badge="stats.overdueCount > 0 ? { text: 'Urgent', variant: 'danger', pulse: true } : null"
      animation-delay="animation-delay-100"
    />

    <StatCard
      label="Due This Week"
      :value="stats.dueThisWeek"
      :icon="icons.dueThisWeek"
      variant="warning"
      layout="horizontal"
      hoverable
      animation-delay="animation-delay-200"
    />
  </div>
</template>

<script setup>
import StatCard from '../common/StatCard.vue'

const props = defineProps({
  stats: {
    type: Object,
    required: true,
    validator: (value) => {
      return typeof value.totalOutstanding === 'number' &&
             typeof value.overdueCount === 'number' &&
             typeof value.dueThisWeek === 'number'
    }
  },
  currency: {
    type: String,
    default: 'EUR'
  }
})

const icons = {
  totalOutstanding: 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
  overdue: 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z',
  dueThisWeek: 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'
}

const formatCurrency = (amount, currency) => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: currency
  }).format(amount)
}
</script>
