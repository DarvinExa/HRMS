import { defineStore } from 'pinia'
import { leaveRequestsApi } from '@/services/resource.service'

// Store cuti: aksi pengajuan dan keputusan (approve/reject).
export const useLeaveStore = defineStore('leave', () => {
  async function submit(payload) {
    const res = await leaveRequestsApi.create(payload)
    return res.data || res
  }

  async function decide(id, status) {
    const res = await leaveRequestsApi.update(id, { status })
    return res.data || res
  }

  return { submit, decide }
})
