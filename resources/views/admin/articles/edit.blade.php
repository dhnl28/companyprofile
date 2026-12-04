<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Artikel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-800 text-white p-4">
        <div class="container mx-auto">
            <a href="{{ route('admin.articles') }}" class="font-bold text-xl">← Kembali</a>
        </div>
    </nav>

    <div class="container mx-auto mt-6 px-4 max-w-2xl">
        <div class="bg-white p-6 rounded shadow">
            <h1 class="text-2xl font-bold mb-6">Edit Artikel</h1>

            <form method="POST" action="{{ route('admin.articles.update', $article->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block font-medium">Judul</label>
                    <input type="text" name="title" value="{{ old('title', $article->title) }}" required class="w-full border rounded px-3 py-2 mt-1">
                </div>

                <div class="mb-4">
                    <label class="block font-medium">Isi Artikel</label>
                    <textarea name="content" rows="8" required class="w-full border rounded px-3 py-2 mt-1">{{ old('content', $article->content) }}</textarea>
                </div>

                <div class="mb-6">
                    <label class="block font-medium">Ganti Gambar (opsional)</label>
                    <input type="file" name="image" accept="image/*" class="mt-1">
                </div>

                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded">Update</button>
            </form>
        </div>
    </div>
</body>
</html>