# Panduan Deployment — Supabase PostgreSQL & Vercel

Dokumen ini merangkum langkah deployment **Portal Akademi Keperawatan (Proyek 11)** ke **Supabase PostgreSQL** dan **Vercel** sesuai hasil audit kesiapan lingkungan.

---

## 1. Status Audit Sebelum Deployment

| Komponen | Status | Keterangan |
| :--- | :--- | :--- |
| **PHP Lokal** | `8.2.12` | **Bloker Laravel 13:** Wajib **PHP >= 8.3** untuk inisialisasi & pengujian Laravel 13. |
| **Ekstensi `pdo_pgsql` / `pgsql`** | Belum aktif | Wajib diaktifkan di `php.ini` jika menjalankan `php artisan migrate` ke Supabase dari lokal. |
| **Skeleton Laravel (`composer.json`, `artisan`)** | Belum tersedia | File backend/frontend/config sudah siap, namun project Laravel 13 perlu diinisialisasi terlebih dahulu. |
| **`.gitignore` & keamanan** | Siap | `.env`, `vendor/`, `node_modules/`, dan kredensial sudah diabaikan. |
| **Konfigurasi Vercel (`vercel.json`, `api/index.php`)** | Siap (template) | Menggunakan runtime komunitas `vercel-php@0.7.4` dengan cache `/tmp` dan `SESSION_DRIVER=cookie`. |

---

## 2. Langkah Koneksi Supabase PostgreSQL

1. Buat proyek baru di [Supabase](https://supabase.com) dan catat **Project Ref**, **Region**, serta **Database Password** (simpan di tempat aman, jangan di-commit ke Git).
2. **Saat menjalankan migrasi dari lokal (gunakan port `5432` / Direct atau Session Pooler):**
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=aws-0-[region].pooler.supabase.com
   DB_PORT=5432
   DB_DATABASE=postgres
   DB_USERNAME=postgres.[project-ref]
   DB_PASSWORD=[password-supabase]
   DB_SSLMODE=require
   ```
   Lalu jalankan:
   ```powershell
   php artisan config:clear
   php artisan migrate --seed --force
   ```
3. **Saat aplikasi berjalan di Vercel Serverless (gunakan port `6543` / Transaction Pooler):**
   - Ubah `DB_PORT=6543` di **Vercel Environment Variables**.
   - File `config/database.php` otomatis mengaktifkan `PDO::ATTR_EMULATE_PREPARES => true` ketika `DB_PORT === '6543'` agar kompatibel dengan Supavisor Transaction Mode.

---

## 3. Langkah Deployment ke Vercel

1. Pastikan seluruh perubahan terbaru (setelah Laravel 13 selesai diinisialisasi dan `npm.cmd run build` menghasilkan `public/build/`) sudah di-push ke GitHub `Amboii27/c030325050_IMK`.
2. Di dashboard Vercel, **Import Git Repository** → pilih `Amboii27/c030325050_IMK`.
3. Tambahkan **Environment Variables** berikut di **Project Settings → Environment Variables**:
   - `APP_NAME` = `Portal Akademi Keperawatan`
   - `APP_KEY` = hasil `php artisan key:generate --show`
   - `APP_ENV` = `production`
   - `APP_DEBUG` = `false`
   - `APP_URL` = URL produksi Vercel (`https://<project>.vercel.app`)
   - `DB_CONNECTION` = `pgsql`
   - `DB_HOST`, `DB_PORT=6543`, `DB_DATABASE=postgres`, `DB_USERNAME`, `DB_PASSWORD`, `DB_SSLMODE=require`
   - `SESSION_DRIVER` = `cookie`
   - `CACHE_STORE` = `array`
   - `LOG_CHANNEL` = `stderr`
4. Klik **Deploy**.

> **Catatan Penting Filesystem Vercel:**  
> Vercel bersifat *read-only / ephemeral*. Upload gambar lokal ke `storage/app/public` **tidak persisten**. Untuk penyimpanan gambar jangka panjang di produksi, gunakan URL gambar eksternal atau **Supabase Storage**.

> **Alternatif Resmi Jika `vercel-php` Terkendala:**  
> Untuk kontrol penuh versi PHP 8.3/8.4 dan ekstensi `pdo_pgsql`, Vercel juga mendukung deployment berbasis **Docker container (FrankenPHP)**, atau platform PaaS ramah Laravel seperti **Laravel Cloud**, **Railway**, atau **Render**.

---

## 4. Checklist Pengujian Pasca-Deployment

- [ ] `/` (Beranda) tampil normal tanpa error 500, data berasal dari Supabase.
- [ ] `/pelatihan` & `/pelatihan/{slug}` menampilkan katalog dan filter dari database.
- [ ] `/berita`, `/pengumuman`, `/program-studi`, `/fasilitas`, `/tentang-pengembang` tampil normal.
- [ ] `/admin/dashboard` mengarahkan ke `/admin/login` jika belum login.
- [ ] Login admin berhasil, 5 metrik dashboard sesuai isi database.
- [ ] Tambah, edit, dan hapus data pelatihan / berita / pengumuman tersimpan di Supabase.
- [ ] Tampilan responsif pada lebar **360px** dan **1366px**.
- [ ] `APP_DEBUG=false` aktif dan tidak ada kredensial di repository Git.
