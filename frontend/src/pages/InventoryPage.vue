<template>
  <div class="min-h-screen bg-white p-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
      <h1 class="text-3xl font-bold text-black">Inventori Barang</h1>
      <button
        v-if="authStore.isOwner"
        @click="bukaFormTambah"
        class="px-6 py-3 rounded-xl text-2xl font-bold text-black transition-colors"
        style="background-color: #FBBF24;"
      >
        + Tambah Produk
      </button>
    </div>

    <!-- Pesan error global -->
    <div v-if="errorGlobal" class="mb-4 p-4 bg-red-100 border border-red-400 rounded-xl text-2xl text-red-700">
      {{ errorGlobal }}
    </div>

    <!-- Loading -->
    <div v-if="loading" class="text-center py-16 text-2xl text-gray-500">Memuat data...</div>

    <!-- Tabel produk -->
    <div v-else class="overflow-x-auto rounded-2xl border border-gray-200 shadow-sm">
      <table class="w-full text-left">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-3 text-2xl font-semibold text-black">Nama</th>
            <th class="px-4 py-3 text-2xl font-semibold text-black">Barcode</th>
            <th class="px-4 py-3 text-2xl font-semibold text-black">Ukuran</th>
            <th class="px-4 py-3 text-2xl font-semibold text-black">Stok</th>
            <th class="px-4 py-3 text-2xl font-semibold text-black">Satuan</th>
            <th v-if="authStore.isOwner" class="px-4 py-3 text-2xl font-semibold text-black">Harga Modal</th>
            <th class="px-4 py-3 text-2xl font-semibold text-black">Harga Jual</th>
            <th class="px-4 py-3 text-2xl font-semibold text-black">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="produkList.length === 0">
            <td :colspan="authStore.isOwner ? 8 : 7" class="text-center py-12 text-2xl text-gray-400">
              Belum ada produk.
            </td>
          </tr>
          <tr
            v-for="produk in produkList"
            :key="produk.id"
            class="border-t border-gray-100 hover:bg-gray-50 transition-colors"
          >
            <td class="px-4 py-3 text-2xl text-black font-medium">{{ produk.name }}</td>
            <td class="px-4 py-3 text-2xl text-gray-700">{{ produk.barcode ?? '—' }}</td>
            <td class="px-4 py-3 text-2xl text-gray-700">{{ produk.size ?? '—' }}</td>
            <td class="px-4 py-3 text-2xl font-bold" :class="produk.stock <= produk.stock_min_threshold ? 'text-red-600' : 'text-black'">
              {{ produk.stock }}
            </td>
            <td class="px-4 py-3 text-2xl text-gray-700">{{ produk.unit }}</td>
            <td v-if="authStore.isOwner" class="px-4 py-3 text-2xl text-gray-700">
              {{ formatRupiah(produk.cost_price) }}
            </td>
            <td class="px-4 py-3 text-2xl text-gray-700">{{ formatRupiah(produk.selling_price) }}</td>
            <td class="px-4 py-3">
              <div class="flex flex-wrap gap-2">
                <button
                  @click="bukaModalLokasi(produk)"
                  class="px-3 py-2 rounded-lg text-xl font-semibold text-black bg-blue-100 hover:bg-blue-200 transition-colors"
                >
                  📍 Lokasi
                </button>
                <button
                  v-if="authStore.isOwner"
                  @click="bukaFormEdit(produk)"
                  class="px-3 py-2 rounded-lg text-xl font-semibold text-black bg-yellow-100 hover:bg-yellow-200 transition-colors"
                >
                  ✏️ Edit
                </button>
                <button
                  v-if="authStore.isOwner"
                  @click="konfirmasiHapus(produk)"
                  class="px-3 py-2 rounded-lg text-xl font-semibold text-white bg-red-500 hover:bg-red-600 transition-colors"
                >
                  🗑️ Hapus
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- ===== MODAL FORM PRODUK ===== -->
    <Teleport to="body">
      <div
        v-if="showFormModal"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-70 p-4"
        @click.self="tutupFormModal"
      >
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-screen overflow-y-auto">
          <!-- Header modal -->
          <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 sticky top-0 bg-white z-10">
            <h2 class="text-2xl font-bold text-black">
              {{ modeProduk === 'tambah' ? 'Tambah Produk' : 'Edit Produk' }}
            </h2>
            <button
              @click="tutupFormModal"
              class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-100 hover:bg-gray-200 text-black text-2xl font-bold"
            >
              ✕
            </button>
          </div>

          <!-- Form produk -->
          <form @submit.prevent="simpanProduk" class="px-6 py-5 space-y-4">
            <!-- Nama -->
            <div>
              <label class="block text-2xl font-semibold text-black mb-1">Nama Produk <span class="text-red-500">*</span></label>
              <input
                v-model="formProduk.name"
                type="text"
                required
                class="w-full border border-gray-300 rounded-xl px-4 py-3 text-2xl text-black focus:outline-none focus:ring-2 focus:ring-yellow-400"
                placeholder="Contoh: Pipa PVC 1/2 inch"
              />
            </div>

            <!-- Barcode -->
            <div>
              <label class="block text-2xl font-semibold text-black mb-1">Barcode</label>
              <input
                v-model="formProduk.barcode"
                type="text"
                class="w-full border border-gray-300 rounded-xl px-4 py-3 text-2xl text-black focus:outline-none focus:ring-2 focus:ring-yellow-400"
                placeholder="Opsional"
              />
            </div>

            <!-- Ukuran -->
            <div>
              <label class="block text-2xl font-semibold text-black mb-1">Ukuran</label>
              <input
                v-model="formProduk.size"
                type="text"
                class="w-full border border-gray-300 rounded-xl px-4 py-3 text-2xl text-black focus:outline-none focus:ring-2 focus:ring-yellow-400"
                placeholder="Contoh: 1/2 inch"
              />
            </div>

            <!-- Kode Warna -->
            <div>
              <label class="block text-2xl font-semibold text-black mb-1">Kode Warna</label>
              <div class="flex items-center gap-3">
                <input
                  v-model="formProduk.color_code"
                  type="color"
                  class="w-14 h-14 rounded-lg border border-gray-300 cursor-pointer"
                />
                <input
                  v-model="formProduk.color_code"
                  type="text"
                  class="flex-1 border border-gray-300 rounded-xl px-4 py-3 text-2xl text-black focus:outline-none focus:ring-2 focus:ring-yellow-400"
                  placeholder="#3B82F6"
                />
              </div>
            </div>

            <!-- Harga Modal (owner only) -->
            <div v-if="authStore.isOwner">
              <label class="block text-2xl font-semibold text-black mb-1">Harga Modal <span class="text-red-500">*</span></label>
              <input
                v-model.number="formProduk.cost_price"
                type="number"
                min="0"
                required
                class="w-full border border-gray-300 rounded-xl px-4 py-3 text-2xl text-black focus:outline-none focus:ring-2 focus:ring-yellow-400"
                placeholder="0"
              />
            </div>

            <!-- Harga Minimum -->
            <div>
              <label class="block text-2xl font-semibold text-black mb-1">Harga Minimum <span class="text-red-500">*</span></label>
              <input
                v-model.number="formProduk.min_price"
                type="number"
                min="0"
                required
                class="w-full border border-gray-300 rounded-xl px-4 py-3 text-2xl text-black focus:outline-none focus:ring-2 focus:ring-yellow-400"
                placeholder="0"
              />
            </div>

            <!-- Harga Jual -->
            <div>
              <label class="block text-2xl font-semibold text-black mb-1">Harga Jual <span class="text-red-500">*</span></label>
              <input
                v-model.number="formProduk.selling_price"
                type="number"
                min="0"
                required
                class="w-full border border-gray-300 rounded-xl px-4 py-3 text-2xl text-black focus:outline-none focus:ring-2 focus:ring-yellow-400"
                placeholder="0"
              />
            </div>

            <!-- Stok -->
            <div>
              <label class="block text-2xl font-semibold text-black mb-1">Stok <span class="text-red-500">*</span></label>
              <input
                v-model.number="formProduk.stock"
                type="number"
                min="0"
                required
                class="w-full border border-gray-300 rounded-xl px-4 py-3 text-2xl text-black focus:outline-none focus:ring-2 focus:ring-yellow-400"
                placeholder="0"
              />
            </div>

            <!-- Satuan -->
            <div>
              <label class="block text-2xl font-semibold text-black mb-1">Satuan <span class="text-red-500">*</span></label>
              <input
                v-model="formProduk.unit"
                type="text"
                required
                class="w-full border border-gray-300 rounded-xl px-4 py-3 text-2xl text-black focus:outline-none focus:ring-2 focus:ring-yellow-400"
                placeholder="Contoh: batang, sak, pcs"
              />
            </div>

            <!-- Ambang Batas Stok -->
            <div>
              <label class="block text-2xl font-semibold text-black mb-1">Ambang Batas Stok Kritis</label>
              <input
                v-model.number="formProduk.stock_min_threshold"
                type="number"
                min="0"
                class="w-full border border-gray-300 rounded-xl px-4 py-3 text-2xl text-black focus:outline-none focus:ring-2 focus:ring-yellow-400"
                placeholder="5"
              />
            </div>

            <!-- Divider lokasi -->
            <hr class="my-2 border-gray-200" />
            <h3 class="text-2xl font-bold text-black">Lokasi Barang</h3>

            <!-- Coordinate tag -->
            <div>
              <label class="block text-2xl font-semibold text-black mb-1">Label Lokasi Rak</label>
              <input
                v-model="formLokasi.coordinate_tag"
                type="text"
                class="w-full border border-gray-300 rounded-xl px-4 py-3 text-2xl text-black focus:outline-none focus:ring-2 focus:ring-yellow-400"
                placeholder="Contoh: Rak A3 - Baris 2"
              />
            </div>

            <!-- Foto lokasi -->
            <div>
              <label class="block text-2xl font-semibold text-black mb-2">Foto Lokasi</label>
              <div class="flex flex-wrap gap-3 mb-3">
                <!-- Ambil foto via kamera -->
                <label
                  class="px-5 py-3 rounded-xl text-2xl font-semibold text-black cursor-pointer transition-colors"
                  style="background-color: #FBBF24;"
                >
                  📷 Ambil Foto
                  <input
                    ref="inputKamera"
                    type="file"
                    accept="image/*"
                    capture="environment"
                    class="hidden"
                    @change="onFotoTerpilih"
                  />
                </label>
                <!-- Unggah dari file -->
                <label
                  class="px-5 py-3 rounded-xl text-2xl font-semibold text-black bg-gray-100 hover:bg-gray-200 cursor-pointer transition-colors"
                >
                  📁 Unggah File
                  <input
                    ref="inputFile"
                    type="file"
                    accept="image/*"
                    class="hidden"
                    @change="onFotoTerpilih"
                  />
                </label>
              </div>
              <!-- Preview foto -->
              <div v-if="previewFoto" class="mt-2">
                <img :src="previewFoto" alt="Preview foto lokasi" class="max-h-48 rounded-xl border border-gray-200 object-contain" />
                <button
                  type="button"
                  @click="hapusFoto"
                  class="mt-2 text-xl text-red-500 hover:underline"
                >
                  Hapus foto
                </button>
              </div>
            </div>

            <!-- Error form -->
            <div v-if="errorForm" class="p-3 bg-red-100 border border-red-400 rounded-xl text-2xl text-red-700">
              {{ errorForm }}
            </div>

            <!-- Tombol aksi -->
            <div class="flex gap-3 pt-2">
              <button
                type="submit"
                :disabled="loadingForm"
                class="flex-1 py-4 rounded-xl text-2xl font-bold text-black transition-colors disabled:opacity-50"
                style="background-color: #FBBF24;"
              >
                {{ loadingForm ? 'Menyimpan...' : 'Simpan' }}
              </button>
              <button
                type="button"
                @click="tutupFormModal"
                class="flex-1 py-4 rounded-xl text-2xl font-bold text-black bg-gray-100 hover:bg-gray-200 transition-colors"
              >
                Batal
              </button>
            </div>
          </form>
        </div>
      </div>
    </Teleport>

    <!-- Modal Lokasi Barang -->
    <ProductLocationModal
      v-model="showLokasiModal"
      :product="produkTerpilih"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useAuthStore } from '@/stores/authStore'
import api from '@/services/api'
import { showToast } from '@/composables/useToast.js'
import ProductLocationModal from '@/components/ProductLocationModal.vue'

const authStore = useAuthStore()

// ===== State =====
const produkList = ref([])
const loading = ref(false)
const errorGlobal = ref('')

// Modal form produk
const showFormModal = ref(false)
const modeProduk = ref('tambah') // 'tambah' | 'edit'
const produkEditId = ref(null)
const loadingForm = ref(false)
const errorForm = ref('')

// Form data produk
const formProdukKosong = () => ({
  name: '',
  barcode: '',
  size: '',
  color_code: '#3B82F6',
  cost_price: 0,
  min_price: 0,
  selling_price: 0,
  stock: 0,
  unit: '',
  stock_min_threshold: 5,
})
const formProduk = ref(formProdukKosong())

// Form lokasi
const formLokasi = ref({ coordinate_tag: '' })
const fotoFile = ref(null)
const previewFoto = ref('')

// Modal lokasi
const showLokasiModal = ref(false)
const produkTerpilih = ref(null)

// ===== Lifecycle =====
onMounted(() => {
  ambilProduk()
})

// ===== API Calls =====
async function ambilProduk() {
  loading.value = true
  errorGlobal.value = ''
  try {
    const res = await api.get('/products')
    produkList.value = res.data.data ?? res.data
  } catch (e) {
    errorGlobal.value = 'Gagal memuat data produk. Silakan coba lagi.'
  } finally {
    loading.value = false
  }
}

async function simpanProduk() {
  errorForm.value = ''
  loadingForm.value = true
  try {
    let produkId = produkEditId.value

    if (modeProduk.value === 'tambah') {
      const res = await api.post('/products', formProduk.value)
      produkId = res.data.data?.id ?? res.data.id
    } else {
      await api.put(`/products/${produkId}`, formProduk.value)
    }

    // Simpan lokasi jika ada data lokasi
    if (produkId && (formLokasi.value.coordinate_tag || fotoFile.value)) {
      const fd = new FormData()
      fd.append('coordinate_tag', formLokasi.value.coordinate_tag)
      if (fotoFile.value) {
        fd.append('image', fotoFile.value)
      }
      await api.post(`/products/${produkId}/location`, fd, {
        headers: { 'Content-Type': 'multipart/form-data' },
      })
    }

    await ambilProduk()
    tutupFormModal()
    showToast(modeProduk.value === 'tambah' ? 'Produk berhasil ditambahkan.' : 'Produk berhasil diperbarui.', 'success')
  } catch (e) {
    const pesan = e.response?.data?.message ?? e.response?.data?.error ?? 'Gagal menyimpan produk.'
    errorForm.value = pesan
  } finally {
    loadingForm.value = false
  }
}

async function hapusProduk(produk) {
  try {
    await api.delete(`/products/${produk.id}`)
    await ambilProduk()
    showToast(`Produk "${produk.name}" berhasil dihapus.`, 'success')
  } catch (e) {
    errorGlobal.value = 'Gagal menghapus produk.'
  }
}

// ===== Aksi UI =====
function bukaFormTambah() {
  modeProduk.value = 'tambah'
  produkEditId.value = null
  formProduk.value = formProdukKosong()
  formLokasi.value = { coordinate_tag: '' }
  fotoFile.value = null
  previewFoto.value = ''
  errorForm.value = ''
  showFormModal.value = true
}

function bukaFormEdit(produk) {
  modeProduk.value = 'edit'
  produkEditId.value = produk.id
  formProduk.value = {
    name: produk.name ?? '',
    barcode: produk.barcode ?? '',
    size: produk.size ?? '',
    color_code: produk.color_code ?? '#3B82F6',
    cost_price: produk.cost_price ?? 0,
    min_price: produk.min_price ?? 0,
    selling_price: produk.selling_price ?? 0,
    stock: produk.stock ?? 0,
    unit: produk.unit ?? '',
    stock_min_threshold: produk.stock_min_threshold ?? 5,
  }
  formLokasi.value = { coordinate_tag: produk.location?.coordinate_tag ?? '' }
  fotoFile.value = null
  previewFoto.value = produk.location?.image_url ?? ''
  errorForm.value = ''
  showFormModal.value = true
}

function tutupFormModal() {
  showFormModal.value = false
  fotoFile.value = null
  previewFoto.value = ''
  errorForm.value = ''
}

function bukaModalLokasi(produk) {
  produkTerpilih.value = produk
  showLokasiModal.value = true
}

function konfirmasiHapus(produk) {
  if (confirm(`Hapus produk "${produk.name}"? Tindakan ini tidak dapat dibatalkan.`)) {
    hapusProduk(produk)
  }
}

function onFotoTerpilih(event) {
  const file = event.target.files?.[0]
  if (!file) return
  fotoFile.value = file
  previewFoto.value = URL.createObjectURL(file)
  // Reset input agar bisa pilih file yang sama lagi
  event.target.value = ''
}

function hapusFoto() {
  fotoFile.value = null
  previewFoto.value = ''
}

// ===== Helpers =====
function formatRupiah(nilai) {
  if (nilai == null) return '—'
  return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(nilai)
}
</script>
