# 📚 Kala & Kata - Sistem Inventaris Buku

**"Kala & Kata"** adalah aplikasi berbasis web yang dikembangkan menggunakan **Laravel** untuk mengelola data buku, kategori, stok barang masuk/keluar, serta hak akses pengguna secara terstruktur.

---

## ✨ Fitur Utama
* 📊 **Dashboard Statistik:** Menampilkan total koleksi buku, akumulasi stok, jumlah buku dengan stok menipis (`<= 5`), serta total barang masuk dan keluar.
* 📖 **CRUD Koleksi Buku:** Menambahkan, melihat, mengubah, dan menghapus data buku lengkap dengan validasi server-side.
* 🗂️ **Relasi Kategori:** Setiap buku terhubung ke tabel `categories` (relasi *One-to-Many*).
* 🔍 **Pencarian, Filter, Sorting & Pagination:** Cari buku berdasarkan judul/penulis, filter berdasarkan kategori, urutkan berdasarkan judul/harga/stok, dan pagination yang mempertahankan query string.
* 📦 **Transaksi Barang Masuk & Keluar (`stock_movements`):** Mencatat riwayat stok masuk (`IN`) dan keluar (`OUT`) menggunakan `DB::transaction` dan `lockForUpdate()` agar stok konsisten dan tidak pernah negatif. Buku yang sudah memiliki histori transaksi tidak dapat dihapus.
* 👤 **Autentikasi & Hak Akses Role (`admin` / `staff`):**
  * **Admin:** Mengelola katalog buku (tambah, edit, hapus) dan mencatat transaksi stok.
  * **Staff:** Melihat katalog buku serta mencatat transaksi barang masuk dan keluar.

---

## 🏗️ Arsitektur MVC Project
* **Routes (`routes/web.php`):** Mengarahkan request HTTP ke controller terkait dengan proteksi middleware `auth` dan `EnsureAdmin`.
* **Controllers (`app/Http/Controllers/`):**
  * `AuthController` — Menangani login, logout, dan regenerasi session.
  * `BookController` — Menangani CRUD buku, search/filter/sorting, statistik dashboard, dan validasi input.
  * `StockMovementController` — Menangani transaksi barang masuk/keluar beserta riwayatnya.
* **Models (`app/Models/`):** `Book`, `Category`, `StockMovement`, dan `User` dengan relasi Eloquent (`belongsTo`, `hasMany`).
* **Views (`resources/views/`):** Template Blade menggunakan master layout `layouts/app.blade.php` dengan CSRF protection (`@csrf`), output escaping (`{{ ... }}`), dan pesan validasi (`@error`).

---

## 🛠️ Teknologi yang Digunakan
* **PHP 8.2+** & **Laravel 12**
* **MySQL** (Database via phpMyAdmin / XAMPP)
* **Blade Template Engine**
* **Git & GitHub**

---

## 🚀 Cara Instalasi & Menjalankan Proyek

1. **Clone repositori ini:**
   ```bash
   git clone https://github.com/fajrina58/project-sistem-inventaris.git
   cd project-sistem-inventaris
   ```

2. **Install dependency PHP:**
   ```bash
   composer install
   ```

3. **Salin file environment & generate application key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi database di `.env`:**
   Pastikan MySQL di XAMPP aktif, buat database bernama `inventaris_buku` di phpMyAdmin, lalu sesuaikan pengaturan di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=inventaris_buku
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Jalankan migrasi & seeder:**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Jalankan server lokal Laravel:**
   ```bash
   php artisan serve
   ```
   Buka di browser melalui `http://127.0.0.1:8000` (atau gunakan `--port=8080` jika port `8000` sedang dipakai).

---

## 🔑 Akun Demo
| Role  | Email                  | Password   | Hak Akses                                      |
| ----- | ---------------------- | ---------- | ---------------------------------------------- |
| Admin | `admin@kalakata.test`  | `password` | Kelola buku (CRUD) & catat transaksi stok      |
| Staff | `staff@kalakata.test`  | `password` | Lihat katalog buku & catat transaksi stok      |
