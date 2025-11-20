<template>
  <div class="text-center mb-8">
    <div class="inline-flex items-center justify-center w-20 h-20 bg-green-100 rounded-full mb-4">
      <svg
        class="w-10 h-10 text-green-600"
        fill="none"
        stroke="currentColor"
        viewBox="0 0 24 24"
      >
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M5 13l4 4L19 7"
        ></path>
      </svg>
    </div>
    <h1 class="text-4xl font-bold text-gray-900 mb-2">
      Payment Successful! 🎉
    </h1>
    <p class="text-xl text-gray-600">
      Welcome to {{ subscription?.plan?.name }}
    </p>
  </div>
</template>

<script setup>
defineProps({
  subscription: {
    type: Object,
    default: null
  }
})
</script>
