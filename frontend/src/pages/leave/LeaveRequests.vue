<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { Plus } from 'lucide-vue-next'
import { leaveRequestsApi, leaveTypesApi } from '@/services/resource.service'
import { usePagination } from '@/composables/usePagination'
import { useToast } from '@/composables/useToast'
import { useAuthStore } from '@/stores/auth'
import { parseApiError } from '@/services/api'
import { LEAVE_STATUS } from '@/utils/constants'
import { formatDate, fullName } from '@/utils/formatters'
import BaseSelect from '@/components/ui/BaseSelect.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseModal from '@/components/ui/BaseModal.vue'
import BaseInput from '@/components/ui/BaseInput.vue'
import BaseDatePicker from '@/components/ui/BaseDatePicker.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import EmptyState from '@/components/shared/EmptyState.vue'
import Pagination from '@/components/ui/Pagination.vue'

const toast = useToast()
const auth = useAuthStore()
const isAdmin = computed(() => auth.isAdmin)
const { items, loading, meta, load, setFilters, goTo } = usePagination(leaveRequestsApi.list)
const filters = reactive({ status: '' })
const leaveTypes = ref([])
const showForm = ref(false)
const saving = ref(false)
const formErrors = reactive({})
const form = reactive({ leave_type_id: '', start_date: '', end_date: '', reason: '' })

function applyFilters() {
  setFilters({ status: filters.status || undefined })
}

async function submit() {
  saving.value = true
  Object.keys(formErrors).forEach((k) => delete formErrors[k])
  try {
    await leaveRequestsApi.create({
      leave_type_id: form.leave_type_id,
      start_date: form.start_date,
      end_date: form.end_date,
      reason: form.reason,
    })
    toast.success('Pengajuan cuti terkirim.')
    showForm.value = false
    Object.assign(form, { leave_type_id: '', start_date: '', end_date: '', reason: '' })
    load()
  } catch (e) {
    const parsed = parseApiError(e)
    Object.entries(parsed.errors).forEach(([k, v]) => { formErrors[k] = Array.isArray(v) ? v[0] : v })
    if (!Object.keys(parsed.errors).length) toast.error(parsed.message)
  } finally {
    saving.value = false
  }
}

async function decide(item, status) {
  try {
    await leaveRequestsApi.update(item.id, { status })
    toast.success(`Pengajuan ${status === 'approved' ? 'disetujui' : 'ditolak'}.`)
    load()
  } catch (e) {
    toast.error(parseApiError(e).message)
  }
}

async function loadLeaveTypes() {
  try {
    const res = await leaveTypesApi.list()
    leaveTypes.value = (res.data || []).map((t) => ({ value: t.id, label: t.name }))
  } catch (e) { /* opsional */ }
}

onMounted(() => {
  load()
  if (!isAdmin.value) loadLeaveTypes()
})
</script>

<template>
  <div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <h2 class="text-xl font-bold">Pengajuan Cuti</h2>
      <BaseButton v-if="!isAdmin" variant="primary" @click="showForm = true"><Plus class="w-4 h-4" /> Ajukan Cuti</BaseButton>
    </div>

    <div class="card bg-base-100 shadow-sm">
      <div class="card-body gap-4">
        <div class="max-w-xs">
          <BaseSelect v-model="filters.status" :options="LEAVE_STATUS" placeholder="Semua Status" @update:modelValue="applyFilters" />
        </div>
        <div v-if="loading" class="flex justify-center py-10"><span class="loading loading-spinner text-primary"></span></div>
        <EmptyState v-else-if="!items.length" title="Belum ada pengajuan cuti" />
        <div v-else class="overflow-x-auto">
          <table class="table table-zebra">
            <thead><tr><th>Karyawan</th><th>Mulai</th><th>Selesai</th><th>Alasan</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
            <tbody>
              <tr v-for="lv in items" :key="lv.id">
                <td>{{ fullName(lv.employee) }}</td>
                <td>{{ formatDate(lv.start_date) }}</td>
                <td>{{ formatDate(lv.end_date) }}</td>
                <td class="max-w-xs truncate">{{ lv.reason || '-' }}</td>
                <td><StatusBadge :status="lv.status" /></td>
                <td class="text-right whitespace-nowrap">
                  <template v-if="isAdmin && lv.status === 'pending'">
                    <button class="btn btn-success btn-xs" @click="decide(lv, 'approved')">Setujui</button>
                    <button class="btn btn-error btn-xs ml-1" @click="decide(lv, 'rejected')">Tolak</button>
                  </template>
                  <span v-else class="text-base-content/40 text-sm">—</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <Pagination v-if="items.length" :current-page="meta.current_page" :last-page="meta.last_page" :total="meta.total" @change="goTo" />
      </div>
    </div>

    <BaseModal v-model="showForm" title="Ajukan Cuti">
      <div class="space-y-3">
        <BaseSelect v-model="form.leave_type_id" label="Jenis Cuti" :options="leaveTypes" placeholder="Pilih jenis cuti" :error="formErrors.leave_type_id" required />
        <BaseDatePicker v-model="form.start_date" label="Tanggal Mulai" :error="formErrors.start_date" required />
        <BaseDatePicker v-model="form.end_date" label="Tanggal Selesai" :error="formErrors.end_date" required />
        <div class="form-control">
          <label class="label"><span class="label-text font-medium">Alasan</span></label>
          <textarea v-model="form.reason" class="textarea textarea-bordered" rows="3" placeholder="Alasan pengajuan cuti"></textarea>
          <label v-if="formErrors.reason" class="label"><span class="label-text-alt text-error">{{ formErrors.reason }}</span></label>
        </div>
      </div>
      <template #actions>
        <BaseButton variant="ghost" @click="showForm = false">Batal</BaseButton>
        <BaseButton variant="primary" :loading="saving" @click="submit">Kirim</BaseButton>
      </template>
    </BaseModal>
  </div>
</template>
