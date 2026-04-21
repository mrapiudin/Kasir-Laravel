# Kasir App - Laravel 12

Aplikasi kasir berbasis Laravel untuk kebutuhan UKK, dengan 2 role utama:

- Admin: kelola produk, stok, user, dan monitor transaksi.
- Staff: proses pembelian, checkout, pelanggan member, poin, dan cetak struk PDF.

## Fitur Utama

- Login dengan username dan password.
- Role-based access (`admin` dan `staff`).
- Manajemen produk (CRUD + penyesuaian stok).
- Manajemen user (CRUD oleh admin).
- Proses pembelian (cart -> checkout -> simpan transaksi).
- Integrasi member berdasarkan nomor telepon.
- Sistem poin:
	- 1 poin member = potongan Rp 100.
	- Poin baru didapatkan sebesar 1 poin per Rp 10.000 total akhir.
- Riwayat transaksi untuk admin dan staff.
- Export/cetak struk transaksi ke PDF.

## Teknologi

- PHP 8.2+
- Laravel 12
- MySQL atau SQLite
- Vite + Tailwind CSS
- barryvdh/laravel-dompdf

## Struktur Role dan Akses

- Admin:
	- Dashboard admin
	- Kelola produk
	- Kelola stok
	- Kelola user
	- Lihat detail transaksi

- Staff:
	- Dashboard staff
	- Lihat produk
	- Buat transaksi pembelian
	- Validasi member via nomor telepon
	- Gunakan poin saat checkout
	- Cetak struk PDF

## Cara Implementasi Setelah Clone (Lengkap)

Ikuti langkah di bawah secara berurutan.

### 1) Clone repository

```bash
git clone <URL_REPOSITORY_ANDA>
cd kasir
```

### 2) Install dependency backend dan frontend

```bash
composer install
npm install
```

### 3) Siapkan environment

```bash
copy .env.example .env
php artisan key:generate
```

Jika memakai PowerShell:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

### 4) Konfigurasi database

Project ini default ke SQLite pada `.env.example`.

#### Opsi A - SQLite (paling cepat untuk local)

1. Pastikan file database ada:

```bash
type nul > database\database.sqlite
```

2. Pastikan `.env` menggunakan:

```env
DB_CONNECTION=sqlite
```

#### Opsi B - MySQL

Edit `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=
```

Lalu buat database `nama_database` di MySQL Anda.

### 5) Jalankan migrasi dan seeder

```bash
php artisan migrate --seed
```

Perintah ini akan:

- Membuat tabel users, products, customers, transactions, transaction_items, dan tabel default Laravel.
- Mengisi data awal user admin/staff, produk sample, dan customer sample.

### 6) Jalankan aplikasi

#### Opsi cepat (satu command)

```bash
composer run dev
```

Command ini menjalankan:

- PHP dev server
- Queue listener
- Laravel pail (log)
- Vite dev server

#### Opsi manual (terminal terpisah)

Terminal 1:

```bash
php artisan serve
```

Terminal 2:

```bash
npm run dev
```

### 7) Akses aplikasi

- URL: `http://127.0.0.1:8000` atau `http://localhost:8000`
- Halaman login: `/login`

## Akun Default Seeder

Gunakan akun berikut setelah `php artisan migrate --seed`:

- Admin
	- Username: `admin`
	- Password: `password`

- Staff
	- Username: `staff`
	- Password: `password`

## Data Seeder Awal

- Produk sample: 5 data.
- Customer sample: 3 data.
- User sample: 2 data (admin dan staff).

## Alur Penggunaan Singkat

### Admin

1. Login sebagai admin.
2. Kelola data produk (tambah/edit/hapus).
3. Sesuaikan stok produk.
4. Kelola user admin/staff.
5. Pantau transaksi dan lihat detail.

### Staff

1. Login sebagai staff.
2. Buat pembelian dari daftar produk yang stoknya tersedia.
3. Lanjut checkout.
4. Opsional input nomor telepon member.
5. Opsional gunakan poin member.
6. Input nominal pembayaran.
7. Simpan transaksi.
8. Lihat detail transaksi dan download PDF struk.

## Struktur Data Inti

- users
	- role: `admin` atau `staff`
- products
	- sku unik, stok, harga
- customers
	- phone unik, points
- transactions
	- relasi ke user dan customer
	- menyimpan subtotal, diskon poin, grand total, pembayaran, poin didapat
- transaction_items
	- detail item per transaksi

## Perintah Penting

```bash
# jalankan migrasi ulang + seed ulang (hapus data lama)
php artisan migrate:fresh --seed

# bersihkan cache config/route/view
php artisan optimize:clear

# build asset production
npm run build
```

## Testing dan Quality

```bash
# jalankan unit/feature test
php artisan test

# format code (Laravel Pint)
./vendor/bin/pint
```

Untuk Windows CMD:

```bash
vendor\bin\pint.bat
```

## Troubleshooting

### 1) Error APP_KEY not set

```bash
php artisan key:generate
```

### 2) Vite manifest not found

Pastikan frontend jalan:

```bash
npm run dev
```

Atau build untuk production:

```bash
npm run build
```

### 3) SQLSTATE / database error

- Cek koneksi database di `.env`.
- Pastikan database sudah dibuat (jika MySQL).
- Jalankan ulang:

```bash
php artisan migrate --seed
```

### 4) Session/cache table belum ada

Project memakai session dan cache berbasis database. Pastikan migrasi sudah dijalankan.

### 5) Login gagal setelah seed

- Pastikan perintah seeder sukses.
- Coba reset data:

```bash
php artisan migrate:fresh --seed
```

## Deployment Ringkas (Production)

1. Set `.env` production (`APP_ENV=production`, `APP_DEBUG=false`, DB production).
2. Install dependency tanpa dev package:

```bash
composer install --no-dev --optimize-autoloader
```

3. Build asset production:

```bash
npm install
npm run build
```

4. Jalankan cache optimize:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

5. Atur web server document root ke folder `public`.

## Catatan Pengembangan

- Gunakan branch terpisah untuk fitur baru.
- Jalankan `php artisan test` sebelum merge.
- Jalankan formatter (`pint`) agar style code konsisten.

---

Jika Anda ingin, dokumentasi ini bisa saya lanjutkan lagi dengan:

- Diagram ERD database.
- API/endpoint list per route.
- SOP demo presentasi UKK langkah per langkah.
