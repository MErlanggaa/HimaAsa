<?php

namespace App\Enums;

enum ElectionStatus: string
{
    case Draft = 'draft';
    case Scheduled = 'scheduled';
    case Active = 'active';
    case Paused = 'paused';
    case Closed = 'closed';
    case Announced = 'announced';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Scheduled => 'Terjadwal',
            self::Active => 'Sedang Berlangsung',
            self::Paused => 'Dijeda Sementara',
            self::Closed => 'Selesai / Ditutup',
            self::Announced => 'Hasil Diumumkan',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Draft => 'slate',
            self::Scheduled => 'amber',
            self::Active => 'emerald',
            self::Paused => 'orange',
            self::Closed => 'indigo',
            self::Announced => 'blue',
        };
    }

    public function allowsCandidateDeletion(): bool
    {
        return in_array($this, [self::Draft, self::Scheduled], true);
    }
}
