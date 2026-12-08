<?php
// ============================================================
// App/Models/User.php
// ============================================================
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role'];
    protected $hidden   = ['password', 'remember_token'];
    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    public function isAdmin(): bool     { return $this->role === 'admin'; }
    public function isKasir(): bool     { return $this->role === 'kasir'; }
    public function isPelanggan(): bool { return $this->role === 'pelanggan'; }
    public function isDapur(): bool     { return $this->role === 'dapur'; }

    public function transaksis()   { return $this->hasMany(Transaksi::class); }
    public function pelanggan()    { return $this->hasOne(Pelanggan::class); }
    public function ratings()      { return $this->hasMany(Rating::class); }

    public function hasPermission(string $perm): bool
    {
        if ($this->role === 'admin') return true;
        return RolePermission::where('role', $this->role)
            ->whereHas('permission', fn($q) => $q->where('name', $perm))
            ->exists();
    }
}