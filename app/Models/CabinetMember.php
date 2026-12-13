<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CabinetMember extends Model
{
    protected $fillable = [
        'division_id',
        'name',
        'nim',
        'position',
        'tier',
        'period',
        'photo_path',
        'bio',
        'study_program',
        'batch_year',
        'instagram',
        'linkedin',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->photo_path) {
            return null;
        }

        return str_starts_with($this->photo_path, 'http') || str_starts_with($this->photo_path, '/')
            ? $this->photo_path
            : asset('storage/'.$this->photo_path);
    }
}
