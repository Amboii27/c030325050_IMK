# Portal Akademi Keperawatan Andalas

Aplikasi web **Sistem Informasi Akademi Keperawatan Andalas** dengan modul khusus **Jadwal Pelatihan dan Sertifikasi** (data utama: `trainings`), dikembangkan untuk memenuhi **Ujian Akhir Semester (UAS) Praktik mata kuliah Interaksi Manusia dan Komputer (IMK) 2026**.

---

## Identitas Mahasiswa

- **Nama:** Sultan Auliya Rahman
- **NIM:** `C030325050`
- **Kelas / Prodi:** Teknik Informatika 3B (D3)
- **Mata Kuliah:** Interaksi Manusia dan Komputer (IMK) — WEB
- **Nomor Proyek:** 11
- **Institusi Subjek Proyek:** Akademi Keperawatan Andalas
- **Repository GitHub:** https://github.com/Amboii27/c030325050_IMK
- **Website Online (Vercel):** https://c030325050-imk-uas.vercel.app
- **Link youtube:** https://youtu.be/8JdFVetQNXU?si=lWSMzmGlq_6cjy60
- **Link supabase:** https://upiikgwwhqhsnbdlxqmw.supabase.co

---

## Tujuan Proyek

1. Menyediakan portal informasi **Akademi Keperawatan Andalas** yang bersih, responsif, dan mudah dipahami pengunjung.
2. Menyediakan katalog **Jadwal Pelatihan dan Sertifikasi** yang mendukung pencarian, filter kategori/status, serta detail gelombang, instruktur, dan pendaftaran peserta.
3. Menyediakan **Panel Admin** untuk mengelola data pelatihan, jadwal gelombang, dan memantau pendaftaran peserta.
4. Menerapkan prinsip kegunaan (*usability*), hierarki visual, aksesibilitas dasar, serta responsivitas (**360px** mobile hingga **1366px** desktop).

---

## Teknologi yang Digunakan

- **Backend:** PHP `^8.3` (lokal: PHP `8.4.29`), Laravel Framework `^13.0`
- **Frontend:** Laravel Blade, Tailwind CSS `^4.0`, Alpine.js `^3.17.6`, Vite `^7.0.7`
- **Database Lokal:** MySQL (XAMPP — `portal_akademi_keperawatan`)
- **Database Online:** PostgreSQL (Supabase)
- **Deployment:** Vercel
- **Desain UI:** Google Stitch (ekspor tersimpan di `UAS/design/`)

Daftar lengkap dependensi tersedia pada [`libraries.txt`](./libraries.txt).

---

## Fitur Utama

### Halaman Publik
- **Beranda (`/`):** Hero, ringkasan statistik langsung dari database, pelatihan terdekat/unggulan, sambutan pimpinan, visi & misi, fasilitas, serta footer konsisten.
- **Katalog Pelatihan & Sertifikasi (`/pelatihan`):** Pencarian kata kunci, filter kategori & status pendaftaran, dan paginasi.
- **Detail Pelatihan (`/pelatihan/{slug}`):** Deskripsi program, jadwal gelombang, informasi instruktur, kuota, sertifikasi, dan daftar peserta terdaftar.
- **Tentang Pengembang (`/tentang-pengembang`):** Profil Sultan Auliya Rahman (`C030325050`) dengan foto profil berbentuk lingkaran.

### Panel Admin
- **Dashboard Admin (`/admin/dashboard`):** Ringkasan metrik pelatihan, jadwal gelombang, instruktur, pendaftaran peserta, serta tabel pelatihan & pendaftaran terbaru.
- **Manajemen Pelatihan (`/admin/trainings`):** CRUD lengkap dengan validasi, live preview upload gambar (mendukung Supabase Storage / URL gambar langsung), dan slug otomatis.
- **Manajemen Jadwal & Gelombang (`/admin/schedules`):** CRUD jadwal gelombang, instruktur, serta periode buka/tutup pendaftaran dengan badge status otomatis.
- **Daftar Pendaftaran Peserta (`/admin/registrations`):** Menampilkan peserta, kode pendaftaran, status pendaftaran, status sertifikasi, dan nomor sertifikat.

---

## Struktur Repository

```text
c030325050_IMK/
├── docs/
│   ├── PRD.md                     # Product Requirements Document
│   ├── prompt-desain.md           # Panduan prompt desain UI/UX
│   ├── prompt-frontend.md         # Panduan prompt implementasi frontend
│   ├── daftar-revisi.md           # Riwayat revisi desain & antarmuka
│   ├── diagram-proyek.md          # Diagram arsitektur & ERD (Mermaid)
│   ├── database-design.md         # Rancangan skema basis data
│   ├── deployment-guide.md        # Panduan Supabase & Vercel
│   ├── implementation-plan.md     # Rencana implementasi bertahap
│   └── prompts/                   # Arsip prompt proyek
├── laravel-akper/                 # Source code utama aplikasi Laravel 13
├── UAS/                           # Ekspor desain Google Stitch & berkas pendukung awal
├── Laporan_UAS_IMK_Sultan_Auliya_Rahman_C030325050.docx
├── .gitignore
├── AGENTS.md
├── libraries.txt
└── README.md
```

---

## Cara Menjalankan Website Secara Lokal

1. Masuk ke folder aplikasi Laravel:
   ```powershell
   cd "D:\xampp\htdocs\IMK UAS\laravel-akper"
   ```
2. Pastikan **MySQL XAMPP** aktif dengan database `portal_akademi_keperawatan` sudah terisi, lalu sesuaikan `.env` lokal (**jangan** commit `.env`).
3. Buat tautan penyimpanan publik (jika belum ada):
   ```powershell
   php artisan storage:link
   ```
4. Jalankan server pengembangan (gunakan PHP `>= 8.3`, mis. PHP `8.4.29`):
   ```powershell
   php artisan serve
   ```
5. Buka di browser:
   - Halaman Publik: `http://127.0.0.1:8000`
   - Panel Admin: `http://127.0.0.1:8000/admin/dashboard`
