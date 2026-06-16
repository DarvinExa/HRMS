<script setup>
import { ref, computed, onMounted } from 'vue'
import { Users, Clock, Palmtree, Wallet } from 'lucide-vue-next'
import { Doughnut } from 'vue-chartjs'
import { Chart as ChartJS, Title, Tooltip, Legend, ArcElement } from 'chart.js'
import StatCard from '@/components/shared/StatCard.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import EmptyState from '@/components/shared/EmptyState.vue'
import { employeesApi, attendancesApi, leaveRequestsApi, payrollsApi } from '@/services/resource.service'
import { fullName, formatDate } from '@/utils/formatters'
import dayjs from 'dayjs'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const isAdmin = computed(() => auth.isAdmin)

ChartJS.register(Title, Tooltip, Legend, ArcElement)

const stats = ref({ employees: '-', presentToday: '-', pendingLeave: '-', payrollMonth: '-' })
const recentLeaves = ref([])
const leaveCounts = ref({ pending: 0, approved: 0, rejected: 0 })
const loading = ref(true)
const loadError = ref(false)

const chartData = computed(() => ({
  labels: ['Pending', 'Disetujui', 'Ditolak'],
  datasets: [
    {
      data: [leaveCounts.value.pending, leaveCounts.value.approved, leaveCounts.value.rejected],
      backgroundColor: ['#f59e0b', '#22c55e', '#ef4444'],
      borderWidth: 0,
    },
  ],
}))
const chartOptions = { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
const hasChartData = computed(() => Object.values(leaveCounts.value).some((v) => v > 0))

async function loadStats() {
  loading.value = true
  loadError.value = false
  const today = dayjs().format('YYYY-MM-DD')
  const month = dayjs().month() + 1
  const year = dayjs().year()
  try {
    const [emp, att, leave, pay, approved, rejected] = await Promise.allSettled([
      employeesApi.list({ per_page: 1, status: 'active' }),
      attendancesApi.list({ per_page: 1, date: today, status: 'present' }),
      leaveRequestsApi.list({ per_page: 5, status: 'pending' }),
      payrollsApi.list({ per_page: 1, period_month: month, period_year: year }),
      leaveRequestsApi.list({ per_page: 1, status: 'approved' }),
      leaveRequestsApi.list({ per_page: 1, status: 'rejected' }),
    ])
    if (emp.status === 'fulfilled') stats.value.employees = emp.value.meta?.total ?? emp.value.data.length
    if (att.status === 'fulfilled') stats.value.presentToday = att.value.meta?.total ?? att.value.data.length
    if (leave.status === 'fulfilled') {
      stats.value.pendingLeave = leave.value.meta?.total ?? leave.value.data.length
      recentLeaves.value = leave.value.data
      leaveCounts.value.pending = leave.value.meta?.total ?? leave.value.data.length
    }
    if (pay.status === 'fulfilled') stats.value.payrollMonth = pay.value.meta?.total ?? pay.value.data.length
    if (approved.status === 'fulfilled') leaveCounts.value.approved = approved.value.meta?.total ?? approved.value.data.length
    if (rejected.status === 'fulfilled') leaveCounts.value.rejected = rejected.value.meta?.total ?? rejected.value.data.length
    if ([emp, att, leave, pay].every((r) => r.status === 'rejected')) loadError.value = true
  } catch (e) {
    loadError.value = true
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  if (auth.isAdmin) loadStats()
})
</script>

<template>
  <div class="space-y-6">
    <div v-if="loadError" class="alert alert-warning">
      <span>Tidak dapat memuat data dashboard. Pastikan backend berjalan dan VITE_API_URL benar.</span>
    </div>

    <!-- Tampilan karyawan (non-admin) -->
    <div v-if="!isAdmin" class="space-y-4">
      <div class="card bg-base-100 shadow-sm">
        <div class="card-body">
          <h2 class="card-title">Selamat datang 👋</h2>
          <p class="text-base-content/60">
            Ini ruang kerja kamu. Gunakan menu Absensi untuk mencatat kehadiran dan menu Cuti untuk mengajukan permohonan cuti.
          </p>
          <div class="card-actions mt-2">
            <router-link to="/attendance" class="btn btn-primary btn-sm">Absensi Saya</router-link>
            <router-link to="/leave" class="btn btn-outline btn-sm">Ajukan Cuti</router-link>
          </div>
        </div>
      </div>
    </div>

    <div v-if="isAdmin" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <StatCard title="Total Karyawan Aktif" :value="stats.employees" :icon="Users" accent="text-primary" />
      <StatCard title="Hadir Hari Ini" :value="stats.presentToday" :icon="Clock" accent="text-success" />
      <StatCard title="Cuti Pending" :value="stats.pendingLeave" :icon="Palmtree" accent="text-warning" />
      <StatCard title="Payroll Bulan Ini" :value="stats.payrollMonth" :icon="Wallet" accent="text-accent" />
    </div>

    <div v-if="isAdmin" class="grid grid-cols-1 lg:grid-cols-3 gap-4">
      <div class="card bg-base-100 shadow-sm lg:col-span-2">
        <div class="card-body">
          <h2 class="card-title text-base">Pengajuan Cuti Terbaru</h2>
          <div v-if="loading" class="flex justify-center py-8"><span class="loading loading-spinner text-primary"></span></div>
          <EmptyState v-else-if="!recentLeaves.length" title="Belum ada pengajuan cuti" />
          <div v-else class="overflow-x-auto">
            <table class="table table-zebra">
              <thead>
                <tr><th>Karyawan</th><th>Mulai</th><th>Selesai</th><th>Status</th></tr>
              </thead>
              <tbody>
                <tr v-for="lv in recentLeaves" :key="lv.id">
                  <td>{{ fullName(lv.employee) }}</td>
                  <td>{{ formatDate(lv.start_date) }}</td>
                  <td>{{ formatDate(lv.end_date) }}</td>
                  <td><StatusBadge :status="lv.status" /></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="card bg-base-100 shadow-sm">
        <div class="card-body">
          <h2 class="card-title text-base">Distribusi Status Cuti</h2>
          <div class="h-64 flex items-center justify-center">
            <Doughnut v-if="hasChartData" :data="chartData" :options="chartOptions" />
            <EmptyState v-else title="Belum ada data cuti" />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
