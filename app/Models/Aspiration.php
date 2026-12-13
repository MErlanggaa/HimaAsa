<?php

namespace App\Models;

use App\Enums\AspirationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Aspiration extends Model
{
    protected $fillable = [
        'tracking_code',
        'sender_name',
        'sender_nim',
        'sender_email',
        'study_program',
        'is_anonymous',
        'category',
        'subject',
        'message',
        'status',
        'admin_response',
        'responded_by',
        'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'is_anonymous' => 'boolean',
            'status' => AspirationStatus::class,
            'responded_at' => 'datetime',
        ];
    }

    public function responder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responded_by');
    }

    public function displaySender(): string
    {
        if ($this->is_anonymous || ! $this->sender_name) {
            return 'Mahasiswa Anonim';
        }

        return $this->sender_name;
    }
}
