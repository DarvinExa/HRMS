<script setup>
defineProps({
  type: { type: String, default: 'button' },
  variant: { type: String, default: 'primary' },
  size: { type: String, default: 'md' },
  block: { type: Boolean, default: false },
  loading: { type: Boolean, default: false },
  disabled: { type: Boolean, default: false },
})

const variantClass = {
  primary: 'btn-primary',
  secondary: 'btn-secondary',
  accent: 'btn-accent',
  ghost: 'btn-ghost',
  outline: 'btn-outline',
  error: 'btn-error',
  success: 'btn-success',
  warning: 'btn-warning',
  link: 'btn-link',
}
const sizeClass = { xs: 'btn-xs', sm: 'btn-sm', md: '', lg: 'btn-lg' }
</script>

<template>
  <button
    :type="type"
    class="btn"
    :class="[variantClass[variant], sizeClass[size], { 'btn-block': block }]"
    :disabled="disabled || loading"
  >
    <span v-if="loading" class="loading loading-spinner loading-sm"></span>
    <slot />
  </button>
</template>
