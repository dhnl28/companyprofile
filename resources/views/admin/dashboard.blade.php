<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-800 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Admin Panel - Company Profile BCA</h1>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <div class="container mx-auto mt-8 px-4">
        <h2 class="text-2xl font-semibold mb-6">Dashboard</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-medium text-gray-700">Total Produk/Layanan</h3>
                <p class="text-3xl font-bold text-blue-600 mt-2">{{ $totalProduk }}</p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-medium text-gray-700">Artikel/Berita</h3>
                <p class="text-3xl font-bold text-green-600 mt-2">{{ $totalArtikel }}</p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-medium text-gray-700">Galeri</h3>
                <p class="text-3xl font-bold text-purple-600 mt-2">{{ $totalGaleri }}</p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-medium text-gray-700">Profil Perusahaan</h3>
                <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $totalProfil }}</p>
            </div>
        </div>

        <div class="mt-8 bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-medium mb-4">Menu Pengelolaan</h3>
            <ul class="space-y-2">
                <li><a href="{{ route('admin.products') }}" class="text-blue-600 hover:underline">Kelola Produk/Layanan</a></li>
                <li><a href="{{ route('admin.articles') }}" class="text-blue-600 hover:underline">Kelola Artikel</a></li>
                <li><a href="{{ route('admin.galleries') }}" class="text-blue-600 hover:underline">Kelola Galeri</a></li>
                <li><a href="{{ route('admin.profiles.index') }}" class="text-blue-600 hover:underline">Kelola Profil Perusahaan</a></li>
            </ul>
        </div>
    </div>
</body>
</html>