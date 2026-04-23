<template>
  <div class="min-h-screen bg-white text-black">
    <!-- Navigasi global — hanya tampil jika sudah login -->
    <nav v-if="authStore.isAuthenticated" class="bg-white border-b-2 border-gray-200 px-6 py-4">
      <div class="flex items-center justify-between flex-wrap gap-4">
        <!-- Logo / Nama Toko -->
        <span class="text-2xl font-bold text-black">Toko Material Ci Ali</span>

        <!-- Menu navigasi -->
        <div class="flex items-center flex-wrap gap-3">
          <RouterLink
            to="/pos"
            class="text-2xl font-semibold px-4 py-2 rounded-lg hover:bg-yellow-100 transition-colors"
            active-class="bg-yellow-400 text-black"
          >
            Jualan
          </RouterLink>

          <RouterLink
            to="/inventory"
            class="text-2xl font-semibold px-4 py-2 rounded-lg hover:bg-yellow-100 transition-colors"
            active-class="bg-yellow-400 text-black"
          >
            Cek Stok
          </RouterLink>

          <!-- Menu khusus Owner -->
          <template v-if="authStore.isOwner">
            <RouterLink
              to="/analytics"
              class="text-2xl font-semibold px-4 py-2 rounded-lg hover:bg-yellow-100 transition-colors"
              active-class="bg-yellow-400 text-black"
            >
              Laporan Keuangan
            </RouterLink>

            <RouterLink
              to="/approval"
              class="text-2xl font-semibold px-4 py-2 rounded-lg hover:bg-yellow-100 transition-colors"
              active-class="bg-yellow-400 text-black"
            >
              Approval Transaksi
            </RouterLink>
          </template>

          <RouterLink
            to="/dashboard"
            class="text-2xl font-semibold px-4 py-2 rounded-lg hover:bg-yellow-100 transition-colors"
            active-class="bg-yellow-400 text-black"
          >
            Dashboard
          </RouterLink>
        </div>
      </div>
    </nav>

    <!-- Konten halaman -->
    <RouterView />

    <!-- Toast notification global -->
    <ToastNotification />
  </div>
</template>

<script setup>
import { onMounted } from 'vue'
import { RouterView, RouterLink } from 'vue-router'
import { useAuthStore } from '@/stores/authStore.js'
import ToastNotification from '@/components/ToastNotification.vue'

const authStore = useAuthStore()

onMounted(() => {
  authStore.initFromStorage()
})
</script>
