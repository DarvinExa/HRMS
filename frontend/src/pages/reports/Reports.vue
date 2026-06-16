<script setup>
import { ref, reactive } from 'vue'
import { Download } from 'lucide-vue-next'
import { employeesApi, attendancesApi, payrollsApi } from '@/services/resource.service'
import { useToast } from '@/composables/useToast'
import { parseApiError } from '@/services/api'
import BaseSelect from '@/components/ui/BaseSelect.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import EmptyState from '@/components/shared/EmptyState.vue'

const toast = useToast()
const reportTypes = [
  { value: 'employees', label: 'Karyawan' },
  { value: 'attendances', label: 'Absensi' },
  { value: 'payrolls', label: 'Penggajian' },
]
const apiMap = { employees: employeesApi, attendances: attendancesApi, payrolls: payrollsApi }
const filters = reactive({ type: 'employees' })
const rows = ref([])
const columns = ref([])
const loading = ref(false)
const generated = ref(false)

async function generate() {
  loading.value = true
  generated.value = true
  try {
    const res = await apiMap[filters.type].list({ per_page: 50 })
    rows.value = res.data || []
    columns.value = rows.value.length ? Object.keys(rows.value[0]).filter((k) => typeof rows.value[0][k] !== 'object').slice(0, 8) : []
  } catch (e) {
    toast.error(parseApiError(e).message)
    rows.value = []
  } finally {
    loading.value = false
  }
}

function exportCsv() {
  if (!rows.value.length) return
  const header = columns.value.join(',')
  const body = rows.value.map((r) => columns.value.map((c) => JSON.stringify(r[c] ?? '')).join(',')).join('\n')
  const blob = new Blob([header + '\n' + body], { type: 'text/csv' })
  const url = URL.createObjectURL(blob)
  const a = document.createElement('a')
  a.href = url
  a.download = `laporan-${filters.type}.csv`
  a.click()
  URL.revokeObjectURL(url)
}
</script>

<template>
  <div class="space-y-4">
    <h2 class="text-xl font-bold">Laporan</h2>
    <div class="card bg-base-100 shadow-sm">
      <div class="card-body gap-4">
        <div class="flex flex-wrap items-end gap-3">
          <div class="w-56"><BaseSelect v-model="filters.type" label="Jenis Laporan" :options="reportTypes" placeholder="Pilih jenis" /></div>
          <BaseButton variant="primary" :loading="loading" @click="generate">Tampilkan</BaseButton>
          <BaseButton v-if="rows.length" variant="outline" @click="exportCsv"><Download class="w-4 h-4" /> Ekspor CSV</BaseButton>
        </div>

        <div v-if="loading" class="flex justify-center py-10"><span class="loading loading-spinner text-primary"></span></div>
        <EmptyState v-else-if="generated && !rows.length" title="Tidak ada data" />
        <div v-else-if="rows.length" class="overflow-x-auto">
          <table class="table table-zebra table-sm">
            <thead><tr><th v-for="c in columns" :key="c" class="capitalize">{{ c.replace(/_/g, ' ') }}</th></tr></thead>
            <tbody>
              <tr v-for="(r, i) in rows" :key="i">
                <td v-for="c in columns" :key="c">{{ r[c] }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>
