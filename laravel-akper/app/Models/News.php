<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class News extends Model
{
    public const CATEGORIES = [
        'Akademik',
        'Kemitraan',
        'Pengabdian',
        'Fasilitas',
    ];

    protected $fillable = [
        'title',
        'slug',
        'category',
        'summary',
        'content',
        'image',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        $term = trim((string) $keyword);
        if ($term === '') {
            return $query;
        }

        $like = '%' . Str::lower($term) . '%';

        return $query->where(function (Builder $q) use ($like) {
            $q->whereRaw('LOWER(title) LIKE ?', [$like])
                ->orWhereRaw('LOWER(summary) LIKE ?', [$like]);
        });
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image ? asset($this->image) : asset('images/news-graduation.jpg');
    }
}
