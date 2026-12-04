@extends('layouts.app')

@section('title', 'Artikel & Berita')

@section('content')
<div class="container mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold mb-8">Artikel & Berita</h1>

    <div class="grid md:grid-cols-3 gap-6">
        @forelse($articles as $article)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            @if($article->image)
                <img src="{{ asset('storage/' . $article->image) }}" class="w-full h-48 object-cover">
            @endif
            <div class="p-4">
                <h2 class="font-semibold text-lg">{{ $article->title }}</h2>
                <p class="text-gray-600 text-sm mt-2">{{ Str::limit($article->content, 120) }}</p>
                <p class="text-xs text-gray-400 mt-3">{{ $article->created_at->format('d M Y') }}</p>
            </div>
        </div>
        @empty
        <p class="col-span-full text-center text-gray-500">Belum ada artikel.</p>
        @endforelse
    </div>
</div>
@endsection