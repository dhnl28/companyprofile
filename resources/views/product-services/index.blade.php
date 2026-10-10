@extends('layouts.app')

@section('title', 'Produk & Layanan')
@section('description', 'Katalog produk simpanan dan layanan perbankan digital BCA, dengan informasi dan referensi resmi.')

@section('content')
    <section class="page-heading"><div class="container"><p class="eyebrow">KATALOG BCA</p><h1>Produk &amp; Layanan</h1><p>Kenali produk simpanan dan layanan perbankan digital BCA.</p></div></section>
    <section class="section-space">
        <div class="container">
            <div class="catalog-intro mb-4">
                <h2 class="h5 mb-2 mb-md-0">Daftar produk dan layanan</h2>
                <p class="small text-body-secondary mb-0">Ringkasan informasi · ketentuan lengkap pada sumber resmi</p>
            </div>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                @forelse ($productServices as $productService)
                    @include('partials.product-card')
                @empty
                    <div class="col-12"><div class="empty-state"><h3 class="h5">Produk dan layanan belum tersedia.</h3><p class="text-body-secondary mb-0">Silakan kembali lagi untuk melihat informasi terbaru.</p></div></div>
                @endforelse
            </div>
            @if ($productServices->isNotEmpty())
                <p class="image-note mt-4 mb-0">Gambar produk bersumber dari website resmi BCA.</p>
            @endif
        </div>
    </section>
@endsection
