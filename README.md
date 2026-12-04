# Bahagia Kopi — Sistem Informasi & Pemesanan Kedai Kopi

Aplikasi web berbasis **Laravel 12** untuk mengelola katalog menu, kategori, pelanggan, pemesanan mandiri dengan simulasi pembayaran **QRIS**, serta manajemen pesanan kedai **Bahagia Kopi** dengan pembagian hak akses (**Admin** & **Barista**).

## Deskripsi Aplikasi

**Bahagia Kopi** menyediakan dua area utama:
1. **Halaman Publik (Pelanggan)**: Menampilkan menu *signature* (*Kopi Bahagia*, *Kopi Semangat*, *Bu'le / Madam*, dll.), daftar menu lengkap dengan filter kategori, informasi outlet & jam buka, serta fitur **Pemesanan Mandiri (`/order`)** lengkap dengan keranjang belanja dan pembayaran **QRIS**.
2. **Dashboard Admin & Barista (Wajib Login)**: Pengelolaan data operasional kedai secara terintegrasi dengan database melalui CRUD lengkap dan pembatasan hak akses berbasis role.

## Fitur Utama

- **Autentikasi & Role-Based Access Control (RBAC)**:
  - Login, Registrasi, Logout, proteksi rute `/admin/*` dengan middleware `auth` dan `role`, serta CSRF protection (`@csrf`).
  - **Admin (`admin`)**: Akses penuh ke Dashboard, Pesanan, Daftar Menu, Kategori, Pelanggan, dan Manajemen Pengguna.
  - **Barista (`worker`)**: Akses ke Dashboard dan pengelolaan Pesanan (termasuk verifikasi pembayaran QRIS).
- **CRUD Kategori Menu** (`categories`): Tambah, lihat, ubah, dan hapus kategori menu.
- **CRUD Daftar Menu** (`menus`): Tambah, lihat, ubah, hapus menu beserta harga, stok, status ketersediaan, label *signature*, dan filter kategori.
- **CRUD Pelanggan** (`customers`): Kelola data pelanggan beserta nomor HP, email, dan catatan preferensi.
- **CRUD Pesanan** (`orders` & `order_items`): Pencatatan pesanan multi-item dengan kalkulasi total otomatis, tipe *Dine In* / *Takeaway*, nomor meja, metode pembayaran QRIS, dan status pesanan (*Menunggu*, *Diproses*, *Selesai*, *Dibatalkan*).
- **CRUD Pengguna** (`users`): Kelola akun admin dan barista (khusus Admin).
- **Pemesanan Mandiri & QRIS Publik**: Pelanggan dapat memilih menu, mengisi data diri, memilih *Dine In* / *Takeaway*, lalu melakukan konfirmasi pembayaran QRIS.
- **Validasi Form**: Validasi input pada seluruh form tambah/ubah data, pemesanan publik, dan autentikasi.

## Teknologi yang Digunakan

- PHP 8.2+ & Laravel 12
- SQLite (default) / MySQL
- Blade Template Engine
- **Dashboard Admin**: Bootstrap 5.3 & Bootstrap Icons
- **Halaman Publik & Autentikasi**: Tailwind CSS v4 (Vite) & Bootstrap Icons

## Cara Menjalankan Aplikasi

1. Clone repository ini:
   ```bash
[   git clone https://github.com/amharrazka/bahagia-kopi.git](https://github.com/amarrazka/bahagia-kopi.git)
   cd bahagia-kopi
   ```
2. Install dependensi PHP & JavaScript:
   ```bash
   composer install
   npm install
   npm run build
   ```
3. Salin file `.env.example` menjadi `.env` dan generate application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Buat file database SQLite (jika belum ada), lalu jalankan migrasi & seeder:
   ```bash
   php artisan migrate --seed
   ```
5. Jalankan server lokal Laravel:
   ```bash
   php artisan serve
   ```
6. Buka `http://127.0.0.1:8000` di browser.
   - **Halaman Login Staff**: `http://127.0.0.1:8000/login`
   - **Akun Demo Admin**: `admin@bahagiakopi.id` / Password: `password`
   - **Akun Demo Barista**: `barista@bahagiakopi.id` / Password: `password`

## Anggota Kelompok

- **Aditya Elfian Susanto** — `10124014`
- **Amhar Razka Ariyanto** — `10124011`
