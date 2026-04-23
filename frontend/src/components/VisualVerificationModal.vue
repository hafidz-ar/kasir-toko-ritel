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
            Stok tersedia: <strong>{{ product?.stock ?? 0 }} {{ product?.unit }}</strong>
          </p>

          <!-- Input jumlah -->
          <div class="flex items-center gap-3">
            <button
              @click="decrementQty"
              class="w-12 h-12 text-3xl font-bold bg-black bg-opacity-30 text-white rounded-xl hover:bg-opacity-50 transition"
            >−</button>
            <input
              v-model.number="qty"
              type="number"
              min="1"
              :max="product?.stock ?? 1"
              class="w-24 text-center text-3xl font-bold p-2 rounded-xl border-2 border-white bg-white text-black focus:outline-none"
              @input="clampQty"
            />
            <button
              @click="incrementQty"
              class="w-12 h-12 text-3xl font-bold bg-black bg-opacity-30 text-white rounded-xl hover:bg-opacity-50 transition"
            >+</button>
            <span class="text-2xl text-white drop-shadow">{{ product?.unit }}</span>
          </div>

          <!-- Peringatan stok habis -->
          <p v-if="product?.stock === 0" class="text-2xl text-red-200 font-bold">
            ⚠ Stok habis, tidak dapat ditambahkan.
          </p>

          <!-- Tombol konfirmasi -->
          <button
            @click="confirm"
            :disabled="!product || product.stock === 0 || qty < 1"
            class="w-full px-6 py-4 rounded-xl text-2xl font-bold text-black transition disabled:opacity-50 disabled:cursor-not-allowed"
            style="background-color: #FBBF24;"
          >
            ✓ Tambah {{ qty }} ke Keranjang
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

const qty = ref(1)

// Reset qty setiap kali modal dibuka dengan produk baru
watch(() => props.modelValue, (val) => {
  if (val) qty.value = 1
})

const imageUrl = computed(() => {
  if (!props.product?.image_path) return null
  return `http://localhost:8000/storage/${props.product.image_path}`
})

function clampQty() {
  const max = props.product?.stock ?? 1
  if (!qty.value || qty.value < 1) qty.value = 1
  if (qty.value > max) qty.value = max
}

function incrementQty() {
  const max = props.product?.stock ?? 1
  if (qty.value < max) qty.value++
}

function decrementQty() {
  if (qty.value > 1) qty.value--
}

function close() {
  emit('update:modelValue', false)
}

function confirm() {
  clampQty()
  emit('confirm', qty.value)
  emit('update:modelValue', false)
}
</script>
