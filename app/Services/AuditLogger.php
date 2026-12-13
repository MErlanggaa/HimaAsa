<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class AuditLogger
{
    public static function log(
        string $action,
        string $description,
        ?User $user = null,
        string $actorType = 'system',
        ?string $actorIdentifier = null,
        ?string $subjectType = null,
        ?int $subjectId = null,
        array $metadata = [],
        ?Request $request = null,
    ): void {
        AuditLog::create([
            'user_id' => $user?->id,
            'actor_type' => $actorType,
            'actor_identifier' => $actorIdentifier ?? $user?->email,
            'action' => $action,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'description' => $description,
            'metadata' => $metadata ?: null,
            'ip_address' => $request?->ip(),
            'created_at' => now(),
        ]);
    }
}
