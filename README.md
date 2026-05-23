# Point of Sale (POS) & Inventory Management System

Aplikasi Point of Sale (POS) dan sistem manajemen inventaris yang komprehensif, dibangun dengan menggunakan Laravel 8, Tailwind CSS, Livewire, dan Alpine.js. Aplikasi ini dirancang untuk memudahkan operasional ritel, mulai dari pencatatan barang masuk dari *supplier*, barang keluar melalui kasir, pencatatan biaya operasional, hingga pelaporan keuangan.

---

## 📷 Preview Aplikasi

| Halaman Login | Dashboard Admin |
| :---: | :---: |
| ![Halaman Login](https://drive.google.com/file/d/1aA9dPbVU3eDxFku4CPsi1QsJWYFeemKx/view?usp=sharing) | ![Dashboard Admin](https://drive.google.com/file/d/1115aroYrcFJoe2E6uChsCj5ABTvH7RRs/view?usp=sharing) |
| *Antarmuka login aplikasi.* | *Ringkasan statistik pendapatan dan data master.* |

---

## ✨ Fitur Utama

Aplikasi ini memiliki 2 level akses (*role*): **Admin** dan **Kasir**, dengan pembagian fitur sebagai berikut:

### 👨‍💼 Admin (Hak Akses Penuh)
- **Dashboard Interaktif**: Ringkasan total pendapatan, jumlah member, produk, dan supplier.
- **Manajemen Produk & Kategori**: Kelola data produk lengkap dengan fitur cetak barcode terintegrasi (`milon/barcode`).
- **Manajemen Member**: Kelola pelanggan toko dan cetak kartu member fisik.
- **Manajemen Supplier**: Pendataan vendor penyuplai barang.
- **Pembelian (Barang Masuk)**: Catat transaksi pembelian barang dari supplier (otomatis menambah stok).
- **Pengeluaran**: Catat biaya operasional toko harian.
- **Laporan Keuangan**: Laporan otomatis laba/rugi berdasarkan rentang tanggal, bisa di-*export* ke PDF (`barryvdh/laravel-dompdf`).
- **Pengaturan Toko**: Konfigurasi identitas toko (nama, alamat, logo) dan pengaturan default diskon/tipe nota.
- **Manajemen Pengguna**: Kelola akun untuk kasir dan admin lainnya.

### 👩‍💻 Kasir
- **Transaksi Penjualan (POS)**: Antarmuka kasir interaktif untuk melayani pelanggan.
- **Kalkulasi Otomatis**: Menghitung total harga, potongan diskon member, dan uang kembalian secara *real-time*.
- **Cetak Struk/Nota**: Mendukung pencetakan nota setelah transaksi berhasil.

---

## 🛠️ Teknologi yang Digunakan

- **Backend**: [Laravel 8.x](https://laravel.com/) (PHP 7.3 / 8.0)
- **Frontend**: Blade Templating, [Tailwind CSS v2](https://tailwindcss.com/), [Alpine.js](https://alpinejs.dev/)
- **Livewire**: Untuk komponen UI reaktif tanpa perlu banyak menulis JavaScript kustom.
- **Autentikasi**: Laravel Jetstream
- **DataTables**: `yajra/laravel-datatables-oracle` (Render tabel data ribuan baris dengan sangat cepat via *server-side*).

---

## 🚀 Panduan Instalasi (Local Development)

Ikuti langkah-langkah di bawah ini untuk menjalankan proyek ini di mesin lokal Anda:

### Persyaratan Sistem
- PHP >= 7.3 (Disarankan PHP 8.0)
- Composer
- Node.js & NPM
- MySQL atau MariaDB

### Langkah Instalasi

1. **Clone repositori ini** (jika menggunakan git):
   ```bash
   git clone <url-repo-anda>
   cd Mexico
   ```

2. **Install dependensi PHP via Composer**:
   ```bash
   composer install
   ```

3. **Install dependensi Node.js dan compile aset frontend**:
   ```bash
   npm install
   npm run dev
   ```

4. **Siapkan file Environment**:
   Duplikat file `.env.example` dan ubah namanya menjadi `.env`.
   ```bash
   cp .env.example .env
   ```

5. **Generate Application Key**:
   ```bash
   php artisan key:generate
   ```

6. **Konfigurasi Database**:
   Buka file `.env` dan atur kredensial database Anda:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nama_database_anda
   DB_USERNAME=username_db_anda
   DB_PASSWORD=password_db_anda
   ```

7. **Migrasi Database & Seeding**:
   Jalankan perintah ini untuk membuat tabel-tabel yang dibutuhkan dan mengisi data awal (seperti akun default admin/kasir):
   ```bash
   php artisan migrate --seed
   ```

8. **Link Storage** (Untuk gambar dan dokumen):
   ```bash
   php artisan storage:link
   ```

9. **Jalankan Aplikasi**:
   ```bash
   php artisan serve
   ```

Aplikasi sekarang bisa diakses melalui browser di `http://localhost:8000`.

---

## 📄 Lisensi

Proyek ini adalah *open-source* dan dilisensikan di bawah [MIT License](https://opensource.org/licenses/MIT).
