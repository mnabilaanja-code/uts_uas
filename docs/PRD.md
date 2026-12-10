# Product Requirements Document (PRD)

**Nama Proyek:** Sistem Limbah Organik (Botol & Kaleng)  
**Arsitektur:** Laravel 12 Monolit (Blade + Tailwind CSS v4 + Vite + Vanilla JS) tanpa Breeze/Jetstream

---

## 1. Latar Belakang & Tujuan

Sistem ini dibangun untuk mengelola penyetoran limbah **Botol** dan **Kaleng** dari peserta secara terstruktur, transparan, dan terukur. Peserta menyetor limbah dan memperoleh poin setelah diverifikasi oleh admin, lalu dapat menukarkan poin tersebut menjadi nominal Rupiah.

## 2. Pengguna & Hak Akses

| Role | Deskripsi | Hak Akses Utama |
| :--- | :--- | :--- |
| **Peserta** (`peserta`) | Pengguna umum yang mendaftar secara mandiri melalui halaman Register atau akun seeder | Menginput setoran Botol/Kaleng, melihat riwayat setoran pribadi, memantau chart & saldo poin, mengajukan penukaran poin ke Rupiah |
| **Admin** (`admin`) | Pengelola sistem yang dibuat melalui Seeder | Melihat dashboard statistik & filter riwayat, memeriksa antrean setoran pending, menentukan Grade (A–D) dan data aktual, menyetujui/menolak setoran, serta memproses pencairan/penolakan penukaran poin |

## 3. Ruang Lingkup Fitur

### 3.1 Autentikasi Manual & Proteksi Rute
- Register publik dikhususkan hanya untuk role `peserta` (`AuthController::register`).
- Login & Logout manual menggunakan facade `Auth` (`Auth::attempt()`, `Auth::login()`, `Auth::logout()`) dan regenerasi/invalidasi sesi.
- Proteksi rute `/admin/*` dan `/peserta/*` melalui `RoleMiddleware`.
- Validasi seluruh request dipisahkan ke dalam class `FormRequest` di `app/Http/Requests/`.

### 3.2 Modul Peserta — Setoran & Riwayat
- Form input setoran dinamis menggunakan Vanilla JS:
  - Memilih **Botol** menampilkan input **Jumlah (pcs)**.
  - Memilih **Kaleng** menampilkan input **Estimasi Berat (gram)**.
- Setoran baru otomatis berstatus `pending` dengan `points_earned = 0`.
- Halaman Riwayat Setoran (`/peserta/submissions`) terisolasi ketat hanya menampilkan data milik peserta yang sedang login.

### 3.3 Modul Admin — Verifikasi & Grading
- Halaman daftar setoran masuk berstatus `pending` (`/admin/submissions/pending`) dengan filter jenis limbah.
- Halaman detail setoran (`/admin/submissions/{submission}`) untuk menetapkan Grade (`A`, `B`, `C`, atau `D`) dan menyesuaikan jumlah botol aktual (`pcs`) atau berat kaleng aktual (`gram`).
- Kalkulasi poin otomatis melalui `PointCalculatorService` dan penambahan saldo peserta secara atomik menggunakan `DB::transaction()` saat disetujui (`approved`).
- Penolakan setoran (`rejected`) menjaga `points_earned = 0` dan saldo peserta tidak berubah.

### 3.4 Modul Penukaran Poin Peserta & Admin
- Halaman penukaran poin peserta (`/peserta/redemptions`) dengan minimal penukaran `10 poin`, kelipatan `10`, dan kalkulasi otomatis ke Rupiah (`10 poin = Rp 1.000`).
- Saldo peserta langsung terpotong saat pengajuan dibuat.
- Halaman kelola penukaran poin admin (`/admin/redemptions`) untuk menyetujui pencairan (`completed`) atau menolak pengajuan (`rejected`) yang otomatis mengembalikan (refund) poin ke saldo peserta dalam `DB::transaction()`.

### 3.5 Antarmuka & Dashboard Analitik
- Layout terpisah antara `layouts/admin.blade.php` dan `layouts/peserta.blade.php` dengan palet warna burgundi dan notifikasi flash sukses/error (`partials/flash-messages.blade.php`).
- Dashboard Admin menampilkan 4 kartu ringkasan (Total Peserta Terdaftar, Total Berat Kaleng terkumpul, Total Botol terkumpul, Pengajuan Masih Pending), chart analitik SVG, dan tabel riwayat dengan filter status (`pending`, `approved`, `rejected`).
