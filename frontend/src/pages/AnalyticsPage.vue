<template>
  <div class="min-h-screen bg-white p-8">
    <!-- Header -->
    <div class="mb-8">
      <h1 class="text-4xl font-bold text-black mb-2">Laporan & Analitik</h1>
      <p class="text-2xl text-gray-600">Prediksi Stok dan Laporan Harian</p>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="text-center py-12">
      <p class="text-2xl text-gray-600">Memuat data...</p>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-lg">
      <p class="text-2xl font-semibold">Error</p>
      <p class="text-xl mt-2">{{ error }}</p>
    </div>

    <!-- Tabel Prediksi Stok -->
    <div v-else class="bg-white rounded-lg shadow-lg overflow-hidden">
      <div class="bg-yellow-400 px-6 py-4">
        <h2 class="text-3xl font-bold text-black">📊 Prediksi Stok Barang</h2>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-100">
            <tr>
              <th class="px-6 py-4 text-left text-2xl font-semibold text-black">Nama Produk</th>
              <th class="px-6 py-4 text-center text-2xl font-semibold text-black">Stok Saat Ini</th>
              <th class="px-6 py-4 text-center text-2xl font-semibold text-black">Rata-rata Penjualan/Hari</th>
              <th class="px-6 py-4 text-center text-2xl font-semibold text-black">Estimasi Sisa Hari</th>
              <th class="px-6 py-4 text-center text-2xl font-semibold text-black">Status</th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="item in stockPredictions"
              :key="item.product_id"
              :class="item.is_critical ? 'bg-red-50' : 'hover:bg-gray-50'"
              class="border-b border-gray-200"
            >
              <td class="px-6 py-4 text-2xl text-black font-medium">
                {{ item.product_name }}
              </td>
              <td class="px-6 py-4 text-center text-2xl text-black">
                {{ item.current_stock }}
              </td>
              <td class="px-6 py-4 text-center text-2xl text-black">
                {{ item.daily_sales_average }}
              </td>
              <td class="px-6 py-4 text-center text-2xl text-black font-semibold">
                {{ item.estimated_remaining_days }}
              </td>
              <td class="px-6 py-4 text-center">
                <span
                  v-if="item.is_critical"
                  class="inline-flex items-center px-4 py-2 rounded-full text-xl font-bold bg-red-600 text-white"
                >
                  ⚠️ KRITIS
                </span>
                <span
                  v-else
                  class="inline-flex items-center px-4 py-2 rounded-full text-xl font-semibold bg-green-100 text-green-800"
                >
                  ✓ Aman
                </span>
              </td>
            </tr>
          </tbody>
        </table>

        <!-- Empty State -->
        <div v-if="stockPredictions.length === 0" class="text-center py-12">
          <p class="text-2xl text-gray-600">Tidak ada data produk</p>
        </div>
      </div>
    </div>

    <!-- Laporan Harian -->
    <div v-if="!loading && !error && dailyReport" class="mt-8 bg-white rounded-lg shadow-lg overflow-hidden">
      <div class="bg-yellow-400 px-6 py-4">
        <h2 class="text-3xl font-bold text-black">📋 Laporan Harian</h2>
      </div>
      <div class="px-6 py-5 grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="text-center">
          <p class="text-2xl text-gray-600 mb-1">Total Transaksi</p>
          <p class="text-3xl font-bold text-black">{{ dailyReport.total_transactions ?? 0 }}</p>
        </div>
        <div class="text-center">
          <p class="text-2xl text-gray-600 mb-1">Omset Hari Ini</p>
          <p class="text-3xl font-bold text-black">{{ formatRupiah(dailyReport.total_revenue ?? 0) }}</p>
        </div>
        <div class="text-center">
          <p class="text-2xl text-gray-600 mb-1">Profit Hari Ini</p>
          <p class="text-3xl font-bold text-green-600">{{ formatRupiah(dailyReport.total_profit ?? 0) }}</p>
        </div>
      </div>
    </div>

    <!-- Tombol Refresh -->
    <div class="mt-8 text-center">
      <button
        @click="loadData"
        :disabled="loading"
        class="bg-yellow-400 hover:bg-yellow-500 text-black font-bold text-2xl px-8 py-4 rounded-lg shadow-lg disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
      >
        🔄 Refresh Data
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/authStore.js'
import api from '@/services/api.js'

const router = useRouter()
const authStore = useAuthStore()

// State
const stockPredictions = ref([])
const dailyReport = ref(null)
const loading = ref(false)
const error = ref(null)

/**
 * Muat data prediksi stok dan laporan harian dari API.
 */
async function loadData() {
  loading.value = true
  error.value = null

  try {
    const [prediksiRes, laporanRes] = await Promise.all([
      api.get('/analytics/stock-prediction'),
      api.get('/analytics/daily-report'),
    ])
    stockPredictions.value = prediksiRes.data.data || []
    dailyReport.value = laporanRes.data.data || null
  } catch (err) {
    console.error('Error loading analytics:', err)
    error.value = err.response?.data?.message || 'Gagal memuat data analitik'
  } finally {
    loading.value = false
  }
}

function formatRupiah(value) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
  }).format(value)
}

// Lifecycle: muat data saat komponen dimuat
onMounted(() => {
  // Cek akses Owner only
  if (!authStore.isOwner) {
    router.push('/dashboard')
    return
  }

  loadData()
})
</script>
