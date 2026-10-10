<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', 'Company Profile BCA untuk proyek akademik Praktikum Rekayasa Web.')">
    <meta name="theme-color" content="#005cab">
    <link rel="icon" href="{{ asset('images/brand/favicon-bca.png') }}" type="image/png">
    <title>@yield('title', 'Company Profile BCA') | Company Profile BCA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#main-content">Lewati ke konten utama</a>
    @include('partials.navbar')
    <main id="main-content" tabindex="-1">
        @yield('content')
    </main>
    @include('partials.footer')
</body>
</html>
