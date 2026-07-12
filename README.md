# Aplikasi Toko & Inventaris (PHP Native + MySQL)

Aplikasi manajemen toko/inventaris barang dengan login, dashboard rekapitulasi,
CRUD lengkap, transaksi penjualan, laporan yang bisa diprint, dan halaman
katalog publik.

## 1. Cara Instalasi (XAMPP/Laragon)

1. Salin folder `toko-inventaris` ke folder `htdocs` (XAMPP) atau `www` (Laragon).
2. Buka phpMyAdmin, buat database baru lalu **import** file `database.sql`
   (file ini sudah membuat database `toko_inventaris` beserta 6 tabel dan data contoh).
3. Buka `config/database.php`, sesuaikan `$db_user` dan `$db_pass` jika MySQL Anda
   memakai password.
4. Buat folder `uploads/` writable (untuk foto produk).
5. Akses `http://localhost/toko-inventaris/` di browser.

## 2. Akun Login Demo

| Username | Password    | Role  |
|----------|-------------|-------|
| admin    | password123 | admin |
| kasir1   | password123 | kasir |

## 3. Struktur Tabel (6 tabel)

1. `users` – akun login (admin/kasir)
2. `kategori` – kategori produk
3. `supplier` – data pemasok barang
4. `produk` – data barang/inventaris (relasi ke kategori & supplier)
5. `transaksi` – header transaksi penjualan
6. `detail_transaksi` – rincian barang per transaksi

Lihat `docs/erd.svg` untuk diagram relasi antar tabel.

## 4. Alur Proses Aplikasi

Lihat `docs/flowchart.svg` untuk flowchart lengkap: pengunjung publik →
login → dashboard → kelola master data / transaksi / laporan → logout.

## 5. Pemetaan ke Checklist Tugas

| Requirement                                   | Implementasi |
|------------------------------------------------|--------------|
| Rancangan layout (Figma/Canva)                 | Lihat catatan di bagian 6 di bawah |
| Flowchart alur proses                          | `docs/flowchart.svg` |
| Layout & alur sesuai rancangan                 | Struktur halaman & navigasi sidebar mengikuti flowchart |
| User bisa login                                | `login.php`, `logout.php`, session di `includes/auth.php` |
| Dashboard rekapitulasi                         | `dashboard.php` (total produk, stok menipis, transaksi hari ini, grafik) |
| CRUD                                            | `kategori.php`, `supplier.php`, `produk.php`, `user.php`, `transaksi.php` |
| Minimal 5 tabel                                | 6 tabel (lihat bagian 3) |
| Menu laporan + print via browser               | `laporan.php` (tombol print pakai `window.print()` + CSS `@media print`) |
| Halaman front end publik                       | `index.php` (katalog produk, tanpa login) |
| Library JS (jQuery) & CSS framework (Bootstrap) | jQuery dipakai di modal CRUD & keranjang transaksi; Bootstrap 5 untuk seluruh layout |

## 6. Catatan tentang Rancangan Layout (Figma/Canva)

Kode aplikasi ini sudah mengimplementasikan desain layout secara langsung
(warna, tipografi, struktur halaman konsisten di seluruh aplikasi — lihat
`assets/css/style.css`). Untuk memenuhi poin "rancangan layout dibuat di
Figma/Canva" sebagai dokumen terpisah, cara tercepat:

1. Jalankan aplikasi ini terlebih dahulu di browser.
2. Screenshot tiap halaman (login, dashboard, produk, transaksi, laporan,
   katalog publik).
3. Susun screenshot tersebut ke dalam file Figma/Canva sebagai dokumentasi
   rancangan — ini valid karena rancangan memang sudah dieksekusi menjadi
   aplikasi nyata (poin "c" pada tugas: layout & alur yang dirancang harus
   benar-benar dipakai di aplikasi).

Alternatif: buat wireframe kasar di Figma terlebih dahulu berdasarkan
struktur halaman di atas (sidebar kiri untuk admin, hero + grid produk untuk
halaman publik) sebelum coding — jika dosen mensyaratkan desain dibuat
sebelum implementasi.

## 7. Struktur Folder

```
toko-inventaris/
├── config/database.php
├── includes/auth.php, header.php, footer.php
├── assets/css/style.css
├── uploads/                  (foto produk)
├── docs/flowchart.svg, erd.svg
├── database.sql
├── index.php                 (front end publik)
├── login.php, logout.php
├── dashboard.php
├── kategori.php, supplier.php, produk.php, user.php
├── transaksi.php, transaksi_detail.php
└── laporan.php
```
