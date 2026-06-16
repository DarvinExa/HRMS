import { defineStore } from 'pinia'
import { payrollsApi } from '@/services/resource.service'

// Store payroll: memproses payroll baru dan mengubah status (processed/paid).
export const usePayrollStore = defineStore('payroll', () => {
  async function run(payload) {
    const res = await payrollsApi.create(payload)
    return res.data || res
  }

  async function setStatus(id, status) {
    const res = await payrollsApi.update(id, { status })
    return res.data || res
  }

  return { run, setStatus }
})
