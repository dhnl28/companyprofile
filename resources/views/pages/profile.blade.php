@extends('layouts.app')

@section('title', 'Profil Perusahaan')
@section('description', 'Gambaran umum, sejarah singkat, visi, dan ringkasan misi PT Bank Central Asia Tbk dengan referensi resmi.')

@section('content')
    <section class="page-heading"><div class="container"><p class="eyebrow">TENTANG BCA</p><h1>Profil Perusahaan</h1><p>Perjalanan dan arah perusahaan.</p></div></section>
    <section class="section-space">
        <div class="container">
            <div class="row gy-4 gx-lg-5">
                <div class="col-lg-4">
                    <p class="eyebrow">GAMBARAN UMUM</p><h2>PT Bank<br>Central Asia Tbk</h2>
                    <figure class="mt-4 mb-0">
                        <img class="company-photo" src="{{ asset('images/company/menara-bca.jpg') }}" alt="Menara BCA, Jakarta" width="1440" height="799" loading="lazy">
                        <figcaption class="image-note mt-2">Menara BCA · Foto: BCA</figcaption>
                    </figure>
                </div>
                <div class="col-lg-8">
                    <p class="section-lead">Bank Central Asia (BCA) menjalankan kegiatan perbankan di Indonesia, dengan layanan bagi nasabah individu dan bisnis.</p>
                    <p>BCA mulai beroperasi pada 21 Februari 1957 di Jakarta. Perkembangan perusahaan mencakup perluasan layanan cabang, produk simpanan, serta kanal transaksi melalui ATM dan layanan digital.</p>
                    <dl class="company-facts row mb-0">
                        <dt class="col-sm-4">Nama perusahaan</dt><dd class="col-sm-8">PT Bank Central Asia Tbk</dd>
                        <dt class="col-sm-4">Bidang usaha</dt><dd class="col-sm-8">Perbankan</dd>
                        <dt class="col-sm-4">Kantor pusat</dt><dd class="col-sm-8">Menara BCA, Grand Indonesia, Jakarta</dd>
                        <dt class="col-sm-4">Website resmi</dt><dd class="col-sm-8"><a href="https://www.bca.co.id" target="_blank" rel="noopener noreferrer">www.bca.co.id <span aria-hidden="true">↗</span></a></dd>
                    </dl>
                </div>
            </div>
        </div>
    </section>
    <section class="section-space section-muted">
        <div class="container">
            <div class="row gx-lg-5 gy-4">
                <div class="col-lg-4"><p class="eyebrow">PERJALANAN PERUSAHAAN</p><h2>Sejarah singkat</h2><p class="text-body-secondary">Beberapa perkembangan dalam perjalanan BCA.</p></div>
                <div class="col-lg-8">
                    <ol class="history-list list-unstyled mb-0">
                        <li><span class="history-year">1957</span><div><h3 class="h5">Memulai kegiatan perbankan</h3><p>BCA mulai beroperasi pada 21 Februari, dengan kantor pusat di Jakarta.</p></div></li>
                        <li><span class="history-year">1970-an</span><div><h3 class="h5">Perkembangan perusahaan</h3><p>Nama perusahaan menjadi PT Bank Central Asia pada 1975. BCA kemudian menjadi bank devisa pada 1977.</p></div></li>
                        <li><span class="history-year">1980-an</span><div><h3 class="h5">Pengembangan jaringan dan tabungan</h3><p>BCA memperluas jaringan cabang, mengembangkan sistem layanan daring antarcabang, dan memperkenalkan Tahapan.</p></div></li>
                        <li><span class="history-year">2000-an</span><div><h3 class="h5">Perluasan kanal transaksi</h3><p>BCA melakukan penawaran saham perdana pada 2000. Pada periode berikutnya, pengembangan layanan mencakup KlikBCA dan m-BCA.</p></div></li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <section class="section-space">
        <div class="container">
            <div class="row gy-5 gx-lg-5">
                <div class="col-lg-5"><p class="eyebrow">VISI</p><h2>Arah perusahaan</h2><blockquote class="vision-quote">“Bank pilihan utama andalan masyarakat yang berperan sebagai pilar penting perekonomian Indonesia.”</blockquote></div>
                <div class="col-lg-7"><p class="eyebrow">MISI · RINGKASAN</p><h2 class="h3">Fokus dalam menjalankan usaha</h2><ol class="mission-list"><li>Mengembangkan kemampuan layanan pembayaran dan solusi finansial bagi kebutuhan individu serta usaha.</li><li>Menyesuaikan layanan dengan kebutuhan nasabah untuk mendukung kepuasan mereka.</li><li>Mengembangkan nilai perusahaan dan memberikan nilai bagi para pemangku kepentingan.</li></ol><p class="small text-body-secondary">Misi di atas diringkas untuk kebutuhan pembelajaran. Rumusan lengkap tersedia pada referensi resmi.</p></div>
            </div>
            <div class="source-note mt-5"><p class="mb-1">Referensi informasi</p><a href="https://www.bca.co.id/id/tentang-bca/korporasi/sejarah-bca" target="_blank" rel="noopener noreferrer">Sejarah BCA</a><span aria-hidden="true"> · </span><a href="https://www.bca.co.id/id/tentang-bca/korporasi/visi-misi" target="_blank" rel="noopener noreferrer">Visi dan misi BCA</a><p class="mb-0 mt-2">Diakses 10 Oktober 2026.</p></div>
        </div>
    </section>
@endsection
