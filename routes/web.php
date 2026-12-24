<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Frontend Preview Routes — Portal Akademi Keperawatan (Proyek 11)
|--------------------------------------------------------------------------
| Tahap ini fokus pada konversi antarmuka HTML -> Blade + Tailwind + Alpine.js.
| Seluruh data masih berupa placeholder statis. Belum terhubung ke database,
| CRUD backend, autentikasi, maupun Supabase.
*/

$sampleTrainings = [
    [
        'id' => 'TRN-001',
        'slug' => 'btcls-gelombang-2-2026',
        'title' => 'Basic Trauma Cardiac Life Support (BTCLS)',
        'category' => 'Sertifikasi',
        'summary' => 'Pelatihan penanggulangan kegawatdaruratan trauma dan kardiovaskular bagi mahasiswa tingkat akhir dan tenaga perawat.',
        'description' => 'Program Basic Trauma Cardiac Life Support (BTCLS) dirancang untuk meningkatkan kompetensi klinis peserta dalam menangani kasus kegawatdaruratan trauma maupun gangguan kardiovaskular secara cepat, tepat, dan terstandar melalui sesi teori serta simulasi praktik laboratorium.',
        'certificate_name' => '[Nama Sertifikat BTCLS / Lembaga Penguji Placeholder]',
        'instructor' => '[Nama Instruktur / Tim Kegawatdaruratan Placeholder]',
        'start_date' => '2026-02-24',
        'end_date' => '2026-02-28',
        'date_label' => '24 Februari 2026 – 28 Februari 2026',
        'schedule_time' => '08.00 - 16.00 WITA',
        'delivery_mode' => 'Offline (Luring)',
        'location' => '[Gedung Laboratorium Keperawatan - Placeholder]',
        'quota' => 30,
        'registered' => 24,
        'fee' => 1500000,
        'fee_label' => 'Rp 1.500.000',
        'requirements' => [
            'Mahasiswa keperawatan tingkat akhir atau perawat aktif.',
            'Melampirkan identitas diri (KTP/KTM) dan pas foto terbaru.',
            'Mengenakan pakaian rapi atau seragam praktik saat sesi simulasi.',
        ],
        'contact_info' => '[Nomor Telepon / Email Panitia Pelatihan Placeholder]',
        'status' => 'buka',
        'is_featured' => true,
        'image' => 'images/training-btcls.jpg',
    ],
    [
        'id' => 'TRN-002',
        'slug' => 'certified-basic-wound-care-nurse',
        'title' => 'Certified Basic Wound Care Nurse',
        'category' => 'Pelatihan Klinis',
        'summary' => 'Pelatihan konsep dan praktik perawatan luka modern berbasis prinsip moist wound healing.',
        'description' => 'Peserta akan mempelajari pengkajian luka, pemilihan balutan modern, pencegahan infeksi, serta dokumentasi asuhan keperawatan luka yang sistematis menggunakan alat peraga simulasi.',
        'certificate_name' => '[Nama Sertifikat Perawatan Luka Placeholder]',
        'instructor' => '[Nama Instruktur Keperawatan Medikal Bedah Placeholder]',
        'start_date' => '2026-03-10',
        'end_date' => '2026-03-12',
        'date_label' => '10 Maret 2026 – 12 Maret 2026',
        'schedule_time' => '08.30 - 15.30 WITA',
        'delivery_mode' => 'Hybrid',
        'location' => '[Ruang Simulasi Klinik / Tautan Daring Placeholder]',
        'quota' => 25,
        'registered' => 12,
        'fee' => 1250000,
        'fee_label' => 'Rp 1.250.000',
        'requirements' => [
            'Mahasiswa minimal semester IV atau praktisi keperawatan.',
            'Mengikuti seluruh sesi teori daring dan praktik luring.',
            'Membawa alat tulis dan catatan praktikum.',
        ],
        'contact_info' => '[Nomor Telepon / Email Panitia Pelatihan Placeholder]',
        'status' => 'buka',
        'is_featured' => true,
        'image' => 'images/training-wound-care.jpg',
    ],
    [
        'id' => 'TRN-003',
        'slug' => 'keperawatan-kritis-pemantauan-icu',
        'title' => 'Keperawatan Kritis & Pemantauan ICU',
        'category' => 'Workshop',
        'summary' => 'Workshop intensif dasar pemantauan hemodinamik dan penanganan pasien kritis di ruang rawat intensif.',
        'description' => 'Workshop ini membahas pembacaan monitor tanda vital dasar, pengenalan dini kondisi gawat, terapi oksigen, serta koordinasi tim interprofesi di ruang perawatan intensif.',
        'certificate_name' => '[Sertifikat Workshop Keperawatan Kritis Placeholder]',
        'instructor' => '[Nama Narasumber Keperawatan Kritis Placeholder]',
        'start_date' => '2026-03-22',
        'end_date' => '2026-03-23',
        'date_label' => '22 Maret 2026 – 23 Maret 2026',
        'schedule_time' => '08.00 - 15.00 WITA',
        'delivery_mode' => 'Offline (Luring)',
        'location' => '[Laboratorium Simulasi Kritis - Placeholder]',
        'quota' => 20,
        'registered' => 0,
        'fee' => 950000,
        'fee_label' => 'Rp 950.000',
        'requirements' => [
            'Latar belakang pendidikan keperawatan atau kesehatan terkait.',
            'Telah menyelesaikan mata kuliah keperawatan medikal bedah dasar.',
            'Mengisi formulir konfirmasi kehadiran.',
        ],
        'contact_info' => '[Nomor Telepon / Email Panitia Pelatihan Placeholder]',
        'status' => 'segera',
        'is_featured' => true,
        'image' => 'images/training-icu.jpg',
    ],
    [
        'id' => 'TRN-004',
        'slug' => 'ppi-dasar-keselamatan-pasien',
        'title' => 'Pencegahan & Pengendalian Infeksi (PPI) Dasar',
        'category' => 'Seminar',
        'summary' => 'Seminar penerapan kebersihan tangan, penggunaan APD, dan standar keselamatan pasien di fasilitas layanan kesehatan.',
        'description' => 'Kegiatan seminar ini memberikan pemahaman praktis mengenai rantai penularan infeksi, kewaspadaan standar, serta budaya keselamatan pasien sesuai pedoman layanan kesehatan.',
        'certificate_name' => '[E-Sertifikat Seminar PPI Placeholder]',
        'instructor' => '[Nama Narasumber Komite PPI Placeholder]',
        'start_date' => '2026-04-04',
        'end_date' => '2026-04-04',
        'date_label' => '4 April 2026',
        'schedule_time' => '09.00 - 12.30 WITA',
        'delivery_mode' => 'Online (Daring)',
        'location' => '[Platform Konferensi Video Placeholder]',
        'quota' => 100,
        'registered' => 68,
        'fee' => 0,
        'fee_label' => 'Gratis',
        'requirements' => [
            'Terbuka untuk mahasiswa, dosen, dan tenaga kesehatan.',
            'Mengikuti sesi seminar secara penuh untuk evaluasi kehadiran.',
        ],
        'contact_info' => '[Nomor Telepon / Email Panitia Pelatihan Placeholder]',
        'status' => 'buka',
        'is_featured' => false,
        'image' => 'images/facility-lab.jpg',
    ],
    [
        'id' => 'TRN-005',
        'slug' => 'kegawatdaruratan-maternal-neonatal',
        'title' => 'Penanganan Kegawatdaruratan Maternal & Neonatal',
        'category' => 'Pelatihan Klinis',
        'summary' => 'Simulasi penanganan awal kegawatdaruratan ibu dan bayi baru lahir pada layanan primer dan rumah sakit.',
        'description' => 'Pelatihan terarah yang memadukan diskusi kasus dan praktik resusitasi dasar neonatal serta stabilisasi pasien maternal sebelum proses rujukan.',
        'certificate_name' => '[Sertifikat Pelatihan Maternal & Neonatal Placeholder]',
        'instructor' => '[Nama Instruktur Keperawatan Maternitas Placeholder]',
        'start_date' => '2026-01-18',
        'end_date' => '2026-01-20',
        'date_label' => '18 Januari 2026 – 20 Januari 2026',
        'schedule_time' => '08.00 - 16.00 WITA',
        'delivery_mode' => 'Offline (Luring)',
        'location' => '[Laboratorium Maternitas & Anak - Placeholder]',
        'quota' => 25,
        'registered' => 25,
        'fee' => 1100000,
        'fee_label' => 'Rp 1.100.000',
        'requirements' => [
            'Mahasiswa tingkat III atau tenaga keperawatan/kebidanan.',
            'Menyelesaikan registrasi sebelum batas waktu.',
        ],
        'contact_info' => '[Nomor Telepon / Email Panitia Pelatihan Placeholder]',
        'status' => 'tutup',
        'is_featured' => false,
        'image' => 'images/facility-classroom.jpg',
    ],
    [
        'id' => 'TRN-006',
        'slug' => 'btcls-gelombang-1-2026',
        'title' => 'Basic Trauma Cardiac Life Support (Gelombang I)',
        'category' => 'Sertifikasi',
        'summary' => 'Pelaksanaan gelombang pertama pelatihan dan evaluasi sertifikasi kegawatdaruratan trauma & jantung.',
        'description' => 'Pelatihan BTCLS gelombang pertama telah terlaksana dengan baik mencakup sesi teori, demonstrasi keterampilan klinik, serta evaluasi praktik individu.',
        'certificate_name' => '[Nama Sertifikat BTCLS / Lembaga Penguji Placeholder]',
        'instructor' => '[Nama Instruktur / Tim Kegawatdaruratan Placeholder]',
        'start_date' => '2025-11-12',
        'end_date' => '2025-11-15',
        'date_label' => '12 November 2025 – 15 November 2025',
        'schedule_time' => '08.00 - 16.00 WITA',
        'delivery_mode' => 'Offline (Luring)',
        'location' => '[Gedung Laboratorium Keperawatan - Placeholder]',
        'quota' => 30,
        'registered' => 30,
        'fee' => 1500000,
        'fee_label' => 'Rp 1.500.000',
        'requirements' => [
            'Mahasiswa keperawatan tingkat akhir.',
            'Lulus evaluasi teori dan praktik lapangan.',
        ],
        'contact_info' => '[Nomor Telepon / Email Panitia Pelatihan Placeholder]',
        'status' => 'selesai',
        'is_featured' => false,
        'image' => 'images/training-btcls.jpg',
    ],
];

$samplePrograms = [
    [
        'code' => 'D3-KEP',
        'level' => 'Diploma III',
        'name' => '[Nama Program Studi Placeholder] — Diploma III Keperawatan',
        'duration' => '6 Semester (3 Tahun)',
        'summary' => 'Menyelenggarakan pendidikan vokasi keperawatan yang menekankan penguasaan teori dasar, keterampilan praktik laboratorium, dan kesiapan pelayanan klinis.',
        'focus' => [
            'Asuhan keperawatan dasar & medikal bedah',
            'Keperawatan maternitas, anak, dan komunitas',
            'Praktik laboratorium simulasi dan praktik klinik terarah',
        ],
        'accreditation' => '[Status Akreditasi Placeholder]',
        'icon' => 'medical_services',
    ],
    [
        'code' => 'SERT-KLN',
        'level' => 'Program Pelatihan',
        'name' => 'Program Pelatihan & Sertifikasi Kompetensi Klinis',
        'duration' => 'Terjadwal per Gelombang',
        'summary' => 'Unit pengembangan kompetensi yang menyelenggarakan pelatihan terstruktur, workshop klinis, dan persiapan sertifikasi profesi bagi mahasiswa maupun praktisi.',
        'focus' => [
            'Penanggulangan kegawatdaruratan (BTCLS)',
            'Perawatan luka modern & keperawatan kritis',
            'Seminar keselamatan pasien & pengendalian infeksi',
        ],
        'accreditation' => '[Keterangan Penyelenggara Placeholder]',
        'icon' => 'workspace_premium',
    ],
];

$sampleFacilities = [
    [
        'code' => 'FAC-001',
        'name' => 'Laboratorium Keperawatan Terpadu',
        'location' => '[Lokasi Gedung / Lantai Placeholder]',
        'capacity' => '[Kapasitas Ruang Placeholder]',
        'summary' => 'Ruang praktikum untuk simulasi tindakan keperawatan dasar, medikal bedah, kegawatdaruratan, dan perawatan luka menggunakan alat peraga standar.',
        'image' => 'images/facility-lab.jpg',
    ],
    [
        'code' => 'FAC-002',
        'name' => 'Perpustakaan & Akses E-Journal',
        'location' => '[Lokasi Gedung / Lantai Placeholder]',
        'capacity' => '[Kapasitas Ruang Placeholder]',
        'summary' => 'Ruang baca tenang dengan koleksi buku referensi ilmu keperawatan, kesehatan masyarakat, serta akses literatur digital pendukung tugas akhir.',
        'image' => 'images/facility-library.jpg',
    ],
    [
        'code' => 'FAC-003',
        'name' => 'Ruang Kelas & CBT Center',
        'location' => '[Lokasi Gedung / Lantai Placeholder]',
        'capacity' => '[Kapasitas Ruang Placeholder]',
        'summary' => 'Ruang pembelajaran kondusif yang dilengkapi media presentasi serta ruang ujian berbasis komputer untuk simulasi evaluasi kompetensi.',
        'image' => 'images/facility-classroom.jpg',
    ],
];

$sampleNews = [
    [
        'id' => 'NWS-001',
        'title' => '[Judul Berita Placeholder] Pelaksanaan Evaluasi Uji Kompetensi Gelombang I',
        'date' => '10 Februari 2026',
        'category' => 'Akademik',
        'summary' => 'Ringkasan informasi pelaksanaan evaluasi dan uji kompetensi mahasiswa pada semester berjalan menggunakan fasilitas CBT Center.',
        'content' => 'Ini adalah konten berita contoh (placeholder) untuk menampilkan struktur artikel berita pada Portal [Nama Resmi Akademi Keperawatan]. Informasi resmi mengenai jumlah peserta, persentase kelulusan, maupun jadwal pengumuman akan diperbarui oleh administrator portal melalui panel admin.',
        'image' => 'images/news-graduation.jpg',
    ],
    [
        'id' => 'NWS-002',
        'title' => '[Judul Berita Placeholder] Penguatan Kerja Sama Praktik Klinik Mahasiswa',
        'date' => '28 Januari 2026',
        'category' => 'Kemitraan',
        'summary' => 'Koordinasi program praktik klinik dan pembekalan etika profesi bersama fasilitas layanan kesehatan mitra.',
        'content' => 'Berita placeholder ini menggambarkan pembaruan kegiatan kemitraan akademik antara [Nama Resmi Akademi Keperawatan] dan [Nama Mitra Fasilitas Kesehatan Placeholder]. Isi lengkap berita resmi dapat dikelola sesuai dokumentasi institusi.',
        'image' => 'images/facility-lab.jpg',
    ],
    [
        'id' => 'NWS-003',
        'title' => '[Judul Berita Placeholder] Kegiatan Edukasi Kesehatan Masyarakat Semester Genap',
        'date' => '14 Januari 2026',
        'category' => 'Pengabdian',
        'summary' => 'Mahasiswa dan dosen melaksanakan penyuluhan kesehatan preventif serta pemeriksaan dasar bagi masyarakat sekitar.',
        'content' => 'Artikel ini merupakan data contoh (placeholder) untuk menunjukkan tampilan daftar dan detail berita kegiatan pengabdian masyarakat. Identitas lokasi, tanggal pelaksanaan final, dan dokumentasi resmi akan diisi kemudian oleh pihak institusi.',
        'image' => 'images/facility-classroom.jpg',
    ],
    [
        'id' => 'NWS-004',
        'title' => '[Judul Berita Placeholder] Pemanfaatan Koleksi E-Journal di Perpustakaan Kampus',
        'date' => '20 Desember 2025',
        'category' => 'Fasilitas',
        'summary' => 'Sosialisasi akses literatur keperawatan digital bagi mahasiswa yang sedang menyusun tugas akhir.',
        'content' => 'Perpustakaan [Nama Resmi Akademi Keperawatan] menyediakan akses referensi cetak maupun digital guna menunjang pembelajaran berbasis bukti. Rincian daftar langganan jurnal resmi akan ditambahkan oleh pengelola perpustakaan.',
        'image' => 'images/facility-library.jpg',
    ],
];

$sampleAnnouncements = [
    [
        'id' => 'ANN-001',
        'title' => 'Jadwal Pendaftaran Pelatihan BTCLS Gelombang II Tahun 2026',
        'date' => '12 Februari 2026',
        'priority' => 'penting',
        'summary' => 'Pendaftaran peserta dibuka mulai tanggal yang tertera pada katalog pelatihan dengan kuota terbatas.',
        'content' => 'Diberitahukan kepada mahasiswa tingkat akhir dan calon peserta bahwa jadwal pendaftaran pelatihan BTCLS Gelombang II telah dibuka. Silakan memeriksa detail jadwal, persyaratan, serta kontak narahubung resmi pada halaman Detail Pelatihan.',
    ],
    [
        'id' => 'ANN-002',
        'title' => 'Pengumpulan Berkas Persyaratan Praktik Laboratorium Semester Genap',
        'date' => '5 Februari 2026',
        'priority' => 'normal',
        'summary' => 'Seluruh mahasiswa diharapkan melengkapi dokumen administrasi laboratorium sebelum perkuliahan praktik dimulai.',
        'content' => 'Mahasiswa dimohon menyiapkan dokumen administrasi praktik laboratorium sesuai panduan dari [Unit Akademik Placeholder]. Jadwal penyerahan berkas dapat dikonfirmasi melalui bagian administrasi akademik.',
    ],
    [
        'id' => 'ANN-003',
        'title' => 'Informasi Pemeliharaan Ruang CBT Center & Layanan Portal',
        'date' => '25 Januari 2026',
        'priority' => 'penting',
        'summary' => 'Akan dilakukan penjadwalan pemeliharaan perangkat guna meningkatkan kenyamanan simulasi ujian.',
        'content' => 'Diumumkan kepada civitas akademika bahwa [Ruang CBT Center Placeholder] akan menjalani pemeliharaan rutin. Selama proses tersebut, jadwal penggunaan ruang dapat dikoordinasikan melalui petugas laboratorium.',
    ],
    [
        'id' => 'ANN-004',
        'title' => 'Panduan Pengisian Formulir Konfirmasi Seminar PPI Dasar',
        'date' => '19 Januari 2026',
        'priority' => 'normal',
        'summary' => 'Peserta seminar daring wajib menggunakan nama lengkap sesuai identitas untuk keperluan sertifikat.',
        'content' => 'Bagi peserta yang telah terdaftar pada Seminar Pencegahan & Pengendalian Infeksi (PPI) Dasar, pastikan menuliskan nama lengkap dan alamat email aktif saat mengisi daftar hadir daring melalui tautan yang dibagikan panitia.',
    ],
];

// Halaman Publik (8 halaman)
Route::get('/', fn () => view('pages.home', [
    'featuredTrainings' => array_slice(array_filter($sampleTrainings, fn ($t) => $t['is_featured']), 0, 3),
    'totalTrainings' => count($sampleTrainings),
    'openTrainings' => count(array_filter($sampleTrainings, fn ($t) => $t['status'] === 'buka')),
    'facilities' => $sampleFacilities,
    'latestNews' => array_slice($sampleNews, 0, 3),
    'latestAnnouncements' => array_slice($sampleAnnouncements, 0, 3),
]))->name('home');

Route::get('/program-studi', fn () => view('pages.programs', [
    'programs' => $samplePrograms,
]))->name('programs.index');

Route::get('/pelatihan', fn () => view('pages.trainings.index', [
    'trainings' => $sampleTrainings,
]))->name('trainings.index');

Route::get('/pelatihan/{slug}', function (string $slug) use ($sampleTrainings) {
    $training = collect($sampleTrainings)->firstWhere('slug', $slug) ?? $sampleTrainings[0];
    $related = array_slice(array_values(array_filter($sampleTrainings, fn ($t) => $t['slug'] !== $training['slug'])), 0, 3);

    return view('pages.trainings.show', [
        'training' => $training,
        'relatedTrainings' => $related,
    ]);
})->name('trainings.show');

Route::get('/fasilitas', fn () => view('pages.facilities', [
    'facilities' => $sampleFacilities,
]))->name('facilities.index');

Route::get('/berita', fn () => view('pages.news', [
    'newsList' => $sampleNews,
]))->name('news.index');

Route::get('/pengumuman', fn () => view('pages.announcements', [
    'announcements' => $sampleAnnouncements,
]))->name('announcements.index');

Route::get('/tentang-pengembang', fn () => view('pages.developer'))->name('developer');

// Halaman Admin Frontend Preview (2 halaman)
Route::prefix('admin')->name('admin.')->group(function () use ($sampleTrainings, $sampleNews, $sampleAnnouncements) {
    Route::get('/dashboard', fn () => view('admin.dashboard', [
        'trainings' => $sampleTrainings,
        'recentTrainings' => array_slice($sampleTrainings, 0, 5),
        'openCount' => count(array_filter($sampleTrainings, fn ($t) => $t['status'] === 'buka')),
        'newsCount' => count($sampleNews),
        'announcementsCount' => count($sampleAnnouncements),
    ]))->name('dashboard');

    Route::get('/pelatihan', fn () => view('admin.trainings', [
        'trainings' => $sampleTrainings,
        'newsCount' => count($sampleNews),
        'announcementsCount' => count($sampleAnnouncements),
    ]))->name('trainings.index');
});
