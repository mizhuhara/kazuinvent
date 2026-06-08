<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kategori extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kategoris';

    protected $fillable = [
        'kode_kategori', 'nama_kategori', 'deskripsi', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function barangs()
    {
        return $this->hasMany(Barang::class);
    }

    public function getJumlahBarangAttribute(): int
    {
        return $this->barangs()->count();
    }
}
