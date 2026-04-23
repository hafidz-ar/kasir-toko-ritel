import { ref } from 'vue'

/**
 * State toast global — digunakan oleh ToastNotification.vue dan api.js interceptor.
 */
const toasts = ref([])
let nextId = 1

/**
 * Tampilkan toast notification.
 * @param {string} message - Pesan yang ditampilkan
 * @param {'success'|'error'|'warning'|'info'} type - Jenis toast
 * @param {number} duration - Durasi tampil dalam ms (default 4000)
 */
export function showToast(message, type = 'info', duration = 4000) {
  const id = nextId++
  toasts.value.push({ id, message, type })
  setTimeout(() => {
    removeToast(id)
  }, duration)
}

export function removeToast(id) {
  const idx = toasts.value.findIndex(t => t.id === id)
  if (idx !== -1) toasts.value.splice(idx, 1)
}

export function useToast() {
  return { toasts, showToast, removeToast }
}
