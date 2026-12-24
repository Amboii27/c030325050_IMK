/* =========================================================
   DATA & STORAGE — Portal Akademi Keperawatan (Proyek 11)
   Seluruh identitas resmi institusi menggunakan placeholder.
   ========================================================= */

const STORAGE_KEY = 'akper_portal_trainings_v1';

const DEFAULT_TRAININGS = [
  {
    id: 'TRN-001',
    slug: 'btcls-gelombang-2-2026',
    title: 'Basic Trauma Cardiac Life Support (BTCLS)',
    category: 'Sertifikasi',
    summary: 'Pelatihan penanggulangan kegawatdaruratan trauma dan kardiovaskular bagi mahasiswa tingkat akhir dan tenaga perawat.',
    description: 'Program Basic Trauma Cardiac Life Support (BTCLS) dirancang untuk meningkatkan kompetensi klinis peserta dalam menangani kasus kegawatdaruratan trauma maupun gangguan kardiovaskular secara cepat, tepat, dan terstandar melalui sesi teori serta simulasi praktik laboratorium.',
    certificate_name: '[Nama Sertifikat BTCLS / Lembaga Penguji Placeholder]',
    instructor: '[Nama Instruktur / Tim Kegawatdaruratan Placeholder]',
    start_date: '2026-02-24',
    end_date: '2026-02-28',
    schedule_time: '08.00 - 16.00 WITA',
    delivery_mode: 'offline',
    location: '[Gedung Laboratorium Keperawatan - Placeholder]',
    quota: 30,
    registered: 24,
    fee: 1500000,
    requirements: [
      'Mahasiswa keperawatan tingkat akhir atau perawat aktif.',
      'Melampirkan identitas diri (KTP/KTM) dan pas foto terbaru.',
      'Mengenakan pakaian rapi atau seragam praktik saat sesi simulasi.'
    ],
    contact_info: '[Nomor Telepon / Email Panitia Pelatihan Placeholder]',
    registration_url: '',
    status: 'buka',
    is_featured: true,
    image: 'assets/images/training-btcls.jpg'
  },
  {
    id: 'TRN-002',
    slug: 'certified-basic-wound-care-nurse',
    title: 'Certified Basic Wound Care Nurse',
    category: 'Pelatihan Klinis',
    summary: 'Pelatihan konsep dan praktik perawatan luka modern berbasis prinsip moist wound healing.',
    description: 'Peserta akan mempelajari pengkajian luka, pemilihan balutan modern, pencegahan infeksi, serta dokumentasi asuhan keperawatan luka yang sistematis menggunakan alat peraga simulasi.',
    certificate_name: '[Nama Sertifikat Perawatan Luka Placeholder]',
    instructor: '[Nama Instruktur Keperawatan Medikal Bedah Placeholder]',
    start_date: '2026-03-10',
    end_date: '2026-03-12',
    schedule_time: '08.30 - 15.30 WITA',
    delivery_mode: 'hybrid',
    location: '[Ruang Simulasi Klinik / Tautan Daring Placeholder]',
    quota: 25,
    registered: 12,
    fee: 1250000,
    requirements: [
      'Mahasiswa minimal semester IV atau praktisi keperawatan.',
      'Mengikuti seluruh sesi teori daring dan praktik luring.',
      'Membawa alat tulis dan catatan praktikum.'
    ],
    contact_info: '[Nomor Telepon / Email Panitia Pelatihan Placeholder]',
    registration_url: '',
    status: 'buka',
    is_featured: true,
    image: 'assets/images/training-wound-care.jpg'
  },
  {
    id: 'TRN-003',
    slug: 'keperawatan-kritis-pemantauan-icu',
    title: 'Keperawatan Kritis & Pemantauan ICU',
    category: 'Workshop',
    summary: 'Workshop intensif dasar pemantauan hemodinamik dan penanganan pasien kritis di ruang rawat intensif.',
    description: 'Workshop ini membahas pembacaan monitor tanda vital dasar, pengenalan dini kondisi gawat, terapi oksigen, serta koordinasi tim interprofesi di ruang perawatan intensif.',
    certificate_name: '[Sertifikat Workshop Keperawatan Kritis Placeholder]',
    instructor: '[Nama Narasumber Keperawatan Kritis Placeholder]',
    start_date: '2026-03-22',
    end_date: '2026-03-23',
    schedule_time: '08.00 - 15.00 WITA',
    delivery_mode: 'offline',
    location: '[Laboratorium Simulasi Kritis - Placeholder]',
    quota: 20,
    registered: 0,
    fee: 950000,
    requirements: [
      'Latar belakang pendidikan keperawatan atau kesehatan terkait.',
      'Telah menyelesaikan mata kuliah keperawatan medikal bedah dasar.',
      'Mengisi formulir konfirmasi kehadiran.'
    ],
    contact_info: '[Nomor Telepon / Email Panitia Pelatihan Placeholder]',
    registration_url: '',
    status: 'segera',
    is_featured: true,
    image: 'assets/images/training-icu.jpg'
  },
  {
    id: 'TRN-004',
    slug: 'ppi-dasar-keselamatan-pasien',
    title: 'Pencegahan & Pengendalian Infeksi (PPI) Dasar',
    category: 'Seminar',
    summary: 'Seminar penerapan kebersihan tangan, penggunaan APD, dan standar keselamatan pasien di fasilitas layanan kesehatan.',
    description: 'Kegiatan seminar ini memberikan pemahaman praktis mengenai rantai penularan infeksi, kewaspadaan standar, serta budaya keselamatan pasien sesuai pedoman layanan kesehatan.',
    certificate_name: '[E-Sertifikat Seminar PPI Placeholder]',
    instructor: '[Nama Narasumber Komite PPI Placeholder]',
    start_date: '2026-04-04',
    end_date: '2026-04-04',
    schedule_time: '09.00 - 12.30 WITA',
    delivery_mode: 'online',
    location: '[Platform Konferensi Video Placeholder]',
    quota: 100,
    registered: 68,
    fee: 0,
    requirements: [
      'Terbuka untuk mahasiswa, dosen, dan tenaga kesehatan.',
      'Mengikuti sesi seminar secara penuh untuk evaluasi kehadiran.'
    ],
    contact_info: '[Nomor Telepon / Email Panitia Pelatihan Placeholder]',
    registration_url: '',
    status: 'buka',
    is_featured: false,
    image: 'assets/images/facility-lab.jpg'
  },
  {
    id: 'TRN-005',
    slug: 'kegawatdaruratan-maternal-neonatal',
    title: 'Penanganan Kegawatdaruratan Maternal & Neonatal',
    category: 'Pelatihan Klinis',
    summary: 'Simulasi penanganan awal kegawatdaruratan ibu dan bayi baru lahir pada layanan primer dan rumah sakit.',
    description: 'Pelatihan terarah yang memadukan diskusi kasus dan praktik resusitasi dasar neonatal serta stabilisasi pasien maternal sebelum proses rujukan.',
    certificate_name: '[Sertifikat Pelatihan Maternal & Neonatal Placeholder]',
    instructor: '[Nama Instruktur Keperawatan Maternitas Placeholder]',
    start_date: '2026-01-18',
    end_date: '2026-01-20',
    schedule_time: '08.00 - 16.00 WITA',
    delivery_mode: 'offline',
    location: '[Laboratorium Maternitas & Anak - Placeholder]',
    quota: 25,
    registered: 25,
    fee: 1100000,
    requirements: [
      'Mahasiswa tingkat III atau tenaga keperawatan/kebidanan.',
      'Menyelesaikan registrasi sebelum batas waktu.'
    ],
    contact_info: '[Nomor Telepon / Email Panitia Pelatihan Placeholder]',
    registration_url: '',
    status: 'tutup',
    is_featured: false,
    image: 'assets/images/facility-classroom.jpg'
  },
  {
    id: 'TRN-006',
    slug: 'btcls-gelombang-1-2026',
    title: 'Basic Trauma Cardiac Life Support (Gelombang I)',
    category: 'Sertifikasi',
    summary: 'Pelaksanaan gelombang pertama pelatihan dan evaluasi sertifikasi kegawatdaruratan trauma & jantung.',
    description: 'Pelatihan BTCLS gelombang pertama telah terlaksana dengan baik mencakup sesi teori, demonstrasi keterampilan klinik, serta evaluasi praktik individu.',
    certificate_name: '[Nama Sertifikat BTCLS / Lembaga Penguji Placeholder]',
    instructor: '[Nama Instruktur / Tim Kegawatdaruratan Placeholder]',
    start_date: '2025-11-12',
    end_date: '2025-11-15',
    schedule_time: '08.00 - 16.00 WITA',
    delivery_mode: 'offline',
    location: '[Gedung Laboratorium Keperawatan - Placeholder]',
    quota: 30,
    registered: 30,
    fee: 1500000,
    requirements: [
      'Mahasiswa keperawatan tingkat akhir.',
      'Lulus evaluasi teori dan praktik lapangan.'
    ],
    contact_info: '[Nomor Telepon / Email Panitia Pelatihan Placeholder]',
    registration_url: '',
    status: 'selesai',
    is_featured: false,
    image: 'assets/images/training-btcls.jpg'
  }
];

const DEFAULT_NEWS = [
  {
    id: 'NWS-001',
    title: '[Judul Berita Placeholder] Pelaksanaan Evaluasi Uji Kompetensi Gelombang I',
    date: '2026-02-10',
    category: 'Akademik',
    summary: 'Ringkasan informasi pelaksanaan evaluasi dan uji kompetensi mahasiswa pada semester berjalan menggunakan fasilitas CBT Center.',
    content: 'Ini adalah konten berita contoh (placeholder) untuk menampilkan struktur artikel berita pada Portal [Nama Resmi Akademi Keperawatan]. Informasi resmi mengenai jumlah peserta, persentase kelulusan, maupun jadwal pengumuman akan diperbarui oleh administrator portal melalui panel admin.',
    image: 'assets/images/news-graduation.jpg'
  },
  {
    id: 'NWS-002',
    title: '[Judul Berita Placeholder] Penguatan Kerja Sama Praktik Klinik Mahasiswa',
    date: '2026-01-28',
    category: 'Kemitraan',
    summary: 'Koordinasi program praktik klinik dan pembekalan etika profesi bersama fasilitas layanan kesehatan mitra.',
    content: 'Berita placeholder ini menggambarkan pembaruan kegiatan kemitraan akademik antara [Nama Resmi Akademi Keperawatan] dan [Nama Mitra Fasilitas Kesehatan Placeholder]. Isi lengkap berita resmi dapat dikelola sesuai dokumentasi institusi.',
    image: 'assets/images/facility-lab.jpg'
  },
  {
    id: 'NWS-003',
    title: '[Judul Berita Placeholder] Kegiatan Edukasi Kesehatan Masyarakat Semester Genap',
    date: '2026-01-14',
    category: 'Pengabdian',
    summary: 'Mahasiswa dan dosen melaksanakan penyuluhan kesehatan preventif serta pemeriksaan dasar bagi masyarakat sekitar.',
    content: 'Artikel ini merupakan data contoh (placeholder) untuk menunjukkan tampilan daftar dan detail berita kegiatan pengabdian masyarakat. Identitas lokasi, tanggal pelaksanaan final, dan dokumentasi resmi akan diisi kemudian oleh pihak institusi.',
    image: 'assets/images/facility-classroom.jpg'
  },
  {
    id: 'NWS-004',
    title: '[Judul Berita Placeholder] Pemanfaatan Koleksi E-Journal di Perpustakaan Kampus',
    date: '2025-12-20',
    category: 'Fasilitas',
    summary: 'Sosialisasi akses literatur keperawatan digital bagi mahasiswa yang sedang menyusun tugas akhir.',
    content: 'Perpustakaan [Nama Resmi Akademi Keperawatan] menyediakan akses referensi cetak maupun digital guna menunjang pembelajaran berbasis bukti. Rincian daftar langganan jurnal resmi akan ditambahkan oleh pengelola perpustakaan.',
    image: 'assets/images/facility-library.jpg'
  }
];

const DEFAULT_ANNOUNCEMENTS = [
  {
    id: 'ANN-001',
    title: 'Jadwal Pendaftaran Pelatihan BTCLS Gelombang II Tahun 2026',
    date: '2026-02-12',
    priority: 'penting',
    summary: 'Pendaftaran peserta dibuka mulai tanggal yang tertera pada katalog pelatihan dengan kuota terbatas.',
    content: 'Diberitahukan kepada mahasiswa tingkat akhir dan calon peserta bahwa jadwal pendaftaran pelatihan BTCLS Gelombang II telah dibuka. Silakan memeriksa detail jadwal, persyaratan, serta kontak narahubung resmi pada halaman Detail Pelatihan.'
  },
  {
    id: 'ANN-002',
    title: 'Pengumpulan Berkas Persyaratan Praktik Laboratorium Semester Genap',
    date: '2026-02-05',
    priority: 'normal',
    summary: 'Seluruh mahasiswa diharapkan melengkapi dokumen administrasi laboratorium sebelum perkuliahan praktik dimulai.',
    content: 'Mahasiswa dimohon menyiapkan dokumen administrasi praktik laboratorium sesuai panduan dari [Unit Akademik Placeholder]. Jadwal penyerahan berkas dapat dikonfirmasi melalui bagian administrasi akademik.'
  },
  {
    id: 'ANN-003',
    title: 'Informasi Pemeliharaan Ruang CBT Center & Layanan Portal',
    date: '2026-01-25',
    priority: 'penting',
    summary: 'Akan dilakukan penjadwalan pemeliharaan perangkat guna meningkatkan kenyamanan simulasi ujian.',
    content: 'Diumumkan kepada civitas akademika bahwa [Ruang CBT Center Placeholder] akan menjalani pemeliharaan rutin. Selama proses tersebut, jadwal penggunaan ruang dapat dikoordinasikan melalui petugas laboratorium.'
  },
  {
    id: 'ANN-004',
    title: 'Panduan Pengisian Formulir Konfirmasi Seminar PPI Dasar',
    date: '2026-01-19',
    priority: 'normal',
    summary: 'Peserta seminar daring wajib menggunakan nama lengkap sesuai identitas untuk keperluan sertifikat.',
    content: 'Bagi peserta yang telah terdaftar pada Seminar Pencegahan & Pengendalian Infeksi (PPI) Dasar, pastikan menuliskan nama lengkap dan alamat email aktif saat mengisi daftar hadir daring melalui tautan yang dibagikan panitia.'
  }
];

const DEFAULT_PROGRAMS = [
  {
    id: 'PRO-001',
    code: 'D3-KEP',
    level: 'Diploma III',
    name: '[Nama Program Studi Placeholder] — Diploma III Keperawatan',
    duration: '6 Semester (3 Tahun)',
    summary: 'Menyelenggarakan pendidikan vokasi keperawatan yang menekankan penguasaan teori dasar, keterampilan praktik laboratorium, dan kesiapan pelayanan klinis.',
    focus: [
      'Asuhan keperawatan dasar & medikal bedah',
      'Keperawatan maternitas, anak, dan komunitas',
      'Praktik laboratorium simulasi dan praktik klinik terarah'
    ],
    accreditation: '[Status Akreditasi Placeholder]',
    icon: 'medical_services'
  },
  {
    id: 'PRO-002',
    code: 'SERT-KLN',
    level: 'Program Pelatihan',
    name: 'Program Pelatihan & Sertifikasi Kompetensi Klinis',
    duration: 'Terjadwal per Gelombang',
    summary: 'Unit pengembangan kompetensi yang menyelenggarakan pelatihan terstruktur, workshop klinis, dan persiapan sertifikasi profesi bagi mahasiswa maupun praktisi.',
    focus: [
      'Penanggulangan kegawatdaruratan (BTCLS)',
      'Perawatan luka modern & keperawatan kritis',
      'Seminar keselamatan pasien & pengendalian infeksi'
    ],
    accreditation: '[Keterangan Penyelenggara Placeholder]',
    icon: 'workspace_premium'
  }
];

const DEFAULT_FACILITIES = [
  {
    id: 'FAC-001',
    name: 'Laboratorium Keperawatan Terpadu',
    location: '[Lokasi Gedung / Lantai Placeholder]',
    capacity: '[Kapasitas Ruang Placeholder]',
    summary: 'Ruang praktikum untuk simulasi tindakan keperawatan dasar, medikal bedah, kegawatdaruratan, dan perawatan luka menggunakan alat peraga standar.',
    image: 'assets/images/facility-lab.jpg',
    icon: 'biotech'
  },
  {
    id: 'FAC-002',
    name: 'Perpustakaan & Akses E-Journal',
    location: '[Lokasi Gedung / Lantai Placeholder]',
    capacity: '[Kapasitas Ruang Placeholder]',
    summary: 'Ruang baca tenang dengan koleksi buku referensi ilmu keperawatan, kesehatan masyarakat, serta akses literatur digital pendukung tugas akhir.',
    image: 'assets/images/facility-library.jpg',
    icon: 'menu_book'
  },
  {
    id: 'FAC-003',
    name: 'Ruang Kelas & CBT Center',
    location: '[Lokasi Gedung / Lantai Placeholder]',
    capacity: '[Kapasitas Ruang Placeholder]',
    summary: 'Ruang pembelajaran kondusif yang dilengkapi media presentasi serta ruang ujian berbasis komputer untuk simulasi evaluasi kompetensi.',
    image: 'assets/images/facility-classroom.jpg',
    icon: 'computer'
  }
];

// ---------- Storage helpers ----------
function getTrainings() {
  try {
    const raw = localStorage.getItem(STORAGE_KEY);
    if (!raw) {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(DEFAULT_TRAININGS));
      return [...DEFAULT_TRAININGS];
    }
    const parsed = JSON.parse(raw);
    return Array.isArray(parsed) && parsed.length ? parsed : [...DEFAULT_TRAININGS];
  } catch {
    return [...DEFAULT_TRAININGS];
  }
}

function saveTrainings(list) {
  try {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(list));
  } catch {
    // Ignore storage quota errors
  }
}

function resetTrainingsData() {
  saveTrainings([...DEFAULT_TRAININGS]);
  return [...DEFAULT_TRAININGS];
}

// ---------- Formatting helpers ----------
const STATUS_META = {
  buka:    { label: 'Pendaftaran Dibuka',  cls: 'badge--open badge--dot' },
  segera:  { label: 'Segera Dibuka',       cls: 'badge--soon badge--dot' },
  tutup:   { label: 'Pendaftaran Ditutup', cls: 'badge--closed' },
  selesai: { label: 'Selesai',             cls: 'badge--done' },
  draft:   { label: 'Draft (Admin)',       cls: 'badge--draft' }
};

const MODE_LABELS = {
  offline: 'Offline (Luring)',
  online:  'Online (Daring)',
  hybrid:  'Hybrid'
};

function formatDateID(isoDate) {
  if (!isoDate) return '-';
  const parts = String(isoDate).split('-');
  if (parts.length !== 3) return isoDate;
  const months = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
  ];
  const m = parseInt(parts[1], 10) - 1;
  return `${parseInt(parts[2], 10)} ${months[m] || parts[1]} ${parts[0]}`;
}

function formatDateRange(start, end) {
  if (!start) return '-';
  if (!end || start === end) return formatDateID(start);
  return `${formatDateID(start)} – ${formatDateID(end)}`;
}

function formatRupiah(amount) {
  const num = Number(amount) || 0;
  if (num === 0) return 'Gratis';
  return 'Rp ' + num.toLocaleString('id-ID');
}

function statusBadgeHTML(status) {
  const meta = STATUS_META[status] || STATUS_META.draft;
  return `<span class="badge ${meta.cls}">${escapeHTML(meta.label)}</span>`;
}

function escapeHTML(str) {
  return String(str ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

function slugify(text) {
  return String(text || '')
    .toLowerCase()
    .trim()
    .replace(/[^a-z0-9\s-]/g, '')
    .replace(/\s+/g, '-')
    .replace(/-+/g, '-');
}
