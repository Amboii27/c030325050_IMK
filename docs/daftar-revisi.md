# Daftar Revisi Desain & Antarmuka — Portal Akademi Keperawatan Andalas

Dokumen ini mencatat riwayat revisi desain dan antarmuka yang benar-benar dilakukan selama pengembangan proyek UAS Praktik IMK (**Proyek 11 — Modul Jadwal Pelatihan dan Sertifikasi**).

---

## Revisi 1 — Ekstraksi Aset Gambar & Penyesuaian Token Warna Google Stitch

- **Bagian yang Diubah:** Sistem desain utama, header, kartu pelatihan, dan halaman publik.
- **Perubahan:**
  - Mengekstrak 9 gambar unik dari hasil ekspor HTML Google Stitch (`UAS/design/`) ke folder aset `public/images/` agar ukuran halaman tetap ringan dan cepat dimuat.
  - Menerapkan token warna resmi dari `DESIGN.md`: **Navy Blue (`#0F294A`)**, **Clinical Teal (`#006A61` / `#0D9488`)**, permukaan putih dan abu-abu muda (`#F8FAFC`), serta tipografi **Montserrat**, **Lato**, dan **Spline Sans Mono**.
  - Memastikan tata letak responsif pada viewport **Desktop (`1366px`)** dan **Mobile (`360px`)** termasuk menu drawer mobile dan sidebar admin responsif.

---

## Revisi 2 — Identitas Resmi Institusi & Profil Pengembang

- **Bagian yang Diubah:** Navbar, Hero section, Footer, Dashboard Admin, dan Halaman Tentang Pengembang (`laravel-akper/resources/views/`).
- **Perubahan:**
  - Mengganti seluruh placeholder `[Nama Resmi AKPER]` / `[Nama Resmi Akademi Keperawatan]` menjadi **`Akademi Keperawatan Andalas`** secara konsisten di seluruh halaman.
  - Memperlebar batas teks nama institusi pada navbar (`max-w-[280px]`) agar tidak terpotong menjadi `Akademi Keperawatan A...`.
  - Mengganti placeholder kontak dan pimpinan di Beranda/Footer dengan data contoh yang rapi.
  - Memperbarui halaman **Tentang Pengembang** dengan foto profil asli **`public/images/sultan-auliya-rahman.jpg`** berbentuk lingkaran proporsional (`min-w-[9rem] min-h-[9rem] aspect-square rounded-full object-cover object-top`), nama **Sultan Auliya Rahman**, NIM **C030325050**, dan peran **Pengembang Website**.

---

## Revisi 3 — Perbaikan Kotak Upload Poster & Informasi Gelombang Pelatihan

- **Bagian yang Diubah:** Form Tambah/Edit Pelatihan (`admin/trainings/_form.blade.php`), Kartu Pelatihan (`components/training-card.blade.php`), Detail Pelatihan (`pages/trainings/show.blade.php`), serta Form Jadwal/Gelombang (`admin/schedules/`).
- **Perubahan:**
  - Memperbaiki tata letak kotak upload poster yang sebelumnya melebar keluar container dengan grid tetap `grid-cols-1 sm:grid-cols-[200px_1fr]` dan `min-w-0`.
  - Menambahkan **live preview** gambar sebelum disimpan, indikator `Path tersimpan:`, opsi hapus gambar, serta fallback placeholder (`onerror`) agar tidak menampilkan ikon gambar rusak.
  - Menambahkan dukungan input **URL gambar langsung (`image_url`)** dan integrasi **Supabase Storage** untuk penyimpanan gambar persisten di Vercel.
  - Menambahkan tampilan **nomor gelombang** (`Gelombang 1`, `Gelombang 2`, dst.) dan badge status pendaftaran otomatis berdasarkan tanggal buka dan tutup pendaftaran.

---

## Revisi 4 — Penampilan Pelatihan Baru di Beranda Publik

- **Bagian yang Diubah:** `laravel-akper/app/Http/Controllers/HomeController.php`.
- **Perubahan:**
  - Sebelumnya Beranda hanya mengambil 3 pelatihan dengan `is_featured = true` dan urutan `start_date` paling awal sehingga pelatihan baru sering tidak tampil di Beranda.
  - Query diperbarui agar menampilkan seluruh pelatihan non-`draft` (diurutkan berdasarkan `is_featured`, `updated_at` terbaru, dan `id` terbaru) dengan batas hingga **6 kartu** (3 kolom × 2 baris pada desktop).
