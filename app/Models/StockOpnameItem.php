<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockOpnameItem extends Model
{
    use HasFactory;

    protected $table = 'stock_opname_items';

    protected $fillable = [
        'stock_opname_id', 'barang_id', 'stok_sistem', 'stok_fisik', 'keterangan',
    ];

    protected $appends = ['selisih'];

    public function stockOpname()
    {
        return $this->belongsTo(StockOpname::class);
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function getSelisihAttribute(): int
    {
        return $this->stok_fisik - $this->stok_sistem;
    }
}
