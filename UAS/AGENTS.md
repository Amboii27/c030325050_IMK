# AGENTS.md — Panduan Kolaborasi AI & Aturan Proyek

Dokumen ini menjadi panduan utama bagi agen AI dan pengembang selama mengerjakan proyek **Portal Akademi Keperawatan — Modul Jadwal Pelatihan dan Sertifikasi** (UAS Praktik IMK 2026).

---

## 1. Identitas Proyek

- **Mahasiswa:** Sultan Auliya Rahman (NIM: `C030325050`, Kelas: Teknik Informatika 3B)
- **Nomor Absen / Proyek:** 11
- **Institusi (Subjek Proyek):** Akademi Keperawatan (gunakan *placeholder* untuk identitas resmi)
- **Modul Khusus:** Jadwal Pelatihan dan Sertifikasi
- **Data Utama:** `trainings`
- **Repositori:** `https://github.com/Amboii27/c030325050_IMK.git`

---

## 2. Teknologi Wajib

- **Backend:** Laravel 13
- **Templating:** Blade
- **Styling:** Tailwind CSS (via Vite)
- **Interaktivitas Ringan:** Alpine.js
- **Database Lokal:** MySQL
- **Database Online:** PostgreSQL (Supabase)
- **Deployment:** Vercel (sesuai instruksi UAS)
- **Version Control:** Git & GitHub

---

## 3. Catatan Lingkungan Kerja Saat Ini

Berdasarkan pemeriksaan awal (22 Desember 2026):
- **PHP:** `8.2.12` (`D:\xampp\php\php.exe`) — **PERINGATAN:** Laravel 13 membutuhkan **PHP >= 8.3**. Sebelum inisialisasi Laravel 13, lingkungan PHP lokal perlu dinaikkan ke PHP 8.3/8.4.
- **Ekstensi PHP aktif:** `curl`, `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, `zip`.
- **Ekstensi belum aktif:** `pdo_pgsql`, `pgsql` (diperlukan jika menguji koneksi PostgreSQL Supabase langsung dari lokal), `gd` (opsional jika perlu manipulasi gambar).
- **Composer:** `2.10.2`
- **Node.js:** `v24.19.0`
- **npm:** `11.17.0` (di PowerShell gunakan `npm.cmd` karena Execution Policy memblokir `npm.ps1`).
- **Git:** `2.56.0.windows.2`

---

## 4. Arsitektur & Konvensi Kode

1. **Pola MVC Standar Laravel:**
   - Controller publik: `app/Http/Controllers/` (mis. `HomeController`, `TrainingController`, `NewsController`, `AnnouncementController`, `DeveloperController`).
   - Controller admin: `app/Http/Controllers/Admin/` (mis. `AuthController`, `DashboardController`, `TrainingController`, `NewsController`, `AnnouncementController`, `SettingController`, `StudyProgramController`, `FacilityController`).
   - Model Eloquent: `app/Models/` (`User`, `Training`, `News`, `Announcement`, `StudyProgram`, `Facility`, `SiteSetting`).
   - Validasi: gunakan `FormRequest` di `app/Http/Requests/` atau `$request->validate()` yang rapi dengan pesan Bahasa Indonesia.
2. **Kode Mudah Dipahami Mahasiswa:**
   - Hindari abstraksi berlebihan (jangan buat *Repository Pattern*, *Service Layer* kompleks, atau *event sourcing* tanpa kebutuhan nyata).
   - Gunakan penamaan class, method, dan variabel yang deskriptif.
   - Tambahkan komentar singkat pada logika yang penting saja.
3. **Bahasa:**
   - Antarmuka pengguna (UI), label form, pesan validasi, dan *flash message* wajib dalam **Bahasa Indonesia**.
   - Nama class, tabel, kolom database, dan file kode mengikuti konvensi standar Laravel (**Bahasa Inggris**).
4. **Kompatibilitas MySQL & PostgreSQL:**
   - Hindari query SQL mentah (*raw SQL*) yang spesifik MySQL seperti `DATE_FORMAT`, `ENUM` ketat yang sulit diubah, atau `LIKE` sensitif huruf besar/kecil di PostgreSQL.
   - Gunakan tipe `string` + validasi aplikasi untuk field status/kategori/metode agar migrasi lancar di kedua DBMS.
   - Untuk pencarian teks lintas DBMS, gunakan helper query atau `lower()` saat membandingkan kata kunci.
5. **Frontend (Blade + Tailwind + Alpine.js):**
   - Gunakan layout terpisah: `resources/views/layouts/app.blade.php` (publik) dan `resources/views/layouts/admin.blade.php` (admin).
   - Manfaatkan Blade Components untuk elemen berulang (kartu pelatihan, badge status, alert flash message, pagination).
   - Gunakan Alpine.js hanya untuk interaksi ringan (menu mobile, dropdown, modal konfirmasi hapus, filter responsif). Jangan tambahkan framework JS berat (React/Vue).

---

## 5. Aturan Ketat Proyek

- **DILARANG** mengarang identitas resmi institusi (nama asli, alamat asli, nomor telepon asli, akreditasi asli, nama direktur asli). Gunakan *placeholder* yang jelas seperti `[Nama Resmi Akademi Keperawatan]`.
- **DILARANG** membuat halaman "Tentang Akademi" tersendiri. Informasi institusi ditampilkan di dalam bagian Beranda.
- **DILARANG** menambahkan fitur di luar PRD (pembayaran online, LMS, portal KRS, multi-role kompleks, dll.).
- **DILARANG** membuat struktur database berlebihan.
- **DILARANG** menyimpan password, kredensial DB, `.env`, API key, atau secret apa pun di repositori Git.
- **WAJIB** menggunakan `.env.example` dengan nilai kosong/placeholder untuk dokumentasi variabel lingkungan.
- **WAJIB** mengonfirmasi kepada pengguna sebelum beralih ke tahap implementasi besar atau menjalankan perubahan lingkungan (seperti upgrade PHP).

---

## 6. Alur Kerja Git & Keamanan

- Pastikan `.gitignore` selalu mengecualikan `.env`, `/vendor`, `/node_modules`, `public/build` (kecuali strategi build Vercel membutuhkannya — akan didokumentasikan pada tahap deployment).
- Gunakan pesan commit yang ringkas dan bermakna dalam Bahasa Indonesia atau Inggris konsisten (mis. `docs: add project PRD and architecture docs`, `feat: add trainings catalog and admin CRUD`).
- Jangan melakukan `git push --force` atau menghapus riwayat commit.

---

## 7. Referensi Dokumen Proyek

- [`docs/PRD.md`](./docs/PRD.md) — Kebutuhan bisnis, fungsional, nonfungsional, dan kriteria selesai.
- [`docs/prompt-desain.md`](./docs/prompt-desain.md) — Arah visual, warna, tipografi, dan sistem desain IMK.
- [`docs/prompt-frontend.md`](./docs/prompt-frontend.md) — Panduan prompt implementasi frontend Blade + Tailwind + Alpine.js.
- [`docs/database-design.md`](./docs/database-design.md) — Skema database, relasi, dan kompatibilitas MySQL/PostgreSQL.
- [`docs/implementation-plan.md`](./docs/implementation-plan.md) — Tahapan implementasi, mitigasi risiko, dan rencana deployment Vercel.
