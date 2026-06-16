// Enum & opsi konsisten dengan backend (lihat API_BACKEND_HRMS.md)

export const ROLES = {
  ADMIN: 'admin',
  EMPLOYEE: 'employee',
}

export const EMPLOYEE_STATUS = ['active', 'inactive', 'resigned']
export const EMPLOYMENT_STATUS = ['permanent', 'contract', 'intern', 'probation']
export const GENDER = ['male', 'female']
export const ATTENDANCE_STATUS = ['present', 'late', 'absent', 'leave', 'holiday']
export const LEAVE_STATUS = ['pending', 'approved', 'rejected', 'cancelled']
export const PAYROLL_STATUS = ['draft', 'processed', 'paid']
export const JOB_EMPLOYMENT_TYPE = ['full_time', 'part_time', 'contract', 'intern']
export const JOB_STATUS = ['open', 'closed', 'draft']
export const APPLICATION_STAGE = ['applied', 'screening', 'interview', 'offer', 'hired', 'rejected']
export const INTERVIEW_TYPE = ['hr', 'technical', 'user', 'final']
export const INTERVIEW_RESULT = ['pending', 'passed', 'failed']

// Pemetaan status -> warna badge DaisyUI (design.md 2.4)
export const STATUS_BADGE = {
  active: 'badge-success',
  approved: 'badge-success',
  paid: 'badge-success',
  present: 'badge-success',
  passed: 'badge-success',
  hired: 'badge-success',
  open: 'badge-success',
  pending: 'badge-warning',
  draft: 'badge-warning',
  screening: 'badge-warning',
  probation: 'badge-warning',
  rejected: 'badge-error',
  absent: 'badge-error',
  inactive: 'badge-error',
  failed: 'badge-error',
  cancelled: 'badge-error',
  resigned: 'badge-error',
  closed: 'badge-error',
  late: 'badge-warning',
  processed: 'badge-info',
  leave: 'badge-info',
  holiday: 'badge-info',
  interview: 'badge-info',
  offer: 'badge-info',
  applied: 'badge-ghost',
}

export function labelize(value) {
  if (value === null || value === undefined || value === '') return '-'
  return String(value)
    .replace(/_/g, ' ')
    .replace(/\b\w/g, (c) => c.toUpperCase())
}
