# 🏪 Sistem ERP Toko Sembako Darmin Lubis (Barokah)

[![Laravel Version](https://img.shields.io/badge/Laravel-13.x-red.svg?style=flat-smart&logo=laravel)](https://laravel.com)
[![Filament Version](https://img.shields.io/badge/Filament-5.x-orange.svg?style=flat-smart&logo=laravel)](https://filamentphp.com)
[![PHP Version](https://img.shields.io/badge/PHP-8.3%2B-blue.svg?style=flat-smart&logo=php)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](https://opensource.org/licenses/MIT)

Sistem **Enterprise Resource Planning (ERP)** sederhana berbasis web yang dirancang khusus untuk membantu digitalisasi operasional UMKM retail/toko kelontong (sembako). Aplikasi ini memfasilitasi integrasi stok barang, pencatatan transaksi pembelian, penjualan (kasir), hingga pembuatan laporan keuangan secara otomatis dan *real-time*.

---

## 🚀 Fitur Utama

Sistem ini dikembangkan dengan pendekatan modular berdasarkan peran pengguna (*role-based access control*):

1. **Dashboard Bisnis Interaktif**
   - Ringkasan statistik (Total Penjualan, Total Barang, Total Supplier, Stok Menipis).
   - Grafik tren penjualan mingguan/bulanan.
   - Tabel shortcut navigasi cepat dan daftar 5 transaksi terbaru.
   - Peringatan otomatis (*alert*) jika ada produk dengan stok di bawah batas minimum.

2. **Manajemen Master Data**
   - **Kategori Barang**: Pengelompokan produk agar lebih terorganisir.
   - **Barang**: Informasi detail produk, kode barang unik, satuan, harga beli, harga jual, stok saat ini, dan batas stok minimum.
   - **Supplier**: Database lengkap supplier untuk mempermudah restock barang.

3. **Modul Transaksi & Logistik**
   - **Pembelian (Restock)**: Pencatatan faktur pembelian barang ke supplier. Otomatis menambah stok barang ke sistem melalui *model observers*.
   - **Penjualan (Kasir / POS)**: Antarmuka ramah pengguna untuk kasir dalam mencatat penjualan. Dilengkapi dengan validasi stok (mencegah penjualan jika stok tidak mencukupi) dan otomatis mengurangi stok barang.

4. **Laporan Keuangan & Cetak PDF**
   - Filter laporan berdasarkan periode fleksibel (Hari Ini, Kemarin, 7 Hari Terakhir, Bulan Ini, atau Rentang Tanggal Kustom).
   - Perhitungan total penjualan, total pembelian, dan estimasi laba kotor secara otomatis.
   - Fitur **Cetak Laporan** langsung ke format PDF yang rapi dan siap cetak.

5. **Keamanan & Kontrol Akses (Multi-Role)**
   - Menggunakan **Filament Shield** berbasis Spatie Laravel Permission.
   - Hak akses disesuaikan dengan tanggung jawab:
     - **Super Admin**: Akses penuh ke seluruh konfigurasi sistem dan manajemen user.
     - **Pemilik**: Akses monitoring dashboard, master data, dan laporan keuangan (tanpa hak input transaksi POS).
     - **Admin Gudang**: Mengelola stok, master data, dan transaksi pembelian dari supplier.
     - **Kasir**: Akses khusus untuk melakukan input transaksi penjualan (POS).

---

## 🛠️ Tech Stack

Aplikasi ini dibangun menggunakan teknologi modern untuk performa cepat dan pengembangan efisien:
- **Backend & Core:** [Laravel 13](https://laravel.com)
- **Admin Panel & Form Builder:** [Filament v5](https://filamentphp.com) (dengan Tailwind CSS bawaan Filament)
- **Database:** MySQL / SQLite (Secara default menggunakan SQLite untuk portabilitas lokal)
- **Authorization:** [Filament Shield](https://github.com/bezhanSalleh/filament-shield) & [Spatie Permission](https://spatie.be/docs/laravel-permission)
- **PDF Generator:** DomPDF / Laravel-Mailable-PDF

---

## ⚙️ Persyaratan Sistem

Pastikan perangkat Anda sudah terinstal tools berikut:
- **PHP** versi 8.3 ke atas
- **Composer** (untuk dependensi PHP)
- **Node.js & NPM** (untuk kompilasi aset frontend)
- Server lokal seperti **Laragon** (direkomendasikan di Windows), **XAMPP**, atau **Docker**

---

## 📥 Langkah Instalasi & Konfigurasi

Ikuti langkah-langkah di bawah ini untuk menjalankan project di lingkungan lokal Anda:

### 1. Clone Repositori
```bash
git clone https://github.com/username/erp_toko_sembako.git
cd erp_toko_sembako
```

### 2. Konfigurasi Environment File
Salin file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
Secara default, aplikasi menggunakan database **SQLite** (`database/database.sqlite`). Jika ingin menggunakan **MySQL**, silakan sesuaikan isi file `.env` bagian database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=erp_toko_sembako
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Instalasi Otomatis (Rekomendasi)
Project ini dilengkapi dengan script setup otomatis. Cukup jalankan perintah berikut di terminal:
```bash
composer run setup
```
*Script di atas akan otomatis menginstal library PHP, membuat file database SQLite, melakukan migrasi database, membuat user admin bawaan, mengunduh library Node.js, dan melakukan build aset frontend.*

---

#### *Alternatif: Instalasi Manual Step-by-Step*
Jika Anda ingin melakukannya satu per satu secara manual:
```bash
# 1. Install Composer dependencies
composer install

# 2. Generate Application Key
php artisan key:generate

# 3. Buat file database SQLite (jika menggunakan SQLite)
touch database/database.sqlite

# 4. Jalankan Migrasi & Seeder (Mengisi data dummy & role)
php artisan migrate --seed

# 5. Install & Build frontend assets
npm install
npm run build
```

---

### 4. Jalankan Server Lokal
Nyalakan server lokal Laravel Anda:
```bash
php artisan serve
```
Dan jalankan dev server NPM (opsional jika aset sudah di-build, namun berguna untuk mode development):
```bash
npm run dev
```

Akses aplikasi di browser melalui URL: **`http://127.0.0.1:8000/admin`** atau sesuaikan dengan port virtual host server lokal Anda (misal: `http://localhost/erp_toko_sembako/public/admin`).

---

## 🔐 Akun Demo Bawaan

Database seeders telah menyediakan akun siap pakai untuk menguji masing-masing role:

| Peran (Role) | Email | Password | Hak Akses Utama |
| :--- | :--- | :--- | :--- |
| **Super Admin** | `admin@barokah.test` | `password` | Semua fitur + Manajemen User & Role |
| **Pemilik Toko** | `pemilik@barokah.test` | `password` | Dashboard, Laporan Keuangan, Master Data |
| **Admin Gudang** | `gudang@barokah.test` | `password` | Data Barang, Supplier, Transaksi Pembelian |
| **Kasir Toko** | `kasir@barokah.test` | `password` | Transaksi Penjualan (POS) |

---

## 📁 Struktur Database

Relasi antar tabel yang diimplementasikan pada sistem ini:
- `users` (Manajemen Pengguna) ➔ Terhubung dengan Spatie Roles & Permissions.
- `kategoris` (Kategori Barang) ➔ Memiliki banyak `barangs` (*One-to-Many*).
- `barangs` (Data Barang) ➔ Menyimpan data stok saat ini dan stok minimum.
- `suppliers` (Supplier Barang).
- `pembelians` (Transaksi Pembelian) ➔ Mencatat total transaksi pembelian dari supplier.
- `pembelian_details` (Detail Barang Dibeli) ➔ Terhubung ke tabel `barangs` dan `pembelians`.
- `penjualans` (Transaksi Penjualan/POS) ➔ Mencatat total belanja pelanggan dan jumlah uang bayar/kembalian.
- `penjualan_details` (Detail Barang Dijual) ➔ Terhubung ke tabel `barangs` dan `penjualans`.

---

## 📄 Lisensi

Aplikasi ini bersifat open-source di bawah lisensi [MIT License](LICENSE). Anda bebas menyalin, memodifikasi, dan mendistribusikannya kembali untuk kebutuhan pembelajaran maupun komersial dengan tetap menyertakan atribusi pembuat asli.
