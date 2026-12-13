<?php

namespace App\Enums;

enum AspirationStatus: string
{
    case Baru = 'baru';
    case Diproses = 'diproses';
    case Selesai = 'selesai';
    case Ditolak = 'ditolak';

    public function label(): string
    {
        return match ($this) {
            self::Baru => 'Baru Diterima',
            self::Diproses => 'Sedang Diproses',
            self::Selesai => 'Ditindaklanjuti',
            self::Ditolak => 'Ditolak / Tidak Valid',
        };
    }
}
