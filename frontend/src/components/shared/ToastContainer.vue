<script setup>
import { storeToRefs } from 'pinia'
import { useUiStore } from '@/stores/ui'

const ui = useUiStore()
const { toasts } = storeToRefs(ui)

const alertClass = {
  success: 'alert-success',
  error: 'alert-error',
  warning: 'alert-warning',
  info: 'alert-info',
}
</script>

<template>
  <div class="toast toast-top toast-end z-50">
    <div
      v-for="t in toasts"
      :key="t.id"
      class="alert"
      :class="alertClass[t.type]"
      @click="ui.dismissToast(t.id)"
    >
      <span>{{ t.message }}</span>
    </div>
  </div>
</template>
