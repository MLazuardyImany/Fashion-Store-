<template>
  <div>
    <h1 class="text-xl font-semibold mb-4">Katalog Produk</h1>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
      <div v-for="p in products" :key="p.id" class="bg-white rounded shadow">
        <RouterLink :to="{name:'product', params:{slug:p.slug}}">
          <img :src="p.images?.[0]?.url" class="w-full aspect-[3/4] object-cover rounded-t"/>
          <div class="p-3">
            <h3 class="font-medium line-clamp-2">{{ p.name }}</h3>
            <p class="text-sm text-gray-600">Rp {{ p.price.toLocaleString() }}</p>
          </div>
        </RouterLink>
      </div>
    </div>
    <div class="mt-6" v-if="nextUrl"><button @click="loadMore" class="px-4 py-2 bg-black text-white rounded">Muat Lagi</button></div>
  </div>
</template>
<script setup>
import { onMounted, ref, watch } from 'vue'
import { http } from '@/api/http'
import { useRoute } from 'vue-router'
const route = useRoute()
const products = ref([])
const nextUrl = ref(null)
async function fetchProducts(url='/products'){
  const { data } = await http.get(url, { params:{ search: route.query.search || '' } })
  products.value.push(...data.data)
  nextUrl.value = data.links.next
}
function loadMore(){ if(nextUrl.value){ const url = new URL(nextUrl.value); fetchProducts(url.pathname+url.search) } }
watch(()=>route.query.search, ()=>{ products.value=[]; nextUrl.value=null; fetchProducts() })
onMounted(()=>fetchProducts())
</script>
