<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Jadwal Pendaftaran Pelatihan BTCLS Gelombang II Tahun 2026',
                'slug' => 'jadwal-pendaftaran-btcls-gelombang-2-2026',
                'summary' => 'Pendaftaran peserta dibuka mulai tanggal yang tertera pada katalog pelatihan dengan kuota terbatas.',
                'content' => 'Diberitahukan kepada mahasiswa tingkat akhir dan calon peserta bahwa jadwal pendaftaran pelatihan BTCLS Gelombang II telah dibuka. Silakan memeriksa detail jadwal, persyaratan, serta kontak narahubung resmi pada halaman Detail Pelatihan.',
                'priority' => 'penting',
                'status' => 'published',
                'published_at' => '2026-02-12',
            ],
            [
                'title' => 'Pengumpulan Berkas Persyaratan Praktik Laboratorium Semester Genap',
                'slug' => 'pengumpulan-berkas-praktik-laboratorium-genap',
                'summary' => 'Seluruh mahasiswa diharapkan melengkapi dokumen administrasi laboratorium sebelum perkuliahan praktik dimulai.',
                'content' => 'Mahasiswa dimohon menyiapkan dokumen administrasi praktik laboratorium sesuai panduan dari [Unit Akademik Placeholder]. Jadwal penyerahan berkas dapat dikonfirmasi melalui bagian administrasi akademik.',
                'priority' => 'normal',
                'status' => 'published',
                'published_at' => '2026-02-05',
            ],
            [
                'title' => 'Informasi Pemeliharaan Ruang CBT Center & Layanan Portal',
                'slug' => 'pemeliharaan-ruang-cbt-center',
                'summary' => 'Akan dilakukan penjadwalan pemeliharaan perangkat guna meningkatkan kenyamanan simulasi ujian.',
                'content' => 'Diumumkan kepada civitas akademika bahwa [Ruang CBT Center Placeholder] akan menjalani pemeliharaan rutin. Selama proses tersebut, jadwal penggunaan ruang dapat dikoordinasikan melalui petugas laboratorium.',
                'priority' => 'penting',
                'status' => 'published',
                'published_at' => '2026-01-25',
            ],
        ];

        foreach ($items as $item) {
            Announcement::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
