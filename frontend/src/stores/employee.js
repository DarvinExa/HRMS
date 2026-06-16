import { defineStore } from 'pinia'
import { ref } from 'vue'
import { employeesApi } from '@/services/resource.service'

export const useEmployeeStore = defineStore('employee', () => {
  const items = ref([])
  const meta = ref(null)
  const loading = ref(false)

  async function fetch(params = {}) {
    loading.value = true
    try {
      const res = await employeesApi.list(params)
      items.value = res.data
      meta.value = res.meta
      return res
    } finally {
      loading.value = false
    }
  }

  return { items, meta, loading, fetch }
})
