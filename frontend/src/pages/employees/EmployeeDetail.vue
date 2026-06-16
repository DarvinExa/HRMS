<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { ArrowLeft, FileText } from 'lucide-vue-next'
import { employeesApi, employeeDocumentsApi } from '@/services/resource.service'
import { parseApiError } from '@/services/api'
import { fullName, formatDate, initials } from '@/utils/formatters'
import { labelize } from '@/utils/constants'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import EmptyState from '@/components/shared/EmptyState.vue'

const route = useRoute()
const router = useRouter()
const employee = ref(null)
const loading = ref(true)
const error = ref('')
const tab = ref('personal')

const documents = ref([])
const loadingDocs = ref(false)
const docsLoaded = ref(false)

async function loadDocuments() {
  if (docsLoaded.value) return
  loadingDocs.value = true
  try {
    const res = await employeeDocumentsApi.list({ employee_id: route.params.id, per_page: 100 })
    documents.value = res.data || []
    docsLoaded.value = true
  } catch (e) {
    /* dokumen opsional */
  } finally {
    loadingDocs.value = false
  }
}

function selectTab(name) {
  tab.value = name
  if (name === 'documents') loadDocuments()
}

onMounted(async () => {
  try {
    employee.value = await employeesApi.get(route.params.id)
  } catch (e) {
    error.value = parseApiError(e).message
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <div class="space-y-4">
    <BaseButton variant="ghost" size="sm" @click="router.back()"><ArrowLeft class="w-4 h-4" /> Kembali</BaseButton>

    <div v-if="loading" class="flex justify-center py-16"><span class="loading loading-spinner text-primary"></span></div>
    <div v-else-if="error" class="alert alert-error"><span>{{ error }}</span></div>

    <div v-else-if="employee" class="space-y-4">
      <div class="card bg-base-100 shadow-sm">
        <div class="card-body flex-row items-center gap-4">
          <div class="avatar placeholder">
            <div class="bg-primary text-primary-content rounded-full w-16">
              <span class="text-xl">{{ initials(fullName(employee)) }}</span>
            </div>
          </div>
          <div class="flex-1">
            <h2 class="text-xl font-bold">{{ fullName(employee) }}</h2>
            <p class="text-base-content/60">{{ employee.position?.name || employee.position?.title || '-' }}</p>
          </div>
          <StatusBadge :status="employee.status" />
        </div>
      </div>

      <div role="tablist" class="tabs tabs-boxed bg-base-100 w-fit">
        <a role="tab" class="tab" :class="{ 'tab-active': tab === 'personal' }" @click="selectTab('personal')">Data Pribadi</a>
        <a role="tab" class="tab" :class="{ 'tab-active': tab === 'employment' }" @click="selectTab('employment')">Kepegawaian</a>
        <a role="tab" class="tab" :class="{ 'tab-active': tab === 'documents' }" @click="selectTab('documents')">Dokumen</a>
      </div>

      <div class="card bg-base-100 shadow-sm">
        <div class="card-body">
          <dl v-if="tab === 'personal'" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div><dt class="text-xs text-base-content/50">No. Pegawai</dt><dd class="font-mono">{{ employee.employee_number || '-' }}</dd></div>
            <div><dt class="text-xs text-base-content/50">Email</dt><dd>{{ employee.email || '-' }}</dd></div>
            <div><dt class="text-xs text-base-content/50">Telepon</dt><dd>{{ employee.phone || '-' }}</dd></div>
            <div><dt class="text-xs text-base-content/50">Jenis Kelamin</dt><dd>{{ labelize(employee.gender) }}</dd></div>
          </dl>
          <dl v-else-if="tab === 'employment'" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div><dt class="text-xs text-base-content/50">Departemen</dt><dd>{{ employee.department?.name || '-' }}</dd></div>
            <div><dt class="text-xs text-base-content/50">Posisi</dt><dd>{{ employee.position?.name || employee.position?.title || '-' }}</dd></div>
            <div><dt class="text-xs text-base-content/50">Status Kepegawaian</dt><dd>{{ labelize(employee.employment_status) }}</dd></div>
            <div><dt class="text-xs text-base-content/50">Tanggal Bergabung</dt><dd>{{ formatDate(employee.hire_date) }}</dd></div>
          </dl>
          <div v-else>
            <div v-if="loadingDocs" class="flex justify-center py-8"><span class="loading loading-spinner text-primary"></span></div>
            <EmptyState v-else-if="!documents.length" title="Belum ada dokumen" />
            <ul v-else class="divide-y divide-base-200">
              <li v-for="doc in documents" :key="doc.id" class="flex items-center gap-3 py-3">
                <FileText class="w-5 h-5 text-primary shrink-0" />
                <div class="flex-1 min-w-0">
                  <p class="font-medium truncate">{{ doc.name || doc.title || labelize(doc.document_type) || ('Dokumen #' + doc.id) }}</p>
                  <p class="text-xs text-base-content/50">{{ labelize(doc.document_type) }} · {{ formatDate(doc.created_at) }}</p>
                </div>
                <a v-if="doc.file_path" :href="doc.file_path" target="_blank" rel="noopener" class="btn btn-ghost btn-xs">Lihat</a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
