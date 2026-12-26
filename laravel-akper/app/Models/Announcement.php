<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Announcement extends Model
{
    public const PRIORITIES = [
        'normal' => 'Informasi Umum',
        'penting' => 'Penting',
    ];

    protected $fillable = [
        'title',
        'slug',
        'summary',
        'content',
        'priority',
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
                ->orWhereRaw('LOWER(content) LIKE ?', [$like]);
        });
    }

    public function getExcerptAttribute(): string
    {
        if ($this->summary) {
            return $this->summary;
        }

        return Str::limit(strip_tags((string) $this->content), 140);
    }
}
