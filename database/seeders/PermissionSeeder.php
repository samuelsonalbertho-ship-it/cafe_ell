<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Grup Menu
            ['name' => 'view-menu',   'label' => 'Melihat Menu',   'grup' => 'Menu'],
            ['name' => 'create-menu', 'label' => 'Menambah Menu',  'grup' => 'Menu'],
            ['name' => 'delete-menu', 'label' => 'Menghapus Menu', 'grup' => 'Menu'],
            
            // Grup Transaksi
            ['name' => 'create-order', 'label' => 'Membuat Pesanan', 'grup' => 'Transaksi'],
            ['name' => 'view-report',  'label' => 'Melihat Laporan', 'grup' => 'Laporan'],
            
            // Grup User
            ['name' => 'manage-user', 'label' => 'Mengelola User', 'grup' => 'User'],
        ];

        foreach ($data as $item) {
            Permission::updateOrCreate(['name' => $item['name']], $item);
        }
    }
}