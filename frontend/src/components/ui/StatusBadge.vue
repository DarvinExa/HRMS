<script setup>
import { computed } from 'vue'
import { STATUS_BADGE, labelize } from '@/utils/constants'

const props = defineProps({
  status: { type: [String, null], default: null },
})

const badgeClass = computed(() => STATUS_BADGE[String(props.status).toLowerCase()] || 'badge-ghost')
</script>

<template>
  <span class="badge badge-sm" :class="badgeClass">{{ labelize(status) }}</span>
</template>
