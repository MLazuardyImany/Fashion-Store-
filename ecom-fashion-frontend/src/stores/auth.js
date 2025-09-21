import { defineStore } from 'pinia'
import { http, csrf } from '@/api/http'

export const useAuth = defineStore('auth', {
  state: () => ({ user: null, loading: false }),
  actions: {
    async fetchMe(){ try{ this.user = (await http.get('/me')).data }catch{ this.user=null } },
    async login(payload){ this.loading=true; await csrf(); await http.post('/auth/login', payload); await this.fetchMe(); this.loading=false },
    async register(payload){ this.loading=true; await csrf(); await http.post('/auth/register', payload); await this.fetchMe(); this.loading=false },
    async logout(){ await http.post('/auth/logout'); this.user=null }
  }
})
