<script setup>
import { ref, reactive, onMounted } from 'vue'
import { Plus } from 'lucide-vue-next'
import { jobPostingsApi, applicationsApi, departmentsApi, positionsApi } from '@/services/resource.service'
import { useToast } from '@/composables/useToast'
import { useRecruitmentStore } from '@/stores'
import { parseApiError } from '@/services/api'
import { APPLICATION_STAGE, JOB_EMPLOYMENT_TYPE, JOB_STATUS } from '@/utils/constants'
import { formatDate } from '@/utils/formatters'
import BaseSelect from '@/components/ui/BaseSelect.vue'
import BaseInput from '@/components/ui/BaseInput.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseModal from '@/components/ui/BaseModal.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import EmptyState from '@/components/shared/EmptyState.vue'

const toast = useToast()
const recruitment = useRecruitmentStore()
const tab = ref('jobs')
const jobs = ref([])
const applications = ref([])
const loadingJobs = ref(false)
const loadingApps = ref(false)
const departments = ref([])
const positions = ref([])

const stages = APPLICATION_STAGE
function appsByStage(stage) {
  return applications.value.filter((a) => a.stage === stage)
}

// ---- Form lowongan ----
const showJob = ref(false)
const savingJob = ref(false)
const jobErrors = reactive({})
const blankJob = () => ({ title: '', department_id: '', position_id: '', employment_type: '', status: 'draft', description: '' })
const jobForm = reactive(blankJob())

function openJob() {
  Object.assign(jobForm, blankJob())
  Object.keys(jobErrors).forEach((k) => delete jobErrors[k])
  showJob.value = true
}

async function submitJob() {
  savingJob.value = true
  Object.keys(jobErrors).forEach((k) => delete jobErrors[k])
  const payload = { ...jobForm }
  Object.keys(payload).forEach((k) => { if (payload[k] === '' || payload[k] === null) delete payload[k] })
  try {
    await recruitment.createJob(payload)
    toast.success('Lowongan dibuat.')
    showJob.value = false
    await loadJobs()
  } catch (e) {
    const parsed = parseApiError(e)
    Object.entries(parsed.errors).forEach(([k, v]) => { jobErrors[k] = Array.isArray(v) ? v[0] : v })
    if (!Object.keys(parsed.errors).length) toast.error(parsed.message)
  } finally {
    savingJob.value = false
  }
}

// ---- Form kandidat + lamaran ----
const showCand = ref(false)
const savingCand = ref(false)
const candErrors = reactive({})
const blankCand = () => ({ name: '', email: '', phone: '', job_posting_id: '' })
const candForm = reactive(blankCand())

function openCand() {
  Object.assign(candForm, blankCand())
  Object.keys(candErrors).forEach((k) => delete candErrors[k])
  showCand.value = true
}

async function submitCand() {
  savingCand.value = true
  Object.keys(candErrors).forEach((k) => delete candErrors[k])
  try {
    const candidate = await recruitment.createCandidate({ name: candForm.name, email: candForm.email || undefined, phone: candForm.phone || undefined })
    const candidateId = candidate?.id
    if (candForm.job_posting_id && candidateId) {
      await recruitment.createApplication({ candidate_id: candidateId, job_posting_id: candForm.job_posting_id, stage: 'applied' })
    }
    toast.success('Kandidat ditambahkan.')
    showCand.value = false
    await loadApplications()
  } catch (e) {
    const parsed = parseApiError(e)
    Object.entries(parsed.errors).forEach(([k, v]) => { candErrors[k] = Array.isArray(v) ? v[0] : v })
    if (!Object.keys(parsed.errors).length) toast.error(parsed.message)
  } finally {
    savingCand.value = false
  }
}

async function moveStage(app, stage) {
  if (!stage || stage === app.stage) return
  try {
    await recruitment.moveStage(app.id, stage)
    app.stage = stage
    toast.success('Stage kandidat diperbarui.')
  } catch (e) {
    toast.error(parseApiError(e).message)
    await loadApplications()
  }
}

async function loadJobs() {
  loadingJobs.value = true
  try {
    const res = await jobPostingsApi.list({ per_page: 50 })
    jobs.value = res.data || []
  } catch (e) {
    toast.error(parseApiError(e).message)
  } finally {
    loadingJobs.value = false
  }
}

async function loadApplications() {
  loadingApps.value = true
  try {
    const res = await applicationsApi.list({ per_page: 100 })
    applications.value = res.data || []
  } catch (e) {
    toast.error(parseApiError(e).message)
  } finally {
    loadingApps.value = false
  }
}

onMounted(async () => {
  try {
    const [dep, pos] = await Promise.allSettled([departmentsApi.list({ per_page: 100 }), positionsApi.list({ per_page: 100 })])
    if (dep.status === 'fulfilled') departments.value = (dep.value.data || []).map((d) => ({ value: d.id, label: d.name }))
    if (pos.status === 'fulfilled') positions.value = (pos.value.data || []).map((p) => ({ value: p.id, label: p.name || p.title }))
  } catch (e) { /* opsional */ }
  loadJobs()
  loadApplications()
})
</script>

<template>
  <div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <h2 class="text-xl font-bold">Rekrutmen</h2>
      <div class="flex gap-2">
        <BaseButton v-if="tab === 'jobs'" variant="primary" @click="openJob"><Plus class="w-4 h-4" /> Tambah Lowongan</BaseButton>
        <BaseButton v-else variant="primary" @click="openCand"><Plus class="w-4 h-4" /> Tambah Kandidat</BaseButton>
      </div>
    </div>

    <div role="tablist" class="tabs tabs-boxed bg-base-100 w-fit">
      <a role="tab" class="tab" :class="{ 'tab-active': tab === 'jobs' }" @click="tab = 'jobs'">Lowongan</a>
      <a role="tab" class="tab" :class="{ 'tab-active': tab === 'pipeline' }" @click="tab = 'pipeline'">Pipeline Kandidat</a>
    </div>

    <div v-show="tab === 'jobs'" class="card bg-base-100 shadow-sm">
      <div class="card-body">
        <div v-if="loadingJobs" class="flex justify-center py-10"><span class="loading loading-spinner text-primary"></span></div>
        <EmptyState v-else-if="!jobs.length" title="Belum ada lowongan" />
        <div v-else class="overflow-x-auto">
          <table class="table table-zebra">
            <thead><tr><th>Posisi</th><th>Departemen</th><th>Tipe</th><th>Dibuka</th><th>Status</th></tr></thead>
            <tbody>
              <tr v-for="j in jobs" :key="j.id">
                <td class="font-medium">{{ j.title }}</td>
                <td>{{ j.department?.name || '-' }}</td>
                <td>{{ j.employment_type }}</td>
                <td>{{ formatDate(j.created_at) }}</td>
                <td><StatusBadge :status="j.status" /></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div v-show="tab === 'pipeline'">
      <div v-if="loadingApps" class="flex justify-center py-10"><span class="loading loading-spinner text-primary"></span></div>
      <div v-else class="grid grid-flow-col auto-cols-[minmax(230px,1fr)] gap-3 overflow-x-auto pb-2">
        <div v-for="stage in stages" :key="stage" class="bg-base-200 rounded-lg p-3">
          <div class="flex items-center justify-between mb-2">
            <span class="font-medium capitalize">{{ stage }}</span>
            <span class="badge badge-sm">{{ appsByStage(stage).length }}</span>
          </div>
          <div class="space-y-2">
            <div v-for="app in appsByStage(stage)" :key="app.id" class="card bg-base-100 shadow-sm">
              <div class="card-body p-3 gap-2">
                <p class="font-medium text-sm">{{ app.candidate?.name || ('Kandidat #' + app.candidate_id) }}</p>
                <p class="text-xs text-base-content/60">{{ app.job_posting?.title || '-' }}</p>
                <select class="select select-bordered select-xs" :value="app.stage" @change="moveStage(app, $event.target.value)">
                  <option v-for="s in stages" :key="s" :value="s">{{ s }}</option>
                </select>
              </div>
            </div>
            <p v-if="!appsByStage(stage).length" class="text-xs text-base-content/40 text-center py-2">Kosong</p>
          </div>
        </div>
      </div>
    </div>

    <BaseModal v-model="showJob" title="Tambah Lowongan">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <div class="md:col-span-2"><BaseInput v-model="jobForm.title" label="Judul Posisi" :error="jobErrors.title" required /></div>
        <BaseSelect v-model="jobForm.department_id" label="Departemen" :options="departments" placeholder="Pilih" :error="jobErrors.department_id" />
        <BaseSelect v-model="jobForm.position_id" label="Posisi" :options="positions" placeholder="Pilih" :error="jobErrors.position_id" />
        <BaseSelect v-model="jobForm.employment_type" label="Tipe" :options="JOB_EMPLOYMENT_TYPE" placeholder="Pilih" :error="jobErrors.employment_type" />
        <BaseSelect v-model="jobForm.status" label="Status" :options="JOB_STATUS" :error="jobErrors.status" />
        <div class="md:col-span-2 form-control">
          <label class="label"><span class="label-text font-medium">Deskripsi</span></label>
          <textarea v-model="jobForm.description" class="textarea textarea-bordered" rows="3"></textarea>
        </div>
      </div>
      <template #actions>
        <BaseButton variant="ghost" @click="showJob = false">Batal</BaseButton>
        <BaseButton variant="primary" :loading="savingJob" @click="submitJob">Simpan</BaseButton>
      </template>
    </BaseModal>

    <BaseModal v-model="showCand" title="Tambah Kandidat">
      <div class="space-y-3">
        <BaseInput v-model="candForm.name" label="Nama Kandidat" :error="candErrors.name" required />
        <BaseInput v-model="candForm.email" label="Email" type="email" :error="candErrors.email" />
        <BaseInput v-model="candForm.phone" label="Telepon" :error="candErrors.phone" />
        <BaseSelect v-model="candForm.job_posting_id" label="Lamar ke Lowongan (opsional)" :options="jobs.map((j) => ({ value: j.id, label: j.title }))" placeholder="Tanpa lamaran" />
      </div>
      <template #actions>
        <BaseButton variant="ghost" @click="showCand = false">Batal</BaseButton>
        <BaseButton variant="primary" :loading="savingCand" @click="submitCand">Simpan</BaseButton>
      </template>
    </BaseModal>
  </div>
</template>
