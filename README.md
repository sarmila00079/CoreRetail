# CoreRetail — Enterprise Retail Management System

Sistem manajemen ritel terintegrasi berbasis web untuk membantu operasional toko, mulai dari transaksi kasir (POS), pengelolaan stok, hingga laporan keuangan.

## Fitur Utama
* **Point of Sale (POS):** Transaksi kasir cepat dengan dukungan barcode & cetak struk.
* **Manajemen Inventori & Stock Ledger:** Pencatatan stok real-time, pengelolaan produk, dan riwayat keluar-masuk barang.
* **Supplier & Purchase Order:** Pengelolaan data pemasok dan pembelian barang.
* **Laporan Keuangan:** Ringkasan transaksi dan laporan laba rugi.
* **Multi-Role RBAC:** Hak akses berbasis peran (Owner, Admin, & Kasir).

## Teknologi yang Digunakan
* **Backend:** PHP (Native)
* **Database:** MySQL / MariaDB
* **Frontend:** HTML, CSS, JavaScript

## Cara Menjalankan di Lokal (XAMPP)
1. Clone atau download repository ini ke dalam folder `C:\xampp\htdocs\coreretail`.
2. Nyalakan **Apache** dan **MySQL** di XAMPP Control Panel.
3. Import file `database/schema.sql` ke phpMyAdmin.
4. Sesuaikan konfigurasi database di file `config/database.php`.
5. Buka browser dan akses `http://localhost/coreretail/login.php`.
