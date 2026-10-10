@extends('layouts.app')

@section('title', 'Kontak')
@section('description', 'Informasi kanal resmi Halo BCA, email, WhatsApp, dan alamat kantor pusat BCA.')

@section('content')
    <section class="page-heading"><div class="container"><p class="eyebrow">INFORMASI &amp; BANTUAN</p><h1>Kontak</h1><p>Kanal resmi untuk informasi produk dan layanan BCA.</p></div></section>
    <section class="section-space">
        <div class="container">
            <div class="row gy-5 gx-lg-5">
                <div class="col-lg-7">
                    <p class="eyebrow">LAYANAN NASABAH</p><h2>Hubungi Halo BCA</h2>
                    <p class="text-body-secondary">Gunakan kanal berikut untuk menghubungi layanan pelanggan resmi BCA.</p>
                    <dl class="contact-list mb-0">
                        <div><dt>Telepon</dt><dd><a class="contact-value" href="tel:1500888">1500888</a><span>Halo BCA</span></dd></div>
                        <div><dt>Email</dt><dd><a class="contact-value" href="mailto:halobca@bca.co.id">halobca@bca.co.id</a><span>Informasi dan layanan pelanggan</span></dd></div>
                        <div><dt>WhatsApp</dt><dd><a class="contact-value" href="https://wa.me/628111500998" target="_blank" rel="noopener noreferrer">0811 1500 998 <span class="d-inline" aria-hidden="true">↗</span></a><span>Kanal WhatsApp resmi BCA</span></dd></div>
                    </dl>
                </div>
                <div class="col-lg-5">
                    <aside class="office-panel">
                        <img class="office-photo" src="{{ asset('images/company/menara-bca.jpg') }}" alt="Foto Menara BCA, Jakarta, dari BCA" width="1440" height="799" loading="lazy">
                        <p class="eyebrow">KANTOR PUSAT</p><h2 class="h4">Menara BCA</h2>
                        <address class="mb-4">Grand Indonesia<br>Jl. MH Thamrin No. 1<br>Jakarta 10310</address>
                        <a class="text-link" href="https://www.bca.co.id" target="_blank" rel="noopener noreferrer">Website resmi BCA <span aria-hidden="true">↗</span></a>
                        <hr class="my-4"><p class="small text-body-secondary mb-0">Website ini adalah proyek akademik. Layanan pelanggan dilakukan melalui kanal resmi di halaman ini.</p>
                    </aside>
                </div>
            </div>
            <div class="source-note mt-5"><p class="mb-1">Referensi informasi</p><a href="https://www.bca.co.id/id/Individu/layanan/Customer-Service/HaloBCA" target="_blank" rel="noopener noreferrer">Kanal layanan Halo BCA</a><span aria-hidden="true"> · </span><a href="https://www.bca.co.id/id/tentang-bca/korporasi/visi-misi" target="_blank" rel="noopener noreferrer">Informasi kantor pusat BCA</a><p class="mb-0 mt-2">Diakses 10 Oktober 2026.</p></div>
        </div>
    </section>
@endsection
