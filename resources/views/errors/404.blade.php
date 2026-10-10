@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan')

@section('content')
    <section class="section-space"><div class="container"><div class="error-page">
        <p class="eyebrow">404</p>
        <h1>Halaman tidak ditemukan</h1>
        <p class="text-body-secondary">Halaman yang Anda tuju tidak tersedia.</p>
        <a class="btn btn-primary mt-3" href="{{ route('product-services.index') }}">Lihat produk dan layanan</a>
    </div></div></section>
@endsection
