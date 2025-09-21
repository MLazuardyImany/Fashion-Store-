<template>
  <div class="min-h-screen bg-gray-50">
    <header class="sticky top-0 bg-white shadow z-10">
      <div class="max-w-6xl mx-auto px-4 py-3 flex items-center gap-4">
        <RouterLink to="/" class="font-bold">EComFashion</RouterLink>
        <input v-model="q" @keyup.enter="goSearch" placeholder="Cari produk" class="border px-3 py-2 rounded w-full" />
        <RouterLink to="/cart">Cart</RouterLink>
        <RouterLink v-if="!auth.user" to="/login">Login</RouterLink>
        <button v-else @click="auth.logout()">Logout</button>
      </div>
    </header>
    <main class="max-w-6xl mx-auto px-4 py-6">
      <RouterView />
    </main>
  </div>
</template>
<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuth } from '@/stores/auth'
const router = useRouter()
const q = ref('')
const auth = useAuth()
function goSearch(){ router.push({ name:'home', query:{ search:q.value } }) }
</script>
