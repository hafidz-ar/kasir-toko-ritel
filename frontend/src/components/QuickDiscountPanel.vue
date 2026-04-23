<template>
  <div class="quick-discount-panel p-4 bg-gray-50 rounded-xl border border-gray-200">
    <p class="text-2xl font-bold text-black mb-4">Diskon Cepat</p>

    <!-- Tombol persentase -->
    <div class="flex flex-wrap gap-3 mb-4">
      <button
        @click="applyPercent(5)"
        class="text-2xl px-6 py-3 rounded-xl font-bold text-black transition hover:opacity-80"
        style="background-color: #FBBF24;"
      >
        5%
      </button>
      <button
        @click="applyPercent(10)"
        class="text-2xl px-6 py-3 rounded-xl font-bold text-black transition hover:opacity-80"
        style="background-color: #FBBF24;"
      >
        10%
      </button>
      <button
        @click="clearDiscount"
        class="text-2xl px-6 py-3 rounded-xl font-bold text-black bg-gray-200 transition hover:bg-gray-300"
      >
        Hapus Diskon
      </button>
    </div>

    <!-- Input nominal kustom -->
    <div class="flex items-center gap-3">
      <span class="text-2xl font-semibold text-black">Rp</span>
      <input
        v-model.number="nominalInput"
        type="number"
        min="0"
        placeholder="Nominal diskon..."
        class="text-2xl flex-1 p-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-yellow-400"
        @input="applyNominal"
      />
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const props = defineProps({
  subtotal: { type: Number, default: 0 },
})

const emit = defineEmits(['discount-applied'])

const nominalInput = ref(0)

function applyPercent(persen) {
  const nominal = props.subtotal * (persen / 100)
  nominalInput.value = nominal
  emit('discount-applied', { type: 'percent', value: persen, amount: nominal })
}

function applyNominal() {
  const amount = Math.max(0, nominalInput.value || 0)
  emit('discount-applied', { type: 'nominal', value: amount, amount })
}

function clearDiscount() {
  nominalInput.value = 0
  emit('discount-applied', { type: 'nominal', value: 0, amount: 0 })
}
</script>
