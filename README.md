# Bahagia Kopi — Sistem Informasi & Manajemen Kedai Kopi

Aplikasi web berbasis **Laravel** dan **Bootstrap 5** untuk mengelola katalog menu, kategori, data pelanggan, dan pencatatan pesanan kedai **Bahagia Kopi**.

## Deskripsi Aplikasi

**Bahagia Kopi** menyediakan:
1. **Halaman Publik**: Menampilkan menu signature (*Kopi Bahagia*, *Kopi Semangat*, *Bu'le / Madam*, dll.), daftar menu lengkap dengan filter kategori & pencarian, serta informasi jam buka dan tautan lokasi Google Maps.
2. **Dashboard Staff / Admin (Wajib Login)**: Pengelolaan data operasional kedai secara terintegrasi dengan database melalui CRUD lengkap.

## Fitur Utama

- **Autentikasi Staff**: Login, Registrasi, Logout, serta proteksi rute `/admin/*` menggunakan middleware `auth` dan CSRF protection (`@csrf`).
- **CRUD Kategori Menu** (`categories`): Tambah, lihat, ubah, dan hapus kategori menu.
- **CRUD Daftar Menu** (`menus`): Tambah, lihat, ubah, hapus menu beserta harga, stok, status ketersediaan, label *signature*, filter kategori, dan pencarian.
- **CRUD Pelanggan** (`customers`): Kelola data pelanggan beserta nomor HP, email, dan catatan preferensi.
- **CRUD Pesanan** (`orders` & `order_items`): Pencatatan pesanan multi-item dengan kalkulasi total otomatis, tipe *Dine In* / *Takeaway*, nomor meja, dan status pesanan (*Menunggu*, *Diproses*, *Selesai*, *Dibatalkan*).
- **Validasi Form**: Validasi input pada seluruh form tambah dan ubah data.

## Teknologi yang Digunakan

- PHP 8.2+ & Laravel 12
- SQLite (default) / MySQL
- Blade Template Engine
- Bootstrap 5.3 & Bootstrap Icons

## Cara Menjalankan Aplikasi

1. Clone repository ini:
   ```bash
   git clone <url-repository-anda>
   cd bahagia-kopi
   ```
2. Install dependensi PHP:
   ```bash
   composer install
   ```
3. Salin file `.env.example` menjadi `.env` dan generate application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Buat file database SQLite (jika belum ada) lalu jalankan migrasi & seeder:
   ```bash
   php artisan migrate --seed
   ```
5. Jalankan server lokal Laravel:
   ```bash
   php artisan serve
   ```
6. Buka `http://127.0.0.1:8000` di browser.
   - **Akun Demo Login Staff:**
     - Email: `admin@bahagiakopi.id`
     - Password: `password`

## Anggota Kelompok

- **Anggota 1:** [Nama Lengkap] — [NIM]
- **Anggota 2:** [Nama Lengkap] — [NIM]
