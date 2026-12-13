<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Voter extends Model
{
    protected $fillable = [
        'election_period_id',
        'nim',
        'name',
        'study_program',
        'batch_year',
        'email',
        'is_email_verified',
        'is_eligible',
        'verification_status',
        'verified_at',
        'has_voted',
        'voted_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'is_email_verified' => 'boolean',
            'is_eligible' => 'boolean',
            'verified_at' => 'datetime',
            'has_voted' => 'boolean',
            'voted_at' => 'datetime',
        ];
    }

    public function electionPeriod(): BelongsTo
    {
        return $this->belongsTo(ElectionPeriod::class);
    }

    public function otps(): HasMany
    {
        return $this->hasMany(VoterOtp::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(VoterSession::class);
    }

    public function participation(): HasOne
    {
        return $this->hasOne(VoterParticipation::class);
    }

    public function maskedEmail(): ?string
    {
        if (! $this->email || ! str_contains($this->email, '@')) {
            return null;
        }

        [$local, $domain] = explode('@', $this->email, 2);
        $visible = mb_substr($local, 0, min(2, mb_strlen($local)));
        $maskedLocal = $visible.str_repeat('*', max(3, mb_strlen($local) - mb_strlen($visible)));

        $domainParts = explode('.', $domain);
        $domainHead = $domainParts[0] ?? '';
        $domainRest = count($domainParts) > 1 ? '.'.implode('.', array_slice($domainParts, 1)) : '';
        $maskedDomain = mb_substr($domainHead, 0, 2).str_repeat('*', max(2, mb_strlen($domainHead) - 2)).$domainRest;

        return $maskedLocal.'@'.$maskedDomain;
    }

    public function maskedNim(): string
    {
        $len = mb_strlen($this->nim);
        if ($len <= 4) {
            return str_repeat('*', $len);
        }

        return mb_substr($this->nim, 0, 3).str_repeat('*', $len - 5).mb_substr($this->nim, -2);
    }
}
