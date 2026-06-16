<script setup>
import { computed } from 'vue'
import { ChevronLeft, ChevronRight } from 'lucide-vue-next'

const props = defineProps({
  currentPage: { type: Number, default: 1 },
  lastPage: { type: Number, default: 1 },
  total: { type: Number, default: 0 },
})
const emit = defineEmits(['change'])

const pages = computed(() => {
  const range = []
  const start = Math.max(1, props.currentPage - 2)
  const end = Math.min(props.lastPage, start + 4)
  for (let i = start; i <= end; i++) range.push(i)
  return range
})
</script>

<template>
  <div class="flex flex-wrap items-center justify-between gap-3">
    <span class="text-sm text-base-content/60">Total {{ total }} data</span>
    <div class="join">
      <button
        class="join-item btn btn-sm"
        :disabled="currentPage <= 1"
        @click="emit('change', currentPage - 1)"
      >
        <ChevronLeft class="w-4 h-4" />
      </button>
      <button
        v-for="p in pages"
        :key="p"
        class="join-item btn btn-sm"
        :class="{ 'btn-primary': p === currentPage }"
        @click="emit('change', p)"
      >
        {{ p }}
      </button>
      <button
        class="join-item btn btn-sm"
        :disabled="currentPage >= lastPage"
        @click="emit('change', currentPage + 1)"
      >
        <ChevronRight class="w-4 h-4" />
      </button>
    </div>
  </div>
</template>
