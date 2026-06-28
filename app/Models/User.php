<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_KEPALA_SEKOLAH = 'kepala_sekolah';
    public const ROLE_GURU = 'guru';
    public const ROLE_ORANG_TUA = 'orang_tua';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'signature_path',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function letters(): HasMany
    {
        return $this->hasMany(Letter::class);
    }

    public function letterRequests(): HasMany
    {
        return $this->hasMany(LetterRequest::class);
    }

    public function approvedLetters(): HasMany
    {
        return $this->hasMany(Letter::class, 'approved_by');
    }

    public static function manageableRoles(): array
    {
        return [
            self::ROLE_ADMIN => 'Admin / TU',
            self::ROLE_KEPALA_SEKOLAH => 'Kepala Sekolah',
            self::ROLE_GURU => 'Guru',
            self::ROLE_ORANG_TUA => 'Orang Tua',
        ];
    }

    public static function hasKepalaSekolah(?int $exceptId = null): bool
    {
        $query = static::where('role', self::ROLE_KEPALA_SEKOLAH);

        if ($exceptId) {
            $query->where('id', '!=', $exceptId);
        }

        return $query->exists();
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isKepalaSekolah(): bool
    {
        return $this->role === self::ROLE_KEPALA_SEKOLAH;
    }

    public function isGuru(): bool
    {
        return $this->role === self::ROLE_GURU;
    }

    public function isOrangTua(): bool
    {
        return $this->role === self::ROLE_ORANG_TUA;
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'Admin / TU',
            self::ROLE_KEPALA_SEKOLAH => 'Kepala Sekolah',
            self::ROLE_GURU => 'Guru',
            self::ROLE_ORANG_TUA => 'Orang Tua',
            default => ucfirst($this->role),
        };
    }
}
