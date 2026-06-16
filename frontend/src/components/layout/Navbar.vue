<script setup>
import { computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useUiStore } from '@/stores/ui'
import { useToast } from '@/composables/useToast'
import { initials } from '@/utils/formatters'
import { Menu, Bell, LogOut, User } from 'lucide-vue-next'

const route = useRoute()
const router = useRouter()
const auth = useAuthStore()
const ui = useUiStore()
const toast = useToast()

const pageTitle = computed(() => route.meta.title || 'HRMS')

async function handleLogout() {
  await auth.logout()
  toast.info('Anda telah keluar.')
  router.push({ name: 'login' })
}
</script>

<template>
  <header class="h-16 bg-base-100 border-b border-base-200 flex items-center justify-between px-4 md:px-6">
    <div class="flex items-center gap-3">
      <button class="btn btn-ghost btn-sm btn-square lg:hidden" @click="ui.toggleSidebar()">
        <Menu class="w-5 h-5" />
      </button>
      <h1 class="text-lg font-semibold">{{ pageTitle }}</h1>
    </div>
    <div class="flex items-center gap-2">
      <button class="btn btn-ghost btn-sm btn-circle">
        <div class="indicator">
          <Bell class="w-5 h-5" />
          <span class="badge badge-xs badge-primary indicator-item"></span>
        </div>
      </button>
      <div class="dropdown dropdown-end">
        <div tabindex="0" role="button" class="btn btn-ghost btn-sm gap-2">
          <div class="avatar placeholder">
            <div class="bg-primary text-primary-content rounded-full w-8">
              <span class="text-xs">{{ initials(auth.displayName) }}</span>
            </div>
          </div>
          <span class="hidden md:inline text-sm font-medium">{{ auth.displayName }}</span>
        </div>
        <ul tabindex="0" class="dropdown-content menu bg-base-100 rounded-box z-10 mt-2 w-52 p-2 shadow">
          <li class="menu-title text-xs">{{ auth.user?.email }}</li>
          <li><a><User class="w-4 h-4" /> Profil</a></li>
          <li><a class="text-error" @click="handleLogout"><LogOut class="w-4 h-4" /> Keluar</a></li>
        </ul>
      </div>
    </div>
  </header>
</template>
