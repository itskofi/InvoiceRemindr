<template>
  <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
    <h3 class="text-lg font-semibold text-blue-900 mb-2">
      Need Help?
    </h3>
    <p class="text-blue-800 mb-4">
      We're here to support you! If you have any questions or need
      assistance, feel free to reach out.
    </p>
    <div class="flex flex-wrap gap-4">
      <router-link
        to="/settings"
        class="inline-flex items-center px-4 py-2 bg-white border border-blue-300 rounded-lg text-blue-700 hover:bg-blue-50 transition-colors"
      >
        Manage Subscription
      </router-link>
      <a
        href="mailto:support@invoiceremindr.com"
        class="inline-flex items-center px-4 py-2 bg-white border border-blue-300 rounded-lg text-blue-700 hover:bg-blue-50 transition-colors"
      >
        Contact Support
      </a>
    </div>
  </div>
</template>

<script setup>
</script>
