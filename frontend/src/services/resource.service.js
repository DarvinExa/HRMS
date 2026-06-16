import api from './api'

// Factory untuk resource RESTful standar (apiResource Laravel).
// Semua resource punya pola sama: index/store/show/update/destroy.
export function createResource(path) {
  return {
    list(params = {}) {
      return api.get(`/${path}`, { params }).then((r) => r.data)
    },
    get(id) {
      return api.get(`/${path}/${id}`).then((r) => r.data.data)
    },
    create(payload) {
      return api.post(`/${path}`, payload).then((r) => r.data)
    },
    update(id, payload) {
      return api.put(`/${path}/${id}`, payload).then((r) => r.data)
    },
    remove(id) {
      return api.delete(`/${path}/${id}`).then((r) => r.data)
    },
  }
}

export const employeesApi = createResource('employees')
export const departmentsApi = createResource('departments')
export const positionsApi = createResource('positions')
export const employeeDocumentsApi = createResource('employee-documents')
export const attendancesApi = createResource('attendances')
export const leaveRequestsApi = createResource('leave-requests')
export const leaveTypesApi = createResource('leave-types')
export const leaveBalancesApi = createResource('leave-balances')
export const payrollsApi = createResource('payrolls')
export const jobPostingsApi = createResource('job-postings')
export const applicationsApi = createResource('applications')
export const interviewsApi = createResource('interviews')
export const candidatesApi = createResource('candidates')
