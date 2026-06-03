<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';

    protected $appends = ['is_low_stock'];

    protected $fillable = [
        'nama_barang', 'kategori_barang', 'stok', 'kondisi_barang',
    ];

    public function gambars()
    {
        return $this->hasMany(Gambar::class, 'barang_id');
    }

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class, 'barang_id');
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->stok < 3;
    }

    public function scopeLowStock($query)
    {
        return $query->where('stok', '<', 3)
            ->orderBy('stok', 'asc')
            ->orderBy('nama_barang', 'asc');
    }
}
