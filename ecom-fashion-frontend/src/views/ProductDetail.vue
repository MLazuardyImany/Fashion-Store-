<template>
  <div v-if="p">
    <div class="grid md:grid-cols-2 gap-6">
      <img :src="p.images?.[0]?.url" class="w-full rounded"/>
      <div>
        <h1 class="text-2xl font-bold">{{ p.name }}</h1>
        <p class="my-2">Rp {{ p.price?.toLocaleString() }}</p>
        <select v-model="selectedInv" class="border rounded px-3 py-2 my-2">
          <option :value="null" disabled>Pilih Varian</option>
          <option v-for="inv in p.inventories" :key="inv.id" :value="inv.id">
            {{ inv.size }} / {{ inv.color }} — stok {{ inv.stock }}
          </option>
        </select>
        <div class="flex gap-2 my-3">
          <input type="number" v-model.number="qty" min="1" class="w-20 border px-2 py-1 rounded"/>
          <button @click="addToCart" class="px-4 py-2 bg-black text-white rounded">Tambah ke Cart</button>
        </div>
        <p class="text-gray-600 whitespace-pre-wrap">{{ p.description }}</p>
      </div>
    </div>
  </div>
</template>
<script setup>
import { ref, onMounted } from 'vue'
import { http } from '@/api/http'
import { useRoute } from 'vue-router'
const route = useRoute()
const p = ref(null)
const selectedInv = ref(null)
const qty = ref(1)
async function addToCart(){
  await http.post('/cart', { product_id: p.value.id, inventory_id: selectedInv.value, qty: qty.value })
  alert('Ditambahkan!')
}
onMounted(async()=>{ p.value = (await http.get(`/products/${route.params.slug}`)).data })
</script>
