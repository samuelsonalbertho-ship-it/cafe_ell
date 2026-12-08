<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('metode_pembayarans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_metode'); // Cash, QRIS, Debit
            $table->string('kode')->unique(); // cash, qris, debit
            $table->text('deskripsi')->nullable();
            $table->string('icon')->nullable(); // emoji or path
            $table->decimal('fee_persen', 5, 2)->default(0);
            $table->decimal('fee_tetap', 10, 2)->default(0);
            $table->text('instruksi')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('metode_pembayarans');
    }
};