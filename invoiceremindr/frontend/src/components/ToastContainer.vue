<template>
  <div class="fixed top-4 right-4 z-[60] flex flex-col gap-3 pointer-events-none">
    <TransitionGroup name="toast-list">
      <div
        v-for="toast in toasts"
        :key="toast.id"
        class="pointer-events-auto w-80 sm:w-96"
      >
        <Toast
          :id="toast.id"
          :variant="toast.variant"
          :title="toast.title"
          :message="toast.message"
          :duration="toast.duration"
          :show-progress="toast.showProgress"
          @close="removeToast"
        />
      </div>
    </TransitionGroup>
  </div>
</template>

<script setup>
import { storeToRefs } from 'pinia'
import { useNotificationStore } from '@/stores/notifications'
import Toast from '@/components/ui/Toast.vue'

const notificationStore = useNotificationStore()
const { toasts } = storeToRefs(notificationStore)

const removeToast = (id) => {
  notificationStore.removeToast(id)
}
</script>

<style scoped>
.toast-list-enter-active {
  transition: all 0.3s ease-out;
}

.toast-list-leave-active {
  transition: all 0.2s ease-in;
}

.toast-list-enter-from {
  opacity: 0;
  transform: translateX(100px);
}

.toast-list-leave-to {
  opacity: 0;
  transform: translateX(100px) scale(0.95);
}

.toast-list-move {
  transition: transform 0.3s ease;
}
</style>




