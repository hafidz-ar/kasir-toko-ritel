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
        <div class="p-6 flex items-end justify-between gap-4">
          <p class="text-4xl font-bold text-white drop-shadow-lg">
            {{ product?.name }}{{ product?.size ? ' - ' + product.size : '' }}
          </p>
          <!-- Tombol konfirmasi tambah ke keranjang -->
          <button
            @click="confirm"
            class="px-6 py-3 rounded-xl text-2xl font-bold text-black shrink-0"
            style="background-color: #FBBF24;"
          >
            ✓ Tambah
          </button>
        </div>
      </div>
    </div>
  </Teleport>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  modelValue: { type: Boolean, default: false },
  product: { type: Object, default: null },
})

const emit = defineEmits(['update:modelValue', 'confirm'])

const imageUrl = computed(() => {
  if (!props.product?.image_path) return null
  return `http://localhost:8000/storage/${props.product.image_path}`
})

function close() {
  emit('update:modelValue', false)
}

function confirm() {
  emit('confirm')
  emit('update:modelValue', false)
}
</script>
