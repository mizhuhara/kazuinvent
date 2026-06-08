<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, HasRoles;

    protected $fillable = [
        'name', 'email', 'password', 'avatar', 'phone', 'is_active',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function barangMasuks()
    {
        return $this->hasMany(BarangMasuk::class);
    }

    public function barangKeluars()
    {
        return $this->hasMany(BarangKeluar::class);
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=6366f1&color=fff&bold=true';
    }

    public function getRoleDisplayAttribute(): string
    {
        $roleNames = [
            'super-admin' => 'Super Admin',
            'admin-inventaris' => 'Admin Inventaris',
            'petugas-gudang' => 'Petugas Gudang',
            'pimpinan' => 'Pimpinan',
            'user' => 'User / Peminjam',
        ];
        $role = $this->getRoleNames()->first();
        return $roleNames[$role] ?? ucfirst($role ?? 'Tidak Ada Role');
    }

    public function getRoleBadgeAttribute(): string
    {
        $badges = [
            'super-admin' => 'danger',
            'admin-inventaris' => 'primary',
            'petugas-gudang' => 'warning',
            'pimpinan' => 'info',
            'user' => 'secondary',
        ];
        $role = $this->getRoleNames()->first();
        return $badges[$role] ?? 'secondary';
    }
}
