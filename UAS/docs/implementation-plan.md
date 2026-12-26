# Rencana Implementasi — Portal Akademi Keperawatan

Dokumen ini memetakan tahapan pengerjaan proyek dari persiapan lingkungan hingga deployment ke **Vercel** + **PostgreSQL Supabase**.

---

## 1. Status Lingkungan Awal & Mitigasi Risiko

Hasil pemeriksaan workspace (22 Desember 2026):

| Komponen | Status Saat Ini | Catatan & Tindakan Sebelum Coding |
| :--- | :--- | :--- |
| **PHP** | `8.2.12` (`D:\xampp\php\php.exe`) | **BLOKER LARAVEL 13:** Laravel 13 membutuhkan **PHP >= 8.3** (dukungan PHP 8.2 sudah dihentikan). Perlu upgrade ke PHP 8.3/8.4 (atau pasang PHP 8.3+ portabel/Laragon/Herd). |
| **Ekstensi PHP** | `curl`, `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, `zip` aktif | `pdo_pgsql` dan `pgsql` belum aktif — aktifkan jika ingin menguji koneksi PostgreSQL Supabase dari lokal. `gd` opsional untuk olah gambar. |
| **Composer** | `2.10.2` | Siap digunakan. |
| **Node.js / npm** | `v24.19.0` / `11.17.0` | Siap digunakan. Di PowerShell gunakan `npm.cmd` karena Execution Policy memblokir `npm.ps1`. |
| **Git & GitHub** | `2.56.0.windows.2`, remote `origin` sudah terhubung | Repositori `c030325050_IMK` bersih pada branch `main`. |

> **Catatan Deployment Vercel & Media Upload:**  
> Di Vercel (serverless), filesystem bersifat sementara (*ephemeral*), sehingga file upload lokal ke `storage/app/public` **tidak persisten**. Pada tahap implementasi, kita perlu menyediakan opsi **URL gambar** (atau integrasi opsional Supabase Storage jika diperlukan) serta mengatur `SESSION_DRIVER=cookie` atau `database` dan `CACHE_STORE=array`/`database`.

---

## 2. Tahapan Pengerjaan (*Milestones*)

### Fase 0 — Persetujuan Dokumentasi & Persiapan Lingkungan
- [x] Periksa workspace dan tool lokal.
- [x] Susun 6 dokumen perencanaan (`PRD.md`, `AGENTS.md`, `prompt-desain.md`, `prompt-frontend.md`, `database-design.md`, `implementation-plan.md`).
- [ ] Review & persetujuan pengguna atas dokumentasi.
- [ ] Pastikan PHP >= 8.3 tersedia dan aktif pada terminal lokal.

### Fase 1 — Inisialisasi Proyek Laravel 13
- [ ] Install Laravel 13 di direktori proyek (tanpa menghapus `docs/`, `AGENTS.md`, dan `README.md`).
- [ ] Konfigurasi Tailwind CSS + Vite + Alpine.js (`npm.cmd install`).
- [ ] Konfigurasi `.env` lokal ke **MySQL** (dan pastikan `.env` masuk `.gitignore`).
- [ ] Perbarui `.env.example` dengan placeholder untuk MySQL, Supabase PostgreSQL, dan kredensial admin awal.

### Fase 2 — Database, Model, & Seeder
- [ ] Buat migrasi untuk: `trainings`, `news`, `announcements`, `study_programs`, `facilities`, dan `site_settings`.
- [ ] Buat model Eloquent beserta `$fillable`, `$casts`, dan *query scope* sederhana (mis. `published()`, `publicVisible()`).
- [ ] Buat seeder data contoh/placeholder (`AdminUserSeeder`, `SiteSettingSeeder`, `TrainingSeeder`, `NewsSeeder`, `AnnouncementSeeder`, `StudyProgramSeeder`, `FacilitySeeder`).
- [ ] Jalankan `php artisan migrate --seed` pada MySQL lokal dan verifikasi isi tabel.

### Fase 3 — Panel Admin & Autentikasi
- [ ] Buat login & logout admin (`Admin\AuthController`) + middleware `auth` pada grup `/admin`.
- [ ] Buat layout `resources/views/layouts/admin.blade.php` + komponen flash message & modal konfirmasi hapus.
- [ ] Bangun **Dashboard Admin** (statistik ringkas & pelatihan terbaru).
- [ ] Bangun **CRUD Pelatihan (`trainings`)** dengan validasi lengkap & slug otomatis.
- [ ] Bangun **CRUD Berita (`news`)**.
- [ ] Bangun **CRUD Pengumuman (`announcements`)**.
- [ ] Bangun **CRUD Program Studi**, **CRUD Fasilitas**, dan **Pengaturan Informasi Publik (`site_settings`)**.

### Fase 4 — Halaman Publik & Penyempurnaan IMK
- [ ] Buat layout `resources/views/layouts/app.blade.php` (navbar sticky + footer konsisten).
- [ ] Buat komponen `<x-training-card>` dan `<x-status-badge>`.
- [ ] Bangun **Beranda** (hero, sambutan, pelatihan unggulan, visi & misi, program studi, fasilitas, berita & pengumuman terbaru).
- [ ] Bangun **Katalog Pelatihan** (`/pelatihan` dengan pencarian, filter kategori/status, paginasi) & **Detail Pelatihan** (`/pelatihan/{slug}`).
- [ ] Bangun **Daftar & Detail Berita** serta **Daftar & Detail Pengumuman**.
- [ ] Bangun **Tentang Pengembang** (`/tentang-pengembang`) untuk **Sultan Auliya Rahman**.
- [ ] Audit responsivitas mobile/tablet/desktop, kontras warna, aksesibilitas dasar, dan bahasa UI.

### Fase 5 — Pengujian & Kontrol Versi
- [ ] Uji manual seluruh alur publik (pencarian, filter, paginasi, detail, empty state).
- [ ] Uji manual seluruh alur admin (proteksi auth, login/logout, CRUD semua modul, update informasi publik).
- [ ] Pastikan tidak ada kredensial/API key di file yang ter-track Git (`git status` & `git diff`).
- [ ] Commit bertahap yang rapi dan push ke GitHub.

### Fase 6 — Koneksi Supabase PostgreSQL & Deployment Vercel
- [ ] Siapkan proyek Supabase dan catat connection string PostgreSQL (hanya di environment variable lokal/Vercel, bukan di Git).
- [ ] Jalankan migrasi & seeder ke database PostgreSQL Supabase (gunakan *Transaction Pooler* / *Session Pooler* sesuai kebutuhan Vercel).
- [ ] Siapkan konfigurasi Vercel (`vercel.json` dan entrypoint `api/index.php` sesuai runtime PHP Vercel yang digunakan).
- [ ] Set seluruh environment variables di dashboard Vercel (`APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, `DB_CONNECTION=pgsql`, variabel koneksi DB Supabase, dll.).
- [ ] Deploy, verifikasi seluruh halaman publik & admin di URL produksi Vercel.

---

## 3. Checklist Keamanan Repository

- [ ] `.env` tidak pernah di-commit.
- [ ] Password admin dan URL database Supabase hanya diletakkan di `.env` lokal dan Environment Variables Vercel.
- [ ] `.env.example` hanya berisi nama variabel dan nilai placeholder kosong.
- [ ] `APP_DEBUG=false` saat produksi di Vercel.
- [ ] Validasi server aktif di seluruh endpoint `POST`/`PUT`/`DELETE`.
