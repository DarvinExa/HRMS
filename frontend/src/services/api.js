import axios from 'axios'

// Instance axios terpusat. baseURL dari .env (VITE_API_URL), sudah termasuk /api/v1
const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || '/api/v1',
  headers: {
    Accept: 'application/json',
    'Content-Type': 'application/json',
  },
})

// Disuntik oleh stores/auth.js untuk menghindari circular import dengan Pinia.
let tokenGetter = () => null
let onUnauthorized = () => {}

export function configureApi({ getToken, onUnauthenticated }) {
  if (getToken) tokenGetter = getToken
  if (onUnauthenticated) onUnauthorized = onUnauthenticated
}

api.interceptors.request.use((config) => {
  const token = tokenGetter()
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})

api.interceptors.response.use(
  (res) => res,
  (err) => {
    if (err.response?.status === 401) onUnauthorized()
    return Promise.reject(err)
  },
)

// Helper: ekstrak pesan error & errors validasi (422) jadi bentuk seragam.
export function parseApiError(err) {
  const res = err?.response
  if (!res) {
    return { message: 'Tidak dapat terhubung ke server. Periksa koneksi atau VITE_API_URL.', errors: {} }
  }
  const data = res.data || {}
  return {
    status: res.status,
    message: data.message || 'Terjadi kesalahan.',
    errors: data.errors || {},
  }
}

export default api
