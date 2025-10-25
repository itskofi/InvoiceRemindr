<template>
  <div class="w-full h-full">
    <Bar :data="chartData" :options="chartOptions" />
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { Bar } from 'vue-chartjs'
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  BarElement,
  Title,
  Tooltip,
  Legend
} from 'chart.js'
import { getBarOptions } from '@/utils/chartConfig'
import { useDarkMode } from '@/composables/useDarkMode'

ChartJS.register(
  CategoryScale,
  LinearScale,
  BarElement,
  Title,
  Tooltip,
  Legend
)

const props = defineProps({
  data: {
    type: Object,
    required: true
  },
  options: {
    type: Object,
    default: () => ({})
  },
  horizontal: {
    type: Boolean,
    default: false
  },
  stacked: {
    type: Boolean,
    default: false
  }
})

const { isDark } = useDarkMode()

const chartData = computed(() => props.data)

const chartOptions = computed(() => {
  const defaultOptions = getBarOptions(isDark.value, props.horizontal, props.stacked)
  return {
    ...defaultOptions,
    ...props.options,
    plugins: {
      ...defaultOptions.plugins,
      ...props.options.plugins,
    },
    scales: {
      ...defaultOptions.scales,
      ...props.options.scales,
    }
  }
})
</script>

