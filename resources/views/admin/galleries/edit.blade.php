<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Galeri</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-800 text-white p-4">
        <div class="container mx-auto">
            <a href="{{ route('admin.galleries') }}" class="font-bold text-xl">← Kembali</a>
        </div>
    </nav>

    <main class="container mx-auto mt-6 px-4 max-w-2xl">
        <div class="bg-white p-6 rounded shadow">
            <h1 class="text-2xl font-bold mb-6">Edit Galeri</h1>
            <form method="POST" action="{{ route('admin.galleries.update', $gallery->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label for="title" class="block font-medium">Judul</label>
                    <input id="title" type="text" name="title" value="{{ old('title', $gallery->title) }}" required
                        class="w-full border rounded px-3 py-2 mt-1">
                    @error('title') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>
                <div class="mb-6">
                    <label for="image" class="block font-medium">Ganti gambar (opsional)</label>
                    <input id="image" type="file" name="image" accept="image/*" class="mt-1">
                    @error('image') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="mt-3 h-40">
                </div>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded">Update</button>
            </form>
        </div>
    </main>
</body>
</html>
