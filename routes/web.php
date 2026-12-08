<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\MetodePembayaranController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DapurController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Public
Route::get('/', fn() => view('welcome'));

// Dashboard redirector
Route::get('/dashboard', function () {
    return match(Auth::user()->role) {
        'admin'  => redirect()->route('admin.dashboard'),
        'kasir'  => redirect()->route('kasir.dashboard'),
        'dapur'  => redirect()->route('dapur.dashboard'),
        default  => redirect()->route('pelanggan.dashboard'),
    };
})->middleware(['auth','verified'])->name('dashboard');

// Login khusus Dapur (guest only — setelah login redirect via dashboard)
Route::middleware('guest')->get('/dapur/login', function () {
    return view('dapur.login');
})->name('dapur.login');

// ─── ADMIN ───────────────────────────────────────────────────────
Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Menu CRUD
    Route::prefix('menu')->name('menu.')->group(function () {
        Route::get('/',            [MenuController::class, 'index'])->name('index');
        Route::get('/tambah',      [MenuController::class, 'create'])->name('create');
        Route::post('/',           [MenuController::class, 'store'])->name('store');
        Route::get('/liat/{id}',   [MenuController::class, 'show'])->name('show');
        Route::get('/edit/{id}',   [MenuController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [MenuController::class, 'update'])->name('update');
        Route::delete('/{id}',     [MenuController::class, 'destroy'])->name('destroy');
    });

    // User & Kasir
    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/',            [UserController::class, 'index'])->name('index');
        Route::post('/',           [UserController::class, 'store'])->name('store');
        Route::put('/{id}',        [UserController::class, 'update'])->name('update');
        Route::delete('/{id}',     [UserController::class, 'destroy'])->name('destroy');
    });

    // Laporan
    Route::get('/laporan',            [LaporanController::class, 'index'])->name('laporan');
    Route::get('/laporan/export',     [LaporanController::class, 'exportCsv'])->name('laporan.export');

    // Permission
    Route::get('/permission',         [PermissionController::class, 'index'])->name('permission');
    Route::post('/permission/toggle', [PermissionController::class, 'toggle'])->name('permission.toggle');

    // Metode Pembayaran
    Route::prefix('metode')->name('metode.')->group(function () {
        Route::get('/',             [MetodePembayaranController::class, 'index'])->name('index');
        Route::post('/',            [MetodePembayaranController::class, 'store'])->name('store');
        Route::put('/{id}',         [MetodePembayaranController::class, 'update'])->name('update');
        Route::post('/toggle/{id}', [MetodePembayaranController::class, 'toggleStatus'])->name('toggle');
        Route::delete('/{id}',      [MetodePembayaranController::class, 'destroy'])->name('destroy');
    });

    // Rating & Ulasan
    Route::get('/rating', [AdminController::class, 'rating'])->name('rating');
});

// ─── KASIR ────────────────────────────────────────────────────────
Route::middleware(['auth','role:kasir'])->prefix('kasir')->name('kasir.')->group(function () {

    Route::get('/api/pending-count', fn() => response()->json([
        'count' => \App\Models\Transaksi::whereIn('status', ['pending', 'diproses', 'siap'])->count(),
        'siap'  => \App\Models\Transaksi::where('status', 'siap')->count(),
    ]))->name('api.pending-count');

    Route::get('/dashboard',              [KasirController::class, 'dashboard'])->name('dashboard');
    Route::post('/pos/store',             [KasirController::class, 'posStore'])->name('pos.store');
    Route::get('/struk/{id}',             [KasirController::class, 'struk'])->name('struk');
    Route::post('/transaksi/{id}/status', [KasirController::class, 'updateStatus'])->name('transaksi.status');
    Route::post('/transaksi/{id}/bayar',  [KasirController::class, 'bayar'])->name('transaksi.bayar');
    Route::patch('/transaksi/{id}/batal', [KasirController::class, 'batalkan'])->name('transaksi.batal');
    Route::get('/riwayat',                [KasirController::class, 'riwayat'])->name('riwayat');

    Route::get('/pos',                    [TransaksiController::class, 'create'])->name('pos');
    Route::get('/transaksi',              [TransaksiController::class, 'index'])->name('transaksi');
    Route::get('/pesanan-masuk',          [TransaksiController::class, 'pesananMasuk'])->name('pesanan-masuk');
    Route::post('/update/{id}',           [TransaksiController::class, 'updateStatus'])->name('update');
    Route::post('/batalkan/{id}',         [TransaksiController::class, 'batalkan'])->name('batalkan');
});

// ─── DAPUR ────────────────────────────────────────────────────────────────────
Route::middleware(['auth','role:dapur'])->prefix('dapur')->name('dapur.')->group(function () {
    Route::get('/',                          [DapurController::class, 'dashboard'])->name('dashboard');
    Route::post('/pesanan/{id}/status',      [DapurController::class, 'updateStatus'])->name('pesanan.status');
    Route::get('/laporan',                   [DapurController::class, 'laporan'])->name('laporan');
    Route::get('/api/check',                 [DapurController::class, 'apiCheck'])->name('api.check');
});

// ─── PELANGGAN ────────────────────────────────────────────────────────────────
Route::middleware(['auth','role:pelanggan'])->prefix('pelanggan')->name('pelanggan.')->group(function () {

    Route::get('/',                      [PelangganController::class, 'dashboard'])->name('dashboard');
    Route::get('/menu',                  [PelangganController::class, 'menu'])->name('menu');
    Route::get('/keranjang',             [PelangganController::class, 'cart'])->name('cart');
    Route::post('/pesan',                [PelangganController::class, 'storePesanan'])->name('pesan');
    Route::get('/status/{id}',           [PelangganController::class, 'statusPesanan'])->name('status');
    Route::get('/api/status/{id}',       [PelangganController::class, 'apiStatus'])->name('api.status');
    Route::get('/riwayat',               [PelangganController::class, 'riwayat'])->name('riwayat');
    Route::post('/rating',               [PelangganController::class, 'storeRating'])->name('rating');
    Route::patch('/pesanan/{id}/batal',  [PelangganController::class, 'batalkanPesanan'])->name('pesanan.batal');
});

// Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('pelanggan.profile');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';