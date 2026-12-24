<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\TrainingController as AdminTrainingController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\TrainingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes Publik — Portal Akademi Keperawatan (Proyek 11)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/pelatihan', [TrainingController::class, 'index'])->name('trainings.index');
Route::get('/pelatihan/{slug}', [TrainingController::class, 'show'])->name('trainings.show');
Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');

// Halaman informatif ringkas dengan placeholder (belum perlu tabel terpisah sesuai PRD minimal)
Route::view('/program-studi', 'pages.programs', [
    'programs' => [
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
    ],
])->name('programs.index');

Route::view('/fasilitas', 'pages.facilities', [
    'facilities' => [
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
    ],
])->name('facilities.index');

Route::view('/tentang-pengembang', 'pages.developer')->name('developer');

/*
|--------------------------------------------------------------------------
| Routes Autentikasi & Panel Admin (Dilindungi Middleware 'auth')
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('trainings', AdminTrainingController::class)->names('trainings');
        Route::resource('news', AdminNewsController::class)->except(['show'])->names('news');
        Route::resource('announcements', AdminAnnouncementController::class)->except(['show'])->names('announcements');
    });
});
