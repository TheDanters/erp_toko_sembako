<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Define roles based on PRD
        $roles = [
            'super_admin',
            'pemilik',
            'kasir',
            'admin_gudang'
        ];

        foreach ($roles as $role) {
            \Spatie\Permission\Models\Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        // Create Super Admin
        $superAdmin = User::firstOrCreate([
            'email' => 'admin@barokah.test'
        ], [
            'name' => 'Super Admin',
            'password' => bcrypt('password'),
        ]);
        $superAdmin->assignRole('super_admin');

        // Create Pemilik
        $pemilik = User::firstOrCreate([
            'email' => 'pemilik@barokah.test'
        ], [
            'name' => 'Pemilik Toko',
            'password' => bcrypt('password'),
        ]);
        $pemilik->assignRole('pemilik');

        // Create Kasir
        $kasir = User::firstOrCreate([
            'email' => 'kasir@barokah.test'
        ], [
            'name' => 'Kasir Toko',
            'password' => bcrypt('password'),
        ]);
        $kasir->assignRole('kasir');

        // Create Admin Gudang
        $gudang = User::firstOrCreate([
            'email' => 'gudang@barokah.test'
        ], [
            'name' => 'Admin Gudang',
            'password' => bcrypt('password'),
        ]);
        $gudang->assignRole('admin_gudang');

        // --- DUMMY DATA SEEDING ---

        // 1. Kategori
        $katSembako = \App\Models\Kategori::firstOrCreate(['nama' => 'Sembako']);
        $katMinuman = \App\Models\Kategori::firstOrCreate(['nama' => 'Minuman']);
        $katBumbu = \App\Models\Kategori::firstOrCreate(['nama' => 'Bumbu Dapur']);

        // 2. Supplier
        $supA = \App\Models\Supplier::firstOrCreate(['nama' => 'PT Surya Makmur', 'no_telp' => '081234567890']);
        $supB = \App\Models\Supplier::firstOrCreate(['nama' => 'CV Berkah Tirta', 'no_telp' => '089876543210']);

        // 3. Barang (Initial stock is 0, will be updated by pembelian/penjualan observers)
        $brgBeras = \App\Models\Barang::firstOrCreate(['kode_barang' => 'BRS-001'], [
            'kategori_id' => $katSembako->id,
            'nama' => 'Beras Maknyus 5kg',
            'satuan' => 'Sak',
            'harga_beli' => 50000,
            'harga_jual' => 60000,
            'stok' => 0,
            'stok_minimum' => 10,
        ]);

        $brgGula = \App\Models\Barang::firstOrCreate(['kode_barang' => 'GLA-001'], [
            'kategori_id' => $katSembako->id,
            'nama' => 'Gula Pasir Kuning 1kg',
            'satuan' => 'Kg',
            'harga_beli' => 12000,
            'harga_jual' => 15000,
            'stok' => 0,
            'stok_minimum' => 10,
        ]);

        $brgAqua = \App\Models\Barang::firstOrCreate(['kode_barang' => 'AQA-001'], [
            'kategori_id' => $katMinuman->id,
            'nama' => 'Aqua Botol 600ml',
            'satuan' => 'Botol',
            'harga_beli' => 2500,
            'harga_jual' => 3500,
            'stok' => 0,
            'stok_minimum' => 10,
        ]);

        $brgGaram = \App\Models\Barang::firstOrCreate(['kode_barang' => 'GRM-001'], [
            'kategori_id' => $katBumbu->id,
            'nama' => 'Garam Dapur Halus',
            'satuan' => 'Bungkus',
            'harga_beli' => 1500,
            'harga_jual' => 2500,
            'stok' => 0,
            'stok_minimum' => 10,
        ]);

        // 4. Chronological Transactions (Purchases and Sales)
        
        // Day -7: Purchase 1 (Beras & Gula)
        $p1 = \App\Models\Pembelian::firstOrCreate(['no_transaksi' => 'FAK-0001'], [
            'supplier_id' => $supA->id,
            'tanggal' => now()->subDays(7)->startOfDay()->addHours(9),
            'total_harga' => 1110000, // (15 * 50k) + (30 * 12k) = 750k + 360k = 1.110.000
            'keterangan' => 'Restock beras dan gula',
        ]);
        if ($p1->wasRecentlyCreated) {
            $p1->details()->create(['barang_id' => $brgBeras->id, 'harga_beli' => 50000, 'qty' => 15, 'subtotal' => 750000]);
            $p1->details()->create(['barang_id' => $brgGula->id, 'harga_beli' => 12000, 'qty' => 30, 'subtotal' => 360000]);
        }

        // Day -6: Sale 1
        $s1 = \App\Models\Penjualan::firstOrCreate(['no_transaksi' => 'INV-0001'], [
            'tanggal' => now()->subDays(6)->startOfDay()->addHours(14),
            'total_harga' => 165000, // (2 * 60k) + (3 * 15k) = 120k + 45k
            'uang_bayar' => 200000,
            'uang_kembali' => 35000,
            'keterangan' => 'Pelanggan Toko',
        ]);
        if ($s1->wasRecentlyCreated) {
            $s1->details()->create(['barang_id' => $brgBeras->id, 'harga_jual' => 60000, 'qty' => 2, 'subtotal' => 120000]);
            $s1->details()->create(['barang_id' => $brgGula->id, 'harga_jual' => 15000, 'qty' => 3, 'subtotal' => 45000]);
        }

        // Day -5: Purchase 2 (Aqua & Garam)
        $p2 = \App\Models\Pembelian::firstOrCreate(['no_transaksi' => 'FAK-0002'], [
            'supplier_id' => $supB->id,
            'tanggal' => now()->subDays(5)->startOfDay()->addHours(10),
            'total_harga' => 180000, // (60 * 2.5k) + (20 * 1.5k) = 150k + 30k
            'keterangan' => 'Restock minuman dan bumbu',
        ]);
        if ($p2->wasRecentlyCreated) {
            $p2->details()->create(['barang_id' => $brgAqua->id, 'harga_beli' => 2500, 'qty' => 60, 'subtotal' => 150000]);
            $p2->details()->create(['barang_id' => $brgGaram->id, 'harga_beli' => 1500, 'qty' => 20, 'subtotal' => 30000]);
        }

        // Day -5: Sale 2
        $s2 = \App\Models\Penjualan::firstOrCreate(['no_transaksi' => 'INV-0002'], [
            'tanggal' => now()->subDays(5)->startOfDay()->addHours(16),
            'total_harga' => 40000, // (10 * 3.5k) + (2 * 2.5k) = 35k + 5k
            'uang_bayar' => 50000,
            'uang_kembali' => 10000,
            'keterangan' => 'Pelanggan POS',
        ]);
        if ($s2->wasRecentlyCreated) {
            $s2->details()->create(['barang_id' => $brgAqua->id, 'harga_jual' => 3500, 'qty' => 10, 'subtotal' => 35000]);
            $s2->details()->create(['barang_id' => $brgGaram->id, 'harga_jual' => 2500, 'qty' => 2, 'subtotal' => 5000]);
        }

        // Day -4: Sale 3
        $s3 = \App\Models\Penjualan::firstOrCreate(['no_transaksi' => 'INV-0003'], [
            'tanggal' => now()->subDays(4)->startOfDay()->addHours(11),
            'total_harga' => 180000, // 3 * 60k
            'uang_bayar' => 200000,
            'uang_kembali' => 20000,
            'keterangan' => 'Belanja mingguan',
        ]);
        if ($s3->wasRecentlyCreated) {
            $s3->details()->create(['barang_id' => $brgBeras->id, 'harga_jual' => 60000, 'qty' => 3, 'subtotal' => 180000]);
        }

        // Day -3: Sale 4
        $s4 = \App\Models\Penjualan::firstOrCreate(['no_transaksi' => 'INV-0004'], [
            'tanggal' => now()->subDays(3)->startOfDay()->addHours(15),
            'total_harga' => 117000, // (5 * 15k) + (12 * 3.5k) = 75k + 42k
            'uang_bayar' => 120000,
            'uang_kembali' => 3000,
            'keterangan' => 'Grosir kecil',
        ]);
        if ($s4->wasRecentlyCreated) {
            $s4->details()->create(['barang_id' => $brgGula->id, 'harga_jual' => 15000, 'qty' => 5, 'subtotal' => 75000]);
            $s4->details()->create(['barang_id' => $brgAqua->id, 'harga_jual' => 3500, 'qty' => 12, 'subtotal' => 42000]);
        }

        // Day -2: Sale 5
        $s5 = \App\Models\Penjualan::firstOrCreate(['no_transaksi' => 'INV-0005'], [
            'tanggal' => now()->subDays(2)->startOfDay()->addHours(10),
            'total_harga' => 63500, // (1 * 60k) + (1 * 3.5k)
            'uang_bayar' => 100000,
            'uang_kembali' => 36500,
            'keterangan' => 'Pelanggan Walk-in',
        ]);
        if ($s5->wasRecentlyCreated) {
            $s5->details()->create(['barang_id' => $brgBeras->id, 'harga_jual' => 60000, 'qty' => 1, 'subtotal' => 60000]);
            $s5->details()->create(['barang_id' => $brgAqua->id, 'harga_jual' => 3500, 'qty' => 1, 'subtotal' => 3500]);
        }

        // Day -1: Sale 6
        $s6 = \App\Models\Penjualan::firstOrCreate(['no_transaksi' => 'INV-0006'], [
            'tanggal' => now()->subDays(1)->startOfDay()->addHours(13),
            'total_harga' => 42500, // (5 * 2.5k) + (2 * 15k) = 12.5k + 30k
            'uang_bayar' => 50000,
            'uang_kembali' => 7500,
            'keterangan' => 'POS Kasir',
        ]);
        if ($s6->wasRecentlyCreated) {
            $s6->details()->create(['barang_id' => $brgGaram->id, 'harga_jual' => 2500, 'qty' => 5, 'subtotal' => 12500]);
            $s6->details()->create(['barang_id' => $brgGula->id, 'harga_jual' => 15000, 'qty' => 2, 'subtotal' => 30000]);
        }

        // Day 0: Sale 7
        $s7 = \App\Models\Penjualan::firstOrCreate(['no_transaksi' => 'INV-0007'], [
            'tanggal' => now()->startOfDay()->addHours(9),
            'total_harga' => 261000, // (4 * 60k) + (6 * 3.5k) = 240k + 21k
            'uang_bayar' => 300000,
            'uang_kembali' => 39000,
            'keterangan' => 'Beras & Aqua gelas karton',
        ]);
        if ($s7->wasRecentlyCreated) {
            $s7->details()->create(['barang_id' => $brgBeras->id, 'harga_jual' => 60000, 'qty' => 4, 'subtotal' => 240000]);
            $s7->details()->create(['barang_id' => $brgAqua->id, 'harga_jual' => 3500, 'qty' => 6, 'subtotal' => 21000]);
        }

        // Day 0: Sale 8
        $s8 = \App\Models\Penjualan::firstOrCreate(['no_transaksi' => 'INV-0008'], [
            'tanggal' => now()->startOfDay()->addHours(11),
            'total_harga' => 42500, // (2 * 15k) + (5 * 2.5k) = 30k + 12.5k
            'uang_bayar' => 50000,
            'uang_kembali' => 7500,
            'keterangan' => 'Bumbu dapur lengkap',
        ]);
        if ($s8->wasRecentlyCreated) {
            $s8->details()->create(['barang_id' => $brgGula->id, 'harga_jual' => 15000, 'qty' => 2, 'subtotal' => 30000]);
            $s8->details()->create(['barang_id' => $brgGaram->id, 'harga_jual' => 2500, 'qty' => 5, 'subtotal' => 12500]);
        }
    }
}
