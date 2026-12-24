<?php

namespace Database\Seeders;

use App\Models\Training;
use Illuminate\Database\Seeder;

class TrainingSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Basic Trauma Cardiac Life Support (BTCLS)',
                'slug' => 'btcls-gelombang-2-2026',
                'category' => 'Sertifikasi',
                'description' => 'Program Basic Trauma Cardiac Life Support (BTCLS) dirancang untuk meningkatkan kompetensi klinis peserta dalam menangani kasus kegawatdaruratan trauma maupun gangguan kardiovaskular secara cepat, tepat, dan terstandar melalui sesi teori serta simulasi praktik laboratorium.',
                'instructor' => '[Nama Instruktur / Tim Kegawatdaruratan Placeholder]',
                'start_date' => '2026-02-24',
                'end_date' => '2026-02-28',
                'location' => '[Gedung Laboratorium Keperawatan - Placeholder]',
                'quota' => 30,
                'certification_name' => '[Nama Sertifikat BTCLS / Lembaga Penguji Placeholder]',
                'registration_deadline' => '2026-02-20',
                'status' => 'buka',
                'is_featured' => true,
                'image' => 'images/training-btcls.jpg',
            ],
            [
                'title' => 'Certified Basic Wound Care Nurse',
                'slug' => 'certified-basic-wound-care-nurse',
                'category' => 'Pelatihan Klinis',
                'description' => 'Peserta akan mempelajari pengkajian luka, pemilihan balutan modern berbasis prinsip moist wound healing, pencegahan infeksi, serta dokumentasi asuhan keperawatan luka yang sistematis menggunakan alat peraga simulasi.',
                'instructor' => '[Nama Instruktur Keperawatan Medikal Bedah Placeholder]',
                'start_date' => '2026-03-10',
                'end_date' => '2026-03-12',
                'location' => '[Ruang Simulasi Klinik / Tautan Daring Placeholder]',
                'quota' => 25,
                'certification_name' => '[Nama Sertifikat Perawatan Luka Placeholder]',
                'registration_deadline' => '2026-03-05',
                'status' => 'buka',
                'is_featured' => true,
                'image' => 'images/training-wound-care.jpg',
            ],
            [
                'title' => 'Keperawatan Kritis & Pemantauan ICU',
                'slug' => 'keperawatan-kritis-pemantauan-icu',
                'category' => 'Workshop',
                'description' => 'Workshop ini membahas pembacaan monitor tanda vital dasar, pengenalan dini kondisi gawat, terapi oksigen, serta koordinasi tim interprofesi di ruang perawatan intensif.',
                'instructor' => '[Nama Narasumber Keperawatan Kritis Placeholder]',
                'start_date' => '2026-03-22',
                'end_date' => '2026-03-23',
                'location' => '[Laboratorium Simulasi Kritis - Placeholder]',
                'quota' => 20,
                'certification_name' => '[Sertifikat Workshop Keperawatan Kritis Placeholder]',
                'registration_deadline' => '2026-03-18',
                'status' => 'segera',
                'is_featured' => true,
                'image' => 'images/training-icu.jpg',
            ],
            [
                'title' => 'Pencegahan & Pengendalian Infeksi (PPI) Dasar',
                'slug' => 'ppi-dasar-keselamatan-pasien',
                'category' => 'Seminar',
                'description' => 'Kegiatan seminar ini memberikan pemahaman praktis mengenai rantai penularan infeksi, kewaspadaan standar, penggunaan APD, serta budaya keselamatan pasien sesuai pedoman layanan kesehatan.',
                'instructor' => '[Nama Narasumber Komite PPI Placeholder]',
                'start_date' => '2026-04-04',
                'end_date' => '2026-04-04',
                'location' => '[Platform Konferensi Video Placeholder]',
                'quota' => 100,
                'certification_name' => '[E-Sertifikat Seminar PPI Placeholder]',
                'registration_deadline' => '2026-04-02',
                'status' => 'buka',
                'is_featured' => false,
                'image' => 'images/facility-lab.jpg',
            ],
            [
                'title' => 'Penanganan Kegawatdaruratan Maternal & Neonatal',
                'slug' => 'kegawatdaruratan-maternal-neonatal',
                'category' => 'Pelatihan Klinis',
                'description' => 'Pelatihan terarah yang memadukan diskusi kasus dan praktik resusitasi dasar neonatal serta stabilisasi pasien maternal sebelum proses rujukan.',
                'instructor' => '[Nama Instruktur Keperawatan Maternitas Placeholder]',
                'start_date' => '2026-01-18',
                'end_date' => '2026-01-20',
                'location' => '[Laboratorium Maternitas & Anak - Placeholder]',
                'quota' => 25,
                'certification_name' => '[Sertifikat Pelatihan Maternal & Neonatal Placeholder]',
                'registration_deadline' => '2026-01-12',
                'status' => 'tutup',
                'is_featured' => false,
                'image' => 'images/facility-classroom.jpg',
            ],
            [
                'title' => 'Basic Trauma Cardiac Life Support (Gelombang I)',
                'slug' => 'btcls-gelombang-1-2026',
                'category' => 'Sertifikasi',
                'description' => 'Pelatihan BTCLS gelombang pertama telah terlaksana dengan baik mencakup sesi teori, demonstrasi keterampilan klinik, serta evaluasi praktik individu.',
                'instructor' => '[Nama Instruktur / Tim Kegawatdaruratan Placeholder]',
                'start_date' => '2025-11-12',
                'end_date' => '2025-11-15',
                'location' => '[Gedung Laboratorium Keperawatan - Placeholder]',
                'quota' => 30,
                'certification_name' => '[Nama Sertifikat BTCLS / Lembaga Penguji Placeholder]',
                'registration_deadline' => '2025-11-05',
                'status' => 'selesai',
                'is_featured' => false,
                'image' => 'images/training-btcls.jpg',
            ],
        ];

        foreach ($items as $item) {
            Training::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
