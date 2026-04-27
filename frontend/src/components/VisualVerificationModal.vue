<template>
  <Teleport to="body">
    <div
      v-if="modelValue"
      class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-80"
      @click.self="close"
    >
      <div
        class="relative w-full max-w-2xl mx-4 rounded-3xl overflow-hidden shadow-2xl"
        :style="{ backgroundColor: product?.color_code ?? '#FFFFFF' }"
      >
        <!-- Tombol tutup -->
        <button
          @click="close"
          class="absolute top-4 right-4 w-12 h-12 rounded-full bg-black bg-opacity-40 text-white text-2xl font-bold flex items-center justify-center hover:bg-opacity-60 transition"
          aria-label="Tutup"
        >
          ✕
        </button>

        <!-- Foto produk -->
        <img
          v-if="product?.image_path"
          :src="imageUrl"
          :alt="product?.name"
          class="w-full object-contain max-h-80"
        />
        <div
          v-else
          class="w-full h-48 flex items-center justify-center"
        >
          <span class="text-6xl">📦</span>
        </div>

        <!-- Nama + ukuran produk -->
        <div class="p-6 space-y-4">
          <p class="text-4xl font-bold text-white drop-shadow-lg">
            {{ product?.name }}{{ product?.size ? ' - ' + product.size : '' }}
          </p>

          <!-- Stok tersedia -->
          <p class="text-2xl text-white drop-shadow">
            Stok tersedia: <strong>{{ formatQty(product?.stock ?? 0) }} {{ product?.unit }}</strong>
          </p>

          <!-- Tombol preset ukuran -->
          <div class="space-y-2">
            <p class="text-xl text-white drop-shadow font-semibold">Pilih jumlah:</p>
            <div class="flex flex-wrap gap-2">
              <button
                v-for="preset in qtyPresets"
                :key="preset.label"
                @click="setQty(preset.value)"
                :class="[
                  'px-4 py-2 rounded-xl text-xl font-bold transition border-2',
                  Math.abs(qty - preset.value) < 0.0001
                    ? 'bg-white text-black border-white'
                    : 'bg-black bg-opacity-20 text-white border-white border-opacity-40 hover:bg-opacity-40'
                ]"
              >
                {{ preset.label }}
              </button>
            </div>
          </div>

          <!-- Input jumlah manual -->
          <div class="flex items-center gap-3">
            <button
              @click="decrementQty"
              class="w-12 h-12 text-3xl font-bold bg-black bg-opacity-30 text-white rounded-xl hover:bg-opacity-50 transition"
            >−</button>
            <input
              v-model="qtyInput"
              type="text"
              inputmode="decimal"
              class="w-28 text-center text-3xl font-bold p-2 rounded-xl border-2 border-white bg-white text-black focus:outline-none"
              @blur="onQtyInputBlur"
              @keyup.enter="onQtyInputBlur"
            />
            <button
              @click="incrementQty"
              class="w-12 h-12 text-3xl font-bold bg-black bg-opacity-30 text-white rounded-xl hover:bg-opacity-50 transition"
            >+</button>
            <span class="text-2xl text-white drop-shadow">{{ product?.unit }}</span>
          </div>

          <!-- Harga yang akan dibayar -->
          <p class="text-2xl text-white drop-shadow font-semibold">
            Total: <strong>Rp {{ formatRupiah(qty * (product?.selling_price ?? 0)) }}</strong>
          </p>

          <!-- Peringatan stok habis -->
          <p v-if="(product?.stock ?? 0) <= 0" class="text-2xl text-red-200 font-bold">
            ⚠ Stok habis, tidak dapat ditambahkan.
          </p>

          <!-- Tombol konfirmasi -->
          <button
            @click="confirm"
            :disabled="!product || (product.stock ?? 0) <= 0 || qty <= 0"
            class="w-full px-6 py-4 rounded-xl text-2xl font-bold text-black transition disabled:opacity-50 disabled:cursor-not-allowed"
            style="background-color: #FBBF24;"
          >
            ✓ Tambah {{ formatQty(qty) }} {{ product?.unit }} ke Keranjang
          </button>
        </div>
      </div>
    </div>
  </Teleport>
</template>

<script setup>
import { ref, computed, watch } from 'vue'

const props = defineProps({
  modelValue: { type: Boolean, default: false },
  product: { type: Object, default: null },
})

const emit = defineEmits(['update:modelValue', 'confirm'])

// Preset ukuran yang umum digunakan di toko material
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

const qty = ref(1)
const qtyInput = ref('1')

// Sync qtyInput display saat qty berubah dari preset/tombol
watch(qty, (val) => {
  qtyInput.value = formatQty(val)
})

// Reset qty setiap kali modal dibuka dengan produk baru
watch(() => props.modelValue, (val) => {
  if (val) {
    qty.value = 1
    qtyInput.value = '1'
  }
})

const imageUrl = computed(() => {
  if (!props.product?.image_path) return null
  return `http://localhost:8000/storage/${props.product.image_path}`
})

/** Parsing input: mendukung format "1/4", "0.25", "1,5" */
function parseQtyInput(raw) {
  const str = String(raw).trim().replace(',', '.')
  // Format pecahan seperti "1/4"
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
  // Tampilkan sebagai pecahan jika cocok
  if (Math.abs(n - 0.25) < 0.0001) return '¼'
  if (Math.abs(n - 0.5) < 0.0001) return '½'
  if (Math.abs(n - 0.75) < 0.0001) return '¾'
  // Hilangkan trailing zeros
  return n % 1 === 0 ? String(n) : n.toFixed(4).replace(/\.?0+$/, '')
}

function formatRupiah(value) {
  return Number(value).toLocaleString('id-ID')
}

function setQty(value) {
  const max = Number(props.product?.stock ?? 1)
  qty.value = Math.min(value, max)
}

function onQtyInputBlur() {
  const parsed = parseQtyInput(qtyInput.value)
  if (parsed === null || parsed <= 0) {
    qty.value = 1
  } else {
    const max = Number(props.product?.stock ?? 1)
    qty.value = Math.min(parsed, max)
  }
}

function stepUp(current) {
  if (current < 1) {
    const next = parseFloat((current + 0.25).toFixed(4))
    return next > 1 ? 1 : next
  }
  return Math.floor(current) + 1
}

function stepDown(current) {
  if (current <= 1) {
    const next = parseFloat((current - 0.25).toFixed(4))
    return next < 0.25 ? 0.25 : next
  }
  const next = Math.ceil(current) - 1
  return next < 1 ? 1 : next
}

function incrementQty() {
  const max = Number(props.product?.stock ?? 1)
  qty.value = Math.min(stepUp(qty.value), max)
}

function decrementQty() {
  qty.value = stepDown(qty.value)
}

function close() {
  emit('update:modelValue', false)
}

function confirm() {
  onQtyInputBlur()
  emit('confirm', qty.value)
  emit('update:modelValue', false)
}
</script>
