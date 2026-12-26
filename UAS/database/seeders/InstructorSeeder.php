<?php

namespace Database\Seeders;

use App\Models\Instructor;
use Illuminate\Database\Seeder;

class InstructorSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => '[Nama Instruktur Kegawatdaruratan Placeholder]',
                'email' => 'instruktur.btcls@example.test',
                'phone' => '[Nomor Kontak Placeholder 1]',
                'specialization' => 'Keperawatan Gawat Darurat & BTCLS',
                'bio' => 'Pengajar simulasi klinis kegawatdaruratan trauma dan kardiovaskular.',
            ],
            [
                'name' => '[Nama Instruktur Medikal Bedah Placeholder]',
                'email' => 'instruktur.luka@example.test',
                'phone' => '[Nomor Kontak Placeholder 2]',
                'specialization' => 'Perawatan Luka Modern',
                'bio' => 'Instruktur praktik perawatan luka berbasis moist wound healing.',
            ],
            [
                'name' => '[Nama Instruktur Keperawatan Kritis Placeholder]',
                'email' => 'instruktur.icu@example.test',
                'phone' => '[Nomor Kontak Placeholder 3]',
                'specialization' => 'Keperawatan Kritis & ICU',
                'bio' => 'Pemateri workshop pemantauan hemodinamik dan penanganan pasien kritis.',
            ],
        ];

        foreach ($items as $item) {
            Instructor::updateOrCreate(['email' => $item['email']], $item);
        }
    }
}
