import { ref, reactive } from 'vue'

// Helper pagination yang membungkus pemanggilan API list ter-paginate Laravel.
export function usePagination(fetcher, { perPage = 15 } = {}) {
  const items = ref([])
  const loading = ref(false)
  const error = ref(null)
  const meta = reactive({ current_page: 1, last_page: 1, total: 0, per_page: perPage })
  const filters = ref({})

  async function load(page = meta.current_page) {
    loading.value = true
    error.value = null
    try {
      const res = await fetcher({ page, per_page: meta.per_page, ...filters.value })
      items.value = res.data || []
      if (res.meta) Object.assign(meta, res.meta)
      return res
    } catch (e) {
      error.value = e
      throw e
    } finally {
      loading.value = false
    }
  }

  function setFilters(next) {
    filters.value = { ...next }
    meta.current_page = 1
    return load(1)
  }

  function goTo(page) {
    if (page < 1 || page > meta.last_page) return
    return load(page)
  }

  return { items, loading, error, meta, filters, load, setFilters, goTo }
}
