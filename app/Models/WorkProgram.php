<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkProgram extends Model
{
    protected $fillable = [
        'division_id',
        'title',
        'slug',
        'summary',
        'description',
        'objectives',
        'target_audience',
        'status',
        'is_featured',
        'start_date',
        'end_date',
        'location',
        'cover_path',
        'documentation_notes',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function galleryItems(): HasMany
    {
        return $this->hasMany(GalleryItem::class);
    }

    public function getCoverUrlAttribute(): ?string
    {
        if (! $this->cover_path) {
            return null;
        }

        return str_starts_with($this->cover_path, '/')
            ? $this->cover_path
            : asset('storage/'.$this->cover_path);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'planned' => 'Direncanakan',
            'ongoing' => 'Sedang Berjalan',
            'completed' => 'Terlaksana',
            default => ucfirst($this->status),
        };
    }
}
