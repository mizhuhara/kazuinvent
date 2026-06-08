<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Peminjaman extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'peminjamans';

    protected $fillable = [
        'no_peminjaman', 'user_id', 'approved_by', 'approved_at',
        'keperluan', 'status', 'catatan_admin',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    public function peminjam()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function items()
    {
        return $this->hasMany(PeminjamanItem::class);
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'menunggu' => 'warning',
            'disetujui' => 'info',
            'ditolak' => 'danger',
            'dipinjam' => 'primary',
            'selesai' => 'success',
            'terlambat' => 'danger',
            default => 'secondary',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'menunggu' => 'Menunggu',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
            'dipinjam' => 'Dipinjam',
            'selesai' => 'Selesai',
            'terlambat' => 'Terlambat',
            default => ucfirst($this->status),
        };
    }
}
