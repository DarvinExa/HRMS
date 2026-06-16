# HRMS Frontend — Ruang Planktons

Frontend HRMS berbasis **Vue 3 + Vite + Tailwind CSS + DaisyUI**, dibangun sesuai `design.md` dan **terintegrasi penuh** dengan backend Laravel (Sanctum) sesuai `API_BACKEND_HRMS.md`.

## Stack

- Vue 3 (Composition API, `<script setup>`)
- Vite
- Tailwind CSS 3 + DaisyUI (tema kustom `hrms`)
- Pinia (state management, modular store per domain)
- Vue Router 4 (auth guard + role guard)
- Axios (interceptor token + auto-logout 401)
- Chart.js + vue-chartjs, Lucide icons, Day.js

## Cara menjalankan (di laptop lokal)

Syarat: **Node.js 18+** dan npm.

```bash
# 1. Ekstrak zip, masuk ke folder
cd hrms-frontend

# 2. Install dependency
npm install

# 3. Set alamat backend
cp .env.example .env
# edit .env -> arahkan ke backend Laravel-mu (WAJIB termasuk /api/v1):
# VITE_API_URL=http://localhost:8000/api/v1

# 4. Jalankan dev server
npm run dev        # http://localhost:5173
```

Build produksi:

```bash
npm run build
npm run preview
```

> Pastikan backend Laravel jalan (`php artisan serve`) dan CORS mengizinkan origin `http://localhost:5173`. Untuk Sanctum berbasis token (Bearer) yang dipakai di sini, cukup pastikan `config/cors.php` mengizinkan path `api/*`.

## Konfigurasi

- `VITE_API_URL` — base URL backend, **harus** termasuk prefix `/api/v1`.

## Struktur

```
src/
├─ assets/         # css global
├─ components/
│  ├─ ui/          # BaseButton, BaseInput, BaseSelect, BaseModal, StatusBadge, Pagination
│  ├─ layout/      # Sidebar, Navbar
│  └─ shared/      # StatCard, EmptyState, ToastContainer
├─ composables/    # useToast, usePagination
├─ layouts/        # AppLayout, AuthLayout
├─ pages/          # auth, dashboard, employees, attendance, leave, payroll, recruitment, reports
├─ router/         # index.js (+ guards)
├─ services/       # api.js (axios), auth.service.js, resource.service.js
├─ stores/         # auth, ui, employee, attendance, leave, payroll, recruitment
└─ utils/          # constants.js, formatters.js
```

## Integrasi backend (lengkap)

Semua modul sudah terhubung ke endpoint backend:

- **Auth** — login / register / logout / me (Sanctum). Token disimpan di `localStorage` (`hrms_token`), dikirim sebagai `Authorization: Bearer`. Login gagal menangani respons **422** (error pada field `email`).
- **Karyawan** — list + filter (departemen/status) + pencarian + pagination + **CRUD** (tambah/edit/hapus) + halaman detail dengan tab **Data Pribadi / Kepegawaian / Dokumen** (dokumen diambil dari `employee-documents`).
- **Absensi** — **check-in & check-out** self-service (memakai `employee` dari user yang login) + rekap dengan filter status/tanggal.
- **Cuti** — ajukan cuti + approve / reject.
- **Penggajian** — list + filter periode/status + **Proses Payroll** (form) + **lihat Slip** + ubah status (processed / paid).
- **Rekrutmen** — daftar lowongan + **tambah lowongan**, pipeline kandidat (kanban) + **tambah kandidat & lamaran** + **pindah stage** kandidat.
- **Laporan** — tabel per jenis (karyawan/absensi/penggajian) + **ekspor CSV**.
- **Dashboard** — kartu statistik (karyawan aktif, hadir hari ini, cuti pending, payroll bulan ini) + **chart distribusi status cuti** + tabel cuti terbaru.

Semua pemanggilan API memakai service layer (`services/`) + store Pinia (`stores/`), pagination mengikuti paginator Laravel, dan error 422 dipetakan ke field form.

## Catatan / asumsi terhadap backend

Beberapa hal mengikuti asumsi karena backend belum menyediakan endpoint/field spesifik. Sesuaikan bila perlu:

1. **Enum master** (LeaveType, WorkSchedule, SalaryComponent, Role/Permission) belum ada endpoint-nya, jadi sebagian dropdown memakai enum statis di `src/utils/constants.js`.
2. **Payroll** dikirim dengan field `basic_salary`, `allowances`, `deductions` (selain `employee_id`, `period_month`, `period_year`). Jika nama field backend berbeda, error 422 akan muncul di form — sesuaikan di `pages/payroll/Payroll.vue`.
3. **Absensi** memakai `employee_id` dari relasi `employee` pada user yang login. Jika akun belum tertaut ke karyawan, tombol check-in dinonaktifkan.
4. **Dokumen karyawan** difilter dengan param `employee_id`; jika backend memakai nama lain, sesuaikan di `EmployeeDetail.vue`.
5. **Upload file** dokumen belum disertakan (backend memakai path string, bukan multipart) — tampilan saat ini menampilkan daftar + tautan file.
