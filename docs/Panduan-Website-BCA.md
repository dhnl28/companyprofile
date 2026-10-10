# Company Profile BCA — Panduan Project Selesai

Project berada di `C:\company_profile_bca`. Seluruh tahap implementasi telah selesai. Website ini merupakan proyek akademik Praktikum Rekayasa Web, bukan website resmi PT Bank Central Asia Tbk.

## Menjalankan di komputer ini

1. Aktifkan MySQL di Laragon.
2. Buka terminal dan jalankan:

```powershell
cd C:\company_profile_bca
composer run dev
```

3. Buka `http://127.0.0.1:8000/`.

Jika server sudah berjalan, cukup muat ulang browser. Tidak perlu menjalankan server kedua. Gunakan Ctrl+C pada terminal server untuk menghentikannya.

Alternatif untuk demonstrasi menggunakan asset hasil build, tanpa Vite dev server:

```powershell
cd C:\company_profile_bca
npm.cmd run build
php artisan serve --host=127.0.0.1 --port=8000
```

MySQL tetap harus aktif. `npm.cmd run build` menghasilkan CSS/JavaScript di `C:\company_profile_bca\public\build`.

## Halaman yang tersedia

| Menu / halaman | URL | Isi |
| --- | --- | --- |
| Beranda | `/` | Pengantar perusahaan, foto Menara BCA, ringkasan profil, dan tiga produk pilihan dari database. |
| Profil Perusahaan | `/profil-perusahaan` | Gambaran umum, sejarah singkat, visi, ringkasan misi, dan referensi resmi. |
| Produk & Layanan | `/produk-layanan` | Katalog 10 produk/layanan dari MySQL melalui Eloquent. |
| Kontak | `/kontak` | Telepon, email, WhatsApp resmi, dan alamat kantor pusat. |
| Detail produk | `/produk-layanan/{slug}` | Gambar, nama, kategori, uraian, fitur, dan tautan sumber resmi. |

Contoh detail: `http://127.0.0.1:8000/produk-layanan/tahapan-xpresi`.

Menu Produk & Layanan tetap aktif ketika membuka detail produk. Pada layar kecil, empat menu utama tersedia melalui tombol menu navigasi.

## Teknologi dan database

- Laravel Framework 12.69.3 dan PHP 8.3.30.
- MySQL Laragon 8.4.3; database `bca_company_profile`.
- Eloquent ORM, migration, dan seeder.
- Blade Template, Bootstrap 5.3.8 melalui NPM, Popper, dan Vite 7.3.7.
- Semua CSS, JavaScript, font BCA Sans, favicon, dan gambar disajikan secara lokal. Tidak ada CDN atau hotlink.
- Session/cache berbasis file. Queue sync. Tidak ada fitur login, admin, CRUD, dashboard, atau API.

Konfigurasi lokal berada di `C:\company_profile_bca\.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bca_company_profile
DB_USERNAME=root
DB_PASSWORD=
```

Migration dan seeder sudah dijalankan. Struktur tabel `product_services` memiliki sembilan kolom selain ID dan timestamps: `name`, `slug`, `category`, `short_description`, `description`, `image`, `features`, `is_active`, dan `source_url`.

`slug` memiliki indeks unik. `features` disimpan sebagai JSON dan diubah menjadi array oleh model. Hanya produk aktif yang tampil. Slug yang tidak ditemukan atau produk nonaktif mengembalikan HTTP 404. Katalog serta beranda menangani data kosong.

## Struktur kode dan lokasi file

| Lokasi | Peran |
| --- | --- |
| `C:\company_profile_bca\app\Http\Controllers\PageController.php` | Beranda, profil, dan kontak; mengambil produk pilihan beranda dari Eloquent. |
| `C:\company_profile_bca\app\Http\Controllers\ProductServiceController.php` | Daftar dan detail produk aktif berdasarkan slug. |
| `C:\company_profile_bca\app\Models\ProductService.php` | Model, fillable, dan casting. |
| `C:\company_profile_bca\database\migrations\2026_10_10_160733_create_product_services_table.php` | Struktur tabel katalog. |
| `C:\company_profile_bca\database\seeders\ProductServiceSeeder.php` | Sepuluh data awal beserta sumber, fitur, dan path gambar. |
| `C:\company_profile_bca\database\seeders\DatabaseSeeder.php` | Memanggil ProductServiceSeeder. |
| `C:\company_profile_bca\routes\web.php` | Lima route bernama. |
| `C:\company_profile_bca\resources\views\layouts\app.blade.php` | Layout, metadata, pemuatan asset Vite, navbar, dan footer. |
| `C:\company_profile_bca\resources\views\partials\navbar.blade.php` | Empat menu, indikator aktif, dan collapse mobile. |
| `C:\company_profile_bca\resources\views\partials\footer.blade.php` | Navigasi ringkas, sumber resmi, dan keterangan akademik. |
| `C:\company_profile_bca\resources\views\partials\product-card.blade.php` | Komponen katalog yang dipakai juga di beranda. |
| `C:\company_profile_bca\resources\views\pages\home.blade.php` | Halaman beranda. |
| `C:\company_profile_bca\resources\views\pages\profile.blade.php` | Profil perusahaan. |
| `C:\company_profile_bca\resources\views\pages\contact.blade.php` | Kanal kontak. |
| `C:\company_profile_bca\resources\views\product-services\index.blade.php` | Grid katalog dan penanganan data kosong. |
| `C:\company_profile_bca\resources\views\product-services\show.blade.php` | Detail produk dan sumbernya. |
| `C:\company_profile_bca\resources\views\errors\404.blade.php` | Tampilan 404. |
| `C:\company_profile_bca\resources\css\app.css` | Bootstrap CSS dari NPM dan penyesuaian identitas visual. |
| `C:\company_profile_bca\resources\js\app.js` | JavaScript Bootstrap dari NPM. |
| `C:\company_profile_bca\public\images\products` | Sepuluh gambar resmi produk BCA yang berbeda. |
| `C:\company_profile_bca\public\images\company\menara-bca.jpg` | Foto Menara BCA dari halaman Tentang BCA. |
| `C:\company_profile_bca\public\images\brand` | Logo putih dan favicon resmi BCA. |
| `C:\company_profile_bca\public\fonts\BCASans-Regular.woff2` | Font BCA Sans lokal. |
| `C:\company_profile_bca\docs\Assets-BCA.md` | Kredit dan tautan sumber seluruh asset resmi. |
| `C:\company_profile_bca\docs\asset-sources.json` | Manifest sumber dan checksum file asli. |
| `C:\company_profile_bca\tests\Feature\ProductServiceTest.php` | Perilaku katalog dan detail. |
| `C:\company_profile_bca\tests\Feature\CompanyPagesTest.php` | Halaman, navigasi, gambar, dan seluruh detail produk. |

Alur utama: route → controller → Eloquent → MySQL → Blade. Tidak ada array produk yang ditulis langsung di Blade. Konten profil dan kontak disimpan pada halaman Blade karena tidak membutuhkan pengelolaan database untuk tugas ini.

## Konten dan gambar

Seeder memuat Tahapan, Tahapan Xpresi, Tahapan Berjangka, Simpanan Pelajar, Tapres, TabunganKu, Deposito Berjangka, myBCA, BCA mobile, dan KlikBCA.

Nama dan ringkasan produk dirujuk dari website resmi BCA. URL pendukung disimpan di kolom `source_url` dan ditampilkan pada detail. Kategori merupakan pengelompokan dalam proyek ini. Profil dan kontak juga menampilkan referensi resmi, dengan tanggal akses 10 Oktober 2026. Misi ditampilkan sebagai ringkasan berlabel, dengan tautan ke rumusan lengkapnya.

Asset telah diperbarui sesuai permintaan untuk memakai asset seperti website BCA asli. Logo, favicon, foto Menara BCA, sepuluh visual produk, dan font BCA Sans diunduh dari website resmi BCA serta disimpan lokal. Isi file asli tidak diubah. Gambar katalog memenuhi bingkai 4:3 melalui object-fit cover; halaman detail menampilkan gambar secara utuh melalui object-fit contain. Kredit BCA tersedia pada halaman dan footer.

Rincian 14 asset tersedia dalam `docs/Assets-BCA.md`. Manifest `docs/asset-sources.json` mencatat halaman sumber, URL file asli, tanggal pengambilan, dan checksum SHA-256. Ilustrasi editorial sebelumnya sudah digantikan. Ketergantungan server gambar eksternal tidak diperlukan saat demonstrasi.

Referensi utama:

- [Sejarah BCA](https://www.bca.co.id/id/tentang-bca/korporasi/sejarah-bca)
- [Visi dan misi BCA](https://www.bca.co.id/id/tentang-bca/korporasi/visi-misi)
- [Produk simpanan BCA](https://www.bca.co.id/id/individu/produk/simpanan)
- [e-Banking BCA](https://www.bca.co.id/id/individu/layanan/e-banking)
- [Kanal resmi Halo BCA](https://www.bca.co.id/id/Individu/layanan/Customer-Service/HaloBCA)

## Pengujian yang benar-benar dijalankan

| Pemeriksaan | Hasil |
| --- | --- |
| Build Vite | Berhasil, menghasilkan manifest, CSS, dan JavaScript lokal. |
| Kompilasi Blade | Berhasil. |
| Test otomatis Laravel | 17 test lulus, 184 assertions. |
| MySQL aplikasi | 10 record aktif, 10 slug unik, 10 path gambar unik, seluruh JSON fitur valid. |
| HTTP server lokal | 33 dari 33 pemeriksaan lulus: empat halaman utama, sepuluh detail, dua URL 404, 14 asset resmi, dan tiga asset hasil build. Checksum 14 asset yang disajikan melalui HTTP sesuai file sumber. |
| Browser responsif | Beranda, profil, katalog, kontak, detail BCA mobile, dan detail myBCA diperiksa pada 320, 768, dan 1280 px; tidak ada horizontal overflow. Gambar terlihat berhasil dimuat dan font BCA Sans tersedia. |
| Navbar mobile | Collapse dibuka dan empat menu muncul pada lebar 390 px. |
| Browser console | Tidak ada warning/error yang tercatat pada pemeriksaan katalog terakhir. |

Test otomatis menggunakan SQLite dalam memori, sesuai `C:\company_profile_bca\phpunit.xml`, untuk mengisolasi perubahan data pengujian. Aplikasi dan pemeriksaan HTTP lokal menggunakan MySQL. Jadi menjalankan test tidak menghapus data demonstrasi.

Test juga mencakup seeder berulang tanpa duplikasi, produk aktif/nonaktif, detail menurut slug, semua detail seeder, katalog kosong, beranda kosong, escaping teks Blade, validitas dan perbedaan gambar, domain sumber resmi dan checksum asset, pemakaian logo/foto/favicon pada beranda, kanal kontak, serta 404.

Untuk mengulang test:

```powershell
cd C:\company_profile_bca
php artisan test --compact
```

## Urutan demonstrasi

1. Buka Beranda dan tunjukkan tiga produk pilihan yang berasal dari database.
2. Buka Profil Perusahaan, sejarah, visi, ringkasan misi, dan referensinya.
3. Buka Produk & Layanan, lalu salah satu detail. Tunjukkan gambar, kategori, uraian, fitur, dan sumber resmi.
4. Buka Kontak untuk memperlihatkan kanal resmi.
5. Perkecil browser dan buka tombol menu navigasi.
6. Buka `/produk-layanan/produk-tidak-ada` untuk menunjukkan 404.
7. Tunjukkan tabel `product_services` di HeidiSQL dan file migration/seeder/controller untuk menjelaskan alur Eloquent.

## Jika project dipasang ulang di folder kosong

Paket source menyertakan kode dan asset hasil build. Dependensi PHP/Node serta `.env` pribadi tidak disertakan. Setelah mengekstrak source, gunakan PHP 8.2+ yang cocok dengan dependensi terkunci, Composer, Node.js yang memenuhi persyaratan Vite, NPM, dan MySQL. Versi lingkungan yang digunakan untuk verifikasi tercantum di atas.

```powershell
Copy-Item .env.example .env
composer install
php artisan key:generate
npm.cmd ci
npm.cmd run build
```

Sesuaikan konfigurasi DB di `.env`, buat database `bca_company_profile` dengan utf8mb4, lalu:

```powershell
php artisan migrate --seed
composer run dev
```

Untuk project saat ini, instalasi ulang ini tidak diperlukan.
