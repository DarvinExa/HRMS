<script setup>
import { storeToRefs } from 'pinia'
import Sidebar from '@/components/layout/Sidebar.vue'
import Navbar from '@/components/layout/Navbar.vue'
import { useUiStore } from '@/stores/ui'

const ui = useUiStore()
const { sidebarOpen } = storeToRefs(ui)
</script>

<template>
  <div class="drawer lg:drawer-open">
    <input id="main-drawer" type="checkbox" class="drawer-toggle" v-model="sidebarOpen" />
    <div class="drawer-content flex flex-col min-h-screen bg-base-200">
      <Navbar />
      <main class="flex-1 p-4 md:p-6">
        <slot />
      </main>
    </div>
    <div class="drawer-side z-20">
      <label for="main-drawer" aria-label="close sidebar" class="drawer-overlay"></label>
      <Sidebar />
    </div>
  </div>
</template>
