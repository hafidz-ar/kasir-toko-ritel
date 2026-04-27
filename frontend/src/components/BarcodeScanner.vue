<template>
  <div class="barcode-scanner">
    <!-- Viewfinder kamera -->
    <div id="barcode-reader" class="w-full rounded-xl overflow-hidden" />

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
import { Html5Qrcode } from 'html5-qrcode'

const emit = defineEmits(['barcode-detected', 'error'])

const scanning = ref(false)
const errorKamera = ref('')

let scanner = null

// Debounce: cegah emit ganda untuk barcode yang sama dalam 2 detik
let lastCode = ''
let lastTime = 0

async function mulaiScan() {
  errorKamera.value = ''
  scanning.value = true
  lastCode = ''
  lastTime = 0

  try {
    scanner = new Html5Qrcode('barcode-reader')
    await scanner.start(
      { facingMode: 'environment' }, // kamera belakang
      {
        fps: 15,           // frame per detik — cukup responsif tanpa boros CPU
        qrbox: { width: 280, height: 140 }, // kotak fokus landscape untuk barcode 1D
        aspectRatio: 2.0,
      },
      (decodedText) => {
        const now = Date.now()
        if (decodedText === lastCode && now - lastTime < 2000) return
        lastCode = decodedText
        lastTime = now
        emit('barcode-detected', decodedText)
        stopScan()
      },
      () => {
        // Tidak ada barcode di frame — abaikan
      }
    )
  } catch (e) {
    errorKamera.value = 'Tidak dapat mengakses kamera. Pastikan izin kamera diberikan.'
    emit('error', errorKamera.value)
    scanning.value = false
  }
}

async function stopScan() {
  if (scanner) {
    try {
      await scanner.stop()
      scanner.clear()
    } catch {
      // abaikan error saat stop
    }
    scanner = null
  }
  scanning.value = false
}

onUnmounted(() => {
  stopScan()
})
</script>
