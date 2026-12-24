<?php

namespace Database\Seeders;

use App\Models\Instructor;
use App\Models\Training;
use App\Models\TrainingSchedule;
use Illuminate\Database\Seeder;

class TrainingScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $btcls = Training::where('slug', 'btcls-gelombang-2-2026')->first();
        $wound = Training::where('slug', 'certified-basic-wound-care-nurse')->first();
        $icu = Training::where('slug', 'keperawatan-kritis-pemantauan-icu')->first();

        $instBtcls = Instructor::where('email', 'instruktur.btcls@example.test')->first();
        $instWound = Instructor::where('email', 'instruktur.luka@example.test')->first();
        $instIcu = Instructor::where('email', 'instruktur.icu@example.test')->first();

        $schedules = [
            [
                'training_id' => $btcls?->id,
                'instructor_id' => $instBtcls?->id,
                'batch_name' => 'Gelombang II - 2026',
                'start_date' => '2026-02-24',
                'end_date' => '2026-02-28',
                'schedule_time' => '08.00 - 16.00 WITA',
                'location' => '[Gedung Laboratorium Keperawatan - Placeholder]',
                'quota' => 30,
                'status' => 'buka',
            ],
            [
                'training_id' => $wound?->id,
                'instructor_id' => $instWound?->id,
                'batch_name' => 'Gelombang I - 2026',
                'start_date' => '2026-03-10',
                'end_date' => '2026-03-12',
                'schedule_time' => '08.30 - 15.30 WITA',
                'location' => '[Ruang Simulasi Klinik / Daring Placeholder]',
                'quota' => 25,
                'status' => 'buka',
            ],
            [
                'training_id' => $icu?->id,
                'instructor_id' => $instIcu?->id,
                'batch_name' => 'Batch I - 2026',
                'start_date' => '2026-03-22',
                'end_date' => '2026-03-23',
                'schedule_time' => '08.00 - 15.00 WITA',
                'location' => '[Laboratorium Simulasi Kritis - Placeholder]',
                'quota' => 20,
                'status' => 'segera',
            ],
        ];

        foreach ($schedules as $s) {
            if (! $s['training_id']) {
                continue;
            }
            TrainingSchedule::updateOrCreate(
                [
                    'training_id' => $s['training_id'],
                    'batch_name' => $s['batch_name'],
                ],
                $s
            );
        }
    }
}
