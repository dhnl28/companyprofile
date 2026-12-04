<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Galeri</title>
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
        <h1 class="text-2xl font-bold mb-4">Kelola Galeri</h1>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <div class="bg-white p-6 rounded shadow mb-6">
            <h2 class="font-semibold mb-3">Upload Gambar Baru</h2>
            <form method="POST" action="{{ route('admin.galleries.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="block">Judul</label>
                    <input type="text" name="title" required class="w-full border rounded px-3 py-2">
                    @error('title') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>
                <div class="mb-3">
                    <label class="block">Gambar</label>
                    <input type="file" name="image" accept="image/*" required>
                    @error('image') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Upload</button>
            </form>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @forelse($galleries as $gallery)
            <div class="bg-white rounded shadow overflow-hidden">
                <img src="{{ asset('storage/' . $gallery->image) }}" class="w-full h-40 object-cover">
                <div class="p-3">
                    <p class="font-medium">{{ $gallery->title }}</p>
                    <div class="mt-2 flex items-center gap-3">
                        <a href="{{ route('admin.galleries.edit', $gallery->id) }}" class="text-blue-600 text-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.galleries.delete', $gallery->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 text-sm" onclick="return confirm('Hapus?')">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <p class="col-span-full text-center text-gray-500 py-10">Belum ada gambar</p>
            @endforelse
        </div>
    </div>
</body>
</html>