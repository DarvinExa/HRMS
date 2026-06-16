import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { authService } from '@/services/auth.service'
import { configureApi } from '@/services/api'

const TOKEN_KEY = 'hrms_token'

export const useAuthStore = defineStore('auth', () => {
  const token = ref(localStorage.getItem(TOKEN_KEY) || null)
  const user = ref(null)
  const loading = ref(false)
  const ready = ref(false)

  const isAuthenticated = computed(() => !!token.value)
  const role = computed(() => user.value?.role || user.value?.employee?.role || null)
  const isAdmin = computed(() => role.value === 'admin')
  const displayName = computed(() => user.value?.name || user.value?.email || 'User')

  function setToken(value) {
    token.value = value
    if (value) localStorage.setItem(TOKEN_KEY, value)
    else localStorage.removeItem(TOKEN_KEY)
  }

  async function login(credentials) {
    loading.value = true
    try {
      const res = await authService.login(credentials)
      setToken(res.data.token)
      user.value = res.data.user
      return res
    } finally {
      loading.value = false
    }
  }

  async function register(payload) {
    loading.value = true
    try {
      const res = await authService.register(payload)
      setToken(res.data.token)
      user.value = res.data.user
      return res
    } finally {
      loading.value = false
    }
  }

  async function fetchMe() {
    user.value = await authService.me()
    return user.value
  }

  async function logout({ callApi = true } = {}) {
    if (callApi && token.value) {
      try {
        await authService.logout()
      } catch (e) {
        // abaikan error logout (token mungkin sudah invalid)
      }
    }
    setToken(null)
    user.value = null
  }

  // Dipanggil sekali saat app start: pulihkan sesi dari token tersimpan.
  async function bootstrap() {
    if (token.value) {
      try {
        await fetchMe()
      } catch (e) {
        setToken(null)
        user.value = null
      }
    }
    ready.value = true
  }

  return {
    token,
    user,
    loading,
    ready,
    isAuthenticated,
    role,
    isAdmin,
    displayName,
    login,
    register,
    fetchMe,
    logout,
    bootstrap,
    setToken,
  }
})

// Hubungkan interceptor axios ke store ini (token + auto-logout saat 401).
configureApi({
  getToken: () => useAuthStore().token,
  onUnauthenticated: () => {
    const auth = useAuthStore()
    auth.logout({ callApi: false })
  },
})
