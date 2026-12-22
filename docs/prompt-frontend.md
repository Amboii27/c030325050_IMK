# Prompt Implementasi Frontend — Blade + Tailwind CSS + Alpine.js

Dokumen ini menjadi panduan dan prompt teknis saat mengimplementasikan seluruh antarmuka **Portal Akademi Keperawatan** menggunakan **Laravel Blade**, **Tailwind CSS**, dan **Alpine.js** agar rapi, konsisten, responsif, dan mudah dipahami mahasiswa.

---

## 1. Struktur File View yang Direncanakan

```text
resources/views/
├── layouts/
│   ├── app.blade.php              # Layout publik (navbar, slot, footer)
│   └── admin.blade.php            # Layout admin (sidebar, topbar, slot)
├── components/
│   ├── status-badge.blade.php     # Badge status trainings (buka/segera/tutup/selesai/draft)
│   ├── training-card.blade.php    # Kartu jadwal pelatihan & sertifikasi
│   ├── flash-message.blade.php    # Alert sukses/error dengan tombol tutup Alpine.js
│   └── confirm-delete.blade.php   # Modal konfirmasi hapus berbasis Alpine.js
├── public/
│   ├── home.blade.php
│   ├── trainings/
│   │   ├── index.blade.php
│   │   └── show.blade.php
│   ├── news/
│   │   ├── index.blade.php
│   │   └── show.blade.php
│   ├── announcements/
│   │   ├── index.blade.php
│   │   └── show.blade.php
│   └── developer.blade.php        # Halaman Tentang Pengembang
└── admin/
    ├── auth/login.blade.php
    ├── dashboard.blade.php
    ├── trainings/                 # index, create, edit, _form
    ├── news/                      # index, create, edit, _form
    ├── announcements/             # index, create, edit, _form
    ├── study-programs/            # index, create, edit, _form
    ├── facilities/                # index, create, edit, _form
    └── settings/edit.blade.php
```

---

## 2. Prompt Frontend Publik

```text
Bangun tampilan frontend publik menggunakan Laravel Blade, Tailwind CSS, dan Alpine.js berdasarkan docs/PRD.md dan docs/prompt-desain.md.

Ketentuan Wajib:
1. Gunakan semantic HTML (header, nav, main, section, article, footer) dan layout resources/views/layouts/app.blade.php.
2. Navbar sticky responsif dengan Alpine.js untuk toggle menu mobile (x-data="{ open: false }").
3. Menu navigasi: Beranda, Pelatihan, Berita, Pengumuman, Tentang Pengembang, dan tombol Login Admin.
4. JANGAN membuat halaman Tentang Akademi terpisah. Tampilkan bagian Sambutan, Visi & Misi, Program Studi, dan Fasilitas langsung di home.blade.php menggunakan data dari SiteSetting, StudyProgram, dan Facility.
5. Gunakan <x-training-card> dan <x-status-badge> yang sama di Beranda dan Katalog Pelatihan.
6. Katalog Pelatihan (/pelatihan) memiliki form GET untuk pencarian kata kunci, filter kategori, dan filter status, serta menjaga nilai filter pada paginasi (withQueryString()).
7. Tampilkan empty state yang ramah jika pencarian tidak menemukan hasil, lengkap dengan tombol "Reset Filter".
8. Halaman Detail Pelatihan (/pelatihan/{slug}) menampilkan seluruh field penting (jadwal, metode, lokasi, kuota, biaya dengan format Rupiah atau "Gratis", nama sertifikat, narasumber, persyaratan, kontak, dan tautan pendaftaran jika tersedia).
9. Halaman Tentang Pengembang (/tentang-pengembang) menampilkan foto profil (placeholder SVG/gambar rapi jika belum diunggah), nama Sultan Auliya Rahman, NIM C030325050, Program Studi Teknik Informatika (Kelas 3B), keterangan pengembang website, dan tujuan pembuatan proyek UAS Praktik IMK.
10. Gunakan Bahasa Indonesia yang formal namun mudah dibaca.
11. Jangan mengarang identitas resmi institusi; gunakan placeholder dari database/seeder.
```

---

## 3. Prompt Frontend Admin

```text
Bangun tampilan panel admin menggunakan Laravel Blade, Tailwind CSS, dan Alpine.js dengan layout resources/views/layouts/admin.blade.php.

Ketentuan Wajib:
1. Sidebar responsif: selalu tampil di desktop (lg:flex), berubah menjadi slide-over drawer di mobile dengan Alpine.js.
2. Halaman Login (/admin/login) berupa kartu terpusat yang bersih dengan validasi error jelas di bawah input email/password.
3. Dashboard menampilkan 4 kartu statistik (Total Pelatihan, Pelatihan Dibuka, Berita Terpublikasi, Pengumuman Aktif), tombol cepat "Tambah Pelatihan", dan tabel ringkas 5 pelatihan terbaru.
4. Setiap modul CRUD (trainings, news, announcements, study-programs, facilities) menggunakan partial _form.blade.php agar tidak menduplikasi kode create dan edit.
5. Semua input menampilkan old() value saat validasi gagal dan pesan @error berbahasa Indonesia.
6. Tombol hapus tidak langsung menghapus tanpa konfirmasi: gunakan komponen modal konfirmasi Alpine.js atau dialog konfirmasi yang jelas.
7. Tampilkan <x-flash-message> di bagian atas area konten utama untuk setiap feedback sukses/gagal.
8. Gunakan tabel responsif dengan pembungkus overflow-x-auto agar tetap nyaman dibuka di layar kecil.
9. Halaman Pengaturan Informasi Publik (/admin/settings) mengelompokkan field ke dalam seksi rapi: Identitas Institusi (placeholder), Sambutan Pimpinan, Visi & Misi, serta Kontak & Footer.
```

---

## 4. Pedoman Interaksi Alpine.js

Gunakan Alpine.js secara minimal dan mudah dipahami:
- `menuOpen` — buka/tutup navbar mobile.
- `sidebarOpen` — buka/tutup sidebar admin di layar mobile.
- `deleteModal` — konfirmasi sebelum mengirim form `DELETE`.
- `show` — menutup banner *flash message*.
- Tidak perlu state management kompleks atau fetch API asinkron untuk CRUD dasar; form submit standar Laravel dengan redirect & flash message lebih sederhana, aman, dan mudah dijelaskan saat presentasi UAS.
