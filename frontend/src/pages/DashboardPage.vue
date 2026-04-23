<template>
  <div class="min-h-screen bg-white text-black px-6 py-8">

    <!-- Header: info user + tombol logout -->
    <div class="flex items-center justify-between flex-wrap gap-4 mb-10">
      <div>
        <h1 class="text-3xl font-bold text-black">Selamat Datang 👋</h1>
        <p class="text-2xl text-gray-700 mt-1">
          {{ authStore.user?.name ?? 'Pengguna' }}
          <span class="ml-2 inline-block bg-yellow-400 text-black text-2xl font-semibold px-3 py-1 rounded-full capitalize">
            {{ authStore.user?.role === 'owner' ? 'Pemilik' : 'Karyawan' }}
          </span>
        </p>
      </div>

      <button
        @click="handleLogout"
        class="flex items-center gap-2 text-2xl font-semibold px-6 py-3 rounded-xl bg-gray-100 hover:bg-gray-200 active:bg-gray-300 transition-colors border-2 border-gray-300"
        aria-label="Keluar dari aplikasi"
      >
        <!-- Ikon logout -->
        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1" />
        </svg>
        Keluar
      </button>
    </div>

    <!-- Pesan error akses ditolak -->
    <div
      v-if="accessDenied"
      class="mb-8 p-4 bg-red-100 border-2 border-red-400 rounded-xl text-2xl text-red-800 font-semibold"
      role="alert"
    >
      ⚠️ Akses ditolak. Anda tidak memiliki izin untuk halaman tersebut.
    </div>

    <!-- Grid ubin navigasi -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

      <!-- Ubin: Jualan -->
      <button
        @click="router.push('/pos')"
        class="flex flex-col items-center justify-center gap-4 bg-yellow-400 hover:bg-yellow-300 active:bg-yellow-500 text-black rounded-2xl p-10 shadow-md transition-colors border-2 border-yellow-500 min-h-[200px]"
        aria-label="Buka halaman Jualan"
      >
        <!-- Ikon keranjang belanja -->
        <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
        <span class="text-3xl font-bold">Jualan</span>
        <span class="text-2xl text-gray-800">Proses transaksi penjualan</span>
      </button>

      <!-- Ubin: Cek Stok -->
      <button
        @click="router.push('/inventory')"
        class="flex flex-col items-center justify-center gap-4 bg-yellow-400 hover:bg-yellow-300 active:bg-yellow-500 text-black rounded-2xl p-10 shadow-md transition-colors border-2 border-yellow-500 min-h-[200px]"
        aria-label="Buka halaman Cek Stok"
      >
        <!-- Ikon kotak/inventori -->
        <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
        </svg>
        <span class="text-3xl font-bold">Cek Stok</span>
        <span class="text-2xl text-gray-800">Lihat &amp; kelola inventori</span>
      </button>

      <!-- Ubin: Laporan — hanya Owner -->
      <button
        v-if="authStore.isOwner"
        @click="router.push('/analytics')"
        class="flex flex-col items-center justify-center gap-4 bg-yellow-400 hover:bg-yellow-300 active:bg-yellow-500 text-black rounded-2xl p-10 shadow-md transition-colors border-2 border-yellow-500 min-h-[200px]"
        aria-label="Buka halaman Laporan"
      >
        <!-- Ikon grafik/laporan -->
        <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
        </svg>
        <span class="text-3xl font-bold">Laporan</span>
        <span class="text-2xl text-gray-800">Laporan keuangan &amp; stok</span>
      </button>

    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/authStore.js'

const router = useRouter()
const route = useRoute()
const authStore = useAuthStore()

// Tampilkan pesan jika diarahkan ke sini karena akses ditolak
const accessDenied = computed(() => route.query.error === 'access_denied')

async function handleLogout() {
  await authStore.logout()
  router.push('/login')
}
</script>
