<template>
  <!-- Container toast — pojok kanan atas, z-index tinggi -->
  <Teleport to="body">
    <div class="fixed top-6 right-6 z-[9999] flex flex-col gap-3 pointer-events-none">
      <TransitionGroup name="toast">
        <div
          v-for="toast in toasts"
          :key="toast.id"
          class="pointer-events-auto flex items-start gap-3 px-5 py-4 rounded-2xl shadow-xl max-w-sm w-full text-2xl font-semibold"
          :class="toastClass(toast.type)"
        >
          <span class="text-2xl flex-shrink-0">{{ toastIcon(toast.type) }}</span>
          <span class="flex-1 leading-snug">{{ toast.message }}</span>
          <button
            @click="removeToast(toast.id)"
            class="flex-shrink-0 text-2xl font-bold opacity-70 hover:opacity-100 transition-opacity"
          >
            ✕
          </button>
        </div>
      </TransitionGroup>
    </div>
  </Teleport>
</template>

<script setup>
import { useToast } from '@/composables/useToast.js'

const { toasts, removeToast } = useToast()

function toastClass(type) {
  switch (type) {
    case 'success': return 'bg-green-500 text-white'
    case 'error':   return 'bg-red-600 text-white'
    case 'warning': return 'bg-yellow-400 text-black'
    default:        return 'bg-gray-800 text-white'
  }
}

function toastIcon(type) {
  switch (type) {
    case 'success': return '✓'
    case 'error':   return '✕'
    case 'warning': return '⚠'
    default:        return 'ℹ'
  }
}
</script>

<style scoped>
.toast-enter-active,
.toast-leave-active {
  transition: all 0.3s ease;
}
.toast-enter-from {
  opacity: 0;
  transform: translateX(100%);
}
.toast-leave-to {
  opacity: 0;
  transform: translateX(100%);
}
</style>
