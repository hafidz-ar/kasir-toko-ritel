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

          <!-- Card Quantity — muncul setelah produk dipilih dari search -->
          <div
            v-if="selectedSearchProduct"
            class="mt-4 rounded-2xl p-4 border-2 border-yellow-400 space-y-3"
            :style="{ backgroundColor: selectedSearchProduct.color_code ?? '#FEFCE8' }"
          >
            <div class="flex items-start justify-between">
              <div>
                <p class="text-2xl font-bold text-black">{{ selectedSearchProduct.name }}</p>
                <p class="text-xl text-gray-600">{{ selectedSearchProduct.size }}</p>
                <p class="text-xl text-gray-600">
                  Stok: <strong>{{ formatQty(selectedSearchProduct.stock) }} {{ selectedSearchProduct.unit }}</strong>
                </p>
              </div>
              <button @click="selectedSearchProduct = null" class="text-2xl font-bold text-gray-500 hover:text-black px-1">✕</button>
            </div>

            <!-- Preset qty -->
            <div class="flex flex-wrap gap-2">
              <button
                v-for="preset in qtyPresets"
                :key="preset.label"
                @click="searchQty = preset.value"
                :class="[
                  'px-4 py-2 rounded-xl text-xl font-bold border-2 transition',
                  Math.abs(searchQty - preset.value) < 0.0001
                    ? 'bg-yellow-400 text-black border-yellow-500'
                    : 'bg-white text-black border-gray-300 hover:border-yellow-400'
                ]"
              >{{ preset.label }}</button>
            </div>

            <!-- Kontrol qty -->
            <div class="flex items-center gap-3">
              <button
                @click="searchQty = stepDown(searchQty)"
                class="w-12 h-12 text-3xl font-bold bg-gray-200 rounded-xl hover:bg-gray-300"
              >−</button>
              <input
                :value="formatQty(searchQty)"
                type="text"
                inputmode="decimal"
                class="w-20 text-center text-3xl font-bold p-2 rounded-xl border-2 border-gray-300 bg-white focus:outline-none focus:border-yellow-400"
                @change="onSearchQtyInput($event.target.value)"
              />
              <button
                @click="searchQty = Math.min(stepUp(searchQty), selectedSearchProduct.stock)"
                class="w-12 h-12 text-3xl font-bold bg-gray-200 rounded-xl hover:bg-gray-300"
              >+</button>
              <span class="text-xl text-gray-600">{{ selectedSearchProduct.unit }}</span>
            </div>

            <!-- Total harga -->
            <p class="text-xl text-gray-700 font-semibold">
              {{ formatQty(searchQty) }} × Rp {{ formatRupiah(selectedSearchProduct.selling_price) }}
              = <strong>Rp {{ formatRupiah(searchQty * selectedSearchProduct.selling_price) }}</strong>
            </p>

            <button
              @click="addSearchProductToCart"
              :disabled="selectedSearchProduct.stock <= 0"
              class="w-full py-3 rounded-xl text-2xl font-bold text-black transition disabled:opacity-50"
              style="background-color: #FBBF24;"
            >
              ✓ Tambah {{ formatQty(searchQty) }} {{ selectedSearchProduct.unit }} ke Keranjang
            </button>
          </div>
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
              class="bg-white rounded-xl p-3 border border-gray-200 space-y-2"
            >
              <!-- Baris atas: nama produk + tombol hapus -->
              <div class="flex items-start justify-between gap-2">
                <div>
                  <p class="text-2xl font-semibold text-black">{{ item.product.name }}</p>
                  <p class="text-xl text-gray-500">{{ item.product.size }}</p>
                </div>
                <button
                  @click="removeItem(idx)"
                  class="text-2xl text-red-500 hover:text-red-700 font-bold px-2 shrink-0"
                >✕</button>
              </div>

              <!-- Baris tengah: harga jual per satuan -->
              <div class="flex items-center gap-2">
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
              <p
                v-if="item.selling_price < item.product.min_price"
                class="text-xl text-red-600 font-semibold"
              >
                ⚠ Harga minimum: Rp {{ formatRupiah(item.product.min_price) }}
              </p>

              <!-- Baris bawah: kontrol qty + subtotal -->
              <div class="flex items-center justify-between gap-3 flex-wrap">
                <!-- Kontrol qty -->
                <div class="flex items-center gap-2">
                  <button
                    @click="changeQty(idx, -1)"
                    class="w-10 h-10 text-2xl font-bold bg-gray-200 rounded-lg hover:bg-gray-300 shrink-0"
                  >−</button>
                  <input
                    :value="formatQty(item.quantity)"
                    type="text"
                    inputmode="decimal"
                    class="text-2xl font-bold w-16 text-center p-1 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-yellow-400"
                    @change="onQtyInput(idx, $event.target.value)"
                  />
                  <button
                    @click="changeQty(idx, 1)"
                    class="w-10 h-10 text-2xl font-bold bg-gray-200 rounded-lg hover:bg-gray-300 shrink-0"
                  >+</button>
                  <span class="text-xl text-gray-500">{{ item.product.unit }}</span>
                </div>

                <!-- Subtotal -->
                <p class="text-xl font-semibold text-black">
                  = Rp {{ formatRupiah(item.selling_price * item.quantity) }}
                </p>
              </div>

              <!-- Peringatan stok -->
              <p v-if="item.quantity > item.product.stock" class="text-xl text-red-600 font-semibold">
                ⚠ Stok tersedia: {{ formatQty(item.product.stock) }} {{ item.product.unit }}
              </p>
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
const selectedSearchProduct = ref(null)
const searchQty = ref(1)
let searchTimeout = null

// Preset qty (dipakai di card search & modal)
const qtyPresets = [
  { label: '¼', value: 0.25 },
  { label: '½', value: 0.5 },
  { label: '¾', value: 0.75 },
  { label: '1', value: 1 },
  { label: '2', value: 2 },
  { label: '3', value: 3 },
  { label: '5', value: 5 },
  { label: '10', value: 10 },
]

/** Step naik: <1 naik per ¼, ≥1 naik per 1 */
function stepUp(current) {
  if (current < 1) {
    const next = parseFloat((current + 0.25).toFixed(4))
    return next > 1 ? 1 : next
  }
  return Math.floor(current) + 1
}

/** Step turun: ≤1 turun per ¼ (min ¼), >1 turun per 1 */
function stepDown(current) {
  if (current <= 1) {
    const next = parseFloat((current - 0.25).toFixed(4))
    return next < 0.25 ? 0.25 : next
  }
  const next = Math.ceil(current) - 1
  return next < 1 ? 1 : next
}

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
  selectedSearchProduct.value = product
  searchQty.value = 1
  searchResults.value = []
  // Jangan tutup searchQuery agar user bisa ganti pilihan
}

function onSearchQtyInput(raw) {
  const parsed = parseQtyInput(raw)
  if (parsed === null || parsed <= 0) {
    searchQty.value = 1
  } else {
    searchQty.value = Math.min(parsed, selectedSearchProduct.value?.stock ?? 1)
  }
}

function addSearchProductToCart() {
  if (!selectedSearchProduct.value) return
  const product = selectedSearchProduct.value
  const qty = searchQty.value
  const existing = cart.value.find(i => i.product.id === product.id)
  if (existing) {
    const newQty = parseFloat((existing.quantity + qty).toFixed(4))
    existing.quantity = Math.min(newQty, product.stock)
  } else {
    cart.value.push({
      product,
      quantity: Math.min(qty, product.stock),
      selling_price: product.selling_price,
    })
  }
  selectedSearchProduct.value = null
  searchQty.value = 1
  searchQuery.value = ''
  recalculate()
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
  cart.value.some(item => item.quantity > item.product.stock || item.quantity <= 0)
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
    const newQty = parseFloat((existing.quantity + qty).toFixed(4))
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
  const newVal = delta > 0 ? stepUp(item.quantity) : stepDown(item.quantity)
  item.quantity = Math.min(Math.max(0.25, newVal), item.product.stock)
  recalculate()
}

function onQtyInput(idx, raw) {
  const item = cart.value[idx]
  const parsed = parseQtyInput(raw)
  if (parsed === null || parsed <= 0) {
    item.quantity = 0.25
  } else {
    item.quantity = Math.min(parsed, item.product.stock)
  }
  recalculate()
}

/** Parsing input: mendukung format "1/4", "0.25", "1,5" */
function parseQtyInput(raw) {
  const str = String(raw).trim().replace(',', '.')
  if (str.includes('/')) {
    const [num, den] = str.split('/')
    const result = parseFloat(num) / parseFloat(den)
    return isNaN(result) ? null : result
  }
  const result = parseFloat(str)
  return isNaN(result) ? null : result
}

function formatQty(val) {
  const n = Number(val)
  if (Math.abs(n - 0.25) < 0.0001) return '¼'
  if (Math.abs(n - 0.5) < 0.0001) return '½'
  if (Math.abs(n - 0.75) < 0.0001) return '¾'
  return n % 1 === 0 ? String(n) : n.toFixed(4).replace(/\.?0+$/, '')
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
