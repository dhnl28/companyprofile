<header class="site-header">
    <nav class="navbar navbar-expand-lg" data-bs-theme="dark" aria-label="Navigasi utama">
        <div class="container">
            <a class="navbar-brand site-brand" href="{{ route('home') }}" aria-label="Company Profile BCA — Beranda">
                <img class="brand-logo" src="{{ asset('images/brand/bca-logo-white.svg') }}" alt="BCA" width="123" height="55">
                <span class="brand-caption">COMPANY PROFILE</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Buka menu navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto gap-lg-3">
                    @foreach (['home' => 'Beranda', 'profile' => 'Profil Perusahaan', 'product-services.index' => 'Produk & Layanan', 'contact' => 'Kontak'] as $routeName => $label)
                        @php($isActive = $routeName === 'product-services.index' ? request()->routeIs('product-services.*') : request()->routeIs($routeName))
                        <li class="nav-item">
                            <a class="nav-link {{ $isActive ? 'active' : '' }}" href="{{ route($routeName) }}"
                                @if ($isActive) aria-current="page" @endif>{{ $label }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </nav>
</header>
