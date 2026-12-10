# Aturan Bisnis Sistem

Dokumen ini merangkum seluruh aturan bisnis yang ditegakkan oleh sistem pada lapisan Validasi (`FormRequest`), Service (`PointCalculatorService`), Middleware (`RoleMiddleware`), dan Controller.

---

## 1. Autentikasi & Hak Akses

1. **Registrasi Eksklusif Peserta:** Setiap pendaftaran baru melalui `POST /register` selalu ditetapkan sebagai `role = 'peserta'` di sisi server. Input `role` dari klien diabaikan.
2. **Isolasi Rute Berbasis Role:**
   - Rute `/peserta/*` hanya dapat diakses oleh user terautentikasi dengan `role = 'peserta'`.
   - Rute `/admin/*` hanya dapat diakses oleh user terautentikasi dengan `role = 'admin'`.
   - Permintaan dari pengguna yang belum login diarahkan ke `/login`; role yang tidak sesuai mendapat respons `403 Forbidden`.
3. **Isolasi Data Peserta:** Halaman riwayat setoran dan riwayat penukaran poin peserta selalu di-scope ke `Auth::user()`. Peserta A tidak dapat melihat data milik Peserta B.

---

## 2. Pengajuan & Verifikasi Setoran Limbah

1. **Input Dinamis Berdasarkan Jenis Limbah:**
   - **Botol (`botol`):** wajib mengisi `quantity` (bilangan bulat minimal `1 pcs`). Kolom berat (`weight_grams`, `weight_kg`) disimpan sebagai `null`.
   - **Kaleng (`kaleng`):** wajib mengisi `weight_grams` (bilangan bulat minimal `1 gram`, dikonversi pula ke `weight_kg`). Kolom `quantity` disimpan sebagai `null`.
2. **Status Awal Setoran:** Setoran baru dari peserta wajib berstatus `pending` dan `points_earned = 0` di sisi server.
3. **Grading & Penyesuaian Aktual oleh Admin:**
   - Hanya setoran berstatus `pending` yang dapat diberi Grade (`A`, `B`, `C`, atau `D`) dan disesuaikan ukuran aktualnya (`actual_quantity` untuk Botol, `actual_weight_grams` untuk Kaleng).
   - Setoran harus sudah memiliki Grade (`A`–`D`) sebelum dapat disetujui (`approved`).
4. **Perhitungan Poin Otomatis (`PointCalculatorService`):**
   - **Tarif dasar:**
     - **Botol:** `10 poin` per `1 pcs` (menggunakan `actual_quantity ?? quantity`).
     - **Kaleng:** `50 poin` per `500 gram` (menggunakan `actual_weight_grams ?? weight_grams`).
   - **Pengali Grade:**
     - **Grade A:** `1.0` (100%)
     - **Grade B:** `0.8` (80%)
     - **Grade C:** `0.6` (60%)
     - **Grade D:** `0.4` (40%)
   - **Rumus:** `round(poin_dasar * pengali_grade)`.
5. **Integritas Transaksi Persetujuan & Penolakan (`DB::transaction()`):**
   - **Saat Disetujui (`approved`):** Baris setoran dan baris saldo peserta dikunci (`lockForUpdate()`). Status berubah menjadi `approved`, `points_earned` diisi hasil perhitungan otomatis, dan `users.points_balance` bertambah sejumlah `points_earned` secara atomik.
   - **Saat Ditolak (`rejected`):** Status berubah menjadi `rejected`, `points_earned` dipastikan tetap `0`, dan `users.points_balance` tidak berubah.
   - Setoran yang sudah berstatus `approved` atau `rejected` tidak dapat diverifikasi atau dinilai ulang.

---

## 3. Penukaran Poin ke Rupiah

1. **Syarat Penukaran:**
   - Minimal penukaran adalah **`10 poin`**.
   - Jumlah poin yang ditukar wajib merupakan **kelipatan `10`** (`10`, `20`, `30`, dst.).
   - Nilai tukar tetap: **`10 poin = Rp 1.000`** (`rupiah_amount = (points_used / 10) * 1000`).
2. **Pemotongan Saldo Saat Pengajuan:**
   - Di dalam `DB::transaction()` dengan `lockForUpdate()`, sistem memeriksa `points_balance >= points_used`.
   - Jika mencukupi, `points_balance` langsung dikurangi (`decrement`) saat pengajuan dibuat dengan status awal `pending`. Jika tidak mencukupi, pengajuan ditolak dan saldo tidak berubah.
3. **Pemrosesan Admin (`completed` vs `rejected`):**
   - **Disetujui (`completed`):** Status penukaran berubah menjadi `completed` beserta `processed_by` dan `processed_at`. Saldo peserta tetap (karena sudah dipotong saat pengajuan).
   - **Ditolak (`rejected`):** Di dalam `DB::transaction()` dengan `lockForUpdate()`, status berubah menjadi `rejected` dan sistem **otomatis mengembalikan (refund) `points_used` ke `users.points_balance` peserta**.
   - Pengajuan yang sudah berstatus `completed` atau `rejected` tidak dapat diproses ulang untuk mencegah double-refund.
