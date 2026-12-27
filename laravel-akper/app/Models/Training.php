<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Training extends Model
{
    public const CATEGORIES = [
        'Sertifikasi',
        'Pelatihan Klinis',
        'Workshop',
        'Seminar',
    ];

    public const STATUSES = [
        'draft'   => 'Draft (Admin)',
        'segera'  => 'Segera Dibuka',
        'buka'    => 'Pendaftaran Dibuka',
        'tutup'   => 'Pendaftaran Ditutup',
        'selesai' => 'Selesai',
    ];

    protected $fillable = [
        'title',
        'slug',
        'category',
        'description',
        'instructor',
        'start_date',
        'end_date',
        'location',
        'quota',
        'certification_name',
        'registration_deadline',
        'status',
        'is_featured',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'registration_deadline' => 'date',
            'quota' => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(TrainingSchedule::class);
    }

    /**
     * Hanya data yang boleh tampil ke publik (non-draft).
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', '!=', 'draft');
    }

    /**
     * Pencarian teks lintas DBMS (aman untuk MySQL & PostgreSQL).
     */
    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        $term = trim((string) $keyword);
        if ($term === '') {
            return $query;
        }

        $like = '%' . Str::lower($term) . '%';

        return $query->where(function (Builder $q) use ($like) {
            $q->whereRaw('LOWER(title) LIKE ?', [$like])
                ->orWhereRaw('LOWER(description) LIKE ?', [$like])
                ->orWhereRaw('LOWER(COALESCE(instructor, \'\')) LIKE ?', [$like])
                ->orWhereRaw('LOWER(category) LIKE ?', [$like]);
        });
    }

    public function getSummaryAttribute(): string
    {
        return Str::limit(strip_tags((string) $this->description), 140);
    }

    public function getDateLabelAttribute(): string
    {
        if (! $this->start_date) {
            return '-';
        }

        $start = $this->start_date->translatedFormat('d F Y');
        if (! $this->end_date || $this->end_date->equalTo($this->start_date)) {
            return $start;
        }

        return $start . ' – ' . $this->end_date->translatedFormat('d F Y');
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        return asset($this->image);
    }
}
