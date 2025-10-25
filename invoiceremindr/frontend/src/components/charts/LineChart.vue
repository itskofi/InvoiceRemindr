<template>
  <div class="w-full h-full">
    <Line :data="chartData" :options="chartOptions" />
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { Line } from 'vue-chartjs'
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  Title,
  Tooltip,
  Legend,
  Filler
} from 'chart.js'
import { getLineOptions } from '@/utils/chartConfig'
import { useDarkMode } from '@/composables/useDarkMode'

ChartJS.register(
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  Title,
  Tooltip,
  Legend,
  Filler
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
  isCurrency: {
    type: Boolean,
    default: true
  }
})

const { isDark } = useDarkMode()

const chartData = computed(() => props.data)

const chartOptions = computed(() => {
  const defaultOptions = getLineOptions(isDark.value, props.isCurrency)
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

