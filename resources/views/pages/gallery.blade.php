@extends('layouts.app')

@section('title', 'Galeri')

@section('content')
<div class="container mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold mb-8">Galeri</h1>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @forelse($galleries as $gallery)
        <div class="bg-white rounded overflow-hidden shadow">
            <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-40 object-cover">
            <p class="p-2 text-sm text-center">{{ $gallery->title }}</p>
        </div>
        @empty
        <p class="col-span-full text-center text-gray-500">Belum ada gambar.</p>
        @endforelse
    </div>
</div>
@endsection