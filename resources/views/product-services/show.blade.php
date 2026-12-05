@extends('layouts.app')

@section('title', $productService->name)
@section('description', $productService->short_description)

@section('content')
    <div class="container pt-4">
        <nav aria-label="Breadcrumb"><ol class="breadcrumb small"><li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li><li class="breadcrumb-item"><a href="{{ route('product-services.index') }}">Produk &amp; Layanan</a></li><li class="breadcrumb-item active" aria-current="page">{{ $productService->name }}</li></ol></nav>
    </div>
    <article class="product-detail section-space pt-4">
        <div class="container">
            <div class="row gy-4 gx-lg-5 align-items-start">
                <div class="col-lg-5">
                    <figure class="mb-0">
                        <img class="detail-image" src="{{ asset(str_starts_with($productService->image, 'images/') ? $productService->image : 'storage/' . $productService->image) }}" alt="Visual {{ $productService->name }} dari BCA"
                            width="{{ $productService->slug === 'mybca' ? 636 : 375 }}"
                            height="{{ match ($productService->slug) { 'mybca' => 400, 'bca-mobile' => 812, default => 667 } }}">
                        <figcaption class="image-note mt-2">Gambar: <a href="{{ $productService->source_url }}" target="_blank" rel="noopener noreferrer">BCA</a></figcaption>
                    </figure>
                </div>
                <div class="col-lg-7">
                    <p class="eyebrow">{{ $productService->category }}</p>
                    <h1 class="detail-title mb-3">{{ $productService->name }}</h1>
                    <p class="section-lead">{{ $productService->short_description }}</p>
                    <p class="detail-description">{{ $productService->description }}</p>
                    @if (!empty($productService->features))
                        <h2 class="h4 mt-4">Fitur utama</h2>
                        <ul class="feature-list">
                            @foreach ($productService->features as $feature)
                                <li>{{ $feature }}</li>
                            @endforeach
                        </ul>
                    @endif
                    <div class="source-note mt-4"><p class="mb-2">Referensi produk</p><a href="{{ $productService->source_url }}" target="_blank" rel="noopener noreferrer">Informasi resmi {{ $productService->name }} di website BCA <span aria-hidden="true">↗</span></a><p class="mt-2 mb-0">Ketentuan produk mengikuti informasi resmi BCA yang berlaku.</p></div>
                    <a class="text-link mt-4" href="{{ route('product-services.index') }}"><span aria-hidden="true">←</span> Kembali ke katalog</a>
                </div>
            </div>
        </div>
    </article>
@endsection
