// Barrel export untuk semua Pinia store (pola modular sesuai design.md §8).
// createPinia() diinisialisasi di main.js.
export { useAuthStore } from './auth'
export { useUiStore } from './ui'
export { useEmployeeStore } from './employee'
export { useAttendanceStore } from './attendance'
export { useLeaveStore } from './leave'
export { usePayrollStore } from './payroll'
export { useRecruitmentStore } from './recruitment'
