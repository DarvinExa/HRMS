# HRMS — Human Resource Management System

Aplikasi HR all-in-one untuk mengelola karyawan tanpa repot spreadsheet. Kelola data pegawai, absensi, cuti, gaji, sampai rekrutmen dari satu dashboard yang rapi.

Dibangun dengan **Laravel** (REST API) di backend dan **Vue 3** (SPA) di frontend.

---

## Fitur

- **Autentikasi & Peran** — login berbasis token, dua peran: admin & karyawan.
- **Manajemen Karyawan** — CRUD data pegawai lengkap dengan departemen & status.
- **Absensi** — check-in / check-out harian, status otomatis (hadir / telat) sesuai jadwal kerja, waktu dihitung dalam WIB.
- **Cuti** — karyawan mengajukan cuti sendiri, admin menyetujui / menolak.
- **Penggajian** — proses payroll per periode, hitung gaji kotor & bersih, tandai diproses / dibayar, lengkap dengan slip gaji.
- **Rekrutmen (ATS internal)** — buat lowongan dan kelola pipeline kandidat ala kanban.
- **Laporan & Dashboard** — ringkasan dan grafik untuk bantu ambil keputusan.

### Siapa bisa akses apa?

| Modul | Admin | Karyawan |
| --- | :---: | :---: |
| Dashboard | Ya | Ya |
| Karyawan | Ya | — |
| Absensi | Semua | Punya sendiri |
| Cuti | Kelola | Ajukan sendiri |
| Penggajian | Proses | Lihat slip sendiri |
| Rekrutmen | Ya | — |
| Laporan | Ya | — |

> **Soal Rekrutmen:** ini ATS *internal* untuk HR, bukan halaman karier publik. Kandidat diinput manual oleh HR lalu digeser antar tahap di pipeline. Karyawan biasa tidak bisa mendaftar sendiri sebagai kandidat — memang didesain begitu.

---

## Tech Stack

**Backend**
- Laravel — framework REST API
- Laravel Sanctum — autentikasi berbasis token
- Spatie laravel-permission — manajemen peran & izin
- SQLite / MySQL — database

**Frontend**
- Vue 3 — framework UI
- Vite — build tool & dev server
- Pinia — state management
- Vue Router — routing SPA
- Tailwind CSS + daisyUI — styling & komponen UI
- Axios — HTTP client ke API

---

## Cara Jalanin

### Backend

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate

# DB default SQLite — bikin file kosong dulu
touch database/database.sqlite

# Migrasi + data contoh + akun login
php artisan migrate --seed

# Jalan di http://localhost:8000
php artisan serve
```

Akun default: `test@example.com` / `password`

### Frontend

```bash
cd frontend
npm install

# Arahkan ke API backend
echo "VITE_API_URL=http://localhost:8000/api/v1" > .env

# Jalan di http://localhost:5173
npm run dev
```

---

## Ide Pengembangan Selanjutnya

- Halaman karier publik agar kandidat eksternal bisa melamar sendiri.
- Notifikasi email untuk approval cuti & status payroll.
- Export PDF untuk slip gaji & laporan.
- Mode mobile / PWA agar absen bisa dari HP.
- Integrasi kalender untuk jadwal cuti tim.
- Dark mode (daisyUI sudah siap, tinggal diaktifkan).
- Audit log untuk melacak perubahan data.
