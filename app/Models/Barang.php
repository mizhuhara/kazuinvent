<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Barang extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'barangs';

    protected $fillable = [
        'kode_barang', 'nama_barang', 'kategori_id', 'supplier_id', 'lokasi_id',
        'merk', 'spesifikasi', 'deskripsi', 'harga_beli', 'harga_jual',
        'stok', 'stok_minimum', 'kondisi', 'satuan', 'foto', 'qr_code', 'barcode', 'is_active',
    ];

    protected $casts = [
        'harga_beli' => 'decimal:2',
        'harga_jual' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }

    public function barangMasuks()
    {
        return $this->hasMany(BarangMasuk::class);
    }

    public function barangKeluars()
    {
        return $this->hasMany(BarangKeluar::class);
    }

    public function peminjamanItems()
    {
        return $this->hasMany(PeminjamanItem::class);
    }

    public function barangRusaks()
    {
        return $this->hasMany(BarangRusak::class);
    }

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto) {
            return asset('storage/' . $this->foto);
        }
        return asset('images/no-image.png');
    }

    public function getKondisiBadgeAttribute(): string
    {
        return match ($this->kondisi) {
            'baik' => 'success',
            'rusak_ringan' => 'warning',
            'rusak_berat' => 'danger',
            default => 'secondary',
        };
    }

    public function getKondisiLabelAttribute(): string
    {
        return match ($this->kondisi) {
            'baik' => 'Baik',
            'rusak_ringan' => 'Rusak Ringan',
            'rusak_berat' => 'Rusak Berat',
            default => ucfirst($this->kondisi),
        };
    }

    public function isStokRendah(): bool
    {
        return $this->stok <= $this->stok_minimum;
    }

    public function scopeStokRendah($query)
    {
        return $query->whereColumn('stok', '<=', 'stok_minimum');
    }

    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }
}
