<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingSchedule extends Model
{
    public const STATUSES = [
        'segera'  => 'Segera Dibuka',
        'buka'    => 'Pendaftaran Dibuka',
        'tutup'   => 'Pendaftaran Ditutup',
        'selesai' => 'Selesai',
    ];

    protected $fillable = [
        'training_id',
        'instructor_id',
        'batch_name',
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
}
