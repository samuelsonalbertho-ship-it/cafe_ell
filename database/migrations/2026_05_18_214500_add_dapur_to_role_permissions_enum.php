<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Expand ENUM to include 'dapur'
        DB::statement("ALTER TABLE role_permissions MODIFY COLUMN role ENUM('kasir','pelanggan','dapur') NOT NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE role_permissions MODIFY COLUMN role ENUM('kasir','pelanggan') NOT NULL");
    }
};
