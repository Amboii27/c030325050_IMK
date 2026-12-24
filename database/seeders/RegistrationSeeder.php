<?php

namespace Database\Seeders;

use App\Models\Participant;
use App\Models\Registration;
use App\Models\TrainingSchedule;
use Illuminate\Database\Seeder;

class RegistrationSeeder extends Seeder
{
    public function run(): void
    {
        $schedules = TrainingSchedule::orderBy('id')->get();
        $participants = Participant::orderBy('id')->get();

        if ($schedules->isEmpty() || $participants->isEmpty()) {
            return;
        }

        $rows = [
            [
                'schedule' => $schedules[0] ?? null,
                'participant' => $participants[0] ?? null,
                'registration_code' => 'REG-2026-0001',
                'status' => 'diterima',
                'certification_status' => 'proses',
                'certificate_number' => null,
            ],
            [
                'schedule' => $schedules[0] ?? null,
                'participant' => $participants[1] ?? null,
                'registration_code' => 'REG-2026-0002',
                'status' => 'selesai',
                'certification_status' => 'lulus',
                'certificate_number' => 'CERT-BTCLS-2026-0001',
            ],
            [
                'schedule' => $schedules[1] ?? $schedules[0],
                'participant' => $participants[2] ?? null,
                'registration_code' => 'REG-2026-0003',
                'status' => 'terdaftar',
                'certification_status' => 'belum',
                'certificate_number' => null,
            ],
            [
                'schedule' => $schedules[1] ?? $schedules[0],
                'participant' => $participants[3] ?? null,
                'registration_code' => 'REG-2026-0004',
                'status' => 'diterima',
                'certification_status' => 'proses',
                'certificate_number' => null,
            ],
        ];

        foreach ($rows as $row) {
            if (! $row['schedule'] || ! $row['participant']) {
                continue;
            }
            Registration::updateOrCreate(
                ['registration_code' => $row['registration_code']],
                [
                    'training_schedule_id' => $row['schedule']->id,
                    'participant_id' => $row['participant']->id,
                    'registered_at' => now(),
                    'status' => $row['status'],
                    'certification_status' => $row['certification_status'],
                    'certificate_number' => $row['certificate_number'],
                ]
            );
        }
    }
}
