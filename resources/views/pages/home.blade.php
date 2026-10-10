@extends('layouts.app')

@section('title', 'Beranda')
@section('description', 'Profil PT Bank Central Asia Tbk, katalog produk dan layanan, serta kanal kontak resmi untuk proyek akademik.')

@section('content')
    <section class="home-intro">
        <div class="container">
            <div class="row align-items-center gy-4 gx-lg-5">
                <div class="col-lg-6">
                    <p class="eyebrow">PROFIL PERUSAHAAN</p>
                    <h1>PT Bank<br class="d-none d-lg-block"> Central Asia Tbk</h1>
                    <p class="intro-copy">Mengenal BCA melalui perjalanan perusahaan, produk simpanan, dan layanan perbankan digitalnya.</p>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a class="btn btn-primary" href="{{ route('profile') }}">Tentang BCA <span class="ms-2" aria-hidden="true">→</span></a>
                        <a class="btn btn-outline-primary" href="{{ route('product-services.index') }}">Produk &amp; Layanan</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <figure class="hero-figure mb-0">
                        <img class="img-fluid" src="{{ asset('images/company/menara-bca.jpg') }}"
                            alt="Menara BCA di kawasan Bundaran HI, Jakarta" width="1440" height="799" fetchpriority="high">
                        <figcaption>Menara BCA, Jakarta · Foto: <a href="https://www.bca.co.id/id/tentang-bca" target="_blank" rel="noopener noreferrer">BCA</a></figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space border-top">
        <div class="container">
            <div class="row gy-4 gx-lg-5">
                <div class="col-lg-4"><p class="eyebrow">SEKILAS BCA</p><h2>Perbankan dalam<br class="d-none d-lg-block"> keseharian.</h2></div>
                <div class="col-lg-8">
                    <p class="section-lead">BCA menyediakan produk simpanan dan layanan transaksi untuk kebutuhan individu maupun usaha.</p>
                    <p class="text-body-secondary">Perjalanan BCA dimulai dengan kegiatan perbankan pada 1957. Layanannya terus berkembang melalui jaringan cabang, ATM, dan kanal digital.</p>
                    <a class="text-link" href="{{ route('profile') }}">Baca profil perusahaan <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space section-muted">
        <div class="container">
            <div class="section-heading">
                <div><p class="eyebrow">PRODUK &amp; LAYANAN</p><h2 class="mb-0">Kenali layanan BCA</h2></div>
                <a class="text-link" href="{{ route('product-services.index') }}">Lihat semua <span aria-hidden="true">→</span></a>
            </div>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                @forelse ($productServices as $productService)
                    @include('partials.product-card')
                @empty
                    <div class="col-12"><p>Produk dan layanan belum tersedia.</p></div>
                @endforelse
            </div>
            <p class="image-note mb-0 mt-3">Gambar produk bersumber dari website resmi BCA.</p>
        </div>
    </section>

    <section class="contact-strip">
        <div class="container d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div><p class="eyebrow">INFORMASI &amp; BANTUAN</p><h2 class="h4 mb-0">Temukan kanal kontak resmi BCA.</h2></div>
            <a class="text-link" href="{{ route('contact') }}">Informasi kontak <span aria-hidden="true">→</span></a>
        </div>
    </section>
@endsection
