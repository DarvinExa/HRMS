<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { Plus, Search, Pencil, Trash2 } from 'lucide-vue-next'
import { employeesApi, departmentsApi } from '@/services/resource.service'
import { usePagination } from '@/composables/usePagination'
import { useToast } from '@/composables/useToast'
import { parseApiError } from '@/services/api'
import { EMPLOYEE_STATUS, EMPLOYMENT_STATUS, GENDER } from '@/utils/constants'
import { fullName, formatDate } from '@/utils/formatters'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseInput from '@/components/ui/BaseInput.vue'
import BaseDatePicker from '@/components/ui/BaseDatePicker.vue'
import BaseSelect from '@/components/ui/BaseSelect.vue'
import BaseModal from '@/components/ui/BaseModal.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import EmptyState from '@/components/shared/EmptyState.vue'
import Pagination from '@/components/ui/Pagination.vue'

const router = useRouter()
const toast = useToast()
const { items, loading, meta, load, setFilters, goTo } = usePagination(employeesApi.list)

const filters = reactive({ search: '', department_id: '', status: '' })
const departments = ref([])

const showForm = ref(false)
const showDelete = ref(false)
const saving = ref(false)
const editing = ref(null)
const target = ref(null)
const formErrors = reactive({})
const blankForm = () => ({
  employee_number: '',
  first_name: '',
  last_name: '',
  email: '',
  phone: '',
  gender: '',
  department_id: '',
  employment_status: '',
  status: 'active',
  hire_date: '',
})
const form = reactive(blankForm())

async function applyFilters() {
  await setFilters({
    search: filters.search || undefined,
    department_id: filters.department_id || undefined,
    status: filters.status || undefined,
  })
}

function openCreate() {
  editing.value = null
  Object.assign(form, blankForm())
  Object.keys(formErrors).forEach((k) => delete formErrors[k])
  showForm.value = true
}

function openEdit(emp) {
  editing.value = emp
  Object.assign(form, {
    employee_number: emp.employee_number || '',
    first_name: emp.first_name || '',
    last_name: emp.last_name || '',
    email: emp.email || '',
    phone: emp.phone || '',
    gender: emp.gender || '',
    department_id: emp.department_id || emp.department?.id || '',
    employment_status: emp.employment_status || '',
    status: emp.status || 'active',
    hire_date: emp.hire_date || '',
  })
  Object.keys(formErrors).forEach((k) => delete formErrors[k])
  showForm.value = true
}

async function save() {
  saving.value = true
  Object.keys(formErrors).forEach((k) => delete formErrors[k])
  const payload = { ...form }
  Object.keys(payload).forEach((k) => {
    if (payload[k] === '' || payload[k] === null) delete payload[k]
  })
  try {
    if (editing.value) {
      await employeesApi.update(editing.value.id, payload)
      toast.success('Data karyawan diperbarui.')
    } else {
      await employeesApi.create(payload)
      toast.success('Karyawan baru ditambahkan.')
    }
    showForm.value = false
    await load()
  } catch (e) {
    const parsed = parseApiError(e)
    Object.entries(parsed.errors).forEach(([k, v]) => {
      formErrors[k] = Array.isArray(v) ? v[0] : v
    })
    if (!Object.keys(parsed.errors).length) toast.error(parsed.message)
  } finally {
    saving.value = false
  }
}

function confirmDelete(emp) {
  target.value = emp
  showDelete.value = true
}

async function doDelete() {
  try {
    await employeesApi.remove(target.value.id)
    toast.success('Karyawan dihapus.')
    showDelete.value = false
    await load()
  } catch (e) {
    toast.error(parseApiError(e).message)
  }
}

onMounted(async () => {
  try {
    const res = await departmentsApi.list({ per_page: 100 })
    departments.value = (res.data || []).map((d) => ({ value: d.id, label: d.name }))
  } catch (e) {
    /* departemen opsional untuk filter */
  }
  await load()
})
</script>

<template>
  <div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <h2 class="text-xl font-bold">Manajemen Karyawan</h2>
      <BaseButton variant="primary" @click="openCreate"><Plus class="w-4 h-4" /> Tambah Karyawan</BaseButton>
    </div>

    <div class="card bg-base-100 shadow-sm">
      <div class="card-body gap-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
          <div class="form-control md:col-span-2">
            <div class="join w-full">
              <input v-model="filters.search" class="input input-bordered join-item w-full" placeholder="Cari nama / email / no. pegawai" @keyup.enter="applyFilters" />
              <button class="btn btn-primary join-item" @click="applyFilters"><Search class="w-4 h-4" /></button>
            </div>
          </div>
          <BaseSelect v-model="filters.department_id" :options="departments" placeholder="Semua Departemen" @update:modelValue="applyFilters" />
          <BaseSelect v-model="filters.status" :options="EMPLOYEE_STATUS" placeholder="Semua Status" @update:modelValue="applyFilters" />
        </div>

        <div v-if="loading" class="flex justify-center py-10"><span class="loading loading-spinner text-primary"></span></div>
        <EmptyState v-else-if="!items.length" title="Belum ada karyawan" description="Tambahkan karyawan pertama atau ubah filter pencarian." />
        <div v-else class="overflow-x-auto">
          <table class="table table-zebra">
            <thead>
              <tr>
                <th>No. Pegawai</th><th>Nama</th><th>Departemen</th><th>Status</th><th>Bergabung</th><th class="text-right">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="emp in items" :key="emp.id" class="hover cursor-pointer" @click="router.push(`/employees/${emp.id}`)">
                <td class="font-mono text-sm">{{ emp.employee_number }}</td>
                <td class="font-medium">{{ fullName(emp) }}</td>
                <td>{{ emp.department?.name || '-' }}</td>
                <td><StatusBadge :status="emp.status" /></td>
                <td>{{ formatDate(emp.hire_date) }}</td>
                <td class="text-right" @click.stop>
                  <button class="btn btn-ghost btn-xs" @click="openEdit(emp)"><Pencil class="w-4 h-4" /></button>
                  <button class="btn btn-ghost btn-xs text-error" @click="confirmDelete(emp)"><Trash2 class="w-4 h-4" /></button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <Pagination v-if="items.length" :current-page="meta.current_page" :last-page="meta.last_page" :total="meta.total" @change="goTo" />
      </div>
    </div>

    <BaseModal v-model="showForm" :title="editing ? 'Edit Karyawan' : 'Tambah Karyawan'">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <BaseInput v-model="form.employee_number" label="No. Pegawai" :error="formErrors.employee_number" required />
        <BaseInput v-model="form.email" label="Email" type="email" :error="formErrors.email" />
        <BaseInput v-model="form.first_name" label="Nama Depan" :error="formErrors.first_name" required />
        <BaseInput v-model="form.last_name" label="Nama Belakang" :error="formErrors.last_name" />
        <BaseInput v-model="form.phone" label="Telepon" :error="formErrors.phone" />
        <BaseSelect v-model="form.gender" label="Jenis Kelamin" :options="GENDER" :error="formErrors.gender" />
        <BaseSelect v-model="form.department_id" label="Departemen" :options="departments" :error="formErrors.department_id" />
        <BaseSelect v-model="form.employment_status" label="Status Kepegawaian" :options="EMPLOYMENT_STATUS" :error="formErrors.employment_status" />
        <BaseSelect v-model="form.status" label="Status" :options="EMPLOYEE_STATUS" :error="formErrors.status" />
        <BaseDatePicker v-model="form.hire_date" label="Tanggal Bergabung" :error="formErrors.hire_date" />
      </div>
      <template #actions>
        <BaseButton variant="ghost" @click="showForm = false">Batal</BaseButton>
        <BaseButton variant="primary" :loading="saving" @click="save">Simpan</BaseButton>
      </template>
    </BaseModal>

    <BaseModal v-model="showDelete" title="Hapus Karyawan">
      <p>Yakin menghapus <strong>{{ fullName(target) }}</strong>? Tindakan ini tidak dapat dibatalkan.</p>
      <template #actions>
        <BaseButton variant="ghost" @click="showDelete = false">Batal</BaseButton>
        <BaseButton variant="error" @click="doDelete">Hapus</BaseButton>
      </template>
    </BaseModal>
  </div>
</template>
