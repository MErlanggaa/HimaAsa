<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case AdminWebsite = 'admin_website';
    case AdminPemilihan = 'admin_pemilihan';
    case Pemilih = 'pemilih';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::AdminWebsite => 'Admin Website',
            self::AdminPemilihan => 'Admin Pemilihan',
            self::Pemilih => 'Pemilih',
        };
    }

    public function isAdmin(): bool
    {
        return in_array($this, [
            self::SuperAdmin,
            self::AdminWebsite,
            self::AdminPemilihan,
        ], true);
    }

    public function canManageWebsite(): bool
    {
        return in_array($this, [self::SuperAdmin, self::AdminWebsite], true);
    }

    public function canManageElection(): bool
    {
        return in_array($this, [self::SuperAdmin, self::AdminPemilihan], true);
    }

    public function canManageUsers(): bool
    {
        return $this === self::SuperAdmin;
    }
}
