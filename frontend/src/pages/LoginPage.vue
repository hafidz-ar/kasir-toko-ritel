<template>
  <div class="min-h-screen flex items-center justify-center bg-white">
    <div class="w-full max-w-md px-8 py-10 border border-gray-200 rounded-2xl shadow-lg">
      <!-- Judul -->
      <h1 class="text-3xl font-bold text-black text-center mb-2">
        POS Toko Material Ci Ali
      </h1>
      <p class="text-2xl text-gray-600 text-center mb-8">Silakan masuk untuk melanjutkan</p>

      <!-- Pesan error -->
      <div
        v-if="errorMessage"
        class="mb-6 px-4 py-3 bg-red-100 border border-red-400 rounded-lg"
      >
        <p class="text-2xl text-red-700">{{ errorMessage }}</p>
      </div>

      <!-- Form login -->
      <form @submit.prevent="handleLogin" novalidate>
        <!-- Field Email -->
        <div class="mb-6">
          <label for="email" class="block text-2xl font-semibold text-black mb-2">
            Email
          </label>
          <input
            id="email"
            v-model="email"
            type="email"
            autocomplete="email"
            placeholder="contoh@email.com"
            required
            class="w-full border-2 border-gray-300 rounded-xl px-4 py-3 text-2xl text-black focus:outline-none focus:border-yellow-400"
          />
        </div>

        <!-- Field Password -->
        <div class="mb-8">
          <label for="password" class="block text-2xl font-semibold text-black mb-2">
            Kata Sandi
          </label>
          <input
            id="password"
            v-model="password"
            type="password"
            autocomplete="current-password"
            placeholder="Masukkan kata sandi"
            required
            class="w-full border-2 border-gray-300 rounded-xl px-4 py-3 text-2xl text-black focus:outline-none focus:border-yellow-400"
          />
        </div>

        <!-- Tombol Masuk -->
        <button
          type="submit"
          :disabled="isLoading"
          class="w-full bg-yellow-400 hover:bg-yellow-500 disabled:opacity-60 disabled:cursor-not-allowed text-black font-bold text-2xl py-4 rounded-xl transition-colors"
        >
          <span v-if="isLoading">Memproses...</span>
          <span v-else>Masuk</span>
        </button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/authStore.js'

const router = useRouter()
const authStore = useAuthStore()

const email = ref('')
const password = ref('')
const isLoading = ref(false)
const errorMessage = ref('')

async function handleLogin() {
  if (!email.value || !password.value) {
    errorMessage.value = 'Email dan kata sandi wajib diisi.'
    return
  }

  isLoading.value = true
  errorMessage.value = ''

  try {
    await authStore.login(email.value, password.value)
    router.push('/dashboard')
  } catch (err) {
    const status = err.response?.status
    if (status === 401 || status === 422) {
      errorMessage.value = 'Email atau kata sandi salah. Silakan coba lagi.'
    } else {
      errorMessage.value = 'Terjadi kesalahan. Silakan coba beberapa saat lagi.'
    }
  } finally {
    isLoading.value = false
  }
}
</script>
