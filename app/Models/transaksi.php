<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = ['user_id','kasir_id','pelanggan','tanggal','total','diskon','pajak','total_akhir','status','catatan','no_meja','alasan_batal','dibatalkan_oleh'];
    protected $casts    = ['tanggal' => 'date'];

    public function user()      { return $this->belongsTo(User::class); }
    public function kasir()     { return $this->belongsTo(User::class, 'kasir_id'); }
    public function details()   { return $this->hasMany(DetailTransaksi::class); }
    public function pembayaran(){ return $this->hasOne(Pembayaran::class); }

    public function getTotalAkhirFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->total_akhir, 0, ',', '.');
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'    => '⏳ Menunggu',
            'diproses'   => '🔄 Diproses',
            'siap'       => '🍽️ Siap Disajikan',
            'selesai'    => '✅ Selesai',
            'dibatalkan' => '❌ Dibatalkan',
            default      => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending'    => 'amber',
            'diproses'   => 'blue',
            'siap'       => 'teal',
            'selesai'    => 'green',
            'dibatalkan' => 'red',
            default      => 'gray',
        };
    }
}