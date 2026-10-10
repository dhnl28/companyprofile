<?php

namespace Database\Seeders;

use App\Models\ProductService;
use Illuminate\Database\Seeder;

class ProductServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ringkasan diparafrasekan dari halaman resmi BCA; diperiksa 10 Oktober 2026.
        // Asset resmi disimpan lokal; sumber dan checksum ada di docs/asset-sources.json.
        $productServices = [
            [
                'name' => 'Tahapan',
                'slug' => 'tahapan',
                'category' => 'Tabungan',
                'short_description' => 'Tabungan Rupiah untuk menyimpan dana dan melakukan transaksi sehari-hari.',
                'description' => 'Tahapan BCA adalah rekening tabungan dalam Rupiah yang dilengkapi Paspor BCA. Rekening ini mendukung kebutuhan transaksi seperti penarikan tunai, transfer, dan pembayaran melalui kanal BCA yang tersedia.',
                'image' => 'images/products/tahapan.jpg',
                'features' => ['Rekening dalam mata uang Rupiah', 'Paspor BCA untuk transaksi ATM dan debit', 'Akses informasi mutasi melalui e-Statement'],
                'source_url' => 'https://www.bca.co.id/id/Individu/produk/simpanan/Tahapan',
            ],
            [
                'name' => 'Tahapan Xpresi',
                'slug' => 'tahapan-xpresi',
                'category' => 'Tabungan',
                'short_description' => 'Tabungan tanpa buku tabungan dengan pilihan desain kartu untuk nasabah muda.',
                'description' => 'Tahapan Xpresi merupakan tabungan BCA yang berfokus pada kebutuhan anak muda. Informasi saldo dan mutasi dapat diakses melalui layanan perbankan elektronik, sehingga penggunaannya tidak memerlukan buku tabungan.',
                'image' => 'images/products/tahapan-xpresi.jpg',
                'features' => ['Penggunaan tanpa buku tabungan', 'Pilihan desain kartu Xpresi', 'Akses melalui myBCA, BCA mobile, dan KlikBCA'],
                'source_url' => 'https://www.bca.co.id/id/Individu/produk/simpanan/Tahapan-Xpresi',
            ],
            [
                'name' => 'Tahapan Berjangka',
                'slug' => 'tahapan-berjangka',
                'category' => 'Tabungan',
                'short_description' => 'Tabungan perorangan dengan setoran rutin untuk tujuan menabung dalam jangka waktu tertentu.',
                'description' => 'Tahapan Berjangka membantu nasabah menabung secara berkala dengan jumlah setoran dan periode yang ditentukan. Setoran bulanan dilakukan melalui autodebet dari rekening sumber dana. Produk ini juga dilengkapi asuransi jiwa sesuai ketentuan BCA.',
                'image' => 'images/products/tahapan-berjangka.jpg',
                'features' => ['Setoran rutin melalui autodebet bulanan', 'Pilihan periode menabung', 'Asuransi jiwa sesuai ketentuan produk'],
                'source_url' => 'https://www.bca.co.id/id/Individu/produk/simpanan/tahapan-berjangka/tahapan-berjangka',
            ],
            [
                'name' => 'Simpanan Pelajar',
                'slug' => 'simpanan-pelajar',
                'category' => 'Tabungan',
                'short_description' => 'Tabungan bagi pelajar untuk mengenal perbankan dan membangun kebiasaan menabung.',
                'description' => 'Simpanan Pelajar atau SimPel BCA merupakan tabungan khusus pelajar sebagai sarana belajar mengelola uang. Produk ini mendukung pengenalan layanan perbankan sejak dini dan dilengkapi kartu atas nama siswa.',
                'image' => 'images/products/simpanan-pelajar.jpg',
                'features' => ['Diperuntukkan bagi pelajar', 'Kartu rekening atas nama siswa', 'Tidak dikenakan administrasi bulanan'],
                'source_url' => 'https://www.bca.co.id/id/Individu/produk/simpanan/Simpanan-Pelajar',
            ],
            [
                'name' => 'Tapres',
                'slug' => 'tapres',
                'category' => 'Tabungan',
                'short_description' => 'Tabungan Rupiah dengan laporan transaksi rekening dan fasilitas perbankan elektronik.',
                'description' => 'Tapres, singkatan dari Tabungan Prestasi, adalah rekening tabungan Rupiah dari BCA. Informasi transaksi tersedia melalui rekening koran dan e-Statement. Nasabah juga memperoleh Paspor Tapres untuk mendukung transaksi.',
                'image' => 'images/products/tapres.jpg',
                'features' => ['Rekening dalam mata uang Rupiah', 'Laporan transaksi melalui rekening koran dan e-Statement', 'Kartu Paspor Tapres Mastercard'],
                'source_url' => 'https://www.bca.co.id/id/Individu/produk/simpanan/Tapres',
            ],
            [
                'name' => 'TabunganKu',
                'slug' => 'tabunganku',
                'category' => 'Tabungan',
                'short_description' => 'Tabungan perorangan dengan persyaratan sederhana untuk mendukung kebiasaan menabung.',
                'description' => 'TabunganKu merupakan produk tabungan perorangan yang diterbitkan bersama oleh bank-bank di Indonesia. Di BCA, produk ini menyediakan buku dan kartu TabunganKu serta tidak dikenakan biaya administrasi bulanan.',
                'image' => 'images/products/tabunganku.jpg',
                'features' => ['Ditujukan untuk nasabah perorangan', 'Dilengkapi buku dan kartu TabunganKu', 'Tidak dikenakan administrasi bulanan'],
                'source_url' => 'https://www.bca.co.id/id/Individu/produk/simpanan/TabunganKu',
            ],
            [
                'name' => 'Deposito Berjangka',
                'slug' => 'deposito-berjangka',
                'category' => 'Deposito',
                'short_description' => 'Simpanan berjangka dengan pilihan mata uang dan periode penempatan dana.',
                'description' => 'Deposito Berjangka BCA merupakan simpanan dengan periode penempatan yang dipilih nasabah. Produk ini tersedia dalam Rupiah dan sejumlah mata uang asing. Suku bunga dan ketentuan penempatan mengikuti informasi resmi BCA yang berlaku.',
                'image' => 'images/products/deposito-berjangka.jpg',
                'features' => ['Pilihan periode penempatan dana', 'Tersedia dalam Rupiah dan mata uang asing', 'Pilihan perpanjangan deposito sesuai ketentuan'],
                'source_url' => 'https://www.bca.co.id/id/Individu/produk/simpanan/Deposito-Berjangka',
            ],
            [
                'name' => 'myBCA',
                'slug' => 'mybca',
                'category' => 'Perbankan Digital',
                'short_description' => 'Layanan perbankan digital dengan BCA ID untuk mengakses rekening dan melakukan transaksi.',
                'description' => 'myBCA menggunakan BCA ID untuk mengakses layanan perbankan digital BCA. Nasabah dapat melihat informasi rekening, melakukan transfer, dan membayar tagihan. Akses rekening serta transaksi mengikuti pengaturan dan ketentuan layanan BCA.',
                'image' => 'images/products/mybca.png',
                'features' => ['Akses layanan menggunakan BCA ID', 'Pemeriksaan saldo dan mutasi rekening', 'Transfer serta pembayaran tagihan'],
                'source_url' => 'https://www.bca.co.id/mybca',
            ],
            [
                'name' => 'BCA mobile',
                'slug' => 'bca-mobile',
                'category' => 'Perbankan Digital',
                'short_description' => 'Aplikasi ponsel untuk mengakses transaksi perbankan melalui layanan m-BCA.',
                'description' => 'BCA mobile menyediakan akses layanan m-BCA melalui ponsel. Aplikasi ini mendukung transaksi perbankan dan pembayaran, termasuk QRIS. Daftar transfer dan pembayaran dapat disimpan untuk membantu transaksi berikutnya.',
                'image' => 'images/products/bca-mobile.jpg',
                'features' => ['Akses m-BCA melalui ponsel', 'Pembayaran menggunakan QRIS', 'Penyimpanan daftar transfer dan pembayaran'],
                'source_url' => 'https://www.bca.co.id/id/Individu/layanan/e-banking/BCA-Mobile',
            ],
            [
                'name' => 'KlikBCA',
                'slug' => 'klikbca',
                'category' => 'Perbankan Digital',
                'short_description' => 'Layanan internet banking yang dapat diakses melalui komputer atau ponsel.',
                'description' => 'KlikBCA memungkinkan nasabah mengakses layanan perbankan melalui internet. Layanan ini mencakup transfer, akses e-Statement, dan pemblokiran kartu ATM. Transaksi finansial menggunakan KeyBCA sesuai ketentuan layanan.',
                'image' => 'images/products/klikbca.jpg',
                'features' => ['Akses melalui komputer atau ponsel', 'Transfer dan pengunduhan e-Statement', 'Otorisasi transaksi finansial menggunakan KeyBCA'],
                'source_url' => 'https://www.bca.co.id/id/Individu/layanan/e-banking/KlikBCA',
            ],
        ];

        foreach ($productServices as $productService) {
            ProductService::updateOrCreate(
                ['slug' => $productService['slug']],
                [...$productService, 'is_active' => true],
            );
        }
    }
}
