# Prompt Desain UI/UX — Portal Akademi Keperawatan

Dokumen ini berisi panduan dan prompt desain yang digunakan untuk merancang antarmuka **Portal Akademi Keperawatan (Modul Jadwal Pelatihan dan Sertifikasi)** agar selaras dengan prinsip **Interaksi Manusia dan Komputer (IMK)**: bersih, tepercaya, tenang, mudah dipindai, dan aksesibel.

---

## 1. Karakter Visual & Brand Direction

- **Kesan utama:** Medis-akademik yang profesional, bersih, hangat, dan tepercaya (*clean clinical academic*).
- **Hindari:** Warna neon berlebihan, animasi mencolok, efek kaca/blur berat, serta tampilan padat yang melelahkan mata.
- **Prioritas IMK:**
  - *Visual hierarchy* yang kuat untuk judul, jadwal, status pendaftaran, dan tombol aksi utama.
  - *Scannability*: informasi jadwal pelatihan dikemas dalam kartu terstruktur dengan badge status yang konsisten.
  - *Whitespace* yang lega agar nyaman dibaca di desktop maupun mobile.
  - *Feedback* yang jelas untuk hover, fokus keyboard, filter aktif, dan pesan sukses/error.

---

## 2. Palet Warna (Tailwind CSS)

| Peran | Warna | Contoh Kelas Tailwind | Penggunaan |
| :--- | :--- | :--- | :--- |
| **Primary (Teal Medis)** | `#0F766E` | `bg-teal-700`, `text-teal-700` | Header aksen, tombol utama, tautan aktif, ikon kunci. |
| **Primary Hover** | `#115E59` | `hover:bg-teal-800` | Status hover tombol utama. |
| **Secondary (Soft Teal)** | `#CCFBF1` / `#F0FDFA` | `bg-teal-50`, `bg-teal-100` | Latar bagian sorotan, badge kategori, highlight lembut. |
| **Accent (Slate Navy)** | `#0F172A` | `text-slate-900`, `bg-slate-900` | Judul utama, footer gelap elegan, teks penekanan. |
| **Surface (Putih & Abu Terang)** | `#FFFFFF` / `#F8FAFC` | `bg-white`, `bg-slate-50` | Latar halaman dan kartu konten. |
| **Border** | `#E2E8F0` | `border-slate-200` | Garis pemisah tipis dan border kartu/input. |
| **Teks Utama / Sekunder** | `#1E293B` / `#475569` | `text-slate-800`, `text-slate-600` | Paragraf dan keterangan pendukung. |

### Warna Badge Status Pelatihan (`trainings.status`)
- **`buka` (Pendaftaran Dibuka):** `bg-emerald-100 text-emerald-800 border-emerald-200`
- **`segera` (Segera Dibuka):** `bg-sky-100 text-sky-800 border-sky-200`
- **`tutup` (Pendaftaran Ditutup):** `bg-amber-100 text-amber-800 border-amber-200`
- **`selesai` (Selesai):** `bg-slate-100 text-slate-700 border-slate-200`
- **`draft` (Hanya Admin):** `bg-rose-100 text-rose-800 border-rose-200`

---

## 3. Tipografi & Grid

- **Font:** `Plus Jakarta Sans` atau `Inter` (Google Fonts) dengan fallback `system-ui, sans-serif`.
- **Skala Tipografi:**
  - Judul Hero (`H1`): `text-3xl md:text-5xl font-bold tracking-tight`
  - Judul Seksi (`H2`): `text-2xl md:text-3xl font-bold text-slate-900`
  - Judul Kartu (`H3`): `text-lg font-semibold text-slate-900`
  - Isi teks: `text-sm md:text-base leading-relaxed text-slate-600`
- **Container:** `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8`
- **Sudut & Bayangan:** Kartu `rounded-2xl border border-slate-200 bg-white shadow-sm`, tombol & input `rounded-xl`.

---

## 4. Struktur Navigasi

- **Header Publik (Sticky, bersih):**
  - Logo placeholder + `[Nama Resmi Akademi Keperawatan]`
  - Menu utama (maks. 6 item agar tidak penuh):
    1. Beranda (`/`)
    2. Pelatihan (`/pelatihan`)
    3. Berita (`/berita`)
    4. Pengumuman (`/pengumuman`)
    5. Tentang Pengembang (`/tentang-pengembang`)
  - Tombol CTA kanan: `Login Admin` (`/admin/login`) atau `Dashboard` jika sudah login.
  - Tidak ada menu/halaman "Tentang Akademi" tersendiri.
- **Sidebar Admin (Desktop) / Drawer (Mobile):**
  - Dashboard
  - Pelatihan & Sertifikasi
  - Berita
  - Pengumuman
  - Program Studi
  - Fasilitas
  - Informasi Publik
  - Lihat Website Publik
  - Logout

---

## 5. Prompt Desain Siap Pakai

Gunakan prompt di bawah ini bila memerlukan eksplorasi wireframe/mockup UI (misalnya di Stitch, Figma, atau AI UI generator):

```text
Rancang antarmuka web modern, bersih, dan profesional untuk "Portal Akademi Keperawatan" dengan fokus utama pada modul "Jadwal Pelatihan dan Sertifikasi".

Gaya Visual:
- Nuansa medis-akademik yang tenang dan tepercaya.
- Dominan putih (#FFFFFF) dan slate sangat terang (#F8FAFC), warna utama teal medis (#0F766E), teks utama slate gelap (#0F172A), border tipis (#E2E8F0).
- Tipografi modern (Plus Jakarta Sans / Inter), sudut kartu membulat (16px), bayangan lembut, whitespace lega.
- Sepenuhnya responsif (desktop 1440px dan mobile 390px).

Aturan Konten:
- Gunakan placeholder untuk identitas resmi institusi: "[Nama Resmi Akademi Keperawatan]", "[Alamat Kampus]", "[Email Resmi]", "[Nomor Telepon]", "[Nama Direktur]".
- JANGAN membuat halaman atau menu "Tentang Akademi" tersendiri; tampilkan sambutan, visi & misi, program studi, dan fasilitas sebagai bagian dari halaman Beranda.

Halaman Publik yang Dirancang:
1. Beranda: Navbar ringkas (Beranda, Pelatihan, Berita, Pengumuman, Tentang Pengembang, Login Admin), Hero dengan CTA "Lihat Jadwal Pelatihan", Seksi Sambutan Pimpinan, Seksi Pelatihan & Sertifikasi Terdekat (kartu dengan badge status Buka/Segera/Tutup), Seksi Visi & Misi, Seksi Program Studi, Seksi Fasilitas, Seksi Berita & Pengumuman Terbaru, dan Footer gelap elegan.
2. Katalog Pelatihan & Sertifikasi: Header ringkas, bilah pencarian + filter kategori & status, grid kartu jadwal (judul, kategori, tanggal, metode offline/online/hybrid, kuota, biaya, badge status, tombol "Lihat Detail"), dan paginasi.
3. Detail Pelatihan: Breadcrumb, judul + badge status + kategori, panel ringkasan jadwal (tanggal, jam, metode, lokasi, kuota, biaya, sertifikat), deskripsi, persyaratan, narasumber, dan tombol kontak/tautan pendaftaran.
4. Tentang Pengembang: Kartu profil elegan menampilkan foto profil (placeholder), nama "Sultan Auliya Rahman", Program Studi "Teknik Informatika", NIM "C030325050", keterangan sebagai pengembang website, dan tujuan pembuatan proyek UAS Praktik IMK.

Panel Admin:
- Halaman Login bersih dengan kartu terpusat.
- Dashboard dengan sidebar kiri gelap/netral, 4 kartu statistik (Total Pelatihan, Pelatihan Dibuka, Total Berita, Total Pengumuman), tabel pelatihan terbaru, dan tombol aksi cepat "Tambah Pelatihan".
- Halaman CRUD tabel yang rapi dengan tombol Edit/Hapus yang jelas dan modal konfirmasi hapus.
```
