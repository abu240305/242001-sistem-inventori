# Sistem Manajemen Inventori (Laravel 13)

Aplikasi web **Sistem Manajemen Inventori** berbasis Laravel untuk pengelolaan master data inventori dan alur pengajuan permintaan barang secara berjenjang (Pengajuan → Verifikasi → Disetujui/Ditolak → Selesai).

## Fitur Utama

- **Multi-Role User (3 Role):**
  - **Admin:** Mengelola master data (Kategori, Supplier, Barang + upload foto), menyelesaikan penyerahan barang, memulihkan arsip soft-delete, dan mengunduh laporan PDF.
  - **Manajer:** Memverifikasi pengajuan barang, menyetujui/menolak permintaan dengan catatan, serta melihat dan mengunduh laporan PDF.
  - **Staff:** Melihat katalog barang, mengajukan permintaan multi-barang beserta berkas pendukung, dan memantau status pengajuan miliknya.
- **Alur Transaksi Berjenjang:** `diajukan` → `diverifikasi` → `disetujui` / `ditolak` → `selesai` (pengurangan stok dilakukan secara atomik menggunakan `DB::transaction()` dan `lockForUpdate()`).
- **Basis Data Relasional (6 Tabel):** `users`, `kategoris`, `suppliers`, `barangs`, `permintaans` (*Soft Deletes*), dan `detail_permintaans` (pivot *Many-to-Many*).
- **Keamanan & Clean Code:** Laravel Breeze, `RoleMiddleware`, `PermintaanPolicy` (proteksi IDOR pada detail & unduhan berkas), Form Request Validation, `PermintaanService`, Blade Components, dan Eager Loading (`with()`).
- **Pelaporan PDF:** Rekapitulasi transaksi dengan filter rentang tanggal dan status, dapat diunduh sebagai PDF melalui `barryvdh/laravel-dompdf`.

## Panduan Instalasi (Fresh Installation)

1. **Clone repositori & masuk ke direktori proyek:**
   ```bash
   git clone <url-repositori>
   cd sistem-inventori
   ```

2. **Install dependensi PHP & Node.js:**
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Salin konfigurasi environment & buat application key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Atur koneksi database di `.env`** (sesuaikan `DB_CONNECTION`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).

5. **Jalankan migrasi, seeder, dan storage link:**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

6. **Jalankan server lokal:**
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` di browser.

## Akun Login Pengujian (Hasil Seeder)

Semua akun pengujian menggunakan password: **`password`**

| Role | Email | Password | Hak Akses Utama |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@inventori.test` | `password` | Master Data, Serah Terima Barang, Restore Arsip, Laporan PDF |
| **Manajer** | `manajer@inventori.test` | `password` | Verifikasi, Persetujuan/Penolakan Permintaan, Laporan PDF |
| **Staff 1** | `staff@inventori.test` | `password` | Katalog Barang, Ajukan & Pantau Permintaan Milik Sendiri |
| **Staff 2** | `staff2@inventori.test` | `password` | Pengujian isolasi kepemilikan data (Policy/IDOR) antar Staff |

## Struktur Database (6 Tabel)

- `users` — akun pengguna dan kolom `role` (`admin`, `manajer`, `staff`)
- `kategoris` — kategori barang (*One-to-Many* ke `barangs`)
- `suppliers` — data pemasok barang (*One-to-Many* ke `barangs`)
- `barangs` — stok barang, satuan, dan path foto (`public` disk)
- `permintaans` — header transaksi pengajuan, status berjenjang, audit approver, berkas (`local` disk), dan `deleted_at` (*Soft Deletes*)
- `detail_permintaans` — tabel pivot *Many-to-Many* antara `permintaans` dan `barangs` beserta `jumlah`
