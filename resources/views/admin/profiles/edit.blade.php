<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil Perusahaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-800 text-white p-4">
        <div class="container mx-auto">
            <a href="{{ route('admin.profiles.index') }}" class="font-bold text-xl">← Kembali</a>
        </div>
    </nav>

    <main class="container mx-auto mt-6 px-4 max-w-2xl">
        <div class="bg-white p-6 rounded shadow">
            <h1 class="text-2xl font-bold mb-6">Edit Profil Perusahaan</h1>
            <form method="POST" action="{{ route('admin.profiles.update', $profile) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.profiles.form')
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded">Update</button>
            </form>
        </div>
    </main>
</body>
</html>
