<template>
  <div class="barcode-scanner">
    <!-- Viewfinder kamera -->
    <video ref="videoEl" class="w-full rounded-xl bg-black" />

    <!-- Tombol kontrol -->
    <div class="flex gap-3 mt-3">
      <button
        v-if="!scanning"
        @click="mulaiScan"
        class="px-6 py-3 rounded-xl text-2xl font-bold text-black"
        style="background-color: #FBBF24;"
      >
        📷 Mulai Scan
      </button>
      <button
        v-else
        @click="stopScan"
        class="px-6 py-3 rounded-xl text-2xl font-bold text-black bg-gray-200"
      >
        ⏹ Stop
      </button>
    </div>

    <!-- Status scanning -->
    <p v-if="scanning" class="text-2xl text-green-600 mt-2">
      Arahkan kamera ke barcode...
    </p>
    <p v-if="errorKamera" class="text-2xl text-red-600 mt-2">
      {{ errorKamera }}
    </p>
  </div>
</template>

<script setup>
import { ref, onUnmounted } from 'vue'
import { BrowserMultiFormatReader, NotFoundException } from '@zxing/library'

const emit = defineEmits(['barcode-detected', 'error'])

const videoEl = ref(null)
const scanning = ref(false)
const errorKamera = ref('')
const reader = new BrowserMultiFormatReader()

async function mulaiScan() {
  errorKamera.value = ''
  scanning.value = true
  try {
    await reader.decodeFromVideoDevice(null, videoEl.value, (result, err) => {
      if (result) {
        emit('barcode-detected', result.getText())
        stopScan()
      }
      // Abaikan NotFoundException — hanya berarti tidak ada barcode di frame saat ini
      if (err && !(err instanceof NotFoundException)) {
        console.warn('Barcode reader error:', err)
      }
    })
  } catch (e) {
    errorKamera.value = 'Tidak dapat mengakses kamera. Pastikan izin kamera diberikan.'
    emit('error', errorKamera.value)
    scanning.value = false
  }
}

function stopScan() {
  reader.reset()
  scanning.value = false
}

onUnmounted(() => {
  reader.reset()
})
</script>
