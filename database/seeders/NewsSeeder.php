<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => '[Judul Berita Placeholder] Pelaksanaan Evaluasi Uji Kompetensi Gelombang I',
                'slug' => 'evaluasi-uji-kompetensi-gelombang-1',
                'category' => 'Akademik',
                'summary' => 'Ringkasan informasi pelaksanaan evaluasi dan uji kompetensi mahasiswa pada semester berjalan menggunakan fasilitas CBT Center.',
                'content' => 'Ini adalah konten berita contoh (placeholder) untuk menampilkan struktur artikel berita pada Portal [Nama Resmi Akademi Keperawatan]. Informasi resmi mengenai jumlah peserta, persentase kelulusan, maupun jadwal pengumuman akan diperbarui oleh administrator portal melalui panel admin.',
                'image' => 'images/news-graduation.jpg',
                'status' => 'published',
                'published_at' => '2026-02-10',
            ],
            [
                'title' => '[Judul Berita Placeholder] Penguatan Kerja Sama Praktik Klinik Mahasiswa',
                'slug' => 'penguatan-kerja-sama-praktik-klinik',
                'category' => 'Kemitraan',
                'summary' => 'Koordinasi program praktik klinik dan pembekalan etika profesi bersama fasilitas layanan kesehatan mitra.',
                'content' => 'Berita placeholder ini menggambarkan pembaruan kegiatan kemitraan akademik antara [Nama Resmi Akademi Keperawatan] dan [Nama Mitra Fasilitas Kesehatan Placeholder]. Isi lengkap berita resmi dapat dikelola sesuai dokumentasi institusi.',
                'image' => 'images/facility-lab.jpg',
                'status' => 'published',
                'published_at' => '2026-01-28',
            ],
            [
                'title' => '[Judul Berita Placeholder] Kegiatan Edukasi Kesehatan Masyarakat Semester Genap',
                'slug' => 'edukasi-kesehatan-masyarakat-genap',
                'category' => 'Pengabdian',
                'summary' => 'Mahasiswa dan dosen melaksanakan penyuluhan kesehatan preventif serta pemeriksaan dasar bagi masyarakat sekitar.',
                'content' => 'Artikel ini merupakan data contoh (placeholder) untuk menunjukkan tampilan daftar dan detail berita kegiatan pengabdian masyarakat. Identitas lokasi, tanggal pelaksanaan final, dan dokumentasi resmi akan diisi kemudian oleh pihak institusi.',
                'image' => 'images/facility-classroom.jpg',
                'status' => 'published',
                'published_at' => '2026-01-14',
            ],
        ];

        foreach ($items as $item) {
            News::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
