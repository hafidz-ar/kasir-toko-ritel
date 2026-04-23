<template>
  <div class="min-h-screen bg-white p-6">
    <h1 class="text-3xl font-bold text-black mb-6">Kasir</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <!-- ── Kolom Kiri: Scan & Keranjang ── -->
      <div class="space-y-6">

        <!-- Pencarian Produk (Teks + Suara) -->
        <div class="bg-gray-50 rounded-2xl p-4 border border-gray-200">
          <p class="text-2xl font-bold text-black mb-3">Cari Produk</p>
          <div class="flex items-center gap-3">
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Ketik nama produk..."
              class="flex-1 text-2xl p-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-yellow-400"
              @input="onSearchInput"
              @keyup.enter="onSearchEnter"
            />
            <VoiceSearchButton @search="onVoiceSearch" />
          </div>

          <!-- Hasil pencarian -->
          <div v-if="searchResults.length > 0" class="mt-3 space-y-2">
            <button
              v-for="product in searchResults"
              :key="product.id"
              @click="onProductSelected(product)"
              class="w-full text-left bg-white rounded-xl p-3 border border-gray-200 hover:border-yellow-400 hover:bg-yellow-50 transition"
            >
              <p class="text-2xl font-semibold text-black">{{ product.name }}</p>
              <p class="text-xl text-gray-500">{{ product.size }} · Rp {{ formatRupiah(product.selling_price) }}</p>
            </button>
          </div>
          <p v-if="searchQuery && searchResults.length === 0 && !searchLoading" class="text-xl text-gray-400 mt-2">
            Produk tidak ditemukan.
          </p>
        </div>

        <!-- Barcode Scanner -->
        <div class="bg-gray-50 rounded-2xl p-4 border border-gray-200">
          <p class="text-2xl font-bold text-black mb-3">Scan Barcode</p>
          <BarcodeScanner @barcode-detected="onBarcodeDetected" />
          <p v-if="barcodeError" class="text-2xl text-red-600 mt-2 font-semibold">
            ⚠ {{ barcodeError }}
          </p>
        </div>

        <!-- Keranjang Belanja -->
        <div class="bg-gray-50 rounded-2xl p-4 border border-gray-200">
          <p class="text-2xl font-bold text-black mb-3">Keranjang</p>

          <div v-if="cart.length === 0" class="text-2xl text-gray-400 py-4 text-center">
            Keranjang kosong
          </div>

          <div v-else class="space-y-3">
            <div
              v-for="(item, idx) in cart"
              :key="idx"
              class="flex items-center gap-3 bg-white rounded-xl p-3 border border-gray-200"
            >
              <div class="flex-1">
                <p class="text-2xl font-semibold text-black">{{ item.product.name }}</p>
                <p class="text-xl text-gray-500">{{ item.product.size }}</p>

                <!-- Input harga jual -->
                <div class="flex items-center gap-2 mt-1">
                  <span class="text-xl text-gray-600">Rp</span>
                  <input
                    v-model.number="item.selling_price"
                    type="number"
                    min="0"
                    class="text-2xl w-36 p-2 border-2 rounded-lg focus:outline-none"
                    :class="item.selling_price < item.product.min_price
                      ? 'border-red-500 bg-red-50'
                      : 'border-gray-300 focus:border-yellow-400'"
                    @input="recalculate"
                  />
                  <span class="text-xl text-gray-500">/ {{ item.product.unit }}</span>
                </div>

                <!-- Peringatan min_price -->
                <p
                  v-if="item.selling_price < item.product.min_price"
                  class="text-xl text-red-600 font-semibold mt-1"
                >
                  ⚠ Harga minimum: Rp {{ formatRupiah(item.product.min_price) }}
                </p>
              </div>

              <!-- Qty -->
              <div class="flex items-center gap-2">
                <button
                  @click="changeQty(idx, -1)"
                  class="w-10 h-10 text-2xl font-bold bg-gray-200 rounded-lg hover:bg-gray-300"
                >−</button>
                <input
                  v-model.number="item.quantity"
                  type="number"
                  min="1"
                  :max="item.product.stock"
                  class="text-2xl font-bold w-16 text-center p-1 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-yellow-400"
                  @change="onQtyInput(idx)"
                />
                <button
                  @click="changeQty(idx, 1)"
                  class="w-10 h-10 text-2xl font-bold bg-gray-200 rounded-lg hover:bg-gray-300"
                >+</button>
              </div>
              <!-- Peringatan stok -->
              <p v-if="item.quantity > item.product.stock" class="text-xl text-red-600 font-semibold mt-1">
                ⚠ Stok: {{ item.product.stock }}
              </p>

              <!-- Hapus item -->
              <button
                @click="removeItem(idx)"
                class="text-2xl text-red-500 hover:text-red-700 font-bold px-2"
              >✕</button>
            </div>
          </div>
        </div>
      </div>

      <!-- ── Kolom Kanan: Pelanggan, Diskon, Ringkasan ── -->
      <div class="space-y-6">

        <!-- Pilih Pelanggan -->
        <CustomerDropdown
          v-model="selectedCustomerId"
          @customer-selected="onCustomerSelected"
        />

        <!-- Panel Diskon -->
        <QuickDiscountPanel
          :subtotal="subtotal"
          @discount-applied="onDiscountApplied"
        />

        <!-- Ringkasan Pembayaran -->
        <div class="bg-gray-50 rounded-2xl p-4 border border-gray-200 space-y-3">
          <p class="text-2xl font-bold text-black">Ringkasan</p>

          <div class="flex justify-between text-2xl">
            <span class="text-gray-600">Subtotal</span>
            <span class="font-semibold">Rp {{ formatRupiah(subtotal) }}</span>
          </div>
          <div class="flex justify-between text-2xl">
            <span class="text-gray-600">Diskon</span>
            <span class="font-semibold text-green-600">− Rp {{ formatRupiah(discountAmount) }}</span>
          </div>
          <div class="flex justify-between text-2xl border-t-2 border-gray-300 pt-3">
            <span class="font-bold text-black">Total</span>
            <span class="font-bold text-black text-3xl">Rp {{ formatRupiah(finalAmount) }}</span>
          </div>
        </div>

        <!-- Catatan -->
        <div>
          <label class="block text-2xl font-bold text-black mb-2">Catatan (opsional)</label>
          <textarea
            v-model="notes"
            rows="2"
            class="text-2xl w-full p-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-yellow-400"
            placeholder="Catatan transaksi..."
          />
        </div>

        <!-- Tombol Selesaikan Pembayaran -->
        <button
          @click="selesaikanPembayaran"
          :disabled="!canCheckout || loading"
          class="w-full py-5 text-3xl font-bold rounded-2xl transition"
          :class="canCheckout && !loading
            ? 'text-black hover:opacity-90'
            : 'bg-gray-300 text-gray-500 cursor-not-allowed'"
          :style="canCheckout && !loading ? 'background-color: #FBBF24;' : ''"
        >
          <span v-if="loading">Memproses...</span>
          <span v-else>✓ Selesaikan Pembayaran</span>
        </button>

        <!-- Peringatan harga di bawah minimum -->
        <p v-if="hasPriceBelowMin" class="text-2xl text-red-600 font-bold text-center">
          ⚠ Ada item dengan harga di bawah harga minimum. Perbaiki sebelum melanjutkan.
        </p>

        <!-- Pesan sukses/error -->
        <p v-if="successMsg" class="text-2xl text-green-600 font-semibold text-center">
          {{ successMsg }}
        </p>
        <p v-if="errorMsg" class="text-2xl text-red-600 font-semibold text-center">
          {{ errorMsg }}
        </p>
      </div>
    </div>

    <!-- Visual Verification Modal -->
    <VisualVerificationModal
      v-model="showVerificationModal"
      :product="scannedProduct"
      @confirm="addToCart"
    />
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import api from '@/services/api.js'
import { showToast } from '@/composables/useToast.js'
import BarcodeScanner from '@/components/BarcodeScanner.vue'
import VisualVerificationModal from '@/components/VisualVerificationModal.vue'
import CustomerDropdown from '@/components/CustomerDropdown.vue'
import QuickDiscountPanel from '@/components/QuickDiscountPanel.vue'
import VoiceSearchButton from '@/components/VoiceSearchButton.vue'

// State
const cart = ref([])
const selectedCustomerId = ref('')
const discountAmount = ref(0)
const notes = ref('')
const loading = ref(false)
const barcodeError = ref('')
const successMsg = ref('')
const errorMsg = ref('')

// Pencarian produk
const searchQuery = ref('')
const searchResults = ref([])
const searchLoading = ref(false)
let searchTimeout = null

async function onSearchInput() {
  clearTimeout(searchTimeout)
  if (!searchQuery.value.trim()) {
    searchResults.value = []
    return
  }
  searchTimeout = setTimeout(() => doSearch(searchQuery.value.trim()), 300)
}

function onSearchEnter() {
  if (searchQuery.value.trim()) doSearch(searchQuery.value.trim())
}

async function onVoiceSearch(text) {
  searchQuery.value = text
  await doSearch(text)
}

async function doSearch(query) {
  searchLoading.value = true
  try {
    const res = await api.get('/products', { params: { search: query } })
    searchResults.value = res.data.data ?? res.data ?? []
  } catch {
    searchResults.value = []
  } finally {
    searchLoading.value = false
  }
}

function onProductSelected(product) {
  scannedProduct.value = product
  showVerificationModal.value = true
  searchQuery.value = ''
  searchResults.value = []
}

// Modal verifikasi
const showVerificationModal = ref(false)
const scannedProduct = ref(null)

// Computed
const subtotal = computed(() =>
  cart.value.reduce((sum, item) => sum + item.selling_price * item.quantity, 0)
)

const finalAmount = computed(() =>
  Math.max(0, subtotal.value - discountAmount.value)
)

const hasPriceBelowMin = computed(() =>
  cart.value.some(item => item.selling_price < item.product.min_price)
)

const hasExceedStock = computed(() =>
  cart.value.some(item => item.quantity > item.product.stock)
)

const canCheckout = computed(() =>
  cart.value.length > 0 && !hasPriceBelowMin.value && !hasExceedStock.value
)

// Barcode scan
async function onBarcodeDetected(code) {
  barcodeError.value = ''
  try {
    const res = await api.get(`/products/barcode/${code}`)
    scannedProduct.value = res.data.data
    showVerificationModal.value = true
  } catch (err) {
    if (err.response?.status === 404) {
      barcodeError.value = `Produk dengan barcode "${code}" tidak ditemukan.`
    } else {
      barcodeError.value = 'Gagal mencari produk. Coba lagi.'
    }
  }
}

// Tambah ke keranjang setelah verifikasi
function addToCart(qty = 1) {
  if (!scannedProduct.value) return
  const existing = cart.value.find(i => i.product.id === scannedProduct.value.id)
  if (existing) {
    const newQty = existing.quantity + qty
    existing.quantity = Math.min(newQty, scannedProduct.value.stock)
  } else {
    cart.value.push({
      product: scannedProduct.value,
      quantity: Math.min(qty, scannedProduct.value.stock),
      selling_price: scannedProduct.value.selling_price,
    })
  }
  showVerificationModal.value = false
  scannedProduct.value = null
  recalculate()
}

function changeQty(idx, delta) {
  const item = cart.value[idx]
  item.quantity = Math.min(Math.max(1, item.quantity + delta), item.product.stock)
  recalculate()
}

function onQtyInput(idx) {
  const item = cart.value[idx]
  if (!item.quantity || item.quantity < 1) item.quantity = 1
  if (item.quantity > item.product.stock) item.quantity = item.product.stock
  recalculate()
}

function removeItem(idx) {
  cart.value.splice(idx, 1)
  recalculate()
}

function recalculate() {
  // subtotal is computed, nothing extra needed
}

function onDiscountApplied({ amount }) {
  discountAmount.value = Math.min(amount, subtotal.value)
}

function onCustomerSelected() {
  // lastPriceInfo ditampilkan di CustomerDropdown
}

function formatRupiah(value) {
  return Number(value).toLocaleString('id-ID')
}

async function selesaikanPembayaran() {
  if (!canCheckout.value) return
  loading.value = true
  successMsg.value = ''
  errorMsg.value = ''

  try {
    const payload = {
      customer_id: selectedCustomerId.value || null,
      discount_amount: discountAmount.value,
      notes: notes.value || null,
      items: cart.value.map(item => ({
        product_id: item.product.id,
        quantity: item.quantity,
        selling_price: item.selling_price,
      })),
    }

    await api.post('/transactions', payload)

    showToast('Transaksi berhasil disimpan!', 'success')
    successMsg.value = 'Transaksi berhasil disimpan!'
    cart.value = []
    selectedCustomerId.value = ''
    discountAmount.value = 0
    notes.value = ''
  } catch (err) {
    if (err.response?.status === 422) {
      const errors = err.response.data.errors ?? {}
      const firstError = Object.values(errors).flat()[0]
      errorMsg.value = firstError ?? 'Validasi gagal.'
    } else {
      errorMsg.value = 'Gagal menyimpan transaksi. Coba lagi.'
    }
  } finally {
    loading.value = false
  }
}
</script>
