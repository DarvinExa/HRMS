<script setup>
defineProps({
  title: { type: String, required: true },
  value: { type: [String, Number], default: '-' },
  icon: { type: [Object, Function], default: null },
  desc: { type: String, default: '' },
  accent: { type: String, default: 'text-primary' },
})
</script>

<template>
  <div class="stats shadow-sm bg-base-100 rounded-lg">
    <div class="stat">
      <div v-if="icon" class="stat-figure" :class="accent">
        <component :is="icon" class="w-8 h-8" />
      </div>
      <div class="stat-title text-xs">{{ title }}</div>
      <div class="stat-value text-2xl" :class="accent">{{ value }}</div>
      <div v-if="desc" class="stat-desc">{{ desc }}</div>
    </div>
  </div>
</template>
