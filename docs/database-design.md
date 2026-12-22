# Desain Database — Portal Akademi Keperawatan

Skema database dirancang **ringkas, terstruktur, tidak berlebihan**, dan **kompatibel penuh** dengan **MySQL** (pengembangan lokal) serta **PostgreSQL Supabase** (produksi online).

---

## 1. Keputusan Desain Penting

1. **Tabel minimal & relevan:** Hanya 7 tabel aplikasi (`users`, `trainings`, `news`, `announcements`, `study_programs`, `facilities`, `site_settings`), ditambah tabel bawaan Laravel (`sessions`, `password_reset_tokens`, `cache`, `jobs` bila diperlukan).
2. **Tidak memakai `ENUM` database:** Semua kolom status/kategori/metode menggunakan `VARCHAR` dengan validasi di lapisan aplikasi Laravel agar migrasi dan perubahan nilai di masa depan aman di MySQL maupun PostgreSQL.
3. **Tidak ada relasi berlebihan:** Modul portal ini bersifat publikasi konten oleh admin tunggal. Relasi opsional `created_by` ke `users` tidak wajib agar struktur tetap sederhana dan mudah dipahami mahasiswa. Jika ingin melacak pembuat di masa depan, kolom `user_id` dapat ditambahkan dengan migrasi terpisah.
4. **Kompatibilitas Tanggal & Boolean:** Gunakan `date`, `timestamp`, dan `boolean` standar Blueprint Laravel.
5. **Pencarian Lintas DBMS:** Di PostgreSQL operator `LIKE` bersifat *case-sensitive*. Gunakan `whereRaw('LOWER(title) LIKE ?', [...])` atau helper query yang aman agar pencarian bekerja konsisten di MySQL dan PostgreSQL.

---

## 2. Diagram Relasi Konseptual (ERD Ringkas)

Karena admin mengelola seluruh konten secara mandiri tanpa modul transaksi peserta atau multi-role kompleks, entitas utama berdiri bersih dan independen dengan `users` sebagai gerbang autentikasi panel admin.

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string password
        timestamps created_updated
    }

    TRAININGS {
        bigint id PK
        string title
        string slug UK
        string category
        string summary
        text description
        string certificate_name
        string instructor
        date start_date
        date end_date
        string schedule_time
        string delivery_mode
        string location
        integer quota
        integer fee
        text requirements
        string registration_url
        string contact_info
        string status
        boolean is_featured
        string image_path
        timestamps created_updated
    }

    NEWS {
        bigint id PK
        string title
        string slug UK
        string excerpt
        text content
        string image_path
        string status
        date published_at
        timestamps created_updated
    }

    ANNOUNCEMENTS {
        bigint id PK
        string title
        string slug UK
        text content
        string priority
        string status
        date published_at
        timestamps created_updated
    }

    STUDY_PROGRAMS {
        bigint id PK
        string name
        string degree_level
        text description
        string accreditation
        integer sort_order
        boolean is_active
        timestamps created_updated
    }

    FACILITIES {
        bigint id PK
        string name
        text description
        string image_path
        integer sort_order
        boolean is_active
        timestamps created_updated
    }

    SITE_SETTINGS {
        bigint id PK
        string key UK
        text value
        timestamps created_updated
    }
```

---

## 3. Kamus Data (*Data Dictionary*)

### 3.1 `users` (Autentikasi Admin)
| Kolom | Tipe | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `bigint` | PK, auto | ID pengguna |
| `name` | `varchar(120)` | NOT NULL | Nama admin |
| `email` | `varchar(150)` | UNIQUE, NOT NULL | Email login |
| `password` | `varchar(255)` | NOT NULL | Password ter-hash (`bcrypt`) |
| `remember_token` | `varchar(100)` | NULL | Token sesi "ingat saya" |
| `created_at`, `updated_at` | `timestamp` | NULL | Timestamp Laravel |

### 3.2 `trainings` (Data Utama — Modul Pelatihan & Sertifikasi)
| Kolom | Tipe | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `bigint` | PK, auto | ID pelatihan |
| `title` | `varchar(200)` | NOT NULL | Judul pelatihan / sertifikasi |
| `slug` | `varchar(220)` | UNIQUE, NOT NULL | Slug URL unik |
| `category` | `varchar(50)` | NOT NULL, INDEX | `Pelatihan Klinis`, `Sertifikasi`, `Workshop`, `Seminar` |
| `summary` | `varchar(300)` | NOT NULL | Ringkasan singkat kartu |
| `description` | `text` | NOT NULL | Deskripsi lengkap materi |
| `certificate_name` | `varchar(150)` | NULL | Nama sertifikat (jika ada) |
| `instructor` | `varchar(150)` | NULL | Narasumber / penguji |
| `start_date` | `date` | NOT NULL, INDEX | Tanggal mulai |
| `end_date` | `date` | NULL | Tanggal selesai |
| `schedule_time` | `varchar(100)` | NULL | Jam pelaksanaan |
| `delivery_mode` | `varchar(20)` | NOT NULL | `offline`, `online`, `hybrid` |
| `location` | `varchar(200)` | NOT NULL | Lokasi / media daring |
| `quota` | `integer` | NULL | Kuota peserta |
| `fee` | `integer` | NOT NULL, DEFAULT `0` | Biaya (Rupiah; `0` = Gratis) |
| `requirements` | `text` | NULL | Persyaratan peserta |
| `registration_url` | `varchar(255)` | NULL | Tautan pendaftaran eksternal |
| `contact_info` | `varchar(150)` | NULL | Kontak narahubung |
| `status` | `varchar(20)` | NOT NULL, INDEX, DEFAULT `draft` | `draft`, `segera`, `buka`, `tutup`, `selesai` |
| `is_featured` | `boolean` | NOT NULL, DEFAULT `false` | Tampil unggulan di beranda |
| `image_path` | `varchar(255)` | NULL | Path gambar poster/thumbnail |
| `created_at`, `updated_at` | `timestamp` | NULL | Timestamp Laravel |

### 3.3 `news` (Berita Akademik)
| Kolom | Tipe | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `bigint` | PK, auto | ID berita |
| `title` | `varchar(200)` | NOT NULL | Judul berita |
| `slug` | `varchar(220)` | UNIQUE, NOT NULL | Slug URL unik |
| `excerpt` | `varchar(300)` | NOT NULL | Ringkasan berita |
| `content` | `text` | NOT NULL | Isi lengkap berita |
| `image_path` | `varchar(255)` | NULL | Path gambar sampul |
| `status` | `varchar(20)` | NOT NULL, INDEX, DEFAULT `draft` | `draft`, `published` |
| `published_at` | `date` | NULL, INDEX | Tanggal terbit |
| `created_at`, `updated_at` | `timestamp` | NULL | Timestamp Laravel |

### 3.4 `announcements` (Pengumuman)
| Kolom | Tipe | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `bigint` | PK, auto | ID pengumuman |
| `title` | `varchar(200)` | NOT NULL | Judul pengumuman |
| `slug` | `varchar(220)` | UNIQUE, NOT NULL | Slug URL unik |
| `content` | `text` | NOT NULL | Isi lengkap pengumuman |
| `priority` | `varchar(20)` | NOT NULL, DEFAULT `normal` | `normal`, `penting` |
| `status` | `varchar(20)` | NOT NULL, INDEX, DEFAULT `draft` | `draft`, `published` |
| `published_at` | `date` | NULL, INDEX | Tanggal tayang |
| `created_at`, `updated_at` | `timestamp` | NULL | Timestamp Laravel |

### 3.5 `study_programs` (Program Studi di Beranda)
| Kolom | Tipe | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `bigint` | PK, auto | ID program studi |
| `name` | `varchar(150)` | NOT NULL | Nama program studi |
| `degree_level` | `varchar(30)` | NOT NULL | Contoh: `D3`, `Sarjana Terapan` (placeholder) |
| `description` | `text` | NOT NULL | Deskripsi singkat |
| `accreditation` | `varchar(50)` | NULL | Placeholder akreditasi (`[Akreditasi]`) |
| `sort_order` | `integer` | NOT NULL, DEFAULT `0` | Urutan tampil |
| `is_active` | `boolean` | NOT NULL, DEFAULT `true` | Status tampil di beranda |
| `created_at`, `updated_at` | `timestamp` | NULL | Timestamp Laravel |

### 3.6 `facilities` (Fasilitas Kampus di Beranda)
| Kolom | Tipe | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `bigint` | PK, auto | ID fasilitas |
| `name` | `varchar(150)` | NOT NULL | Nama fasilitas |
| `description` | `text` | NOT NULL | Deskripsi singkat |
| `image_path` | `varchar(255)` | NULL | Foto fasilitas (opsional) |
| `sort_order` | `integer` | NOT NULL, DEFAULT `0` | Urutan tampil |
| `is_active` | `boolean` | NOT NULL, DEFAULT `true` | Status tampil di beranda |
| `created_at`, `updated_at` | `timestamp` | NULL | Timestamp Laravel |

### 3.7 `site_settings` (Informasi Publik Beranda & Footer)
| Kolom | Tipe | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `bigint` | PK, auto | ID pengaturan |
| `key` | `varchar(100)` | UNIQUE, NOT NULL | Kunci pengaturan |
| `value` | `text` | NULL | Nilai teks pengaturan |
| `created_at`, `updated_at` | `timestamp` | NULL | Timestamp Laravel |

**Daftar `key` awal pada seeder:**
- `institution_name` — `[Nama Resmi Akademi Keperawatan]`
- `institution_tagline` — `Portal Informasi, Pelatihan, dan Sertifikasi Keperawatan`
- `hero_title` — `Pusat Informasi & Jadwal Pelatihan Keperawatan`
- `hero_subtitle` — `[Deskripsi singkat portal akademik yang dapat diperbarui admin]`
- `welcome_title` — `Sambutan Pimpinan`
- `welcome_leader_name` — `[Nama Direktur]`
- `welcome_leader_role` — `Direktur [Nama Resmi Akademi Keperawatan]`
- `welcome_message` — `[Teks sambutan pimpinan institusi — placeholder]`
- `vision` — `[Teks visi institusi — placeholder]`
- `mission` — `[Daftar misi institusi dipisahkan baris baru — placeholder]`
- `address` — `[Alamat Kampus]`
- `phone` — `[Nomor Telepon]`
- `email` — `[Email Resmi]`
- `service_hours` — `[Jam Operasional Layanan]`
- `footer_description` — `[Deskripsi singkat institusi untuk footer]`

---

## 4. Rencana Seeder Aman (Tanpa Kredensial Hardcoded)

- `AdminUserSeeder`: membaca email dan password awal dari `.env` (`ADMIN_EMAIL` dan `ADMIN_PASSWORD`) atau menggunakan placeholder hanya untuk lokal; **tidak menyimpan password asli produksi di Git**.
- `SiteSettingSeeder`: mengisi seluruh `key` di atas dengan teks placeholder yang jujur.
- `TrainingSeeder`: 6–8 contoh jadwal pelatihan & sertifikasi dummy yang realistis untuk menguji pencarian, filter kategori, dan badge status.
- `NewsSeeder`, `AnnouncementSeeder`, `StudyProgramSeeder`, `FacilitySeeder`: masing-masing 3–4 data contoh placeholder agar beranda langsung tampak utuh saat presentasi.
