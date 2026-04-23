import axios from 'axios'

/**
 * Instance Axios dengan konfigurasi base URL dan interceptor token Sanctum.
 * Digunakan oleh semua modul untuk komunikasi dengan Laravel API.
 */
const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || 'http://localhost:8000/api',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
})

// Request interceptor: tambahkan token Bearer dari localStorage
api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('auth_token')
    if (token) {
      config.headers.Authorization = `Bearer ${token}`
    }
    return config
  },
  (error) => Promise.reject(error)
)

// Response interceptor: tangani error global
api.interceptors.response.use(
  (response) => response,
  async (error) => {
    const status = error.response?.status

    // Import dinamis untuk menghindari circular dependency
    const { showToast } = await import('@/composables/useToast.js')

    if (status === 401) {
      const { useAuthStore } = await import('@/stores/authStore.js')
      const authStore = useAuthStore()
      authStore.clearAuth()
      // Redirect ke login
      window.location.href = '/login'
    } else if (status === 403) {
      showToast('Akses Ditolak. Fitur ini hanya untuk Owner.', 'error')
      // Redirect ke dashboard setelah toast muncul sebentar
      setTimeout(() => {
        window.location.href = '/dashboard'
      }, 1500)
    } else if (status === 422) {
      // Kumpulkan pesan validasi dari response Laravel
      const errors = error.response?.data?.errors ?? {}
      const messages = Object.values(errors).flat()
      if (messages.length > 0) {
        showToast(messages[0], 'warning')
      } else {
        const msg = error.response?.data?.message
        if (msg) showToast(msg, 'warning')
      }
    } else if (status === 404) {
      // 404 di-pass ke caller — tidak ditangani secara global
    } else if (status >= 500) {
      showToast('Terjadi kesalahan server. Silakan coba lagi.', 'error')
    }

    return Promise.reject(error)
  }
)

export default api
