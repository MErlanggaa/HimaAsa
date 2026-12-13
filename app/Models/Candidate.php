<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Candidate extends Model
{
    protected $fillable = [
        'election_period_id',
        'order_number',
        'pair_tagline',
        'chair_name',
        'chair_nim',
        'chair_study_program',
        'chair_photo_path',
        'vice_name',
        'vice_nim',
        'vice_study_program',
        'vice_photo_path',
        'vision',
        'mission',
        'work_programs',
        'biography',
    ];

    public function electionPeriod(): BelongsTo
    {
        return $this->belongsTo(ElectionPeriod::class);
    }

    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class);
    }

    public function getChairPhotoUrlAttribute(): ?string
    {
        if (! $this->chair_photo_path) {
            return null;
        }

        return str_starts_with($this->chair_photo_path, '/')
            ? $this->chair_photo_path
            : asset('storage/'.$this->chair_photo_path);
    }

    public function getVicePhotoUrlAttribute(): ?string
    {
        if (! $this->vice_photo_path) {
            return null;
        }

        return str_starts_with($this->vice_photo_path, '/')
            ? $this->vice_photo_path
            : asset('storage/'.$this->vice_photo_path);
    }
}
