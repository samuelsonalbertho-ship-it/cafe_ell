<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = ['nama_menu', 'harga', 'kategori', 'stok', 'gambar', 'deskripsi', 'tersedia'];
    protected $casts    = ['tersedia' => 'boolean', 'harga' => 'decimal:2'];

    public function detailTransaksis() { return $this->hasMany(DetailTransaksi::class); }
    public function ratings()          { return $this->hasMany(Rating::class); }

    public function getRatingRataAttribute(): float
    {
        return round($this->ratings()->avg('bintang') ?? 0, 1);
    }

    public function getHargaFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    public function isAvailable(): bool { return $this->tersedia && $this->stok > 0; }
}