<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PeminjamanItem extends Model
{
    use HasFactory;

    protected $table = 'peminjaman_items';

    protected $fillable = [
        'peminjaman_id', 'barang_id', 'jumlah',
        'tanggal_pinjam', 'tanggal_kembali', 'tanggal_kembali_aktual',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
        'tanggal_kembali_aktual' => 'date',
    ];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function isTerlambat(): bool
    {
        if ($this->tanggal_kembali_aktual) {
            return false;
        }
        return now()->gt($this->tanggal_kembali);
    }
}
