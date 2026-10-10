# Company Profile BCA

Project akademik Praktikum Rekayasa Web. Bukan website resmi PT Bank Central Asia Tbk.

Seluruh tahap implementasi selesai: empat halaman utama, katalog 10 produk/layanan dari MySQL, detail berdasarkan slug, gambar lokal, data kosong, dan 404.

Stack: Laravel 12, PHP, MySQL, Eloquent, Blade, Bootstrap 5 dari NPM, dan Vite. CSS/JavaScript serta gambar tersedia secara lokal tanpa CDN.

Website memakai 14 asset resmi BCA: logo, favicon, font BCA Sans, foto Menara BCA, dan sepuluh gambar produk. Kredit serta URL sumber ada di docs/Assets-BCA.md; manifest dan checksum ada di docs/asset-sources.json.

## Menjalankan

Aktifkan MySQL di Laragon, lalu:

```powershell
cd C:\company_profile_bca
composer run dev
```

Buka http://127.0.0.1:8000/.

Migration dan seeder sudah dijalankan pada database bca_company_profile. Konfigurasi lokal ada di C:\company_profile_bca\.env.

## Panduan lengkap

Baca C:\company_profile_bca\docs\Panduan-Website-BCA.md untuk struktur file, cara menjalankan, sumber informasi, hasil pengujian, pemasangan ulang, dan langkah demonstrasi.

Dokumen Tahap-2.md dan Tahap-3.md pada folder docs merupakan catatan tahap sebelumnya.

## Verifikasi

- Build Vite dan kompilasi Blade berhasil.
- 17 test lulus dengan 184 assertions.
- 33 pemeriksaan HTTP lokal lulus, termasuk checksum 14 asset resmi.
- Enam halaman diperiksa pada lebar 320, 768, dan 1280 px tanpa horizontal overflow; gambar dan font berhasil dimuat.
- Menu navbar ponsel berfungsi.
- MySQL memiliki 10 record aktif, 10 slug unik, 10 path gambar unik, dan JSON fitur valid.

Test otomatis memakai SQLite dalam memori; aplikasi dan pemeriksaan HTTP memakai MySQL.
