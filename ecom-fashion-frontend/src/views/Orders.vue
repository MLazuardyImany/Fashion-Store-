<template>
  <div>
    <h1 class="text-xl font-semibold mb-4">Pesanan Saya</h1>
    <div v-for="o in orders" :key="o.id" class="bg-white rounded p-3 shadow mb-2">
      <div class="font-medium">{{ o.code }} — {{ o.status }}</div>
      <div class="text-sm text-gray-600">Total: Rp {{ o.total.toLocaleString() }}</div>
    </div>
  </div>
</template>
<script setup>
import { ref, onMounted } from 'vue'
import { http } from '@/api/http'
const orders = ref([])
onMounted(async()=>{ orders.value = (await http.get('/orders')).data.data || [] })
</script>
