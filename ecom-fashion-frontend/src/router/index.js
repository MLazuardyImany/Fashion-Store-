import { createRouter, createWebHistory } from 'vue-router'
import Home from '@/views/Home.vue'
import ProductDetail from '@/views/ProductDetail.vue'
import Cart from '@/views/Cart.vue'
import Checkout from '@/views/Checkout.vue'
import Orders from '@/views/Orders.vue'
import Login from '@/views/Login.vue'
import Register from '@/views/Register.vue'
import AdminProducts from '@/views/admin/AdminProducts.vue'
import { useAuth } from '@/stores/auth'

const routes = [
  { path: '/', name: 'home', component: Home },
  { path: '/product/:slug', name: 'product', component: ProductDetail },
  { path: '/cart', name: 'cart', component: Cart },
  { path: '/checkout', name: 'checkout', component: Checkout, meta:{ requiresAuth:true } },
  { path: '/orders', name: 'orders', component: Orders, meta:{ requiresAuth:true } },
  { path: '/login', name: 'login', component: Login },
  { path: '/register', name: 'register', component: Register },
  { path: '/admin/products', name: 'admin-products', component: AdminProducts, meta:{ requiresAdmin:true } },
]

const router = createRouter({ history: createWebHistory(), routes })

router.beforeEach(async (to, from, next) => {
  const auth = useAuth()
  if (auth.user===null) await auth.fetchMe()
  if (to.meta.requiresAuth && !auth.user) return next({name:'login'})
  if (to.meta.requiresAdmin && !(auth.user?.roles||[]).some(r=>r.name==='admin')) return next({name:'home'})
  next()
})

export default router
