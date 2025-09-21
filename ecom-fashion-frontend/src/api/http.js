import axios from 'axios'
export const http = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL,
  withCredentials: true
})
export async function csrf(){
  await axios.get(import.meta.env.VITE_API_CSRF_URL, { withCredentials: true })
}
