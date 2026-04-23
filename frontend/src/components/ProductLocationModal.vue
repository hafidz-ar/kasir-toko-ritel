<template>
  <!-- Overlay gelap -->
  <Teleport to="body">
    <div
      v-if="modelValue"
      class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-70"
      @click.self="close"
    >
      <!-- Modal container -->
      <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 overflow-hidden">
        <!-- Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
          <h2 class="text-2xl font-bold text-black truncate pr-4">
            {{ product?.name ?? 'Lokasi Barang' }}
          </h2>
          <button
            @click="close"
            class="flex-shrink-0 w-10 h-10 flex items-center justify-center rounded-full bg-gray-100 hover:bg-gray-200 text-black text-2xl font-bold transition-colors"
            aria-label="Tutup modal"
          >
            ✕
          </button>
        </div>

        <!-- Foto lokasi -->
        <div class="w-full bg-gray-100 flex items-center justify-center" style="min-height: 280px;">
          <img
            v-if="product?.location?.image_url"
            :src="product.location.image_url"
            :alt="`Foto lokasi ${product.name}`"
            class="w-full object-contain max-h-96"
          />
          <div
            v-else
            class="flex flex-col items-center justify-center py-16 px-8 text-center"
          >
            <span class="text-6xl mb-4">📷</span>
            <p class="text-2xl text-gray-500 font-medium">Foto lokasi belum tersedia</p>
          </div>
        </div>

        <!-- Coordinate tag -->
        <div class="px-6 py-5">
          <p class="text-xl text-gray-500 mb-1">Lokasi Rak</p>
          <p class="text-3xl font-bold text-black">
            {{ product?.location?.coordinate_tag ?? '—' }}
          </p>
        </div>
      </div>
    </div>
  </Teleport>
</template>

<script setup>
defineProps({
  modelValue: { type: Boolean, default: false },
  product: { type: Object, default: null },
})

const emit = defineEmits(['update:modelValue'])

function close() {
  emit('update:modelValue', false)
}
</script>
