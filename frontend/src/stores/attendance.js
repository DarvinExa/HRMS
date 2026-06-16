import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '@/services/api'

// Store absensi self-service. Semua aksi memakai endpoint khusus di backend
// yang menetapkan waktu di server (WIB) sehingga seragam & tidak bisa dimanipulasi.
export const useAttendanceStore = defineStore('attendance', () => {
  const today = ref(null)
  const loadingToday = ref(false)

  async function fetchToday() {
    loadingToday.value = true
    try {
      const res = await api.get('/attendances/today')
      today.value = res.data?.data || null
      return today.value
    } finally {
      loadingToday.value = false
    }
  }

  async function checkIn() {
    const res = await api.post('/attendances/check-in')
    today.value = res.data?.data || null
    return today.value
  }

  async function checkOut() {
    const res = await api.post('/attendances/check-out')
    today.value = res.data?.data || null
    return today.value
  }

  function reset() {
    today.value = null
  }

  return { today, loadingToday, fetchToday, checkIn, checkOut, reset }
})
