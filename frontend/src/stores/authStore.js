import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '@/services/api.js'

/**
 * Store autentikasi untuk menyimpan token, role, dan data user.
 * Digunakan oleh route guard dan komponen navigasi.
 */
export const useAuthStore = defineStore('auth', () => {
  // State
  const token = ref(null)
  const user = ref(null)

  // Getters
  const isAuthenticated = computed(() => !!token.value)
  const isOwner = computed(() => user.value?.role === 'owner')
  const isEmployee = computed(() => user.value?.role === 'employee')

  /**
   * Restore token + user dari localStorage saat app dimuat.
   */
  function initFromStorage() {
    const storedToken = localStorage.getItem('auth_token')
    const storedUser = localStorage.getItem('auth_user')
    if (storedToken) {
      token.value = storedToken
    }
    if (storedUser) {
      try {
        user.value = JSON.parse(storedUser)
      } catch {
        user.value = null
      }
    }
  }

  /**
   * Login: panggil POST /api/auth/login, simpan token + user.
   */
  async function login(email, password) {
    const response = await api.post('/auth/login', { email, password })
    const { token: authToken, user: userData } = response.data.data
    token.value = authToken
    user.value = userData
    localStorage.setItem('auth_token', authToken)
    localStorage.setItem('auth_user', JSON.stringify(userData))
    return response.data
  }

  /**
   * Logout: panggil POST /api/auth/logout, bersihkan state + localStorage.
   */
  async function logout() {
    try {
      await api.post('/auth/logout')
    } catch {
      // Tetap lanjutkan logout meski request gagal
    } finally {
      token.value = null
      user.value = null
      localStorage.removeItem('auth_token')
      localStorage.removeItem('auth_user')
    }
  }

  /**
   * Bersihkan state auth (dipakai oleh interceptor 401).
   */
  function clearAuth() {
    token.value = null
    user.value = null
    localStorage.removeItem('auth_token')
    localStorage.removeItem('auth_user')
  }

  return {
    token,
    user,
    isAuthenticated,
    isOwner,
    isEmployee,
    initFromStorage,
    login,
    logout,
    clearAuth,
  }
})
