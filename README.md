# Matcha and Me

Aplikasi pemesanan minuman matcha berbasis **Laravel 12 + Blade + Tailwind CSS v4**.
Konsumen bisa memesan lewat katalog dengan pilihan varian, tingkat gula, dan pengiriman berbasis jarak.
Admin mengelola menu, stok, pesanan, pembayaran tunai, pengeluaran, serta laporan penjualan dan laba.

README ini ditujukan untuk menjalankan aplikasi **secara lokal tanpa Docker** dan sudah disesuaikan dengan versi terbaru.

---

## Daftar isi

1. [Fitur](#1-fitur)
2. [Teknologi dan prasyarat](#2-teknologi-dan-prasyarat)
3. [Setup dari nol](#3-setup-dari-nol)
4. [Konfigurasi environment](#4-konfigurasi-environment)
5. [Data demo dan akun](#5-data-demo-dan-akun)
6. [Update untuk teman yang sudah punya clone](#6-update-untuk-teman-yang-sudah-punya-clone)
7. [Reset data demo](#7-reset-data-demo)
8. [Alur demo untuk dosen](#8-alur-demo-untuk-dosen)
9. [Testing](#9-testing)
10. [Troubleshooting](#10-troubleshooting)
11. [Struktur proyek](#11-struktur-proyek)

---

## 1. Fitur

### Konsumen

- Landing page, beranda, dan katalog 14 menu dengan filter kategori.
- Detail produk: pilih ukuran (S/M/L), tingkat gula, catatan, dan jumlah.
- Keranjang berbasis session: tambah, ubah jumlah, hapus.
- Checkout sebagai tamu atau akun, dengan dua pilihan:
  - **Diantar** — peta Leaflet, validasi area Bangkalan, ongkir dihitung dari jarak rute.
  - **Ambil sendiri** — tanpa ongkir.
- Metode pembayaran:
  - **Tunai** — dikonfirmasi manual oleh admin.
  - **QRIS** dan **Transfer Bank** — Midtrans Snap sandbox.
- Halaman pembayaran, pengecekan status otomatis, dan webhook Midtrans.
- Riwayat pesanan dengan status pesanan, status pengantaran, dan status pembayaran.
- Gambar menu asli dipakai di katalog, keranjang, checkout, pembayaran, detail pesanan, dan riwayat.

### Admin

- Dashboard: omzet hari ini, pesanan hari ini, perlu diproses, pesanan selesai, dan peringatan stok.
- Kelola produk: nama, harga jual, HPP, gambar, kategori, varian, dan stok per varian.
- Pantau stok dengan status aman/menipis/habis.
- Kelola pesanan: filter status, pencarian, ubah status, tandai lunas, dan ubah status pengantaran.
- Pencatatan pengeluaran per kategori.
- Laporan penjualan harian, mingguan, dan bulanan: omzet, transaksi, item terjual, grafik per jam, dan menu terlaris.
- Laporan laba: laba kotor, laba bersih, margin, HPP per produk, dan biaya operasional.

---

## 2. Teknologi dan prasyarat

| Bagian | Teknologi |
|---|---|
| Backend | PHP 8.2+, Laravel 12 |
| Tampilan | Blade, Tailwind CSS v4, Bootstrap Icons (CDN) |
| Frontend | Vite 7, Node.js 20.19+ / 22.12+ |
| Database | MySQL 8 / MariaDB |
| Peta & ongkir | Leaflet + OpenStreetMap + OpenRouteService (ORS) |
| Pembayaran | Midtrans Snap (`midtrans/midtrans-php`) |
| Testing | PHPUnit 11 lewat `php artisan test` |

Cek versi yang terpasang:

```bash
git --version
php -v
composer -V
node -v
npm -v
mysql --version
```

Ekstensi PHP yang perlu aktif: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `ctype`, `json`, `tokenizer`, `xml`, `curl`, `zip`, dan `gd` (disarankan).

---

## 3. Setup dari nol

Semua perintah dijalankan dari folder `laravel-matcha`.

### 3.1 Clone repository

```bash
git clone https://github.com/pploke/laravel-matcha.git
cd laravel-matcha
```

> Sesuaikan path `cd` jika repository sudah di-clone ke folder lain. Cek dengan `ls` sampai muncul `artisan`, `composer.json`, dan `README.md`.

### 3.2 Install dependency PHP

```bash
composer install
```

### 3.3 Buat file environment

```bash
cp .env.example .env
php artisan key:generate
```

### 3.4 Buat database MySQL

Lewat terminal MySQL:

```sql
CREATE DATABASE laravel_matcha CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Atau lewat phpMyAdmin: **New database** → nama `laravel_matcha` → **Create**.

### 3.5 Isi koneksi database di `.env`

```env
APP_NAME="Matcha and Me"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_matcha
DB_USERNAME=root
DB_PASSWORD=password_anda
```

Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` dengan MySQL lokal Anda. Untuk XAMPP, username bawaan biasanya `root` dengan password kosong.

### 3.6 Migrasi dan isi data demo

```bash
php artisan migrate:fresh --seed
```

Perintah ini **menghapus seluruh tabel lalu mengisi ulang data demo**. Jangan dijalankan pada database yang datanya ingin dipertahankan.

### 3.7 Install dan build frontend

```bash
npm install
npm run build
```

### 3.8 Jalankan aplikasi

```bash
php artisan serve
```

Buka `http://127.0.0.1:8000`.

### 3.9 Jalankan scheduler (untuk pembayaran online)

Pesanan online yang tidak dibayar akan otomatis dibatalkan dan stoknya dikembalikan oleh `orders:expire-unpaid`. Jalankan scheduler di terminal terpisah:

```bash
php artisan schedule:work
```

Ringkasan terminal yang perlu berjalan saat demo:

```bash
# Terminal 1
php artisan serve

# Terminal 2
php artisan schedule:work
```

---

## 4. Konfigurasi environment

### 4.1 Ongkir berbasis jarak (OpenRouteService)

```env
ORS_API_KEY=

SHIPPING_STORE_LABEL="Gerai Telang, Kamal, Bangkalan"
SHIPPING_STORE_LAT=-7.1292
SHIPPING_STORE_LNG=112.7235
```

- `ORS_API_KEY` bisa dikosongkan. Aplikasi tetap memakai fallback Haversine bila ORS gagal.
- Untuk jarak rute yang akurat, daftar gratis di [OpenRouteService](https://openrouteservice.org/dev/#/api-dashboard), lalu isi `ORS_API_KEY`.
- Tarif bawaan: gratis sampai 3 km, lalu **Rp2.000 per km** yang dibulatkan ke atas. Misal 10 km → `ceil(10 - 3) × Rp2.000 = Rp14.000`.
- Batas pengiriman: 25 km dan titik harus berada di area Bangkalan.
- Nilai tersebut bisa diubah lewat variabel `SHIPPING_INCLUDED_KM`, `SHIPPING_PER_KM_FEE`, `SHIPPING_MAX_DELIVERY_KM`, dan batas koordinat `SHIPPING_BBOX_*` di `.env`.

### 4.2 Midtrans (opsional)

```env
MIDTRANS_MERCHANT_ID=G123456789
MIDTRANS_CLIENT_KEY=Mid-client-xxxxxxxx
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxx
MIDTRANS_IS_PRODUCTION=false
```

- Gunakan kredensial **Sandbox** saat develop.
- Jika belum punya kredensial, pesanan **Tunai** tetap bisa dicoba. Hanya QRIS/Transfer Bank yang gagal membuat token Snap.
- Untuk webhook lokal, jalankan `ngrok http 8000` lalu daftarkan URL:
  `https://<domain-ngrok>/payments/midtrans/notification` di dashboard Midtrans.
- Update `APP_URL` ke URL ngrok bila memakai webhook atau ingin tautan gambar/redirect mengikuti domain tersebut.

---

## 5. Data demo dan akun

`migrate:fresh --seed` menghasilkan data deterministik berikut:

| Tabel | Jumlah |
|---|---:|
| `users` | 60 (1 admin, 59 konsumen) |
| `products` | 14 menu asli |
| `product_variants` | 42 (3 ukuran per menu) |
| `low_stock_alerts` | 14 |
| `orders` | 100 pesanan |
| `order_items` | 250 item |
| `payments` | 71 pembayaran Midtrans |
| `expenses` | 60 catatan pengeluaran |

Komposisi 100 pesanan:

- 65 `COMPLETED`, 15 `PROCESSING`, 10 `PENDING_PAYMENT`, 10 `CANCELLED`.
- 6 pesanan dibuat hari ini, sisanya tersebar dalam 59 hari terakhir supaya laporan harian/mingguan/bulanan tidak kosong.
- Campuran pesanan diantar dan diambil, lengkap dengan koordinat Bangkalan, jarak rute, ETA, ongkir jarak, dan status pengantaran.
- Harga jual dan HPP diisi sebagai snapshot pada tiap item pesanan agar laporan laba akurat.
- Beberapa pesanan sengaja dibatalkan setelah lunas untuk menguji alur refund.

### Akun login

| Role | Email | Password |
|---|---|---|
| Admin | `admin@matcha.com` | `admin123` |
| Konsumen | `fauzan@gmail.com` | `password123` |
| Konsumen | `vanka@gmail.com` | `password123` |
| Konsumen | `arfian@gmail.com` | `password123` |
| Konsumen | `siti@gmail.com` | `password123` |

Konsumen tambahan memakai email `pelanggan01@matcha.test` hingga `pelanggan55@matcha.test` dengan password `password123`.

### Gambar menu

Seluruh 14 foto menu tersimpan di `public/images/menu/` dan ikut ter-commit di repository. Seeder mengisi `products.image_url` dengan path seperti `images/menu/authentic-matcha-latte.jpg`. Jika path tidak ditemukan, aplikasi otomatis mencari foto berdasarkan nama produk, lalu jatuh ke ilustrasi gelas.

---

## 6. Update untuk teman yang sudah punya clone

Jika repository sudah pernah di-clone dan ingin memakai versi terbaru:

```bash
git pull origin main
composer install
npm install
php artisan migrate
npm run build
php artisan optimize:clear
```

Jika ada perubahan migrasi besar atau ingin data demo yang benar-benar bersih:

```bash
php artisan migrate:fresh --seed
npm run build
php artisan optimize:clear
```

Simpan dulu database lama bila datanya penting:

```bash
mysqldump -u root -p laravel_matcha > backup_laravel_matcha.sql
```

---

## 7. Reset data demo

Seeder bersifat **destruktif**: menghapus pesanan, item, pembayaran, produk, varian, stok, dan user lama sebelum mengisi data baru.

```bash
php artisan migrate:fresh --seed
```

Jika hanya ingin mengulang seeder tanpa mengubah struktur tabel:

```bash
php artisan db:seed
```

Setelah reset, build ulang aset frontend bila ada perubahan CSS/JS:

```bash
npm run build
```

---

## 8. Alur demo untuk dosen

1. Buka `http://127.0.0.1:8000` → landing page dengan foto menu.
2. Masuk sebagai `fauzan@gmail.com` / `password123`, buka **Katalog**, pilih menu, tentukan varian dan gula, lalu tambahkan ke keranjang.
3. Lanjut **Checkout**:
   - pilih **Ambil sendiri** untuk alur cepat, atau
   - pilih **Diantar**, klik peta untuk memilih lokasi di Bangkalan, lalu lihat jarak, ETA, dan ongkir dihitung otomatis.
4. Bayar dengan **Tunai** agar tidak bergantung Midtrans, lalu cek pesanan di **Riwayat Pesanan**.
5. Masuk sebagai `admin@matcha.com` / `admin123`, lalu tunjukkan:
   - **Dashboard** — omzet, pesanan hari ini, item dengan gambar, dan peringatan stok.
   - **Pesanan** — tandai lunas, ubah status, dan ubah status pengantaran.
   - **Produk & Menu** — gambar, kategori, HPP, varian, dan stok.
   - **Stok** — status aman/menipis/habis.
   - **Laporan Penjualan** — omzet, grafik per jam, transaksi, dan menu terjual.
   - **Produk Terlaris** — peringkat produk dengan gambar.
   - **Laporan Laba** — laba kotor, laba bersih, dan HPP per produk.
   - **Pengeluaran** — biaya operasional per kategori.

---

## 9. Testing

```bash
php artisan test
npm run build
```

Test meliputi checkout, ongkir jarak, pembayaran, stok, laporan, seeder demo, dan pemetaan gambar menu.

Untuk menjalankan satu file saja:

```bash
php artisan test tests/Feature/DemoSeederTest.php
php artisan test tests/Unit/MenuImageTest.php
```

---

## 10. Troubleshooting

| Masalah | Solusi |
|---|---|
| `SQLSTATE[HY000] [2002] Connection refused` | Pastikan MySQL aktif dan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` di `.env` sudah benar. |
| `No application encryption key has been specified` | Jalankan `php artisan key:generate`. |
| Halaman kosong / CSS tidak load | Jalankan `npm install && npm run build`, lalu `php artisan optimize:clear`. |
| Gambar menu tidak muncul | Pastikan `public/images/menu/*.jpg` ada dan `APP_URL` sesuai domain yang dibuka. |
| Ongkir selalu memakai fallback | Isi `ORS_API_KEY` atau biarkan aplikasi memakai estimasi Haversine. Cek koneksi internet. |
| Checkout peta tidak tampil | Build ulang frontend (`npm run build`) dan pastikan `public/build/manifest.json` ada. |
| Midtrans token gagal | Isi kredensial sandbox dengan benar, atau pakai metode **Tunai**. |
| Webhook Midtrans tidak masuk | Jalankan ngrok dan daftarkan `https://<domain>/payments/midtrans/notification` di dashboard Midtrans. |
| Data demo tidak berubah | Jalankan `php artisan optimize:clear`, lalu `php artisan migrate:fresh --seed`. |
| Pesanan online tidak otomatis batal | Jalankan `php artisan schedule:work` di terminal terpisah. |

---

## 11. Struktur proyek

```text
laravel-matcha/
├── app/
│   ├── Http/Controllers/          # Admin, konsumen, checkout, pembayaran
│   ├── Models/                    # Order, Product, Payment, Expense, dll.
│   ├── Services/                  # RouteDistanceService, laporan, stok, Midtrans
│   └── Support/MenuImage.php      # Resolver gambar menu terpusat
├── database/
│   ├── factories/                 # Factory untuk testing
│   ├── migrations/                # Skema database, termasuk ongkir jarak
│   └── seeders/                   # DatabaseSeeder + User/Product/Order/ExpenseSeeder
├── public/
│   ├── images/menu/               # 14 foto menu asli
│   └── build/                     # Hasil npm run build (gitignore)
├── resources/views/
│   ├── admin/                     # Dashboard, produk, stok, pesanan, laporan
│   ├── components/                # drink-image, status-badge, layout, dll.
│   ├── orders/                    # Detail dan struk pesanan
│   └── payments/                  # Halaman pembayaran
├── routes/web.php                 # Seluruh rute aplikasi
├── config/shipping.php            # Tarif, batas area, dan konfigurasi ORS
├── tests/                         # Feature & unit test
└── README.md
```

### Catatan

- Folder `public/build` dan `.env` sengaja masuk `.gitignore`; keduanya dibuat di lokal setelah setup.
- `docker-compose.yml` dan `Dockerfile` tidak termasuk panduan ini. README ini hanya membahas setup lokal dengan MySQL yang sudah terpasang.
- Data demo dibuat untuk keperluan demonstrasi. Jalankan seeder hanya di environment lokal/development.
