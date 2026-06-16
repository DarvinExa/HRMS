import dayjs from 'dayjs'

export function formatDate(value, fallback = '-') {
  if (!value) return fallback
  const d = dayjs(value)
  return d.isValid() ? d.format('DD MMM YYYY') : fallback
}

export function formatDateTime(value, fallback = '-') {
  if (!value) return fallback
  const d = dayjs(value)
  return d.isValid() ? d.format('DD MMM YYYY, HH:mm') : fallback
}

export function formatTime(value, fallback = '-') {
  if (!value) return fallback
  const d = dayjs(value)
  return d.isValid() ? d.format('HH:mm') : fallback
}

// Waktu absensi dikirim server sebagai WIB (tanpa offset), jadi tampilkan apa
// adanya dan beri label WIB agar jelas dan seragam.
export function formatTimeWIB(value, fallback = '-') {
  if (!value) return fallback
  const d = dayjs(value)
  return d.isValid() ? `${d.format('HH:mm')} WIB` : fallback
}

// Money fields datang sebagai string decimal ("8500000.00")
export function formatCurrency(value, currency = 'IDR') {
  if (value === null || value === undefined || value === '') return '-'
  const num = Number(value)
  if (Number.isNaN(num)) return String(value)
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency,
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(num)
}

export function fullName(employee) {
  if (!employee) return '-'
  return [employee.first_name, employee.last_name].filter(Boolean).join(' ') || '-'
}

export function initials(name) {
  if (!name) return '?'
  return name
    .split(' ')
    .filter(Boolean)
    .slice(0, 2)
    .map((p) => p[0].toUpperCase())
    .join('')
}
