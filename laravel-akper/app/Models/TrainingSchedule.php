<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingSchedule extends Model
{
    public const STATUSES = [
        'segera'  => 'Segera Dibuka',
        'buka'    => 'Dibuka',
        'tutup'   => 'Ditutup',
        'selesai' => 'Selesai',
    ];

    protected $fillable = [
        'training_id',
        'instructor_id',
        'wave_number',
        'batch_name',
        'registration_open_date',
        'registration_close_date',
        'start_date',
        'end_date',
        'schedule_time',
        'location',
        'quota',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'wave_number' => 'integer',
            'registration_open_date' => 'date',
            'registration_close_date' => 'date',
            'start_date' => 'date',
            'end_date' => 'date',
            'quota' => 'integer',
        ];
    }

    public function training(): BelongsTo
    {
        return $this->belongsTo(Training::class);
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(Instructor::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function getWaveLabelAttribute(): string
    {
        if ($this->wave_number) {
            return 'Gelombang ' . $this->wave_number;
        }

        return $this->batch_name;
    }

    /**
     * Hitung status pendaftaran otomatis berdasarkan tanggal buka & tutup gelombang.
     * Jika periode pendaftaran belum diisi, gunakan kolom status yang tersimpan.
     */
    public function getEffectiveStatusAttribute(): string
    {
        $today = now()->startOfDay();

        if ($this->registration_open_date && $today->lt($this->registration_open_date->startOfDay())) {
            return 'segera';
        }

        if ($this->registration_close_date && $today->gt($this->registration_close_date->startOfDay())) {
            return 'tutup';
        }

        if ($this->registration_open_date || $this->registration_close_date) {
            return 'buka';
        }

        return $this->status ?: 'buka';
    }

    public function getRegistrationPeriodLabelAttribute(): ?string
    {
        if (! $this->registration_open_date && ! $this->registration_close_date) {
            return null;
        }

        $open = $this->registration_open_date?->translatedFormat('d M Y') ?? '-';
        $close = $this->registration_close_date?->translatedFormat('d M Y') ?? '-';

        return $open . ' – ' . $close;
    }
}
