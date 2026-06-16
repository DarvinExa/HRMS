<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import {
  LayoutDashboard,
  Users,
  Clock,
  Palmtree,
  Wallet,
  Briefcase,
  BarChart3,
} from 'lucide-vue-next'
import { ROLES } from '@/utils/constants'

const route = useRoute()
const auth = useAuthStore()

const nav = [
  { to: '/', label: 'Dashboard', icon: LayoutDashboard },
  { to: '/employees', label: 'Karyawan', icon: Users, roles: [ROLES.ADMIN] },
  { to: '/attendance', label: 'Absensi', icon: Clock },
  { to: '/leave', label: 'Cuti', icon: Palmtree },
  { to: '/payroll', label: 'Penggajian', icon: Wallet },
  { to: '/recruitment', label: 'Rekrutmen', icon: Briefcase, roles: [ROLES.ADMIN] },
  { to: '/reports', label: 'Laporan', icon: BarChart3, roles: [ROLES.ADMIN] },
]

const visibleNav = computed(() =>
  nav.filter((item) => {
    if (!item.roles) return true
    if (!auth.role) return true // jika role tak diketahui, tampilkan (guard tetap melindungi)
    return item.roles.includes(auth.role)
  }),
)

function isActive(to) {
  return to === '/' ? route.path === '/' : route.path.startsWith(to)
}
</script>

<template>
  <aside class="h-full w-64 bg-base-100 border-r border-base-200 flex flex-col">
    <div class="h-16 flex items-center gap-2 px-5 border-b border-base-200">
      <div class="w-8 h-8 rounded-lg bg-primary text-primary-content grid place-items-center font-bold">H</div>
      <span class="font-bold text-lg">HRMS</span>
    </div>
    <nav class="flex-1 overflow-y-auto scrollbar-thin p-3">
      <ul class="menu gap-1">
        <li v-for="item in visibleNav" :key="item.to">
          <router-link :to="item.to" :class="{ 'active bg-primary/10 text-primary font-medium': isActive(item.to) }">
            <component :is="item.icon" class="w-5 h-5" />
            {{ item.label }}
          </router-link>
        </li>
      </ul>
    </nav>
    <div class="p-4 text-xs text-base-content/40 border-t border-base-200">
      Ruang Planktons · v0.1
    </div>
  </aside>
</template>
