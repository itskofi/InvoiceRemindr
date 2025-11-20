<template>
  <div class="bg-white rounded-lg shadow-lg p-6">
    <h3 class="text-xl font-semibold text-gray-900 mb-4">
      �� Get Started Now
    </h3>
    <p class="text-gray-600 mb-4">
      Here's what you can do next to make the most of your subscription:
    </p>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <router-link
        to="/invoices/new"
        class="flex items-center p-4 border-2 border-gray-200 rounded-lg hover:border-purple-600 hover:bg-purple-50 transition-colors"
      >
        <div
          class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4"
        >
          <svg
            class="w-6 h-6 text-purple-600"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 4v16m8-8H4"
            ></path>
          </svg>
        </div>
        <div>
          <h4 class="font-semibold text-gray-900">Create Invoice</h4>
          <p class="text-sm text-gray-600">Add your first invoice</p>
        </div>
      </router-link>

      <router-link
        to="/import"
        class="flex items-center p-4 border-2 border-gray-200 rounded-lg hover:border-purple-600 hover:bg-purple-50 transition-colors"
      >
        <div
          class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4"
        >
          <svg
            class="w-6 h-6 text-blue-600"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"
            ></path>
          </svg>
        </div>
        <div>
          <h4 class="font-semibold text-gray-900">Import Invoices</h4>
          <p class="text-sm text-gray-600">Upload CSV file</p>
        </div>
      </router-link>

      <router-link
        to="/reminder-schedules"
        class="flex items-center p-4 border-2 border-gray-200 rounded-lg hover:border-purple-600 hover:bg-purple-50 transition-colors"
      >
        <div
          class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4"
        >
          <svg
            class="w-6 h-6 text-green-600"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
            ></path>
          </svg>
        </div>
        <div>
          <h4 class="font-semibold text-gray-900">Set Up Reminders</h4>
          <p class="text-sm text-gray-600">Configure schedules</p>
        </div>
      </router-link>

      <router-link
        to="/dashboard"
        class="flex items-center p-4 border-2 border-gray-200 rounded-lg hover:border-purple-600 hover:bg-purple-50 transition-colors"
      >
        <div
          class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mr-4"
        >
          <svg
            class="w-6 h-6 text-yellow-600"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
            ></path>
          </svg>
        </div>
        <div>
          <h4 class="font-semibold text-gray-900">View Dashboard</h4>
          <p class="text-sm text-gray-600">Track your metrics</p>
        </div>
      </router-link>
    </div>
  </div>
</template>

<script setup>
</script>
