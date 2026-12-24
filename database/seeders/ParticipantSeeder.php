<?php

namespace Database\Seeders;

use App\Models\Participant;
use Illuminate\Database\Seeder;

class ParticipantSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'full_name' => 'Peserta Contoh 1',
                'identifier_number' => 'PSR-2026-001',
                'email' => 'peserta1@example.test',
                'phone' => '0800-0000-0001',
                'institution' => '[Nama Resmi Akademi Keperawatan]',
            ],
            [
                'full_name' => 'Peserta Contoh 2',
                'identifier_number' => 'PSR-2026-002',
                'email' => 'peserta2@example.test',
                'phone' => '0800-0000-0002',
                'institution' => '[Nama Resmi Akademi Keperawatan]',
            ],
            [
                'full_name' => 'Peserta Contoh 3',
                'identifier_number' => 'PSR-2026-003',
                'email' => 'peserta3@example.test',
                'phone' => '0800-0000-0003',
                'institution' => '[Mitra Layanan Kesehatan Placeholder]',
            ],
            [
                'full_name' => 'Peserta Contoh 4',
                'identifier_number' => 'PSR-2026-004',
                'email' => 'peserta4@example.test',
                'phone' => '0800-0000-0004',
                'institution' => '[Nama Resmi Akademi Keperawatan]',
            ],
        ];

        foreach ($items as $item) {
            Participant::updateOrCreate(['email' => $item['email']], $item);
        }
    }
}
