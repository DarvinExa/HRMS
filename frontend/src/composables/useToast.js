import { useUiStore } from '@/stores/ui'

export function useToast() {
  const ui = useUiStore()
  return {
    success: (message) => ui.pushToast({ message, type: 'success' }),
    error: (message) => ui.pushToast({ message, type: 'error' }),
    info: (message) => ui.pushToast({ message, type: 'info' }),
    warning: (message) => ui.pushToast({ message, type: 'warning' }),
  }
}
