<footer class="site-footer">
    <div class="container">
        <div class="row gy-4 pb-4">
            <div class="col-lg-5">
                <p class="footer-brand mb-2">PT Bank Central Asia Tbk</p>
                <p class="footer-description mb-0">Informasi perusahaan, produk, dan layanan BCA<br class="d-none d-md-block"> untuk kebutuhan pembelajaran rekayasa web.</p>
            </div>
            <div class="col-6 col-lg-3">
                <p class="footer-label">Jelajahi</p>
                <ul class="list-unstyled footer-links mb-0">
                    <li><a href="{{ route('profile') }}">Profil Perusahaan</a></li>
                    <li><a href="{{ route('product-services.index') }}">Produk &amp; Layanan</a></li>
                    <li><a href="{{ route('contact') }}">Kontak</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-4">
                <p class="footer-label">Referensi resmi</p>
                <a class="footer-source" href="https://www.bca.co.id" target="_blank" rel="noopener noreferrer">Website resmi BCA <span aria-hidden="true">↗</span></a>
                <p class="footer-description mt-2 mb-0">Informasi produk dan ketentuan terkini tersedia di website resmi BCA. Logo dan gambar: BCA.</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p class="mb-0">Proyek akademik Praktikum Rekayasa Web. Bukan website resmi PT Bank Central Asia Tbk.</p>
            <span>Company Profile · {{ date('Y') }}</span>
        </div>
    </div>
</footer>
