# Dhan Motor — Sistem Informasi & Katalog Showroom Mobil

<p align="center">
  <img src="https://img.shields.io/badge/PHP-%5E8.3-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3">
  <img src="https://img.shields.io/badge/Laravel-%5E13.8-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=black" alt="Alpine.js">
  <img src="https://img.shields.io/badge/Vite-5.x-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite">
  <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="License MIT">
</p>

**Dhan Motor** adalah aplikasi web berbasis **Laravel** untuk manajemen operasional dan katalog online showroom mobil (**Serang, Banten**). Aplikasi ini menghubungkan calon pembeli dengan showroom melalui etalase unit interaktif, simulasi kredit multi-leasing (konvensional & syariah), pengajuan minat (*leads*), serta integrasi chat WhatsApp langsung.

Di sisi internal, sistem dilengkapi panel berbasis hak akses (**Admin** dan **Pimpinan**) untuk mengelola inventaris kendaraan, data pelanggan, prospek masuk, transaksi penjualan otomatis, analitik grafik, hingga ekspor laporan ke **PDF** dan **Excel / CSV**.

---

## Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Alur Bisnis & Hak Akses](#alur-bisnis--hak-akses)
- [Tech Stack](#tech-stack)
- [Struktur Database & Model](#struktur-database--model)
- [Daftar Route Utama](#daftar-route-utama)
- [Prasyarat](#prasyarat)
- [Instalasi Lokal](#instalasi-lokal)
- [Akun Default (Seeder)](#akun-default-seeder)
- [Catatan Keamanan & Integritas Data](#catatan-keamanan--integritas-data)
- [Struktur Folder Utama](#struktur-folder-utama)
- [Perintah Berguna](#perintah-berguna)
- [Kontak & Lisensi](#kontak--lisensi)

---

## Fitur Utama

### 1. Halaman Publik (Calon Pembeli)
- **Katalog Mobil Interaktif:** Menampilkan daftar unit tersedia dan unit terjual dengan fitur pencarian berdasarkan merek, tipe, dan tahun.
- **Detail Unit & Galeri Lightbox:** Carousel dan pratinjau gambar ukuran penuh (*lightbox*) menggunakan Alpine.js.
- **Simulasi Kredit Multi-Leasing:** Perbandingan estimasi cicilan berdasarkan pilihan DP dan tenor dari provider pembiayaan:
  - **MUF** (Konvensional)
  - **OTO** (Konvensional)
  - **BSI OTO** (Syariah)
- **Form Minat Pembelian (Lead):** Calon pembeli dapat mengirim pengajuan minat langsung dari halaman detail unit.
- **Tombol WhatsApp Direct Chat:** Pesan otomatis sudah terisi nama unit dan harga kendaraan.

### 2. Panel Admin (`role:admin`)
- **Dashboard Admin:** Ringkasan total mobil, mobil tersedia, total pelanggan, total penjualan, serta aktivitas terbaru.
- **CRUD Mobil & Multi-Upload Foto:** Tambah, edit, cari, filter status/kondisi, hapus banyak foto sekaligus, serta validasi `nomor_polisi` unik.
- **Manajemen Pelanggan:** CRUD data pelanggan dengan proteksi riwayat transaksi.
- **Manajemen Lead (Prospek):**
  - Pantau pengajuan minat masuk & filter status (`baru`, `diproses`, `selesai`, `ditolak`).
  - Tombol **Hubungi via WhatsApp** (format nomor otomatis ke `62...` dan pesan tindak lanjut siap kirim).
  - Fitur **Konversi Lead ke Pelanggan** dalam satu klik (`DB::transaction`).
- **Transaksi Penjualan:**
  - Generate kode penjualan otomatis (`PJ-YYYYMMDD-XXX`).
  - Sinkronisasi otomatis status unit mobil (menjadi `terjual` saat transaksi aktif, kembali ke `tersedia` saat transaksi `batal` atau dihapus).

### 3. Dashboard Pimpinan (`role:pimpinan`)
- **Monitoring Read-Only:** Akses lihat data mobil, pelanggan, lead, dan riwayat penjualan tanpa hak ubah/hapus.
- **Analitik & Grafik Interaktif (Chart.js):**
  - Grafik batang penjualan per bulan.
  - Grafik pie distribusi status penjualan.
  - Grafik horizontal penjualan per merek mobil.
- **Filter Periode Tanggal:** Filter analitik dan laporan berdasarkan rentang tanggal awal dan akhir.
- **Ekspor Laporan:**
  - **PDF** (`barryvdh/laravel-dompdf`) — format siap cetak A4.
  - **Excel / CSV** — *streamed download* dengan UTF-8 BOM agar langsung rapi saat dibuka di Microsoft Excel.

---

## Alur Bisnis & Hak Akses

```mermaid
flowchart TD
    Guest["Pengunjung / Publik"] -->|Cari & Lihat Unit| Catalog["Katalog & Detail Mobil"]
    Guest -->|Hitung Estimasi| Sim["Simulasi Kredit (MUF / OTO / BSI OTO)"]
    Guest -->|Kirim Minat / Chat WA| Lead["Data Lead Prospek"]

    Lead -->|Follow-up WA & Konversi| Admin["Role: Admin"]
    Admin -->|Kelola Unit & Multi-Foto| CarCRUD["CRUD Mobil"]
    Admin -->|Kelola Data| CustCRUD["CRUD Pelanggan"]
    Admin -->|Catat Transaksi| Sales["Transaksi Penjualan"]
    Sales -->|Update Status Otomatis| CarStatus["Tersedia ↔ Terjual"]

    Pimpinan["Role: Pimpinan"] -->|Read-Only & Filter| DashPimpinan["Dashboard Analitik (Chart.js)"]
    DashPimpinan -->|Ekspor| Report["Laporan PDF & Excel/CSV"]
```

---

## Tech Stack

| Lapisan | Teknologi | Versi / Package |
| :--- | :--- | :--- |
| **Backend** | PHP & Laravel | PHP `^8.3`, `laravel/framework` `^13.8` |
| **Autentikasi** | Laravel Breeze | `laravel/breeze` `^2.4` + custom `RoleMiddleware` |
| **Database** | MySQL / MariaDB | Eloquent ORM & Migrations |
| **Frontend** | Blade, Tailwind CSS, Alpine.js | Tailwind `^3.1`, Alpine.js `^3.4` |
| **Asset Bundler** | Vite | `vite` `^5.4.11`, `laravel-vite-plugin` `^1.2.0` |
| **Visualisasi** | Chart.js | Via CDN di dashboard pimpinan |
| **Export PDF** | DomPDF | `barryvdh/laravel-dompdf` `^3.1` |
| **Testing** | Pest | `pestphp/pest` `^4.7` |

---

## Struktur Database & Model

| Model | Tabel | Relasi & Keterangan |
| :--- | :--- | :--- |
| `User` | `users` | Akun backoffice dengan kolom `role` (`admin` / `pimpinan`) |
| `Mobil` | `mobils` | Inventaris kendaraan (`hasMany` `MobilGambar`, `Penjualan`, `Lead`) |
| `MobilGambar` | `mobil_gambars` | Galeri foto unit (`belongsTo` `Mobil`) |
| `Pelanggan` | `pelanggans` | Data pembeli (`hasMany` `Lead`, `Penjualan`) |
| `Lead` | `leads` | Prospek minat dari halaman publik (`belongsTo` `Mobil`, `Pelanggan`) |
| `Penjualan` | `penjualans` | Transaksi penjualan (`belongsTo` `Mobil`, `Pelanggan`, `User`) |
| `FinanceProvider` | `finance_providers` | Daftar leasing konvensional & syariah (`hasMany` `FinanceRate`) |
| `FinanceRate` | `finance_rates` | Paket DP, tenor, bunga flat/margin syariah, admin fee, asuransi |

---

## Daftar Route Utama

### Publik
| Method | URI | Keterangan |
| :--- | :--- | :--- |
| `GET` | `/` | Beranda & katalog mobil |
| `GET` | `/mobil/{mobil}` | Detail mobil, galeri, simulasi kredit & form minat |
| `POST` | `/mobil/{mobil}/minat` | Kirim formulir minat (*lead*) |
| `POST` | `/mobil/{mobil}/simulasi-kredit` | Hitung estimasi cicilan multi-leasing |

### Admin (`/admin/*`, middleware `auth`, `role:admin`)
| Method | URI | Keterangan |
| :--- | :--- | :--- |
| `GET` | `/admin/dashboard` | Dashboard ringkasan admin |
| `RESOURCE` | `/admin/mobil` | CRUD inventaris mobil |
| `DELETE` | `/admin/mobil-gambar/{id}` | Hapus satu foto mobil |
| `DELETE` | `/admin/mobil-gambar` | Hapus banyak foto terpilih |
| `RESOURCE` | `/admin/pelanggan` | CRUD pelanggan |
| `RESOURCE` | `/admin/penjualan` | CRUD transaksi penjualan |
| `GET` | `/admin/lead` | Daftar lead masuk |
| `GET` | `/admin/lead/{lead}` | Detail lead & tombol WhatsApp |
| `PATCH` | `/admin/lead/{lead}/status` | Ubah status tindak lanjut lead |
| `POST` | `/admin/lead/{lead}/convert` | Konversi lead menjadi pelanggan |

### Pimpinan (`/pimpinan/*`, middleware `auth`, `role:pimpinan`)
| Method | URI | Keterangan |
| :--- | :--- | :--- |
| `GET` | `/pimpinan/dashboard` | Dashboard analitik & grafik Chart.js |
| `GET` | `/pimpinan/mobil` | Lihat data mobil (*read-only*) |
| `GET` | `/pimpinan/pelanggan` | Lihat data pelanggan (*read-only*) |
| `GET` | `/pimpinan/penjualan` | Lihat data penjualan (*read-only*) |
| `GET` | `/pimpinan/lead` | Lihat data lead (*read-only*) |
| `GET` | `/pimpinan/laporan/pdf` | Download laporan PDF (mendukung filter tanggal) |
| `GET` | `/pimpinan/laporan/csv` | Download laporan Excel / CSV (mendukung filter tanggal) |

---

## Prasyarat

Pastikan lingkungan lokal Anda sudah terpasang:
- **PHP** `>= 8.3` dengan ekstensi umum Laravel (`pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`)
- **Composer** `2.x`
- **Node.js** `>= 18.x` & **NPM**
- **MySQL / MariaDB** (misalnya melalui **Laragon** atau XAMPP)

---

## Instalasi Lokal

1. **Clone repository**
   ```bash
   git clone https://github.com/Gilyaa/dhan-motor.git
   cd dhan-motor
   ```

2. **Install dependensi PHP & JavaScript**
   ```bash
   composer install
   npm install
   ```

3. **Salin file environment & generate application key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi database di `.env`**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=dhan_motor
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Buat database, jalankan migrasi & seeder**
   ```bash
   php artisan migrate --seed
   ```

6. **Buat symbolic link storage untuk foto mobil**
   ```bash
   php artisan storage:link
   ```

7. **Build aset frontend (Tailwind CSS & Alpine.js)**
   ```bash
   npm run build
   ```

8. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```
   Buka di browser: `http://127.0.0.1:8000` (atau gunakan domain virtual Laragon seperti `http://dhan-motor.test`).

---

## Akun Default (Seeder)

Seeder (`DatabaseSeeder` → `UserSeeder`) menyediakan dua akun awal untuk pengujian lokal:

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@gmail.com` | `password` |
| **Pimpinan** | `pimpinan@gmail.com` | `password` |

> **Peringatan Keamanan:** Segera ubah email dan password akun default sebelum aplikasi digunakan di lingkungan produksi.

---

## Catatan Keamanan & Integritas Data

- **Registrasi Publik Dinonaktifkan:** Route `/register` (`GET` & `POST`) dialihkan ke halaman login agar pengunjung umum tidak dapat mendaftarkan akun backoffice secara bebas. Pembuatan akun dilakukan melalui seeder atau CLI.
- **Proteksi Penghapusan Data Transaksi:**
  - Unit mobil yang berstatus `terjual` atau memiliki riwayat penjualan tidak dapat dihapus.
  - Data pelanggan yang memiliki riwayat transaksi penjualan tidak dapat dihapus.
- **Sinkronisasi Status Unit:** Transaksi baru atau pembaruan status ke `batal` dijalankan di dalam `DB::transaction` sehingga status unit mobil tetap konsisten.
- **Validasi Plat Nomor Unik:** Menolak duplikasi `nomor_polisi` baik saat menambah maupun mengubah data mobil.
- **Build Produksi Aset:** Pastikan file `public/hot` tidak tertinggal di server produksi agar browser memuat CSS/JS dari `public/build/manifest.json`.

---

## Struktur Folder Utama

```text
dhan-motor/
├── app/
│   ├── Http/
│   │   ├── Controllers/         # Controller publik, admin, pimpinan & auth
│   │   └── Middleware/          # RoleMiddleware (pembatasan admin/pimpinan)
│   └── Models/                  # Eloquent models & relasi database
├── database/
│   ├── migrations/              # Skema tabel & relasi
│   └── seeders/                 # User, FinanceProvider & FinanceRate seeder
├── resources/
│   ├── css/app.css              # Entry Tailwind CSS
│   ├── js/app.js                # Entry Alpine.js
│   └── views/
│       ├── admin/               # Tampilan panel admin
│       ├── pimpinan/            # Dashboard grafik & laporan PDF
│       ├── public/              # Halaman detail mobil & simulasi kredit
│       ├── layouts/             # Layout public, admin, pimpinan, app
│       └── home.blade.php       # Beranda katalog showroom
├── routes/
│   ├── web.php                  # Route publik, admin & pimpinan
│   └── auth.php                 # Route autentikasi (register dinonaktifkan)
└── tests/                       # Pengujian Pest / PHPUnit
```

---

## Perintah Berguna

```bash
# Development (menjalankan server, queue, logs, dan vite bersamaan)
composer run dev

# Build aset produksi
npm run build

# Bersihkan cache Laravel
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Jalankan pengujian
php artisan test
```

> *Catatan untuk pengguna Windows dengan Node.js 18:* Proyek ini menggunakan `vite` `^5.4.11` dan `laravel-vite-plugin` `^1.2.0` agar tetap kompatibel di Node.js 18+.

---

## Kontak & Lisensi

- **Showroom:** Dhan Motor — Serang, Banten
- **WhatsApp:** `082219307022`
- **Repository:** [github.com/Gilyaa/dhan-motor](https://github.com/Gilyaa/dhan-motor)
- **Lisensi:** Proyek ini bersifat open-source di bawah lisensi [MIT](https://opensource.org/licenses/MIT).
