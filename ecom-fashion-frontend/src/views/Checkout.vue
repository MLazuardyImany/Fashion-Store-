<template>
  <div>
    <h1 class="text-xl font-semibold mb-4">Checkout</h1>
    <div class="bg-white rounded shadow p-4">
      <label class="block text-sm">Catatan: alamat default user akan disalin sebagai snapshot.</label>
      <button @click="pay" class="mt-3 px-4 py-2 bg-black text-white rounded">Bayar (Sandbox)</button>
    </div>
  </div>
</template>
<script setup>
import { http } from '@/api/http'
async function pay(){
  const { data } = await http.post('/checkout')
  alert('Order dibuat: '+data.code+'\nStatus: '+data.status)
}
</script>
