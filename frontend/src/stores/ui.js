import { defineStore } from 'pinia'
import { ref } from 'vue'

let toastSeq = 0

export const useUiStore = defineStore('ui', () => {
  const sidebarOpen = ref(true)
  const globalLoading = ref(false)
  const toasts = ref([])

  function toggleSidebar() {
    sidebarOpen.value = !sidebarOpen.value
  }

  function pushToast({ message, type = 'info', timeout = 3500 }) {
    const id = ++toastSeq
    toasts.value.push({ id, message, type })
    if (timeout) setTimeout(() => dismissToast(id), timeout)
    return id
  }

  function dismissToast(id) {
    toasts.value = toasts.value.filter((t) => t.id !== id)
  }

  return { sidebarOpen, globalLoading, toasts, toggleSidebar, pushToast, dismissToast }
})
