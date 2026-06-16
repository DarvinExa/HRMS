<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { Plus } from 'lucide-vue-next'
import { payrollsApi, employeesApi } from '@/services/resource.service'
import { usePagination } from '@/composables/usePagination'
import { usePayrollStore } from '@/stores'
import { useToast } from '@/composables/useToast'
import { useAuthStore } from '@/stores/auth'
import { parseApiError } from '@/services/api'
import { PAYROLL_STATUS } from '@/utils/constants'
import { formatCurrency, fullName } from '@/utils/formatters'
import BaseSelect from '@/components/ui/BaseSelect.vue'
import BaseInput from '@/components/ui/BaseInput.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseModal from '@/components/ui/BaseModal.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import EmptyState from '@/components/shared/EmptyState.vue'
import Pagination from '@/components/ui/Pagination.vue'
import dayjs from 'dayjs'

const toast = useToast()
const auth = useAuthStore()
const isAdmin = computed(() => auth.isAdmin)
const payroll = usePayrollStore()
const { items, loading, meta, load, setFilters, goTo } = usePagination(payrollsApi.list)
const months = Array.from({ length: 12 }, (_, i) => ({ value: i + 1, label: dayjs().month(i).format('MMMM') }))
const years = Array.from({ length: 5 }, (_, i) => { const y = dayjs().year() - i; return { value: y, label: String(y) } })
const filters = reactive({ period_month: '', period_year: '', status: '' })

const employees = ref([])
const showRun = ref(false)
const saving = ref(false)
const runErrors = reactive({})
const blankRun = () => ({ employee_id: '', period_month: dayjs().month() + 1, period_year: dayjs().year(), basic_salary: '', total_earnings: '', total_deductions: '', overtime_pay: '', status: 'draft' })
const runForm = reactive(blankRun())

// Hitung gaji kotor & bersih dari input form (backend mewajibkan kedua nilai ini).
const grossPreview = computed(() => Number(runForm.basic_salary || 0) + Number(runForm.total_earnings || 0) + Number(runForm.overtime_pay || 0))
const netPreview = computed(() => grossPreview.value - Number(runForm.total_deductions || 0))

const showSlip = ref(false)
const slip = ref(null)

function applyFilters() {
  setFilters({
    period_month: filters.period_month || undefined,
    period_year: filters.period_year || undefined,
    status: filters.status || undefined,
  })
}

function openRun() {
  Object.assign(runForm, blankRun())
  Object.keys(runErrors).forEach((k) => delete runErrors[k])
  showRun.value = true
}

async function submitRun() {
  saving.value = true
  Object.keys(runErrors).forEach((k) => delete runErrors[k])
  const gross = grossPreview.value
  const net = netPreview.value
  const payload = {
    employee_id: runForm.employee_id,
    period_month: runForm.period_month,
    period_year: runForm.period_year,
    basic_salary: Number(runForm.basic_salary || 0),
    total_earnings: Number(runForm.total_earnings || 0),
    total_deductions: Number(runForm.total_deductions || 0),
    overtime_pay: Number(runForm.overtime_pay || 0),
    gross_salary: gross,
    net_salary: net,
    status: runForm.status || 'draft',
  }
  try {
    await payroll.run(payload)
    toast.success('Payroll diproses.')
    showRun.value = false
    await load()
  } catch (e) {
    const parsed = parseApiError(e)
    Object.entries(parsed.errors).forEach(([k, v]) => { runErrors[k] = Array.isArray(v) ? v[0] : v })
    if (!Object.keys(parsed.errors).length) toast.error(parsed.message)
  } finally {
    saving.value = false
  }
}

function openSlip(p) {
  slip.value = p
  showSlip.value = true
}

async function setStatus(status) {
  try {
    const updated = await payroll.setStatus(slip.value.id, status)
    toast.success('Status payroll diperbarui.')
    slip.value = { ...slip.value, ...updated, status }
    await load()
  } catch (e) {
    toast.error(parseApiError(e).message)
  }
}

onMounted(async () => {
  if (isAdmin.value) {
    try {
      const res = await employeesApi.list({ per_page: 100, status: 'active' })
      employees.value = (res.data || []).map((e) => ({ value: e.id, label: fullName(e) + (e.employee_number ? ' (' + e.employee_number + ')' : '') }))
    } catch (e) { /* opsional */ }
  }
  await load()
})
</script>

<template>
  <div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <h2 class="text-xl font-bold">Penggajian</h2>
      <BaseButton v-if="isAdmin" variant="primary" @click="openRun"><Plus class="w-4 h-4" /> Proses Payroll</BaseButton>
    </div>

    <div class="card bg-base-100 shadow-sm">
      <div class="card-body gap-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
          <BaseSelect v-model="filters.period_month" label="Bulan" :options="months" placeholder="Semua" @update:modelValue="applyFilters" />
          <BaseSelect v-model="filters.period_year" label="Tahun" :options="years" placeholder="Semua" @update:modelValue="applyFilters" />
          <BaseSelect v-model="filters.status" label="Status" :options="PAYROLL_STATUS" placeholder="Semua" @update:modelValue="applyFilters" />
        </div>
        <div v-if="loading" class="flex justify-center py-10"><span class="loading loading-spinner text-primary"></span></div>
        <EmptyState v-else-if="!items.length" title="Belum ada data payroll" />
        <div v-else class="overflow-x-auto">
          <table class="table table-zebra">
            <thead><tr><th>Karyawan</th><th>Periode</th><th>Gaji Pokok</th><th>Total Diterima</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
            <tbody>
              <tr v-for="p in items" :key="p.id">
                <td>{{ fullName(p.employee) }}</td>
                <td>{{ p.period_month }}/{{ p.period_year }}</td>
                <td>{{ formatCurrency(p.basic_salary) }}</td>
                <td class="font-medium">{{ formatCurrency(p.net_salary) }}</td>
                <td><StatusBadge :status="p.status" /></td>
                <td class="text-right"><button class="btn btn-ghost btn-xs" @click="openSlip(p)">Slip</button></td>
              </tr>
            </tbody>
          </table>
        </div>
        <Pagination v-if="items.length" :current-page="meta.current_page" :last-page="meta.last_page" :total="meta.total" @change="goTo" />
      </div>
    </div>

    <BaseModal v-model="showRun" title="Proses Payroll">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <div class="md:col-span-2"><BaseSelect v-model="runForm.employee_id" label="Karyawan" :options="employees" placeholder="Pilih karyawan" :error="runErrors.employee_id" required /></div>
        <BaseSelect v-model="runForm.period_month" label="Bulan" :options="months" :error="runErrors.period_month" required />
        <BaseSelect v-model="runForm.period_year" label="Tahun" :options="years" :error="runErrors.period_year" required />
        <BaseInput v-model="runForm.basic_salary" label="Gaji Pokok" type="number" :error="runErrors.basic_salary" required />
        <BaseInput v-model="runForm.total_earnings" label="Tunjangan" type="number" :error="runErrors.total_earnings" />
        <BaseInput v-model="runForm.overtime_pay" label="Lembur" type="number" :error="runErrors.overtime_pay" />
        <BaseInput v-model="runForm.total_deductions" label="Potongan" type="number" :error="runErrors.total_deductions" />
        <BaseSelect v-model="runForm.status" label="Status" :options="PAYROLL_STATUS" :error="runErrors.status" required />
      </div>
      <div class="mt-3 p-3 bg-base-200 rounded-lg text-sm space-y-1">
        <div class="flex justify-between"><span class="text-base-content/60">Gaji Kotor</span><span class="font-medium">{{ formatCurrency(grossPreview) }}</span></div>
        <div class="flex justify-between"><span class="text-base-content/60">Gaji Bersih</span><span class="font-bold">{{ formatCurrency(netPreview) }}</span></div>
      </div>
      <template #actions>
        <BaseButton variant="ghost" @click="showRun = false">Batal</BaseButton>
        <BaseButton variant="primary" :loading="saving" @click="submitRun">Proses</BaseButton>
      </template>
    </BaseModal>

    <BaseModal v-model="showSlip" title="Slip Gaji">
      <div v-if="slip" class="space-y-2">
        <div class="flex justify-between"><span class="text-base-content/60">Karyawan</span><span class="font-medium">{{ fullName(slip.employee) }}</span></div>
        <div class="flex justify-between"><span class="text-base-content/60">Periode</span><span>{{ slip.period_month }}/{{ slip.period_year }}</span></div>
        <div class="divider my-1"></div>
        <div class="flex justify-between"><span class="text-base-content/60">Gaji Pokok</span><span>{{ formatCurrency(slip.basic_salary) }}</span></div>
        <div class="flex justify-between"><span class="text-base-content/60">Tunjangan</span><span>{{ formatCurrency(slip.total_earnings) }}</span></div>
        <div class="flex justify-between"><span class="text-base-content/60">Lembur</span><span>{{ formatCurrency(slip.overtime_pay) }}</span></div>
        <div class="flex justify-between"><span class="text-base-content/60">Potongan</span><span>{{ formatCurrency(slip.total_deductions) }}</span></div>
        <div class="divider my-1"></div>
        <div class="flex justify-between"><span class="text-base-content/60">Gaji Kotor</span><span>{{ formatCurrency(slip.gross_salary) }}</span></div>
        <div class="flex justify-between text-lg font-bold"><span>Gaji Bersih</span><span>{{ formatCurrency(slip.net_salary) }}</span></div>
        <div class="flex justify-between items-center pt-2"><span class="text-base-content/60">Status</span><StatusBadge :status="slip.status" /></div>
      </div>
      <template #actions>
        <BaseButton v-if="isAdmin && slip && slip.status === 'draft'" variant="info" @click="setStatus('processed')">Tandai Diproses</BaseButton>
        <BaseButton v-if="isAdmin && slip && slip.status !== 'paid'" variant="success" @click="setStatus('paid')">Tandai Dibayar</BaseButton>
        <BaseButton variant="ghost" @click="showSlip = false">Tutup</BaseButton>
      </template>
    </BaseModal>
  </div>
</template>
