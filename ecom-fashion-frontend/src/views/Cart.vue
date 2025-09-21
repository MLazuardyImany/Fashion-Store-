<template>
  <div>
    <h1 class="text-xl font-semibold mb-4">Keranjang</h1>
    <div v-for="it in items" :key="it.id" class="bg-white rounded shadow p-3 mb-2 flex justify-between">
      <div>
        <div class="font-medium">{{ it.product.name }}</div>
        <div class="text-sm text-gray-600">Qty: <input type="number" min="1" v-model.number="it.qty" @change="updateQty(it)" class="w-20 border rounded px-2 py-1"/></div>
      </div>
      <div class="text-right">
        <div>Rp {{ it.price_snapshot.toLocaleString() }}</div>
        <button @click="removeItem(it)" class="text-red-600">Hapus</button>
      </div>
    </div>
    <div class="mt-4 flex justify-between items-center">
      <div class="text-lg font-semibold">Subtotal: Rp {{ subtotal.toLocaleString() }}</div>
      <RouterLink to="/checkout" class="px-4 py-2 bg-black text-white rounded">Checkout</RouterLink>
    </div>
  </div>
</template>
<script setup>
import { ref, onMounted, computed } from 'vue'
import { http } from '@/api/http'
const items = ref([])
const subtotal = computed(()=> items.value.reduce((a,b)=> a + (b.qty * b.price_snapshot), 0))
async function fetchCart(){ items.value = (await http.get('/cart')).data.items }
async function updateQty(it){ await http.patch(`/cart/${it.id}`, { qty: it.qty }); await fetchCart() }
async function removeItem(it){ await http.delete(`/cart/${it.id}`); await fetchCart() }
onMounted(fetchCart)
</script>
