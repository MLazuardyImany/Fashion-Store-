<template>
  <div class="max-w-sm mx-auto bg-white rounded shadow p-4">
    <h1 class="text-xl font-semibold mb-4">Login</h1>
    <form @submit.prevent="submit">
      <input v-model="email" placeholder="Email" class="border rounded w-full px-3 py-2 mb-2"/>
      <input v-model="password" type="password" placeholder="Password" class="border rounded w-full px-3 py-2 mb-2"/>
      <button class="w-full px-4 py-2 bg-black text-white rounded" :disabled="auth.loading">Masuk</button>
    </form>
  </div>
</template>
<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuth } from '@/stores/auth'
const auth = useAuth(); const router = useRouter()
const email = ref('user@example.com'); const password = ref('password')
async function submit(){ await auth.login({email:email.value,password:password.value}); router.push('/') }
</script>
