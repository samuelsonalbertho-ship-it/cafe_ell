<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model {
    protected $fillable = ['transaksi_id','metode_id','tanggal_bayar','jumlah_bayar','kembalian','status','kode_referensi'];
    protected $casts    = ['tanggal_bayar' => 'date'];
    public function transaksi() { return $this->belongsTo(Transaksi::class); }
    public function metode()    { return $this->belongsTo(MetodePembayaran::class, 'metode_id'); }
}