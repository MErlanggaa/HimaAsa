<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GalleryItem extends Model
{
    protected $fillable = [
        'work_program_id',
        'division_id',
        'title',
        'category',
        'caption',
        'image_path',
        'event_date',
        'is_featured',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'is_featured' => 'boolean',
        ];
    }

    public function workProgram(): BelongsTo
    {
        return $this->belongsTo(WorkProgram::class);
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function getImageUrlAttribute(): string
    {
        return str_starts_with($this->image_path, '/')
            ? $this->image_path
            : asset('storage/'.$this->image_path);
    }
}
