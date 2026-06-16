import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { ROLES } from '@/utils/constants'

const routes = [
  {
    path: '/login',
    name: 'login',
    component: () => import('@/pages/auth/Login.vue'),
    meta: { layout: 'auth', public: true },
  },
  {
    path: '/register',
    name: 'register',
    component: () => import('@/pages/auth/Register.vue'),
    meta: { layout: 'auth', public: true },
  },
  {
    path: '/',
    name: 'dashboard',
    component: () => import('@/pages/dashboard/Dashboard.vue'),
    meta: { title: 'Dashboard' },
  },
  {
    path: '/employees',
    name: 'employees',
    component: () => import('@/pages/employees/EmployeeList.vue'),
    meta: { title: 'Karyawan', roles: [ROLES.ADMIN] },
  },
  {
    path: '/employees/:id',
    name: 'employee-detail',
    component: () => import('@/pages/employees/EmployeeDetail.vue'),
    meta: { title: 'Detail Karyawan', roles: [ROLES.ADMIN] },
  },
  {
    path: '/attendance',
    name: 'attendance',
    component: () => import('@/pages/attendance/Attendance.vue'),
    meta: { title: 'Absensi' },
  },
  {
    path: '/leave',
    name: 'leave',
    component: () => import('@/pages/leave/LeaveRequests.vue'),
    meta: { title: 'Pengajuan Cuti' },
  },
  {
    path: '/payroll',
    name: 'payroll',
    component: () => import('@/pages/payroll/Payroll.vue'),
    meta: { title: 'Penggajian' },
  },
  {
    path: '/recruitment',
    name: 'recruitment',
    component: () => import('@/pages/recruitment/Recruitment.vue'),
    meta: { title: 'Rekrutmen', roles: [ROLES.ADMIN] },
  },
  {
    path: '/reports',
    name: 'reports',
    component: () => import('@/pages/reports/Reports.vue'),
    meta: { title: 'Laporan', roles: [ROLES.ADMIN] },
  },
  {
    path: '/403',
    name: 'forbidden',
    component: () => import('@/pages/Forbidden.vue'),
    meta: { title: 'Akses Ditolak' },
  },
  {
    path: '/:pathMatch(.*)*',
    name: 'not-found',
    component: () => import('@/pages/NotFound.vue'),
    meta: { title: 'Tidak Ditemukan' },
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior: () => ({ top: 0 }),
})

// Auth guard + role guard (design.md §5)
router.beforeEach((to) => {
  const auth = useAuthStore()

  if (to.meta.public) {
    if (auth.isAuthenticated && (to.name === 'login' || to.name === 'register')) {
      return { name: 'dashboard' }
    }
    return true
  }

  if (!auth.isAuthenticated) {
    return { name: 'login', query: { redirect: to.fullPath } }
  }

  const roles = to.meta.roles
  if (roles && roles.length && auth.role && !roles.includes(auth.role)) {
    return { name: 'forbidden' }
  }

  return true
})

router.afterEach((to) => {
  const base = 'HRMS — Ruang Planktons'
  document.title = to.meta.title ? `${to.meta.title} · ${base}` : base
})

export default router
