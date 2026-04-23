<template>
  <div class="min-h-screen bg-white p-6">
    <div class="flex items-center justify-between mb-6 flex-wrap gap-4">
      <h1 class="text-3xl font-bold text-black">Approval Transaksi</h1>
      <p class="text-2xl text-gray-500">{{ tanggalHariIni }}</p>
    </div>

    <!-- Tombol Setujui Semua -->
    <div class="mb-6">
      <button
        @click="setujuiSemua"
        :disabled="transactions.length === 0 || loading"
        class="px-8 py-4 text-2xl font-bold rounded-2xl transition"
        :class="transactions.length > 0 && !loading
          ? 'text-black hover:opacity-90'
          : 'bg-gray-300 text-gray-500 cursor-not-allowed'"
        :style="transactions.length > 0 && !loading ? 'background-color: #FBBF24;' : ''"
      >
        <span v-if="loading">Memproses...</span>
        <span v-else>✓ Setujui Semua ({{ transactions.length }} transaksi)</span>
      </button>
    </div>

    <!-- Pesan sukses/error -->
    <p v-if="successMsg" class="text-2xl text-green-600 font-semibold mb-4">
      {{ successMsg }}
    </p>
    <p v-if="errorMsg" class="text-2xl text-red-600 font-semibold mb-4">
      {{ errorMsg }}
    </p>

    <!-- Loading state -->
    <div v-if="fetching" class="text-2xl text-gray-500 py-8 text-center">
      Memuat data...
    </div>

    <!-- Kosong -->
    <div
      v-else-if="transactions.length === 0"
      class="text-2xl text-gray-400 py-12 text-center"
    >
      Tidak ada transaksi pending hari ini.
    </div>

    <!-- Daftar transaksi -->
    <div v-else class="space-y-4">
      <div
        v-for="trx in transactions"
        :key="trx.id"
        class="bg-gray-50 rounded-2xl p-5 border border-gray-200"
      >
        <!-- Header transaksi -->
        <div class="flex items-start justify-between flex-wrap gap-2 mb-3">
          <div>
            <p class="text-2xl font-bold text-black">
              Transaksi #{{ trx.id }}
            </p>
            <p class="text-xl text-gray-500">
              Kasir: {{ trx.user?.name ?? '—' }}
              <span v-if="trx.customer"> · Pelanggan: {{ trx.customer.name }}</span>
            </p>
            <p class="text-xl text-gray-400">
              {{ formatTanggal(trx.created_at) }}
            </p>
          </div>
          <span class="px-4 py-1 rounded-full text-xl font-bold bg-yellow-100 text-yellow-700">
            Pending
          </span>
        </div>

        <!-- Item-item transaksi -->
        <div class="space-y-1 mb-3">
          <div
            v-for="item in trx.items"
            :key="item.id"
            class="flex justify-between text-2xl"
          >
            <span class="text-gray-700">
              {{ item.product?.name }} × {{ item.quantity }}
            </span>
            <span class="font-semibold">Rp {{ formatRupiah(item.subtotal) }}</span>
          </div>
        </div>

        <!-- Total -->
        <div class="border-t border-gray-200 pt-3 flex justify-between text-2xl font-bold">
          <span>Total</span>
          <span>Rp {{ formatRupiah(trx.final_amount) }}</span>
        </div>

        <p v-if="trx.notes" class="text-xl text-gray-500 mt-2 italic">
          Catatan: {{ trx.notes }}
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '@/services/api.js'
import { showToast } from '@/composables/useToast.js'

const transactions = ref([])
const fetching = ref(false)
const loading = ref(false)
const successMsg = ref('')
const errorMsg = ref('')

const tanggalHariIni = new Date().toLocaleDateString('id-ID', {
  weekday: 'long', year: 'numeric', month: 'long', day: 'numeric',
})

async function fetchPending() {
  fetching.value = true
  try {
    const res = await api.get('/transactions/pending')
    transactions.value = res.data.data ?? []
  } catch {
    errorMsg.value = 'Gagal memuat data transaksi.'
  } finally {
    fetching.value = false
  }
}

async function setujuiSemua() {
  if (transactions.value.length === 0) return
  loading.value = true
  successMsg.value = ''
  errorMsg.value = ''
  try {
    const res = await api.post('/transactions/approve-all')
    const count = res.data.data?.approved_count ?? 0
    const msg = `${count} transaksi berhasil disetujui.`
    successMsg.value = msg
    showToast(msg, 'success')
    transactions.value = []
  } catch {
    errorMsg.value = 'Gagal menyetujui transaksi. Coba lagi.'
  } finally {
    loading.value = false
  }
}

function formatRupiah(value) {
  return Number(value).toLocaleString('id-ID')
}

function formatTanggal(dateStr) {
  return new Date(dateStr).toLocaleString('id-ID', {
    day: 'numeric', month: 'short', year: 'numeric',
    hour: '2-digit', minute: '2-digit',
  })
}

onMounted(fetchPending)
</script>
