<template>
  <div class="w-full h-full">
    <Doughnut :data="chartData" :options="chartOptions" />
  </div>
</template>

<script setup>
import { computed, watch } from 'vue'
import { Doughnut } from 'vue-chartjs'
import {
  Chart as ChartJS,
  ArcElement,
  Tooltip,
  Legend
} from 'chart.js'
import { getDonutOptions } from '@/utils/chartConfig'
import { useDarkMode } from '@/composables/useDarkMode'

ChartJS.register(ArcElement, Tooltip, Legend)

const props = defineProps({
  data: {
    type: Object,
    required: true
  },
  options: {
    type: Object,
    default: () => ({})
  }
})

const { isDark } = useDarkMode()

const chartData = computed(() => props.data)

const chartOptions = computed(() => {
  const defaultOptions = getDonutOptions(isDark.value)
  return {
    ...defaultOptions,
    ...props.options,
    plugins: {
      ...defaultOptions.plugins,
      ...props.options.plugins,
    }
  }
})
</script>

