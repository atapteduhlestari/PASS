<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // ===== ROLE CONSTANT =====
    const ROLE_ADMIN   = 'admin_pusat';
    const ROLE_SBU     = 'sbu_koordinator';
    const ROLE_PARTNER = 'partner';
    const ROLE_ADMIN_PROYEK = 'admin_proyek';

    /**
     * Mass assignable
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'sbu_id',
        'partner_id'
    ];

    /**
     * Relasi ke SBU
     */
    public function sbuKoordinator()
    {
        return $this->belongsTo(SbuKoordinator::class, 'sbu_id');
    }
    public function partner()
    {
        return $this->belongsTo(Partner::class, 'partner_id');
    }

    /**
     * Hidden attributes
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /* =====================================================
     | ROLE HELPERS (UNTUK CONTROLLER & BLADE)
     ===================================================== */

    public function hasRole(string|array $roles): bool
    {
        if (is_array($roles)) {
            return in_array($this->role, $roles, true);
        }

        return $this->role === $roles;
    }
public function isAdminProyek(): bool
    {
        return $this->role === self::ROLE_ADMIN_PROYEK;
    }
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isSbu(): bool
    {
        return $this->role === self::ROLE_SBU;
    }

    public function isPartner(): bool
    {
        return $this->role === self::ROLE_PARTNER;
    }
}
