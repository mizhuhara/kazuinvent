<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BarangRusak extends Model
{
    use HasFactory;

    protected $table = 'barang_rusaks';

    protected $fillable = [
        'no_laporan', 'barang_id', 'user_id', 'tanggal_laporan',
        'jenis_kerusakan', 'deskripsi_kerusakan', 'foto_kerusakan',
        'status_penanganan', 'catatan_penanganan',
    ];

    protected $casts = [
        'tanggal_laporan' => 'date',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function pelapor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status_penanganan) {
            'dilaporkan' => 'danger',
            'diproses' => 'warning',
            'diperbaiki' => 'success',
            'disposal' => 'dark',
            default => 'secondary',
        };
    }
}
