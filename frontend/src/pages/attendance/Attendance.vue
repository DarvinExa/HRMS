<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { LogIn, LogOut } from 'lucide-vue-next'
import { attendancesApi } from '@/services/resource.service'
import { usePagination } from '@/composables/usePagination'
import { useToast } from '@/composables/useToast'
import { useAuthStore, useAttendanceStore } from '@/stores'
import { parseApiError } from '@/services/api'
import { ATTENDANCE_STATUS } from '@/utils/constants'
import { formatDate, formatTimeWIB, fullName } from '@/utils/formatters'
import BaseSelect from '@/components/ui/BaseSelect.vue'
import BaseDatePicker from '@/components/ui/BaseDatePicker.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import EmptyState from '@/components/shared/EmptyState.vue'
import Pagination from '@/components/ui/Pagination.vue'
import dayjs from 'dayjs'

const toast = useToast()
const auth = useAuthStore()
const attendance = useAttendanceStore()
const { items, loading, meta, load, setFilters, goTo } = usePagination(attendancesApi.list)
const filters = reactive({ status: '', date_from: '', date_to: '' })
const now = ref(dayjs().format('dddd, DD MMM YYYY'))
const acting = ref(false)

const isAdmin = computed(() => auth.isAdmin)
const employeeId = computed(() => auth.user?.employee?.id || null)
const todayRecord = computed(() => attendance.today)
const canCheckIn = computed(() => !isAdmin.value && !!employeeId.value && !todayRecord.value)
const canCheckOut = computed(() => !isAdmin.value && !!todayRecord.value && !todayRecord.value.check_out)

function applyFilters() {
  setFilters({
    status: filters.status || undefined,
    date_from: filters.date_from || undefined,
    date_to: filters.date_to || undefined,
  })
}

function setDateFrom(v) {
  filters.date_from = v || ''
  applyFilters()
}

function setDateTo(v) {
  filters.date_to = v || ''
  applyFilters()
}

async function checkIn() {
  acting.value = true
  try {
    await attendance.checkIn()
    toast.success('Check-in tercatat.')
    await load()
  } catch (e) {
    toast.error(parseApiError(e).message)
  } finally {
    acting.value = false
  }
}

async function checkOut() {
  acting.value = true
  try {
    await attendance.checkOut()
    toast.success('Check-out tercatat.')
    await load()
  } catch (e) {
    toast.error(parseApiError(e).message)
  } finally {
    acting.value = false
  }
}

onMounted(async () => {
  if (!isAdmin.value && employeeId.value) await attendance.fetchToday()
  await load()
})
</script>

<template>
  <div class="space-y-4">
    <!-- Kartu absen mandiri: hanya untuk karyawan. Admin cukup melihat rekap. -->
    <div v-if="!isAdmin" class="card bg-base-100 shadow-sm">
      <div class="card-body flex-col sm:flex-row items-center justify-between gap-4">
        <div>
          <p class="text-sm text-base-content/60">Hari ini</p>
          <p class="text-lg font-semibold">{{now}}</p>
          <p v-if="todayRecord" class="text-sm text-base-content/60 mt-1">
            Masuk: <span class="font-medium">{{formatTimeWIB(todayRecord.check_in)}}</span>
            · Keluar: <span class="font-medium">{{formatTimeWIB(todayRecord.check_out)}}</span>
          </p>
          <p v-else-if="!employeeId" class="text-sm text-warning mt-1">Akun belum tertaut ke data karyawan.</p>
        </div>
        <div class="flex gap-2">
          <BaseButton variant="success" :loading="acting" :disabled="!canCheckIn" @click="checkIn"><LogIn class="w-4 h-4" /> Check-in</BaseButton>
          <BaseButton variant="outline" :loading="acting" :disabled="!canCheckOut" @click="checkOut"><LogOut class="w-4 h-4" /> Check-out</BaseButton>
        </div>
      </div>
    </div>

    <div class="card bg-base-100 shadow-sm">
      <div class="card-body gap-4">
        <h2 class="card-title text-base">Rekap Absensi</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
          <BaseSelect v-model="filters.status" label="Status" :options="ATTENDANCE_STATUS" placeholder="Semua" @update:modelValue="applyFilters" />
          <BaseDatePicker :model-value="filters.date_from" @update:model-value="setDateFrom" label="Dari" placeholder="Semua" />
          <BaseDatePicker :model-value="filters.date_to" @update:model-value="setDateTo" label="Sampai" placeholder="Semua" />
        </div>

        <div v-if="loading" class="flex justify-center py-10"><span class="loading loading-spinner text-primary"></span></div>
        <EmptyState v-else-if="!items.length" title="Belum ada data absensi" />
        <div v-else class="overflow-x-auto">
          <table class="table table-zebra">
            <thead><tr><th>Tanggal</th><th>Karyawan</th><th>Masuk</th><th>Keluar</th><th>Status</th></tr></thead>
            <tbody>
              <tr v-for="a in items" :key="a.id">
                <td>{{formatDate(a.date)}}</td>
                <td>{{fullName(a.employee)}}</td>
                <td>{{formatTimeWIB(a.check_in)}}</td>
                <td>{{formatTimeWIB(a.check_out)}}</td>
                <td><StatusBadge :status="a.status" /></td>
              </tr>
            </tbody>
          </table>
        </div>
        <Pagination v-if="items.length" :current-page="meta.current_page" :last-page="meta.last_page" :total="meta.total" @change="goTo" />
      </div>
    </div>
  </div>
</template>
