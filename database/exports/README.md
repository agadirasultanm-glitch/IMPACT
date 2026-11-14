# Dokumentasi Database IMPACT Masjid

Dokumentasi implementasi database MySQL, model Eloquent, migration, seeder, dan panduan import untuk Sistem Informasi Manajemen Masjid (**IMPACT**).

---

## 1. Deskripsi Database

- **DBMS**: MySQL 8.4.3 (Laragon MySQL Server)
- **Nama Database**: `impact_masjid`
- **Karakter Set & Collation**: `utf8mb4` / `utf8mb4_unicode_ci`
- **Framework**: Laravel 13.42.0 (PHP 8.5.0)

Database ini dirancang untuk mengelola seluruh aspek operasional masjid secara terpadu, mencakup manajemen keuangan (infaq, kas, laporan berkala), kegiatan jamaah, jadwal penugasan ibadah, inventarisasi aset, peminjaman barang, serta rekam log aktivitas sistem.

---

## 2. Daftar 14 Tabel Berdasarkan ERD

| No | Nama Tabel | Deskripsi |
|---|---|---|
| 1 | `users` | Akun pengguna sistem (Admin & Jamaah) terintegrasi auth Laravel |
| 2 | `kategori_keuangan` | Master kategori kas (pemasukan & pengeluaran) |
| 3 | `transaksi_keuangan` | Pencatatan transaksi arus kas masuk dan keluar |
| 4 | `infaq` | Transaksi penerimaan infaq/sedekah jamaah (cash & digital) |
| 5 | `publikasi_laporan_keuangan` | Rekapitulasi laporan keuangan bulanan/berkala yang dipublikasikan |
| 6 | `kegiatan` | Agenda kegiatan, kajian, dan program masjid |
| 7 | `petugas` | Data asatidz, imam, khatib, dan muazin |
| 8 | `jadwal_petugas` | Jadwal penugasan imam, muazin, dan khatib pada waktu salat |
| 9 | `pengumuman` | Informasi siaran dan warta masjid untuk jamaah |
| 10 | `log_aktivitas` | Audit trail rekam aktivitas sistem |
| 11 | `pengaturan_masjid` | Profil masjid, koordinat GPS, dan zona waktu |
| 12 | `inventaris` | Master data aset fisik dan ketersediaan barang masjid |
| 13 | `peminjaman` | Pengajuan dan transaksi peminjaman barang oleh jamaah |
| 14 | `detail_peminjaman` | Pivot relasi barang yang dipinjam beserta jumlah & status kondisi |

---

## 3. Relasi Antar Tabel (Relational Map)

- **`users` -> `infaq`**: 1 to Many (`infaq.user_id` -> `users.id`)
- **`users` -> `transaksi_keuangan`**: 1 to Many (`transaksi_keuangan.created_by` -> `users.id`)
- **`users` -> `kegiatan`**: 1 to Many (`kegiatan.user_id` -> `users.id`)
- **`users` -> `publikasi_laporan_keuangan`**: 1 to Many (`publikasi_laporan_keuangan.user_id` -> `users.id`)
- **`users` -> `pengumuman`**: 1 to Many (`pengumuman.user_id` -> `users.id`)
- **`users` -> `log_aktivitas`**: 1 to Many (`log_aktivitas.user_id` -> `users.id`)
- **`users` -> `peminjaman` (Peminjam)**: 1 to Many (`peminjaman.user_id` -> `users.id`)
- **`users` -> `peminjaman` (Admin Approval)**: 1 to Many (`peminjaman.admin_id` -> `users.id`)
- **`users` -> `peminjaman` (Petugas Penyerahan)**: 1 to Many (`peminjaman.diserahkan_oleh` -> `users.id`)
- **`kategori_keuangan` -> `transaksi_keuangan`**: 1 to Many (`transaksi_keuangan.kategori_id` -> `kategori_keuangan.id`)
- **`kegiatan` -> `transaksi_keuangan`**: 1 to Many (`transaksi_keuangan.kegiatan_id` -> `kegiatan.id`)
- **`transaksi_keuangan` <-> `infaq`**: 1 to 1 (`infaq.transaksi_id` -> `transaksi_keuangan.id` UNIQUE)
- **`petugas` -> `jadwal_petugas`**: 1 to Many (`jadwal_petugas.petugas_id` -> `petugas.id`)
- **`peminjaman` -> `detail_peminjaman`**: 1 to Many (`detail_peminjaman.peminjaman_id` -> `peminjaman.id`)
- **`inventaris` -> `detail_peminjaman`**: 1 to Many (`detail_peminjaman.inventaris_id` -> `inventaris.id`)
- **Unique Constraint Pivot**: `UNIQUE(peminjaman_id, inventaris_id)`

---

## 4. Cara Membuat Database & Konfigurasi .env

1. Buka MySQL Server (Laragon atau MySQL CLI / phpMyAdmin).
2. Buat database:
   ```sql
   CREATE DATABASE impact_masjid CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Salin file environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Sesuaikan konfigurasi pada file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=impact_masjid
   DB_USERNAME=root
   DB_PASSWORD=
   ```

---

## 5. Cara Menjalankan Migration & Seeder

Jalankan perintah berikut di terminal root project:

```bash
# Menjalankan migration seluruh tabel
php artisan migrate

# Menjalankan seeder master data awal
php artisan db:seed
```

> **Catatan Penting**: Sesuai SOP keamanan data, **DILARANG** menjalankan `migrate:fresh` atau `db:wipe` pada environment production/shared agar data existing tidak hilang.

---

## 6. Cara Import SQL Melalui phpMyAdmin

Jika ingin mengimpor database langsung dari file export:

1. Buka browser dan akses **phpMyAdmin** (biasanya di `http://localhost/phpmyadmin` pada Laragon).
2. Klik tab **Databases / Basis Data**, buat basis data baru bernama `impact_masjid` dengan collation `utf8mb4_unicode_ci`.
3. Pilih database `impact_masjid` di bilah samping kiri.
4. Klik tab **Import**.
5. Klik **Choose File / Telusuri File**, lalu pilih:
   `database/exports/impact_masjid.sql`
6. Pastikan opsi Format adalah **SQL**, lalu klik tombol **Import** di bagian bawah.
7. Tunggu hingga muncul notifikasi sukses berwarna hijau.

---

## 7. Informasi Akun Pengujian (Seeder)

Data akun awal dibuat secara otomatis melalui `DatabaseSeeder.php` menggunakan password yang di-hash dengan standar aman bcrypt (`Hash::make`):

| Role | Nama | Email | Password Dummy | Keterangan |
|---|---|---|---|---|
| **Admin** | Administrator Masjid | `admin@impact.local` | `Admin123!` | Akses penuh manajemen masjid |
| **Jamaah** | Ahmad Fauzi | `ahmad.fauzi@impact.local` | `Jamaah123!` | Akun jamaah pengajuan peminjaman & infaq |
| **Jamaah** | Siti Nurhaliza | `siti.nurhaliza@impact.local` | `Jamaah123!` | Akun jamaah |

---

*File export database: `database/exports/impact_masjid.sql`*
