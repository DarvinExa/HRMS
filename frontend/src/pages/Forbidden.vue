<script setup>
import { useRouter } from 'vue-router'
import BaseButton from '@/components/ui/BaseButton.vue'
const router = useRouter()
</script>

<template>
  <div class="flex flex-col items-center justify-center py-20 text-center">
    <div class="text-6xl font-bold text-error">403</div>
    <p class="mt-2 text-lg font-medium">Akses ditolak</p>
    <p class="text-base-content/60">Anda tidak memiliki izin untuk membuka halaman ini.</p>
    <BaseButton class="mt-6" variant="primary" @click="router.push('/')">Kembali ke Dashboard</BaseButton>
  </div>
</template>
