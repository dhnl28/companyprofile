<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-800 text-white p-4">
        <div class="container mx-auto">
            <a href="{{ route('admin.products') }}" class="font-bold text-xl">← Kembali</a>
        </div>
    </nav>

    <div class="container mx-auto mt-6 px-4 max-w-2xl">
        <div class="bg-white p-6 rounded shadow">
            <h1 class="text-2xl font-bold mb-6">Edit Produk</h1>

            <form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block font-medium">Nama Produk</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full border rounded px-3 py-2 mt-1">
                </div>

                <div class="mb-4">
                    <label class="block font-medium">Kategori</label>
                    <input type="text" name="category" value="{{ old('category', $product->category) }}" required class="w-full border rounded px-3 py-2 mt-1">
                </div>

                <div class="mb-4">
                    <label class="block font-medium">Deskripsi Singkat</label>
                    <input type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}" required class="w-full border rounded px-3 py-2 mt-1">
                </div>

                <div class="mb-4">
                    <label class="block font-medium">Deskripsi Lengkap</label>
                    <textarea name="description" rows="5" required class="w-full border rounded px-3 py-2 mt-1">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="mb-6">
                    <label class="block font-medium">Ganti Gambar (opsional)</label>
                    <input type="file" name="image" accept="image/*" class="mt-1">
                    @if($product->image)
                        <p class="text-sm text-gray-500 mt-1">Gambar saat ini: {{ $product->image }}</p>
                    @endif
                </div>

                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded">Update</button>
            </form>
        </div>
    </div>
</body>
</html>