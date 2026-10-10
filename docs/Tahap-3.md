# Tahap 3 — Database, Model, Seeder, Controller, dan Route

Lokasi project: `C:\company_profile_bca`.

## Hasil tahap ini

Migration dan seeder sudah dijalankan di MySQL Laragon pada database `bca_company_profile`. Tabel `product_services` berisi 10 record aktif. Katalog serta halaman detail sudah dapat dibuka menggunakan Blade sederhana. Tampilan ini akan disempurnakan pada Tahap 4.

Path gambar pada setiap record sudah berbeda, tetapi file ilustrasinya belum dibuat. File lokal dan tampilan gambar dikerjakan pada Tahap 5; tampilan sementara tidak memuat gambar agar tidak menghasilkan asset yang rusak.

## File dan tanggung jawabnya

| File | Tanggung jawab |
| --- | --- |
| `C:\company_profile_bca\database\migrations\2026_10_10_160733_create_product_services_table.php` | Membuat struktur tabel dan indeks unik slug. |
| `C:\company_profile_bca\app\Models\ProductService.php` | Menghubungkan Eloquent ke tabel, menentukan field yang dapat diisi, dan casting data. |
| `C:\company_profile_bca\database\seeders\ProductServiceSeeder.php` | Mengisi atau memperbarui 10 produk/layanan berdasarkan slug. |
| `C:\company_profile_bca\database\seeders\DatabaseSeeder.php` | Memanggil ProductServiceSeeder. |
| `C:\company_profile_bca\app\Http\Controllers\ProductServiceController.php` | Mengambil produk aktif untuk katalog dan detail. |
| `C:\company_profile_bca\routes\web.php` | Mendaftarkan route bernama. |
| `C:\company_profile_bca\resources\views\layouts\app.blade.php` | Layout sementara untuk halaman yang sudah dapat dibuka. |
| `C:\company_profile_bca\resources\views\welcome.blade.php` | Beranda sementara dan tautan katalog. |
| `C:\company_profile_bca\resources\views\product-services\index.blade.php` | Menampilkan katalog dari data controller dan pesan data kosong. |
| `C:\company_profile_bca\resources\views\product-services\show.blade.php` | Menampilkan detail, fitur, dan tautan sumber resmi. |
| `C:\company_profile_bca\resources\views\errors\404.blade.php` | Halaman 404 dengan tautan kembali ke katalog. |
| `C:\company_profile_bca\tests\Feature\ProductServiceTest.php` | Menguji perilaku katalog dan detail dengan database pengujian terpisah. |

## Memahami struktur database

Tabel `product_services` memiliki sembilan kolom selain `id`, `created_at`, dan `updated_at`:

| Kolom | Tipe | Kegunaan |
| --- | --- | --- |
| name | VARCHAR(150) | Nama produk atau layanan. |
| slug | VARCHAR(180), UNIQUE | Identitas URL detail. |
| category | VARCHAR(80) | Kategori katalog. |
| short_description | VARCHAR(255) | Ringkasan untuk daftar. |
| description | TEXT | Penjelasan produk. |
| image | VARCHAR(255) | Path relatif ke gambar di public. |
| features | JSON | Daftar fitur. |
| is_active | BOOLEAN | Menentukan apakah record tampil. |
| source_url | VARCHAR(255) | Rujukan resmi informasi produk. |

Nama model `ProductService` secara otomatis mengarah ke tabel `product_services` berdasarkan konvensi Eloquent. Karena itu model tidak memerlukan deklarasi nama tabel tambahan.

`$fillable` menjelaskan field yang boleh diisi melalui Eloquent. Method `casts()` mengubah JSON fitur menjadi array PHP dan nilai `is_active` menjadi boolean.

Migration bawaan untuk users, cache, dan jobs pada template baru dilepas sebelum migration pertama dijalankan. Project ini memakai session/cache berbasis file dan queue sync; fitur autentikasi serta worker tidak diperlukan. Database aplikasi hanya memiliki `product_services` dan tabel pencatat migration Laravel.

## Memahami seeder

Seeder menyimpan sepuluh produk berikut: Tahapan, Tahapan Xpresi, Tahapan Berjangka, Simpanan Pelajar, Tapres, TabunganKu, Deposito Berjangka, myBCA, BCA mobile, dan KlikBCA.

Setiap record berisi deskripsi singkat, uraian, tiga fitur, path gambar berbeda, kategori, slug, status aktif, dan URL sumber resmi. Kategori adalah pengelompokan untuk proyek akademik.

`updateOrCreate()` mencari record berdasarkan slug. Jika belum ada, record dibuat; jika sudah ada, isi record diperbarui. Karena itu menjalankan seeder ulang tidak menggandakan sepuluh produk awal. Menjalankan ulang seeder akan mengembalikan isi serta status aktif produk awal ke nilai yang ditentukan seeder.

Informasi diparafrasekan dari sumber resmi yang diperiksa pada 10 Oktober 2026. URL sumber tersedia pada masing-masing record, termasuk:

- [Simpanan individu BCA](https://www.bca.co.id/id/individu/produk/simpanan)
- [Tahapan Berjangka](https://www.bca.co.id/id/Individu/produk/simpanan/tahapan-berjangka/tahapan-berjangka)
- [BCA ID untuk akses myBCA](https://www.bca.co.id/id/informasi/edukatips/2022/09/26/10/35/serba-serbi-bca-id-untuk-akses-mudah-mybca)
- [Layanan e-Banking BCA](https://www.bca.co.id/id/individu/layanan/e-banking)

## Memahami controller dan route

Alur request: route → controller → model Eloquent → MySQL → Blade.

Method `index()` mengambil semua produk aktif dan mengurutkannya menurut nama, lalu mengirim variabel `productServices` ke Blade. Data produk tidak ditulis langsung di Blade.

Method `show()` mencari produk aktif menggunakan slug dari URL. `firstOrFail()` menghasilkan respons 404 jika tidak ditemukan. Produk nonaktif juga menghasilkan 404 saat URL detail dibuka langsung.

| Nama route | URL | Penanganan |
| --- | --- | --- |
| home | `/` | Beranda sementara. |
| product-services.index | `/produk-layanan` | ProductServiceController@index. |
| product-services.show | `/produk-layanan/{slug}` | ProductServiceController@show. |

Tautan Blade memakai `route()` dengan nama route. Teks produk memakai `{{ ... }}` sehingga karakter HTML di-escape. Daftar menggunakan `@forelse` untuk menampilkan pesan saat tidak ada produk aktif.

Halaman profil dan kontak, navbar empat menu, footer lengkap, serta desain katalog responsif akan dilengkapi pada Tahap 4.

## Perintah yang sudah dijalankan

```powershell
cd C:\company_profile_bca
php artisan make:model ProductService --migration
php artisan make:seeder ProductServiceSeeder
php artisan make:controller ProductServiceController
```

Setelah file diisi:

```powershell
php artisan migrate
php artisan db:seed
php artisan migrate:status
php artisan route:list --except-vendor
php artisan test --compact
php artisan view:cache
php artisan view:clear
```

Tidak perlu membuat file atau menjalankan migration ulang untuk melihat hasil. Jika ingin memuat ulang data awal, gunakan `php artisan db:seed`.

## Hasil pemeriksaan

- MySQL: 10 record, 10 slug unik, 10 path gambar unik, 10 record aktif, dan JSON fitur valid pada seluruh record.
- Struktur tabel MySQL cocok dengan migration; slug memiliki indeks unik.
- Beranda, katalog, dan detail Tahapan Xpresi pada server lokal: HTTP 200.
- Sembilan test lulus dengan 21 assertions. Tujuh test katalog menguji seeder berulang, filter produk aktif, detail berdasarkan slug, slug tidak ditemukan, produk nonaktif, data kosong, dan escaping teks. Dua lainnya adalah test bawaan Laravel.
- Blade berhasil dikompilasi.

Test otomatis menggunakan SQLite dalam memori sesuai `C:\company_profile_bca\phpunit.xml`, sehingga tidak mengubah data MySQL untuk demonstrasi. Migration, seeder, struktur tabel, jumlah record, dan request server lokal diperiksa langsung pada konfigurasi MySQL aplikasi.

## Melihat hasil

Dengan MySQL aktif dan server Laravel berjalan:

- `http://127.0.0.1:8000/produk-layanan`
- `http://127.0.0.1:8000/produk-layanan/tahapan-xpresi`

Jika server belum berjalan, jalankan `composer run dev` dari `C:\company_profile_bca`.
