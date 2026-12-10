# Panduan Instalasi & Menjalankan Proyek

Dokumen ini menjelaskan langkah-langkah instalasi **Sistem Limbah Organik (Botol & Kaleng)** berbasis **Laravel 12 Monolit** tanpa Breeze/Jetstream.

## 1. Prasyarat Sistem

- **PHP** `^8.2` (ekstensi `pdo_sqlite` / `pdo_mysql`, `openssl`, `mbstring`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `zip`)
- **Composer** `2.x`
- **Node.js & npm** (untuk kompilasi aset Tailwind CSS v4 melalui Vite)
- **Database**: SQLite (default siap pakai di `database/database.sqlite`) atau MySQL

## 2. Langkah Instalasi Lokal

1. **Masuk ke direktori proyek dan instal dependensi PHP & JavaScript**
   ```bash
   composer install
   npm install
   ```

2. **Siapkan berkas konfigurasi `.env` dan Application Key**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
   > Proyek secara default menggunakan `DB_CONNECTION=sqlite`. Pastikan file `database/database.sqlite` tersedia (atau buat file kosong jika belum ada). Jika menggunakan MySQL, sesuaikan `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`.

3. **Jalankan migrasi database dan seeder akun awal**
   ```bash
   php artisan migrate --seed
   ```
   Perintah ini akan mengeksekusi seluruh migrasi (termasuk tabel `users`, `waste_submissions`, `point_redemptions`) serta `DatabaseSeeder` (`UserSeeder`) yang membuat akun awal secara idempoten.

4. **Kompilasi aset Tailwind CSS**
   ```bash
   npm run build
   ```
   Untuk mode pengembangan dengan hot-reload Vite:
   ```bash
   npm run dev
   ```

5. **Jalankan server aplikasi**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui `http://127.0.0.1:8000`.

## 3. Akun Default Hasil Seeder

Setelah menjalankan `php artisan migrate --seed`, akun berikut tersedia:

| Role | Nama | Email | Kata Sandi |
| :--- | :--- | :--- | :--- |
| `admin` | Admin Pengelola | `admin@limbah.test` | `password` |
| `peserta` | Peserta Satu | `peserta@limbah.test` | `password` |
| `peserta` | Peserta Dua | `peserta2@limbah.test` | `password` |

## 4. Menjalankan Pengujian & Code Style Check

- Jalankan seluruh unit & feature test (menggunakan SQLite `:memory:` sesuai `phpunit.xml`):
  ```bash
  php artisan test
  ```
- Periksa gaya kode dengan Laravel Pint:
  ```bash
  php vendor/bin/pint --test
  ```
