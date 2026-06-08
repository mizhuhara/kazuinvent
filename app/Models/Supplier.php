<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Supplier extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'suppliers';

    protected $fillable = [
        'kode_supplier', 'nama_supplier', 'alamat', 'telepon', 'email', 'pic', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function barangs()
    {
        return $this->hasMany(Barang::class);
    }

    public function barangMasuks()
    {
        return $this->hasMany(BarangMasuk::class);
    }
}
