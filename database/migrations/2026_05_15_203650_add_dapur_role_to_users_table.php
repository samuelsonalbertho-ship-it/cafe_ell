<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // MySQL: Modify the ENUM to include 'dapur'
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin','kasir','pelanggan','dapur') NOT NULL DEFAULT 'pelanggan'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin','kasir','pelanggan') NOT NULL DEFAULT 'pelanggan'");
    }
};
