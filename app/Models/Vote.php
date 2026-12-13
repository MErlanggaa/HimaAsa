<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Anonymous ballot record.
 * Intentionally stores NO voter_id, NO nim, NO session reference, and NO user relation
 * to preserve strict ballot secrecy.
 */
class Vote extends Model
{
    protected $fillable = [
        'election_period_id',
        'candidate_id',
        'receipt_hash',
        'cast_bucket_at',
    ];

    protected function casts(): array
    {
        return [
            'cast_bucket_at' => 'datetime',
        ];
    }

    public function electionPeriod(): BelongsTo
    {
        return $this->belongsTo(ElectionPeriod::class);
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }
}
