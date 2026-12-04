<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-800 text-white p-4">
        <div class="container mx-auto flex justify-between">
            <a href="{{ route('admin.dashboard') }}" class="font-bold text-xl">← Dashboard</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="bg-red-600 px-4 py-1 rounded">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container mx-auto mt-6 px-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Kelola Produk/Layanan</h1>
            <a href="{{ route('admin.products.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">+ Tambah Produk</a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3 text-left">Nama</th>
                        <th class="p-3 text-left">Kategori</th>
                        <th class="p-3 text-left">Status</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr class="border-t">
                        <td class="p-3">{{ $product->name }}</td>
                        <td class="p-3">{{ $product->category }}</td>
                        <td class="p-3">{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="p-3 text-center">
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="text-blue-600 mr-3">Edit</a>
                            <a href="{{ route('admin.products.pdf') }}" class="bg-red-600 text-white px-4 py-2 rounded mr-2">Download PDF</a>
                            <a href="{{ route('admin.products.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">+ Tambah Produk</a>
                            <form method="POST" action="{{ route('admin.products.delete', $product->id) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600" onclick="return confirm('Yakin hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-4 text-center text-gray-500">Belum ada produk</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>