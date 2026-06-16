<script setup>
import { Inbox } from 'lucide-vue-next'
defineProps({
  title: { type: String, default: 'Belum ada data' },
  description: { type: String, default: '' },
})
</script>

<template>
  <div class="flex flex-col items-center justify-center py-12 text-center">
    <Inbox class="w-12 h-12 text-base-content/30 mb-3" />
    <p class="font-medium">{{ title }}</p>
    <p v-if="description" class="text-sm text-base-content/60 mt-1">{{ description }}</p>
    <slot />
  </div>
</template>
