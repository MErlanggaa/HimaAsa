<?php

namespace App\Models;

use App\Enums\ElectionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ElectionPeriod extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'period_label',
        'description',
        'voting_guide',
        'announcement_text',
        'starts_at',
        'ends_at',
        'status',
        'is_current',
        'results_published',
        'alternative_verification_enabled',
        'alternative_verification_notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'status' => ElectionStatus::class,
            'is_current' => 'boolean',
            'results_published' => 'boolean',
            'alternative_verification_enabled' => 'boolean',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class)->orderBy('order_number');
    }

    public function voters(): HasMany
    {
        return $this->hasMany(Voter::class);
    }

    public function participations(): HasMany
    {
        return $this->hasMany(VoterParticipation::class);
    }

    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class);
    }

    public function isVotingOpen(): bool
    {
        if ($this->status !== ElectionStatus::Active) {
            return false;
        }

        $now = now();

        return $now->greaterThanOrEqualTo($this->starts_at) && $now->lessThanOrEqualTo($this->ends_at);
    }

    public function allowsCandidateDeletion(): bool
    {
        return $this->status->allowsCandidateDeletion() && $this->votes()->count() === 0;
    }

    public static function current(): ?self
    {
        return static::query()
            ->where('is_current', true)
            ->orderByDesc('id')
            ->first()
            ?? static::query()->orderByDesc('id')->first();
    }
}
