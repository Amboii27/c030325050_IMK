<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Registration extends Model
{
    public const STATUSES = [
        'terdaftar' => 'Terdaftar',
        'diterima'  => 'Diterima',
        'selesai'   => 'Selesai',
        'batal'     => 'Batal',
    ];

    public const CERTIFICATION_STATUSES = [
        'belum'       => 'Belum Dievaluasi',
        'proses'      => 'Dalam Proses',
        'lulus'       => 'Lulus Sertifikasi',
        'tidak_lulus' => 'Belum Lulus',
    ];

    protected $fillable = [
        'training_schedule_id',
        'participant_id',
        'registration_code',
        'registered_at',
        'status',
        'certification_status',
        'certificate_number',
    ];

    protected function casts(): array
    {
        return [
            'registered_at' => 'datetime',
        ];
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(TrainingSchedule::class, 'training_schedule_id');
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }
}
