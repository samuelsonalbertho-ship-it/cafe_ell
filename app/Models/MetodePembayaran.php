<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MetodePembayaran extends Model {
    protected $table    = 'metode_pembayarans';
    protected $fillable = ['nama_metode','kode','deskripsi','icon','fee_persen','fee_tetap','instruksi','status'];

    public function pembayarans() { return $this->hasMany(Pembayaran::class, 'metode_id'); }
    public function isAktif(): bool { return $this->status === 'aktif'; }

    public function hitungFee(float $amount): float {
        return ($amount * $this->fee_persen / 100) + $this->fee_tetap;
    }
}