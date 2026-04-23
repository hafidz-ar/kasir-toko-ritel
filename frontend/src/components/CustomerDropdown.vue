<template>
  <div class="customer-dropdown">
    <label class="block text-2xl font-bold text-black mb-2">Pelanggan</label>
    <select
      :value="modelValue"
      @change="onSelect"
      class="text-2xl w-full p-4 border-2 border-gray-300 rounded-xl bg-white focus:outline-none focus:border-yellow-400"
    >
      <option value="">-- Pilih Pelanggan (Opsional) --</option>
      <option
        v-for="customer in customers"
        :key="customer.id"
        :value="customer.id"
      >
        {{ customer.name }}{{ customer.phone ? ' — ' + customer.phone : '' }}
      </option>
    </select>

    <!-- Harga terakhir pelanggan -->
    <p
      v-if="lastPriceInfo"
      class="text-2xl text-gray-700 mt-2 font-medium"
    >
      Harga terakhir untuk <strong>{{ lastPriceInfo.name }}</strong>:
      Rp {{ formatRupiah(lastPriceInfo.price) }}
    </p>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'
import api from '@/services/api.js'

const props = defineProps({
  modelValue: { type: [String, Number], default: '' },
})

const emit = defineEmits(['update:modelValue', 'customer-selected'])

const customers = ref([])
const lastPriceInfo = ref(null)

async function fetchCustomers() {
  try {
    const res = await api.get('/customers')
    customers.value = res.data.data ?? []
  } catch {
    customers.value = []
  }
}

async function fetchPriceHistory(customerId) {
  if (!customerId) {
    lastPriceInfo.value = null
    return
  }
  try {
    const res = await api.get(`/customers/${customerId}/price-history`)
    const data = res.data.data
    const customer = customers.value.find(c => c.id == customerId)
    if (data?.last_price != null && customer) {
      lastPriceInfo.value = { name: customer.name, price: data.last_price }
    } else {
      lastPriceInfo.value = null
    }
    emit('customer-selected', data)
  } catch {
    lastPriceInfo.value = null
  }
}

function onSelect(event) {
  const val = event.target.value
  emit('update:modelValue', val)
  fetchPriceHistory(val)
}

function formatRupiah(value) {
  return Number(value).toLocaleString('id-ID')
}

fetchCustomers()
</script>
