# Product Requirements Document (PRD)
## Portal Akademi Keperawatan — Modul Jadwal Pelatihan dan Sertifikasi

> **Status Dokumen:** Draft Awal (Tahap Analisis & Dokumentasi)  
> **Tanggal:** 22 Desember 2026  
> **Mahasiswa / Pengembang:** Sultan Auliya Rahman (NIM: C030325050, Kelas: Teknik Informatika 3B)  
> **Nomor Absen / Proyek:** 11  
> **Mata Kuliah:** Praktik Interaksi Manusia dan Komputer (IMK) — WEB  
> **Repositori:** `c030325050_IMK`

---

## 1. Ringkasan Proyek

Proyek ini adalah pembangunan **Portal Web Akademi Keperawatan** yang profesional, responsif, dan informatif sebagai pemenuhan Ujian Akhir Semester (UAS) Praktik mata kuliah IMK (WEB) tahun 2026. Selain menyajikan profil ringkas institusi langsung di halaman beranda (sambutan, visi & misi, program studi, fasilitas, berita, dan pengumuman), portal ini berfokus pada modul khusus **Jadwal Pelatihan dan Sertifikasi** berbasis tabel utama `trainings` serta panel admin untuk mengelola seluruh konten publik secara mandiri.

Seluruh identitas resmi institusi yang belum tersedia wajib menggunakan *placeholder* (contoh: `[Nama Resmi Akademi Keperawatan]`, `[Alamat Kampus]`, `[Nama Direktur]`).

---

## 2. Latar Belakang

Institusi pendidikan keperawatan membutuhkan media informasi digital yang rapi dan mudah diakses oleh calon peserta, mahasiswa, tenaga keperawatan, serta masyarakat umum untuk menemukan informasi jadwal pelatihan dan sertifikasi profesi. Tanpa katalog terpusat, informasi seperti jadwal, kuota, biaya, status pendaftaran, dan persyaratan sering tersebar di berbagai pengumuman manual sehingga menyulitkan pencarian dan meningkatkan risiko informasi tidak mutakhir.

Dari sisi IMK, portal ini juga menjadi sarana penerapan prinsip kegunaan (*usability*), hierarki visual yang jelas, aksesibilitas dasar, navigasi yang sederhana, dan umpan balik interaksi yang konsisten bagi pengunjung publik maupun administrator.

---

## 3. Tujuan Sistem

1. Menyediakan portal informasi **Akademi Keperawatan** yang rapi, mudah dipahami, dan responsif di perangkat desktop maupun mobile.
2. Menyediakan katalog **Jadwal Pelatihan dan Sertifikasi** (`trainings`) yang mudah dicari, disaring, dan dibaca detailnya oleh publik.
3. Memberikan kemudahan bagi **Admin** untuk mengelola data pelatihan, berita, pengumuman, serta informasi halaman publik tanpa perlu mengubah kode sumber.
4. Menerapkan prinsip desain antarmuka dan interaksi manusia-komputer (konsistensi navigasi, kontras terbaca, struktur informasi terkelompok, pesan validasi jelas).
5. Memenuhi persyaratan teknis UAS: Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL Supabase (online), Git/GitHub, dan deployment ke Vercel.

---

## 4. Target Pengguna

| Jenis Pengguna | Deskripsi | Kebutuhan Utama |
| :--- | :--- | :--- |
| **Pengunjung Publik** (Calon peserta, mahasiswa, perawat, masyarakat umum) | Pengguna tanpa akun yang mengakses halaman publik. | Melihat informasi institusi di beranda, membaca berita & pengumuman, mencari & memfilter jadwal pelatihan/sertifikasi, membaca detail pelatihan, dan melihat profil pengembang. |
| **Administrator** (Pengelola portal) | Pengguna terautentikasi yang mengelola konten portal. | Login aman, memantau ringkasan data di dashboard, melakukan CRUD pelatihan, berita, pengumuman, serta memperbarui konten informasi publik. |

---

## 5. Ruang Lingkup

### 5.1 Termasuk dalam Ruang Lingkup (*In-Scope*)
- Halaman publik terintegrasi dengan navigasi yang ringkas (tanpa halaman "Tentang Akademi" tersendiri).
- Informasi institusi (sambutan, visi & misi, program studi, fasilitas) ditampilkan sebagai bagian dari **Beranda** dan dikelola dari panel admin.
- Katalog pelatihan & sertifikasi (`trainings`) lengkap dengan pencarian, filter status/kategori, dan paginasi.
- Halaman detail pelatihan & sertifikasi.
- Daftar & detail berita serta pengumuman.
- Halaman **Tentang Pengembang**.
- Footer informatif.
- Autentikasi login/logout admin.
- Panel admin: Dashboard ringkasan, CRUD `trainings`, CRUD berita, CRUD pengumuman, dan pengelolaan informasi publik (pengaturan beranda, program studi, fasilitas, kontak footer).

### 5.2 Di Luar Ruang Lingkup (*Out-of-Scope*)
- Halaman terpisah "Tentang Akademi".
- Registrasi akun publik / portal mahasiswa (KRS, KHS, absensi).
- Sistem pembayaran online / *payment gateway*.
- *Learning Management System* (LMS) / kelas daring / ujian online.
- Penerbitan & verifikasi e-sertifikat otomatis berbasis QR.
- Multi-role kompleks (super admin, editor, finance, dll.) — cukup satu peran `admin`.
- Pendaftaran pelatihan langsung bertransaksi di dalam sistem (cukup tautan/kontak pendaftaran eksternal jika diisi oleh admin pada field `registration_url` atau `contact_info`).

---

## 6. Kebutuhan Fungsional

| Kode | Kategori | Kebutuhan Fungsional | Prioritas |
| :--- | :--- | :--- | :--- |
| FR-01 | Publik | Menampilkan **Beranda** berisi hero, sambutan pimpinan, ringkasan pelatihan unggulan/terdekat, visi & misi, program studi, fasilitas, berita terbaru, dan pengumuman terbaru. | Wajib |
| FR-02 | Publik | Menampilkan **Berita** dalam bentuk daftar berpaginasi dan halaman detail berita. | Wajib |
| FR-03 | Publik | Menampilkan **Pengumuman** dalam bentuk daftar berpaginasi dan halaman detail pengumuman. | Wajib |
| FR-04 | Publik | Menampilkan **Katalog Pelatihan dan Sertifikasi** (`trainings`) dengan pencarian judul/materi, filter kategori, filter status (`buka`, `tutup`, `selesai`, `segera`), dan paginasi. | Wajib |
| FR-05 | Publik | Menampilkan **Detail Pelatihan** lengkap: judul, kategori, deskripsi, jadwal mulai/selesai, lokasi/metode, narasumber/instruktur, kuota, biaya, persyaratan, sertifikasi yang diperoleh, status, dan kontak/tautan pendaftaran. | Wajib |
| FR-06 | Publik | Menampilkan halaman **Tentang Pengembang** berisi foto profil, nama Sultan Auliya Rahman, Program Studi Teknik Informatika, keterangan sebagai pengembang website, dan tujuan pembuatan proyek UAS. | Wajib |
| FR-07 | Publik | Menampilkan **Footer** konsisten di seluruh halaman publik berisi identitas placeholder institusi, alamat, kontak, jam layanan, navigasi cepat, dan kredit proyek UAS. | Wajib |
| FR-08 | Admin | Menyediakan halaman **Login Admin** dengan validasi email & password serta fitur **Logout** yang aman. | Wajib |
| FR-09 | Admin | Menyediakan **Dashboard Admin** berisi ringkasan jumlah pelatihan, pelatihan berstatus buka, berita, pengumuman, serta pintasan aksi cepat dan daftar pelatihan terbaru. | Wajib |
| FR-10 | Admin | Menyediakan **CRUD Pelatihan (`trainings`)** lengkap dengan validasi input, slug otomatis, upload/URL gambar opsional, dan konfirmasi sebelum hapus. | Wajib |
| FR-11 | Admin | Menyediakan **CRUD Berita (`news`)** lengkap dengan status publikasi (`draft`/`published`), tanggal terbit, ringkasan, isi, dan gambar sampul opsional. | Wajib |
| FR-12 | Admin | Menyediakan **CRUD Pengumuman (`announcements`)** lengkap dengan prioritas (`normal`/`penting`), status publikasi, dan tanggal tayang. | Wajib |
| FR-13 | Admin | Menyediakan fitur **Pengelolaan Informasi Publik** untuk memperbarui sambutan, visi & misi, kontak footer, serta data program studi dan fasilitas yang tampil di beranda. | Wajib |
| FR-14 | UX | Menyediakan umpan balik jelas (*flash message* sukses/gagal, pesan error validasi berbahasa Indonesia, *empty state* ketika data kosong). | Wajib |

---

## 7. Kebutuhan Nonfungsional

1. **Usability (IMK):** Navigasi jelas maksimal 5–6 menu utama, alur CRUD konsisten, label formulir berbahasa Indonesia, pesan validasi spesifik di dekat input.
2. **Responsivitas:** Tampilan optimal di layar mobile (≥ 360px), tablet (≥ 768px), dan desktop (≥ 1024px) menggunakan Tailwind CSS.
3. **Aksesibilitas Dasar:** Kontras warna memenuhi standar keterbacaan (WCAG AA), atribut `alt` pada gambar, *semantic HTML* (`header`, `nav`, `main`, `section`, `footer`), dan fokus keyboard terlihat jelas.
4. **Performa:** Query daftar menggunakan paginasi (`paginate()`), hanya mengambil data berstatus publikasi di halaman publik, dan aset frontend dibangun rapi via Vite.
5. **Keamanan:**
   - Autentikasi menggunakan hashing password standar Laravel (`bcrypt`/Argon2).
   - Proteksi CSRF di seluruh form (`@csrf`).
   - Proteksi rute admin menggunakan middleware `auth`.
   - Validasi input di server melalui *Form Request* / `$request->validate()`.
   - Sanitasi & escaping output Blade (`{{ ... }}`) untuk mencegah XSS.
   - Tidak ada kredensial, password, atau API key yang disimpan di repositori Git.
6. **Portabilitas Database:** Migrasi Laravel menggunakan tipe kolom standar yang kompatibel di **MySQL** (lokal) dan **PostgreSQL Supabase** (online).
7. **Keterbacaan Kode:** Struktur MVC standar Laravel, penamaan jelas, komentar secukupnya, sehingga mudah dipahami dan dipresentasikan oleh mahasiswa.

---

## 8. Daftar Halaman Publik

> Catatan: Sesuai aturan proyek, **tidak ada halaman "Tentang Akademi" tersendiri**. Sambutan, visi & misi, program studi, dan fasilitas ditampilkan di dalam bagian Beranda.

| No | Halaman | Rute | Konten Utama |
| :--- | :--- | :--- | :--- |
| 1 | **Beranda** | `/` | Hero, Sambutan, Pelatihan Terdekat/Unggulan, Visi & Misi, Program Studi, Fasilitas, Berita Terbaru, Pengumuman Terbaru. |
| 2 | **Daftar Berita** | `/berita` | Grid/list berita terpublikasi + pencarian sederhana + paginasi. |
| 3 | **Detail Berita** | `/berita/{slug}` | Judul, tanggal, gambar sampul, isi berita, tombol kembali & berita terkait. |
| 4 | **Daftar Pengumuman** | `/pengumuman` | Daftar pengumuman terpublikasi, penanda penting, paginasi. |
| 5 | **Detail Pengumuman** | `/pengumuman/{slug}` | Judul, tanggal tayang, prioritas, isi lengkap pengumuman. |
| 6 | **Katalog Pelatihan & Sertifikasi** | `/pelatihan` | Pencarian, filter kategori & status, kartu jadwal pelatihan/sertifikasi, paginasi. |
| 7 | **Detail Pelatihan** | `/pelatihan/{slug}` | Informasi lengkap jadwal, lokasi/metode, kuota, biaya, instruktur, syarat, sertifikat, status, dan kontak/tautan pendaftaran. |
| 8 | **Tentang Pengembang** | `/tentang-pengembang` | Foto profil, nama Sultan Auliya Rahman, NIM C030325050, Program Studi Teknik Informatika (3B), keterangan pengembang website, tujuan proyek UAS. |

---

## 9. Daftar Halaman Admin

| No | Halaman | Rute | Konten Utama |
| :--- | :--- | :--- | :--- |
| 1 | **Login Admin** | `/admin/login` | Form login email & password. |
| 2 | **Dashboard** | `/admin/dashboard` | Statistik ringkas (`trainings`, berita, pengumuman), pelatihan terbaru, pintasan aksi. |
| 3 | **Daftar Pelatihan** | `/admin/trainings` | Tabel data `trainings`, filter/cari, tombol tambah/edit/hapus. |
| 4 | **Tambah / Edit Pelatihan** | `/admin/trainings/create`, `/admin/trainings/{id}/edit` | Form lengkap modul pelatihan dan sertifikasi. |
| 5 | **Daftar / Tambah / Edit Berita** | `/admin/news` (`create`, `{id}/edit`) | Pengelolaan berita akademik. |
| 6 | **Daftar / Tambah / Edit Pengumuman** | `/admin/announcements` (`create`, `{id}/edit`) | Pengelolaan pengumuman kampus. |
| 7 | **Pengaturan Informasi Publik** | `/admin/settings` | Form edit sambutan, visi & misi, nama placeholder institusi, alamat, kontak, jam operasional, dan teks footer. |
| 8 | **Kelola Program Studi** | `/admin/study-programs` | CRUD ringkas program studi yang tampil di beranda. |
| 9 | **Kelola Fasilitas** | `/admin/facilities` | CRUD ringkas fasilitas kampus yang tampil di beranda. |

---

## 10. Hak Akses

| Fitur / Area | Pengunjung Publik | Admin (Login) |
| :--- | :---: | :---: |
| Mengakses Beranda & Informasi Institusi | Ya | Ya |
| Melihat Berita & Pengumuman (`published`) | Ya | Ya |
| Melihat Katalog & Detail Pelatihan (non-`draft`) | Ya | Ya |
| Melihat Halaman Tentang Pengembang | Ya | Ya |
| Login / Logout Admin | Login saja | Logout |
| Mengakses Dashboard Admin | Tidak | Ya |
| CRUD Pelatihan (`trainings`) | Tidak | Ya |
| CRUD Berita (`news`) | Tidak | Ya |
| CRUD Pengumuman (`announcements`) | Tidak | Ya |
| Mengubah Pengaturan Informasi Publik, Prodi, & Fasilitas | Tidak | Ya |

---

## 11. Modul Khusus: Pelatihan dan Sertifikasi

Modul ini menjadi fitur pembeda proyek nomor **11** (Akademi Keperawatan). Tujuannya mempublikasikan jadwal pelatihan klinis, seminar, workshop, dan uji/program sertifikasi keperawatan secara terstruktur.

- **Kategori yang didukung (bisa disesuaikan):** `Pelatihan Klinis`, `Sertifikasi`, `Workshop`, `Seminar`.
- **Metode pelaksanaan:** `Offline` (Luring), `Online` (Daring), `Hybrid`.
- **Status jadwal:**
  - `draft` — Belum tampil di publik (hanya terlihat di admin).
  - `segera` — Segera dibuka (tampil di publik dengan badge informasi).
  - `buka` — Pendaftaran dibuka.
  - `tutup` — Pendaftaran ditutup.
  - `selesai` — Pelatihan telah dilaksanakan.
- **Fitur unggulan (`is_featured`):** Pelatihan terpilih tampil menonjol pada bagian katalog di halaman beranda.
- **Pencarian & filter publik:** berdasarkan kata kunci judul/instruktur, kategori, dan status jadwal.

---

## 12. Rancangan Data `trainings`

Ringkasan struktur utama tabel `trainings` (detail lengkap DDL dan relasi tersedia pada [`docs/database-design.md`](./database-design.md)):

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigint` (PK) | Primary key auto-increment. |
| `title` | `varchar(200)` | Judul pelatihan / sertifikasi. |
| `slug` | `varchar(220)` (Unique) | URL ramah pengguna. |
| `category` | `varchar(50)` | Kategori: `Pelatihan Klinis`, `Sertifikasi`, `Workshop`, `Seminar`. |
| `summary` | `varchar(300)` | Ringkasan singkat untuk kartu katalog. |
| `description` | `text` | Penjelasan lengkap pelatihan/sertifikasi. |
| `certificate_name` | `varchar(150)` (Nullable) | Nama sertifikat yang diperoleh peserta. |
| `instructor` | `varchar(150)` (Nullable) | Narasumber / instruktur / lembaga penguji. |
| `start_date` | `date` | Tanggal mulai. |
| `end_date` | `date` (Nullable) | Tanggal selesai. |
| `schedule_time` | `varchar(100)` (Nullable) | Contoh: `08.00 - 15.00 WITA`. |
| `delivery_mode` | `varchar(20)` | `offline`, `online`, atau `hybrid`. |
| `location` | `varchar(200)` | Lokasi fisik atau keterangan tautan daring. |
| `quota` | `integer` (Nullable) | Kapasitas maksimum peserta. |
| `fee` | `integer` (Default `0`) | Biaya pelatihan dalam Rupiah (`0` = Gratis). |
| `requirements` | `text` (Nullable) | Persyaratan peserta. |
| `registration_url` | `varchar(255)` (Nullable) | Tautan formulir pendaftaran eksternal (opsional). |
| `contact_info` | `varchar(150)` (Nullable) | Kontak narahubung pendaftaran. |
| `status` | `varchar(20)` | `draft`, `segera`, `buka`, `tutup`, `selesai`. |
| `is_featured` | `boolean` (Default `false`) | Penanda tampil di beranda. |
| `image_path` | `varchar(255)` (Nullable) | Path poster/thumbnail pelatihan (opsional). |
| `created_at` / `updated_at` | `timestamp` | Waktu pembuatan dan pembaruan data. |

---

## 13. Kriteria Penerimaan (*Acceptance Criteria*)

1. Seluruh 8 halaman publik dapat dibuka tanpa error HTTP 500/404 dan tampil rapi pada ukuran layar mobile maupun desktop.
2. Tidak ada rute/halaman "Tentang Akademi" terpisah; informasi sambutan, visi & misi, program studi, dan fasilitas tampil jelas di halaman beranda.
3. Katalog `/pelatihan` dapat mencari berdasarkan kata kunci serta memfilter kategori dan status jadwal secara akurat.
4. Data `trainings` berstatus `draft` tidak muncul di halaman publik.
5. Pengguna yang belum login diarahkan ke `/admin/login` saat mencoba mengakses rute `/admin/*`.
6. Admin dapat login, melihat dashboard, menambah/mengubah/menghapus pelatihan, berita, dan pengumuman, serta perubahan langsung terlihat di halaman publik.
7. Admin dapat mengubah informasi publik (sambutan, visi & misi, kontak, program studi, fasilitas) dan perubahan tercermin di beranda & footer.
8. Halaman `/tentang-pengembang` menampilkan foto profil (atau placeholder rapi sebelum foto final diisi), nama **Sultan Auliya Rahman**, Program Studi **Teknik Informatika**, keterangan pengembang website, dan tujuan proyek UAS.
9. Tidak ada password, token, atau API key yang ter-commit ke repositori Git.
10. Aplikasi dapat dijalankan lokal dengan MySQL dan memiliki konfigurasi siap pakai untuk PostgreSQL Supabase serta deployment Vercel.

---

## 14. Kriteria Selesai (*Definition of Done*)

Proyek dinyatakan selesai apabila:
- Seluruh dokumen perencanaan (`PRD.md`, `AGENTS.md`, `prompt-desain.md`, `prompt-frontend.md`, `database-design.md`, `implementation-plan.md`) disetujui.
- Implementasi backend & frontend Laravel 13 selesai dan memenuhi seluruh kriteria penerimaan.
- Migrasi dan seeder contoh (menggunakan data dummy/placeholder yang aman dan tidak mengarang identitas resmi institusi) berjalan lancar.
- Pengujian manual fungsionalitas utama (publik, filter `trainings`, login admin, CRUD, responsivitas) lulus tanpa bug kritis.
- Kode sudah ter-commit rapi ke GitHub (`.env` diabaikan).
- Konfigurasi deployment ke Vercel + PostgreSQL Supabase siap dan telah diverifikasi.
