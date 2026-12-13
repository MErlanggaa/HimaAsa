<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->is_active && $this->role?->isAdmin() === true;
    }

    public function isSuperAdmin(): bool
    {
        return $this->is_active && $this->role === UserRole::SuperAdmin;
    }

    public function canManageWebsite(): bool
    {
        return $this->is_active && $this->role?->canManageWebsite() === true;
    }

    public function canManageElection(): bool
    {
        return $this->is_active && $this->role?->canManageElection() === true;
    }

    public function canManageUsers(): bool
    {
        return $this->is_active && $this->role?->canManageUsers() === true;
    }
}
