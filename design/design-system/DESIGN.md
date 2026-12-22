---
name: "Akademi Keperawatan Portal Design System"
description: "Sistem desain modern, bersih, dan terpercaya untuk portal resmi Akademi Keperawatan dengan fokus pada modul Jadwal Pelatihan dan Sertifikasi."
---

## Overview

Sistem desain ini dirancang untuk **Portal Akademi Keperawatan** (Proyek 11 — Modul Utama: Jadwal Pelatihan dan Sertifikasi). Karakter visualnya memadukan kewibawaan institusi pendidikan tinggi dengan ketelitian klinis dunia kesehatan: **modern, profesional, elegan, bersih, terpercaya, dan mudah digunakan**.

Tata letak mengutamakan ruang putih yang lega, hierarki tipografi yang tegas, kartu informasi yang terstruktur rapi, serta fotografi realistis aktivitas keperawatan. Desain menghindari dekorasi berlebihan, gradien mencolok, maupun tampilan dasbor generik. Target implementasi langsung kompatibel dengan **Laravel Blade, Tailwind CSS, dan Alpine.js** pada viewport **Desktop 1366 px** dan **Mobile 360 px**.

## Colors

Palet warna berpusat pada **Navy Blue** sebagai identitas utama institusi, **Putih** sebagai latar utama yang bersih, **Teal** sebagai warna aksen klinis untuk penanda aksi dan status aktif, serta **Abu-abu Muda** sebagai permukaan pendukung dan pemisah visual.

- **Primary (Navy Blue `#0F294A`):** Digunakan untuk header utama, tombol aksi primer, judul penting, dan elemen navigasi aktif.
- **Accent (Teal `#006A61` / `#0D9488`):** Digunakan secara terukur untuk lencana sertifikasi, status pendaftaran terbuka, ikon penunjang, dan tautan interaktif.
- **Neutral & Surface (Putih & Abu-abu Muda):** Latar belakang utama putih bersih (`#FFFFFF`) dengan kontras permukaan abu-abu muda (`#F8FAFC` dan `#F1F5F9`) untuk membedakan bagian konten tanpa memerlukan garis batas yang berat.

```yaml
colors:
  navy-brand: "#0F294A"
  teal-accent: "#0D9488"
  success: "#15803D"
  on-success: "#FFFFFF"
  success-container: "#DCFCE7"
  on-success-container: "#166534"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  warning-container: "#FEF3C7"
  on-warning-container: "#92400E"
  light:
    primary: "#0F294A"
    on-primary: "#FFFFFF"
    primary-container: "#EBF1FF"
    on-primary-container: "#0F294A"
    secondary: "#006A61"
    on-secondary: "#FFFFFF"
    secondary-container: "#CCFBF1"
    on-secondary-container: "#005049"
    tertiary: "#30476A"
    on-tertiary: "#FFFFFF"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#FFFFFF"
    on-background: "#0B1C30"
    surface: "#FFFFFF"
    surface-dim: "#E2E8F0"
    surface-bright: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F8FAFC"
    surface-container: "#F1F5F9"
    surface-container-high: "#E2E8F0"
    surface-container-highest: "#CBD5E1"
    on-surface: "#0B1C30"
    surface-variant: "#E2E8F0"
    on-surface-variant: "#475569"
    outline: "#64748B"
    outline-variant: "#CBD5E1"
    inverse-surface: "#0F294A"
    inverse-on-surface: "#F8FAFC"
    inverse-primary: "#B0C8F1"
  dark:
    primary: "#B0C8F1"
    on-primary: "#0F294A"
    primary-container: "#183152"
    on-primary-container: "#D5E3FF"
    secondary: "#6BD8CB"
    on-secondary: "#003732"
    secondary-container: "#005049"
    on-secondary-container: "#B3FFF3"
    tertiary: "#95ACD4"
    on-tertiary: "#001B3B"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#031427"
    on-background: "#EBF1FF"
    surface: "#031427"
    surface-dim: "#031427"
    surface-bright: "#183152"
    surface-container-lowest: "#000F21"
    surface-container-low: "#0B1C30"
    surface-container: "#102034"
    surface-container-high: "#1B2B3F"
    surface-container-highest: "#26364A"
    on-surface: "#EBF1FF"
    surface-variant: "#334155"
    on-surface-variant: "#CBD5E1"
    outline: "#94A3B8"
    outline-variant: "#334155"
    inverse-surface: "#F8FAFC"
    inverse-on-surface: "#0F294A"
    inverse-primary: "#0F294A"
```

## Typography

Sistem tipografi memadukan **Montserrat** untuk judul dan tajuk agar berwibawa dan modern, **Lato** untuk teks isi, deskripsi pelatihan, dan antarmuka tabel agar nyaman dibaca dalam durasi lama, serta **Spline Sans Mono** untuk kode sertifikat, nomor jadwal, dan angka tabular.

```yaml
typography:
  display-lg:
    fontFamily: "Montserrat"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Montserrat"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Montserrat"
    fontSize: 34px
    fontWeight: 700
    lineHeight: 42px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Montserrat"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.15px
  headline-md:
    fontFamily: "Montserrat"
    fontSize: 24px
    fontWeight: 600
    lineHeight: 32px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Montserrat"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Montserrat"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Lato"
    fontSize: 16px
    fontWeight: 700
    lineHeight: 24px
    letterSpacing: 0.1px
  body-lg:
    fontFamily: "Lato"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Lato"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "Lato"
    fontSize: 14px
    fontWeight: 700
    lineHeight: 20px
    letterSpacing: 0.2px
  label-md:
    fontFamily: "Lato"
    fontSize: 12px
    fontWeight: 700
    lineHeight: 16px
    letterSpacing: 0.3px
  label-sm:
    fontFamily: "Lato"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.3px
  mono-md:
    fontFamily: "Spline Sans Mono"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak menggunakan **Grid 12-kolom** pada **Desktop 1366 px** dengan lebar konten maksimal `1280px` dan margin sisi `32px`, serta **Grid 4-kolom** pada **Mobile 360 px** dengan margin sisi `16px`. Skala jarak berbasis kelipatan `8px` (dengan langkah `4px` untuk penyesuaian mikro) menjaga ritme antar-kartu dan antar-bagian tetap konsisten.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  section-sm: 40px
  page-margin: 32px
  page-margin-mobile: 16px
```

## Elevation & Depth

Hierarki visual dibangun melalui **lapisan permukaan tonal** (putih bersih di atas abu-abu muda `#F8FAFC`) dan **garis tepi tipis kontras rendah** (`1px solid #E2E8F0`). Kartu interaktif menggunakan bayangan lembut (`0 2px 8px rgba(15, 41, 74, 0.05)`) yang sedikit menguat saat hover. Hindari bayangan tebal, efek kaca buram (*glassmorphism*), atau garis aksen warna di sisi kartu.

## Shapes

Sudut membulat yang terukur memberikan kesan ramah sekaligus rapi. Kartu menggunakan radius `12px`, tombol dan kolom input menggunakan `8px`, sedangkan lencana status dan tag kategori menggunakan bentuk pil (`9999px`) atau `6px` agar mudah dibedakan dari tombol aksi.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Gerakan bersifat cepat, halus, dan fungsional tanpa animasi dekoratif yang berulang. Perubahan warna tombol, tautan, dan border kartu berlangsung dalam `150ms`, sedangkan pembukaan drawer navigasi mobile atau panel filter berlangsung dalam `250ms` dengan kurva perlambatan alami.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada Bahasa:** Bahasa Indonesia formal-akademik yang hangat, jelas, dan informatif. Hindari jargon pemasaran yang berlebihan.
- **Kapitalisasi:** *Title Case* untuk nama pelatihan, judul bagian, dan menu navigasi; *Sentence case* untuk deskripsi, pengumuman, dan pesan status.
- **Label Aksi:** Gunakan kata kerja spesifik seperti *Lihat Detail Pelatihan*, *Daftar Pelatihan*, *Cari Pelatihan*, *Tambah Data Pelatihan*.
- **Format Angka & Tanggal:** Gunakan format tanggal Indonesia (`24 Februari 2026`), penulisan kuota (`24 / 30 Peserta`), dan angka tabular pada jadwal serta statistik.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
