<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Menu;
use App\Models\MetodePembayaran;
use App\Models\Permission;  
use App\Models\RolePermission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== USERS =====
        User::create([
            'name' => 'Admin Brewora', 'email' => 'admin@brewora.com',
            'password' => Hash::make('password'), 'role' => 'admin',
        ]);
        User::create([
            'name' => 'Sari Kasir', 'email' => 'kasir@brewora.com',
            'password' => Hash::make('password'), 'role' => 'kasir',
        ]);
        User::create([
            'name' => 'Pelanggan', 'email' => 'pelanggan@brewora.com',
            'password' => Hash::make('password'), 'role' => 'pelanggan',
        ]);
        User::create([
            'name' => 'Petugas Dapur', 'email' => 'dapur@brewora.com',
            'password' => Hash::make('password'), 'role' => 'dapur',
        ]);

        // ===== MENU KOPI (44+) dengan gambar Unsplash asli =====
        $menus = [
            // ESPRESSO
            ['nama_menu' => 'Espresso Classic', 'harga' => 22000, 'kategori' => 'Espresso',
             'deskripsi' => 'Shot espresso murni dari biji Arabika Gayo terpilih, pekat dan aromatik.',
             'gambar' => 'https://images.unsplash.com/photo-1510591509098-f4fdc6d0ff04?w=400&q=80'],
            ['nama_menu' => 'Double Espresso', 'harga' => 28000, 'kategori' => 'Espresso',
             'deskripsi' => 'Dua shot espresso untuk energi maksimal sepanjang hari.',
             'gambar' => 'https://images.unsplash.com/photo-1534778101976-62847782c213?w=400&q=80'],
            ['nama_menu' => 'Lungo', 'harga' => 25000, 'kategori' => 'Espresso',
             'deskripsi' => 'Espresso panjang dengan karakter lebih ringan dan harum.',
             'gambar' => 'https://images.unsplash.com/photo-1520970519539-8b3b4a4e0a08?w=400&q=80'],
            ['nama_menu' => 'Ristretto', 'harga' => 24000, 'kategori' => 'Espresso',
             'deskripsi' => 'Shot singkat, ultra pekat dengan rasa kopi yang intens.',
             'gambar' => 'https://images.unsplash.com/photo-1485808191679-5f86510bd652?w=400&q=80'],

            // CAPPUCCINO
            ['nama_menu' => 'Cappuccino', 'harga' => 35000, 'kategori' => 'Cappuccino',
             'deskripsi' => 'Espresso dengan steamed milk dan foam lembut yang sempurna.',
             'gambar' => 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=400&q=80'],
            ['nama_menu' => 'Iced Cappuccino', 'harga' => 38000, 'kategori' => 'Cappuccino',
             'deskripsi' => 'Cappuccino segar disajikan dingin di atas es batu kristal.',
             'gambar' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400&q=80'],
            ['nama_menu' => 'Wet Cappuccino', 'harga' => 35000, 'kategori' => 'Cappuccino',
             'deskripsi' => 'Cappuccino dengan proporsi susu lebih banyak, foam minimal.',
             'gambar' => 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=400&q=80'],

            // LATTE
            ['nama_menu' => 'Caffe Latte', 'harga' => 38000, 'kategori' => 'Latte',
             'deskripsi' => 'Espresso dengan susu steamed berlimpah dan seni latte art.',
             'gambar' => 'https://images.unsplash.com/photo-1561882468-9110e03e0f78?w=400&q=80'],
            ['nama_menu' => 'Vanilla Latte', 'harga' => 42000, 'kategori' => 'Latte',
             'deskripsi' => 'Latte harum dengan sirup vanilla Madagascar premium.',
             'gambar' => 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?w=400&q=80'],
            ['nama_menu' => 'Caramel Latte', 'harga' => 43000, 'kategori' => 'Latte',
             'deskripsi' => 'Latte manis dengan drizzle karamel artisanal yang memanjakan.',
             'gambar' => 'https://images.unsplash.com/photo-1568649929103-28ffbefaca1e?w=400&q=80'],
            ['nama_menu' => 'Hazelnut Latte', 'harga' => 43000, 'kategori' => 'Latte',
             'deskripsi' => 'Paduan espresso dan sirup hazelnut panggang yang menggugah selera.',
             'gambar' => 'https://images.unsplash.com/photo-1497935586351-b67a49e012bf?w=400&q=80'],
            ['nama_menu' => 'Iced Caramel Latte', 'harga' => 45000, 'kategori' => 'Latte',
             'deskripsi' => 'Latte karamel dingin yang menyegarkan dengan foam creamy.',
             'gambar' => 'https://images.unsplash.com/photo-1578314675249-a6910f80cc4e?w=400&q=80'],

            // AMERICANO
            ['nama_menu' => 'Americano', 'harga' => 30000, 'kategori' => 'Americano',
             'deskripsi' => 'Espresso diencerkan air panas, bersih dan penuh karakter.',
             'gambar' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400&q=80'],
            ['nama_menu' => 'Iced Americano', 'harga' => 33000, 'kategori' => 'Americano',
             'deskripsi' => 'Americano segar di atas es batu, sempurna untuk hari panas.',
             'gambar' => 'https://images.unsplash.com/photo-1594631252845-29fc4cc8cde9?w=400&q=80'],
            ['nama_menu' => 'Long Black', 'harga' => 30000, 'kategori' => 'Americano',
             'deskripsi' => 'Air panas dengan double espresso dituang perlahan di atasnya.',
             'gambar' => 'https://images.unsplash.com/photo-1521302080334-4bebac2763a6?w=400&q=80'],

            // FLAT WHITE & MACCHIATO
            ['nama_menu' => 'Flat White', 'harga' => 38000, 'kategori' => 'Flat White',
             'deskripsi' => 'Double ristretto dengan microfoam susu segar yang halus.',
             'gambar' => 'https://images.unsplash.com/photo-1588345921523-c2dcdb7f1dcd?w=400&q=80'],
            ['nama_menu' => 'Cortado', 'harga' => 32000, 'kategori' => 'Flat White',
             'deskripsi' => 'Espresso dipotong dengan jumlah susu steamed yang sama.',
             'gambar' => 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?w=400&q=80'],
            ['nama_menu' => 'Macchiato', 'harga' => 30000, 'kategori' => 'Macchiato',
             'deskripsi' => 'Espresso "bertanda" dengan sedikit foam susu di atasnya.',
             'gambar' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=400&q=80'],
            ['nama_menu' => 'Latte Macchiato', 'harga' => 40000, 'kategori' => 'Macchiato',
             'deskripsi' => 'Susu berlapis dengan espresso dituang perlahan membentuk gradasi.',
             'gambar' => 'https://images.unsplash.com/photo-1542181961-9590d0c79dab?w=400&q=80'],

            // COLD BREW
            ['nama_menu' => 'Cold Brew Original', 'harga' => 40000, 'kategori' => 'Cold Brew',
             'deskripsi' => 'Kopi diseduh dingin selama 18 jam, halus dan berkafein tinggi.',
             'gambar' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400&q=80'],
            ['nama_menu' => 'Cold Brew Milk', 'harga' => 45000, 'kategori' => 'Cold Brew',
             'deskripsi' => 'Cold brew yang dipadukan dengan susu segar mewah.',
             'gambar' => 'https://images.unsplash.com/photo-1551030173-122aabc4489c?w=400&q=80'],
            ['nama_menu' => 'Cold Brew Tonic', 'harga' => 47000, 'kategori' => 'Cold Brew',
             'deskripsi' => 'Cold brew segar berpadu tonic water bergelembung yang unik.',
             'gambar' => 'https://images.unsplash.com/photo-1504630083234-14187a9df0f5?w=400&q=80'],
            ['nama_menu' => 'Nitro Cold Brew', 'harga' => 52000, 'kategori' => 'Cold Brew',
             'deskripsi' => 'Cold brew diinfus nitrogen, creamy alami tanpa susu.',
             'gambar' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400&q=80'],

            // SIGNATURE BREWORA
            ['nama_menu' => 'Brewora Signature', 'harga' => 55000, 'kategori' => 'Signature',
             'deskripsi' => 'Menu andalan kami: espresso, salted caramel, dan oat milk premium.',
             'gambar' => 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?w=400&q=80'],
            ['nama_menu' => 'Gayo Black Gold', 'harga' => 60000, 'kategori' => 'Signature',
             'deskripsi' => 'Single origin Arabika Gayo diseduh dengan metode pour over ritual.',
             'gambar' => 'https://images.unsplash.com/photo-1502462041640-bff7e33fb7ab?w=400&q=80'],
            ['nama_menu' => 'Coffee Tonic Rosemary', 'harga' => 52000, 'kategori' => 'Signature',
             'deskripsi' => 'Espresso, tonic water, dan rosemary segar yang eksklusif.',
             'gambar' => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?w=400&q=80'],
            ['nama_menu' => 'Dalgona Cloud', 'harga' => 48000, 'kategori' => 'Signature',
             'deskripsi' => 'Whipped coffee foam tebal di atas susu dingin yang dramatis.',
             'gambar' => 'https://images.unsplash.com/photo-1593443320739-77f74939d0da?w=400&q=80'],
            ['nama_menu' => 'Pandan Latte', 'harga' => 45000, 'kategori' => 'Signature',
             'deskripsi' => 'Latte dengan sentuhan pandan nusantara yang eksotis dan harum.',
             'gambar' => 'https://images.unsplash.com/photo-1534040385115-33dcb3acba5b?w=400&q=80'],
            ['nama_menu' => 'Charcoal Latte', 'harga' => 48000, 'kategori' => 'Signature',
             'deskripsi' => 'Activated charcoal latte dramatis berwarna hitam pekat.',
             'gambar' => 'https://images.unsplash.com/photo-1518057111178-44a106bad636?w=400&q=80'],

            // MATCHA & NON-COFFEE
            ['nama_menu' => 'Matcha Latte', 'harga' => 42000, 'kategori' => 'Non-Coffee',
             'deskripsi' => 'Ceremonial grade matcha Jepang dengan susu oat yang creamy.',
             'gambar' => 'https://images.unsplash.com/photo-1515823662972-da6a2e4d3002?w=400&q=80'],
            ['nama_menu' => 'Dirty Matcha', 'harga' => 48000, 'kategori' => 'Non-Coffee',
             'deskripsi' => 'Shot espresso di atas matcha latte, kontras rasa yang memukau.',
             'gambar' => 'https://images.unsplash.com/photo-1564890369478-c89ca6d9cde9?w=400&q=80'],
            ['nama_menu' => 'Hojicha Latte', 'harga' => 42000, 'kategori' => 'Non-Coffee',
             'deskripsi' => 'Teh panggang Jepang yang nutty dan warm, sempurna di sore hari.',
             'gambar' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400&q=80'],
            ['nama_menu' => 'Chamomile Honey', 'harga' => 35000, 'kategori' => 'Non-Coffee',
             'deskripsi' => 'Bunga chamomile segar dengan madu hutan asli Kalimantan.',
             'gambar' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&q=80'],
            ['nama_menu' => 'Teh Tarik Special', 'harga' => 30000, 'kategori' => 'Non-Coffee',
             'deskripsi' => 'Teh tarik tradisional dengan twist artisanal dan creamy.',
             'gambar' => 'https://images.unsplash.com/photo-1571934811356-5cc061b6821f?w=400&q=80'],

            // COKLAT
            ['nama_menu' => 'Dark Hot Chocolate', 'harga' => 38000, 'kategori' => 'Coklat',
             'deskripsi' => 'Hot chocolate mewah dari dark chocolate Belgia 70%.',
             'gambar' => 'https://images.unsplash.com/photo-1542990253-a781e5815e83?w=400&q=80'],
            ['nama_menu' => 'White Choco Mocha', 'harga' => 45000, 'kategori' => 'Coklat',
             'deskripsi' => 'Espresso berpadu white chocolate yang creamy dan manis.',
             'gambar' => 'https://images.unsplash.com/photo-1605478371310-a9f1e96b4ff4?w=400&q=80'],
            ['nama_menu' => 'Mocha Latte', 'harga' => 42000, 'kategori' => 'Coklat',
             'deskripsi' => 'Perpaduan sempurna espresso dan dark chocolate dalam satu gelas.',
             'gambar' => 'https://images.unsplash.com/photo-1579888944880-d98341245702?w=400&q=80'],
            ['nama_menu' => 'Choco Mint Cooler', 'harga' => 40000, 'kategori' => 'Coklat',
             'deskripsi' => 'Chocolate dingin menyegarkan dengan sensasi mint segar.',
             'gambar' => 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=400&q=80'],

            // PASTRY & FOOD
            ['nama_menu' => 'Croissant Butter', 'harga' => 28000, 'kategori' => 'Pastry',
             'deskripsi' => 'Croissant fresh buttery dipanggang sempurna setiap pagi.',
             'gambar' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400&q=80'],
            ['nama_menu' => 'Banana Bread', 'harga' => 25000, 'kategori' => 'Pastry',
             'deskripsi' => 'Banana bread lembab dengan walnut crunch yang menggoda.',
             'gambar' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?w=400&q=80'],
            ['nama_menu' => 'Cinnamon Roll', 'harga' => 32000, 'kategori' => 'Pastry',
             'deskripsi' => 'Cinnamon roll hangat dengan cream cheese frosting melimpah.',
             'gambar' => 'https://images.unsplash.com/photo-1509365465985-25d11c17e812?w=400&q=80'],
            ['nama_menu' => 'Avocado Toast', 'harga' => 45000, 'kategori' => 'Makanan',
             'deskripsi' => 'Sourdough dengan alpukat fresh, telur poached dan microgreens.',
             'gambar' => 'https://images.unsplash.com/photo-1541519227354-08fa5d50c820?w=400&q=80'],
            ['nama_menu' => 'Eggs Benedict', 'harga' => 55000, 'kategori' => 'Makanan',
             'deskripsi' => 'Poached egg sempurna dengan hollandaise dan smoked beef.',
             'gambar' => 'https://images.unsplash.com/photo-1608039829572-78524f79c4c7?w=400&q=80'],
            ['nama_menu' => 'French Toast', 'harga' => 40000, 'kategori' => 'Makanan',
             'deskripsi' => 'French toast tebal dengan maple syrup, buah segar dan krim.',
             'gambar' => 'https://images.unsplash.com/photo-1484723091739-30990396e35d?w=400&q=80'],
        ];

        foreach ($menus as $menu) {
            Menu::create(array_merge($menu, ['stok' => 50, 'tersedia' => true]));
        }

        // ===== METODE PEMBAYARAN =====
        MetodePembayaran::insert([
            ['nama_metode' => 'Cash', 'kode' => 'cash', 'icon' => '💵',
             'deskripsi' => 'Pembayaran tunai langsung kepada kasir.',
             'instruksi' => 'Serahkan uang tunai sesuai total tagihan kepada kasir.',
             'fee_persen' => 0, 'fee_tetap' => 0, 'status' => 'aktif',
             'created_at' => now(), 'updated_at' => now()],
            ['nama_metode' => 'QRIS', 'kode' => 'qris', 'icon' => '📱',
             'deskripsi' => 'Scan QR Code menggunakan aplikasi dompet digital apapun.',
             'instruksi' => 'Scan QR Code yang ditampilkan kasir dengan aplikasi GoPay, OVO, DANA, atau m-banking.',
             'fee_persen' => 0.7, 'fee_tetap' => 0, 'status' => 'aktif',
             'created_at' => now(), 'updated_at' => now()],
            ['nama_metode' => 'Kartu Debit', 'kode' => 'debit', 'icon' => '💳',
             'deskripsi' => 'Pembayaran menggunakan kartu debit bank manapun.',
             'instruksi' => 'Masukkan kartu debit Anda dan masukkan PIN pada mesin EDC.',
             'fee_persen' => 0, 'fee_tetap' => 2000, 'status' => 'aktif',
             'created_at' => now(), 'updated_at' => now()],
        ]);

        // ===== PERMISSIONS =====
        $permissions = [
            // Kasir (4 fitur sesuai navigasi: POS, Pesanan Masuk, Riwayat, Cetak Struk)
            ['name' => 'kasir.pos',           'label' => 'Akses POS (Input Transaksi)', 'grup' => 'Transaksi'],
            ['name' => 'kasir.pesanan_masuk', 'label' => 'Lihat Pesanan Masuk',         'grup' => 'Transaksi'],
            ['name' => 'kasir.riwayat',       'label' => 'Riwayat Transaksi',           'grup' => 'Transaksi'],
            ['name' => 'kasir.cetak_struk',   'label' => 'Cetak Struk',                 'grup' => 'Transaksi'],
            // Pelanggan
            ['name' => 'pelanggan.lihat_menu',    'label' => 'Lihat Menu',             'grup' => 'Menu'],
            ['name' => 'pelanggan.pesan_menu',    'label' => 'Pesan Menu',             'grup' => 'Pesanan'],
            ['name' => 'pelanggan.beri_rating',   'label' => 'Beri Rating',            'grup' => 'Rating'],
            ['name' => 'pelanggan.lihat_status',  'label' => 'Lihat Status Pesanan',   'grup' => 'Pesanan'],
            ['name' => 'pelanggan.riwayat',       'label' => 'Riwayat Pesanan',        'grup' => 'Pesanan'],
            // Dapur
            ['name' => 'dapur.lihat_pesanan',     'label' => 'Lihat Pesanan Masuk',    'grup' => 'Pesanan'],
            ['name' => 'dapur.update_status',     'label' => 'Update Status Pesanan',  'grup' => 'Pesanan'],
            ['name' => 'dapur.lihat_laporan',     'label' => 'Lihat Laporan Harian',   'grup' => 'Laporan'],
        ];

        foreach ($permissions as $p) {
            $perm = \App\Models\Permission::create($p);
            // Detect role from permission name prefix
            $role = explode('.', $p['name'])[0]; // kasir, pelanggan, or dapur
            \App\Models\RolePermission::create(['role' => $role, 'permission_id' => $perm->id]);
        }
    }
}