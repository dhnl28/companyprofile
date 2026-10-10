# Tahap 2 — Setup Company Profile BCA

Lokasi project: `C:\company_profile_bca`.

Project akademik Praktikum Rekayasa Web. Bukan website resmi PT Bank Central Asia Tbk.

## Hasil pemasangan

- Laravel Framework 12.69.3, menggunakan PHP 8.3.30.
- Bootstrap 5.3.8 dari NPM dan Popper 2.11.8.
- Vite 7.3.7 serta laravel-vite-plugin 2.1.0.
- Tailwind dan Axios bawaan telah dilepas dari konfigurasi frontend.
- Asset CSS dan JavaScript dibangun di `public/build`; tidak memakai CDN.
- `.env` dibuat dan application key dihasilkan.
- Database `bca_company_profile` berhasil dibuat pada MySQL Laragon 8.4.3. Koneksi Laravel ke database telah berhasil diverifikasi menggunakan `php artisan db:show --database=mysql`.

## File yang diubah

| Lokasi | Fungsi |
| --- | --- |
| `C:\company_profile_bca\.env` | Konfigurasi lokal aplikasi dan database. Jangan dibagikan karena memuat application key serta dapat memuat password. |
| `C:\company_profile_bca\.env.example` | Contoh konfigurasi tanpa application key atau password pribadi. |
| `C:\company_profile_bca\package.json` | Dependensi Bootstrap, Popper, dan Vite. |
| `C:\company_profile_bca\vite.config.js` | Entry point CSS/JS untuk Vite, tanpa plugin Tailwind. |
| `C:\company_profile_bca\resources\css\app.css` | Mengimpor Bootstrap CSS dari NPM, lalu menetapkan warna teks dan font sistem. |
| `C:\company_profile_bca\resources\js\app.js` | Mengimpor JavaScript Bootstrap untuk komponen interaktif. |
| `C:\company_profile_bca\resources\views\welcome.blade.php` | Halaman awal sementara dengan asset lokal melalui `@vite`. |
| `C:\company_profile_bca\composer.json` | Script `dev` menjalankan server Laravel dan Vite. Worker queue dan log viewer tidak diperlukan untuk lingkup tugas ini. |

Session dan cache menggunakan file, sedangkan queue memakai mode sync. Karena itu halaman awal dapat dibuka sebelum tabel database dibuat.

## Perintah pemasangan yang digunakan

Perintah berikut merupakan catatan pekerjaan yang sudah dilakukan, bukan instruksi untuk membuat ulang project yang kini sudah ada:

```powershell
cd C:\company_profile_bca
composer create-project laravel/laravel . "12.*" --prefer-dist --no-interaction --no-scripts
```

`12.*` membatasi versi template project ke Laravel 12. `--no-scripts` dipakai untuk menghindari migration SQLite otomatis karena tugas menggunakan MySQL.

Setelah konfigurasi file frontend dan `.env.example` disesuaikan:

```powershell
Copy-Item .env.example .env
composer run-script post-autoload-dump
php artisan key:generate
npm.cmd install
npm.cmd run build
```

Tidak perlu menyalin `.env.example` ke `.env` lagi: file `.env` project saat ini sudah memiliki application key.

## Menjalankan project

Untuk pengembangan, jalankan di terminal:

```powershell
cd C:\company_profile_bca
composer run dev
```

Buka `http://127.0.0.1:8000`. Perintah ini menjalankan Laravel dan Vite sekaligus. Gunakan Ctrl+C untuk menghentikannya.

Alternatif menggunakan asset yang sudah dibangun, tanpa Vite dev server:

```powershell
cd C:\company_profile_bca
npm.cmd run build
php artisan serve --host=127.0.0.1 --port=8000
```

Halaman yang tersedia pada tahap ini adalah halaman awal sementara. Empat halaman utama dan katalog akan dibuat pada tahap berikutnya.

## Konfigurasi MySQL yang sudah diverifikasi

Pastikan MySQL di Laragon aktif setiap kali menjalankan website. Konfigurasi `C:\company_profile_bca\.env` yang berhasil digunakan adalah:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bca_company_profile
DB_USERNAME=root
DB_PASSWORD=
```

Koneksi lokal ke `127.0.0.1:3306` dengan user `root` dan password kosong telah berhasil diuji.

Database sudah dibuat menggunakan perintah berikut melalui klien MySQL Laragon:

```sql
CREATE DATABASE IF NOT EXISTS bca_company_profile
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

SQL tersebut sudah dijalankan oleh Codex. Database masih kosong dengan 0 tabel, karena migration produk dikerjakan pada Tahap 3. Setelah mengubah `.env`, jalankan:

```powershell
php artisan config:clear
```

Migration tabel `product_services`, model, seeder, controller, dan route katalog dikerjakan pada Tahap 3.

## Verifikasi yang sudah dijalankan

- `composer validate --no-check-publish`: berhasil.
- `php artisan --version`: Laravel Framework 12.69.3.
- `php artisan route:list --except-vendor`: route halaman awal tersedia.
- `php artisan view:cache`: template Blade berhasil dikompilasi.
- `npm.cmd run build`: berhasil menghasilkan manifest, CSS, dan JavaScript lokal.
- `npm.cmd ls --depth=0`: Bootstrap serta paket frontend terpasang.
- `php artisan test --compact --no-ansi`: dua test bawaan lulus, termasuk pemeriksaan respons halaman awal.
- Pemeriksaan referensi frontend: tidak ditemukan Tailwind, CDN, atau layanan font eksternal pada file frontend yang digunakan.
- Klien MySQL Laragon: koneksi berhasil dan database `bca_company_profile` dibuat dengan charset `utf8mb4` serta collation `utf8mb4_unicode_ci`.
- `php artisan db:show --database=mysql --no-ansi`: Laravel berhasil terhubung ke database yang dimaksud; MySQL 8.4.3, 0 tabel.

Verifikasi ini belum mencakup katalog produk atau tampilan responsif dalam browser. Katalog belum dibuat pada Tahap 2.

## Referensi

- [Instalasi Laravel 12](https://laravel.com/docs/12.x/installation)
- [Vite pada Laravel 12](https://laravel.com/docs/12.x/vite)
- [Bootstrap dan Vite](https://getbootstrap.com/docs/5.3/getting-started/vite/)
