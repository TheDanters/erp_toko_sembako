Tentu. Berdasarkan studi kasus sebelumnya, berikut adalah **Product Requirements Document (PRD)** untuk implementasi ERP pada **UMKM Toko Sembako Barokah**. Format ini mengikuti standar yang umum digunakan di perusahaan software sehingga juga cocok sebagai dokumen tugas kuliah.

---

# PRODUCT REQUIREMENTS DOCUMENT (PRD)

# Sistem ERP UMKM Toko Sembako Barokah

**Versi** : 1.0
**Tanggal** : Juni 2026
**Disusun oleh** : Zainal Arifin

---

# 1. Latar Belakang

Toko Sembako Barokah merupakan UMKM yang bergerak di bidang retail kebutuhan pokok. Seluruh proses operasional, mulai dari pencatatan stok, transaksi penjualan, pembelian barang, hingga pembuatan laporan masih dilakukan secara manual menggunakan buku tulis dan kalkulator.

Cara kerja tersebut menimbulkan berbagai kendala seperti keterlambatan penyusunan laporan, kesalahan pencatatan stok, kesulitan mengetahui keuntungan usaha, dan kurangnya informasi yang dibutuhkan untuk pengambilan keputusan.

Oleh karena itu diperlukan sebuah sistem Enterprise Resource Planning (ERP) sederhana yang mampu mengintegrasikan seluruh proses bisnis ke dalam satu aplikasi.

---

# 2. Tujuan Produk

Membangun sistem ERP berbasis web yang mampu:

- Mengelola data barang
- Mengelola supplier
- Mengelola transaksi pembelian
- Mengelola transaksi penjualan
- Mengelola stok secara otomatis
- Menyediakan laporan penjualan dan pembelian
- Menampilkan dashboard bisnis secara real-time

---

# 3. Problem Statement

Saat ini ditemukan beberapa masalah utama.

| Permasalahan                   | Dampak                        |
| ------------------------------ | ----------------------------- |
| Stok dicatat manual            | Selisih stok                  |
| Penjualan menggunakan buku     | Sulit mencari transaksi       |
| Tidak ada laporan otomatis     | Pembuatan laporan lama        |
| Pembelian tidak terdokumentasi | Sulit audit                   |
| Tidak mengetahui stok minimum  | Barang sering habis           |
| Tidak ada dashboard            | Pemilik sulit memonitor usaha |

---

# 4. Target Pengguna

## Pemilik

Kebutuhan:

- Melihat laporan
- Melihat keuntungan
- Mengelola supplier
- Mengelola barang
- Monitoring dashboard

---

## Kasir

Kebutuhan:

- Melakukan transaksi penjualan
- Mencetak struk
- Mencari barang

---

## Admin Gudang

Kebutuhan:

- Input pembelian
- Update stok
- Melihat stok minimum

---

# 5. Scope Produk

## In Scope

✔ Login

✔ Dashboard

✔ Master Barang

✔ Master Supplier

✔ Pembelian

✔ Penjualan (POS)

✔ Manajemen Stok

✔ Laporan

✔ Manajemen User

---

## Out of Scope

- Mobile App
- Integrasi QRIS
- Integrasi Marketplace
- Integrasi WhatsApp
- Akuntansi lengkap
- Payroll

---

# 6. User Story

## Login

Sebagai Admin,

Saya ingin login,

Agar dapat mengakses sistem sesuai hak akses.

---

## Barang

Sebagai Admin,

Saya ingin menambah barang,

Agar barang dapat dijual.

---

Sebagai Admin,

Saya ingin mengubah harga barang,

Agar harga selalu sesuai.

---

## Supplier

Sebagai Admin,

Saya ingin menambah supplier,

Agar pembelian lebih mudah dilakukan.

---

## Pembelian

Sebagai Gudang,

Saya ingin mencatat pembelian,

Agar stok bertambah otomatis.

---

## Penjualan

Sebagai Kasir,

Saya ingin melakukan transaksi,

Agar penjualan tercatat otomatis.

---

## Dashboard

Sebagai Pemilik,

Saya ingin melihat dashboard,

Agar mengetahui kondisi usaha.

---

## Laporan

Sebagai Pemilik,

Saya ingin mencetak laporan,

Agar dapat mengevaluasi bisnis.

---

# 7. Functional Requirements

## Modul Login

### Fitur

- Login
- Logout
- Role User
- Reset Password

---

## Modul Barang

### Fitur

- Tambah Barang
- Edit Barang
- Hapus Barang
- Cari Barang
- Import Excel
- Export Excel

---

## Modul Supplier

### Fitur

- Tambah Supplier
- Edit Supplier
- Hapus Supplier
- Cari Supplier

---

## Modul Pembelian

### Fitur

- Input Pembelian
- Pilih Supplier
- Tambah Item
- Simpan Transaksi
- Update Stok

---

## Modul Penjualan

### Fitur

- Cari Barang
- Scan Barcode
- Tambah Qty
- Hitung Total
- Simpan Transaksi
- Cetak Struk

---

## Modul Dashboard

### Widget

- Total Penjualan Hari Ini
- Total Barang
- Total Supplier
- Produk Terlaris
- Grafik Penjualan
- Stok Minimum

---

## Modul Laporan

Laporan:

- Penjualan
- Pembelian
- Persediaan
- Barang Terlaris

Export:

- PDF
- Excel

---

# 8. Non Functional Requirements

| Kategori     | Requirement          |
| ------------ | -------------------- |
| Performance  | Respon < 3 detik     |
| Availability | 99%                  |
| Security     | Login Authentication |
| Database     | MySQL                |
| Backend      | Laravel              |
| Frontend     | Filament             |
| Browser      | Chrome, Edge         |

---

# 9. Business Rules

- Barang tidak boleh dijual jika stok kosong.
- Harga jual tidak boleh bernilai negatif.
- Pembelian otomatis menambah stok.
- Penjualan otomatis mengurangi stok.
- Hanya Admin yang dapat menghapus data.
- Nomor transaksi dibuat otomatis.
- Barang dengan stok minimum ditampilkan pada dashboard.

---

# 10. Workflow Sistem

```text
Login

↓

Dashboard

↓

Pilih Menu

↓

Master Barang
     ↓
Pembelian
     ↓
Update Stok
     ↓
Penjualan
     ↓
Laporan
```

---

# 11. MVP (Minimum Viable Product)

Prioritas pengembangan dibagi menjadi tiga tahap.

## Phase 1

- Login
- Dashboard
- Barang
- Supplier

---

## Phase 2

- Pembelian
- Penjualan
- Update stok otomatis

---

## Phase 3

- Dashboard Grafik
- Export PDF
- Export Excel
- Notifikasi stok minimum

---

# 12. Acceptance Criteria

| Fitur     | Acceptance Criteria                                              |
| --------- | ---------------------------------------------------------------- |
| Login     | User berhasil login menggunakan username dan password yang valid |
| Barang    | Data barang berhasil disimpan ke database                        |
| Supplier  | Supplier baru muncul pada daftar supplier                        |
| Pembelian | Stok bertambah otomatis setelah transaksi                        |
| Penjualan | Stok berkurang otomatis setelah transaksi                        |
| Dashboard | Data dashboard menampilkan kondisi terbaru                       |
| Laporan   | Laporan dapat diekspor ke PDF dan Excel                          |

---

# 13. Prioritas Fitur (MoSCoW)

| Prioritas            | Fitur                                               |
| -------------------- | --------------------------------------------------- |
| **Must Have**        | Login, Barang, Supplier, Penjualan, Pembelian, Stok |
| **Should Have**      | Dashboard, Grafik, Laporan                          |
| **Could Have**       | Barcode Scanner, Import Excel                       |
| **Won't Have (MVP)** | Mobile App, QRIS, Marketplace, WhatsApp             |

---

# 14. Tech Stack

| Layer          | Teknologi                    |
| -------------- | ---------------------------- |
| Frontend       | Filament                     |
| Backend        | Laravel 12                   |
| Database       | MySQL                        |
| Authentication | Filament Shield              |
| PDF Export     | DomPDF                       |
| Excel Export   | Laravel Excel                |
| Deployment     | Apache/Nginx + Ubuntu Server |

---

# 15. Risiko Proyek

| Risiko                  | Mitigasi                                 |
| ----------------------- | ---------------------------------------- |
| Kesalahan input data    | Validasi form dan notifikasi error       |
| Kehilangan data         | Backup database harian                   |
| Pengguna belum terbiasa | Pelatihan singkat dan panduan penggunaan |
| Gangguan server         | Monitoring server dan backup berkala     |

---

# 16. Roadmap Pengembangan

| Sprint   | Durasi   | Deliverable                 |
| -------- | -------- | --------------------------- |
| Sprint 1 | Minggu 1 | Login, Manajemen User       |
| Sprint 2 | Minggu 2 | Master Barang & Supplier    |
| Sprint 3 | Minggu 3 | Modul Pembelian             |
| Sprint 4 | Minggu 4 | Modul Penjualan (POS)       |
| Sprint 5 | Minggu 5 | Dashboard & Laporan         |
| Sprint 6 | Minggu 6 | UAT, Bug Fixing, Deployment |

---

## Ringkasan

PRD ini mendefinisikan kebutuhan fungsional dan nonfungsional untuk membangun sistem ERP berbasis web bagi **Toko Sembako Barokah**. Fokus utama sistem adalah mengintegrasikan pengelolaan barang, pembelian, penjualan, persediaan, dan pelaporan ke dalam satu platform yang mudah digunakan. Dengan ruang lingkup MVP yang jelas, prioritas fitur menggunakan metode **MoSCoW**, serta roadmap pengembangan selama enam sprint, dokumen ini dapat menjadi acuan bagi tim analis, UI/UX designer, developer, dan tester dalam mengembangkan sistem ERP secara terstruktur.
