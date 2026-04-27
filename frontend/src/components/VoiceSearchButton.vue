<template>
  <button
    v-if="isSupported"
    @click="toggleListening"
    :title="isListening ? 'Hentikan pencarian suara' : 'Cari dengan suara'"
    :aria-label="isListening ? 'Hentikan pencarian suara' : 'Cari dengan suara'"
    class="relative flex items-center justify-center w-14 h-14 rounded-full transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-yellow-300"
    :class="isListening
      ? 'bg-red-500 text-white shadow-lg'
      : 'bg-yellow-400 text-black hover:bg-yellow-500 shadow-md'"
  >
    <!-- Animasi pulse saat mendengarkan -->
    <span
      v-if="isListening"
      class="absolute inset-0 rounded-full bg-red-400 animate-ping opacity-75"
    />

    <!-- Ikon mikrofon -->
    <svg
      xmlns="http://www.w3.org/2000/svg"
      class="relative z-10 w-7 h-7"
      viewBox="0 0 24 24"
      fill="currentColor"
    >
      <path d="M12 1a4 4 0 0 1 4 4v6a4 4 0 0 1-8 0V5a4 4 0 0 1 4-4zm0 2a2 2 0 0 0-2 2v6a2 2 0 0 0 4 0V5a2 2 0 0 0-2-2z"/>
      <path d="M19 11a1 1 0 0 1 1 1 8 8 0 0 1-7 7.938V22h2a1 1 0 0 1 0 2H9a1 1 0 0 1 0-2h2v-2.062A8 8 0 0 1 4 12a1 1 0 0 1 2 0 6 6 0 0 0 12 0 1 1 0 0 1 1-1z"/>
    </svg>
  </button>

  <!-- Pesan error -->
  <p
    v-if="errorMsg"
    class="text-xl text-red-600 font-semibold mt-1"
  >
    ⚠ {{ errorMsg }}
  </p>
</template>

<script setup>
import { ref, onUnmounted } from 'vue'

const emit = defineEmits(['search'])

// Deteksi ketersediaan Web Speech API
const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition
const isSupported = ref(!!SpeechRecognition)

const isListening = ref(false)
const errorMsg = ref('')

let recognition = null

if (isSupported.value) {
  recognition = new SpeechRecognition()
  recognition.lang = 'id-ID'
  recognition.interimResults = false
  recognition.maxAlternatives = 1
  recognition.continuous = false

  recognition.onresult = (event) => {
    // Hapus tanda baca dari hasil suara agar pencarian lebih akurat
    const raw = event.results[0][0].transcript.trim()
    const transcript = raw.replace(/[.,!?;:'"()\-]/g, '').replace(/\s+/g, ' ').trim()
    emit('search', transcript)
    isListening.value = false
    errorMsg.value = ''
  }

  recognition.onerror = (event) => {
    isListening.value = false
    switch (event.error) {
      case 'no-speech':
        errorMsg.value = 'Tidak ada suara terdeteksi. Coba lagi.'
        break
      case 'not-allowed':
      case 'service-not-allowed':
        errorMsg.value = 'Akses mikrofon ditolak. Izinkan akses mikrofon di browser.'
        break
      case 'network':
        errorMsg.value = 'Gagal terhubung. Periksa koneksi internet.'
        break
      default:
        errorMsg.value = 'Gagal menangkap suara. Coba lagi.'
    }
    // Hapus pesan error setelah 4 detik
    setTimeout(() => { errorMsg.value = '' }, 4000)
  }

  recognition.onend = () => {
    isListening.value = false
  }
}

function toggleListening() {
  if (!recognition) return
  errorMsg.value = ''

  if (isListening.value) {
    recognition.stop()
    isListening.value = false
  } else {
    recognition.start()
    isListening.value = true
  }
}

onUnmounted(() => {
  if (recognition && isListening.value) {
    recognition.stop()
  }
})
</script>
