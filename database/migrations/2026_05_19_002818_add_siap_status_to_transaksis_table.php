<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Tambah nilai 'siap' ke enum status transaksis
        DB::statement("ALTER TABLE transaksis MODIFY COLUMN status ENUM('pending','diproses','siap','selesai','dibatalkan') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        // Kembalikan enum tanpa 'siap' (ubah data siap → diproses dulu agar aman)
        DB::statement("UPDATE transaksis SET status = 'diproses' WHERE status = 'siap'");
        DB::statement("ALTER TABLE transaksis MODIFY COLUMN status ENUM('pending','diproses','selesai','dibatalkan') NOT NULL DEFAULT 'pending'");
    }
};
