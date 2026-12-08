# Brewora Coffee — Cafe Management & POS System

Aplikasi web manajemen kafe dan Point of Sale (POS) berbasis Laravel 12 yang mencakup alur pemesanan pelanggan, dapur, kasir, serta administrasi dan laporan penjualan.

## Fitur Utama

### Admin (`/admin`)
- Dashboard ringkasan penjualan dan operasional
- Manajemen menu (kategori, harga, stok, ketersediaan, dan gambar)
- Manajemen pengguna dan hak akses berbasis peran (*role & permission*)
- Pengaturan metode pembayaran (Tunai, QRIS, Kartu Debit, beserta biaya layanan)
- Laporan penjualan dan ekspor CSV
- Pemantauan rating dan ulasan pelanggan

### Kasir (`/kasir`)
- Input transaksi langsung melalui halaman POS
- Daftar pesanan masuk dari pelanggan beserta pembaruan status
- Proses pembayaran dan cetak struk transaksi
- Riwayat transaksi

### Dapur (`/dapur`)
- Tampilan antrean pesanan masuk secara *real-time* (mendukung Laravel Reverb)
- Pembaruan status pesanan (`pending`, `diproses`, `siap`, `selesai`)
- Laporan harian dapur

### Pelanggan (`/pelanggan`)
- Katalog menu dan keranjang belanja
- Pemesanan berdasarkan nomor meja
- Pelacakan status pesanan
- Riwayat pesanan dan pemberian rating menu

## Teknologi

- **Backend:** PHP 8.2+, Laravel 12, Laravel Breeze, Laravel Reverb
- **Frontend:** Blade, Tailwind CSS, Alpine.js, Vite, Laravel Echo
- **Database:** MySQL

## Instalasi

1. Clone repositori dan masuk ke direktori proyek:
   ```bash
   git clone <repository-url>
   cd cafe_ell
   ```

2. Pasang dependensi PHP dan JavaScript:
   ```bash
   composer install
   npm install
   ```

3. Salin berkas konfigurasi lingkungan dan buat *application key*:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Sesuaikan konfigurasi database pada `.env` (pastikan database `cafe_ell` sudah dibuat di MySQL), lalu jalankan migrasi dan *seeder*:
   ```bash
   php artisan migrate --seed
   ```

5. Buat *symbolic link* untuk penyimpanan publik dan bangun aset frontend:
   ```bash
   php artisan storage:link
   npm run build
   ```

6. Jalankan server pengembangan:
   ```bash
   php artisan serve
   ```
   Jika menggunakan fitur notifikasi *real-time* dengan Reverb, ubah `BROADCAST_CONNECTION=reverb` pada `.env` dan jalankan:
   ```bash
   php artisan reverb:start
   ```

## Akun Default (Seeder)

| Peran     | Email                  | Password   |
|-----------|------------------------|------------|
| Admin     | `admin@brewora.com`    | `password` |
| Kasir     | `kasir@brewora.com`    | `password` |
| Dapur     | `dapur@brewora.com`    | `password` |
| Pelanggan | `pelanggan@brewora.com`| `password` |

## Lisensi

Proyek ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
