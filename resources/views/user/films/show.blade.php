@extends('user.layout.app')

@section('content')
<div class="max-w-5xl mx-auto py-8 px-4">

    {{-- Back --}}
    <a href="{{ auth()->check() ? route('user.home') : route('public.home') }}"
       class="text-sm text-blue-600 hover:underline">
        &larr; Kembali
    </a>

    {{-- TRAILER VIDEO --}}
    <div class="bg-white rounded-lg shadow p-3 mb-6">
        <h1 class="text-xl font-bold mb-3">{{ $film->title }}</h1>

        @if($film->trailer)
            <video
                class="w-full rounded-md"
                controls
                preload="metadata"
            >
                <source src="{{ asset('storage/' . $film->trailer) }}" type="video/mp4">
                Browser kamu tidak mendukung video.
            </video>
        @else
            <p class="text-sm text-gray-600">Trailer belum tersedia.</p>
        @endif
    </div>

    {{-- DETAIL FILM --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

        {{-- Poster --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            @if($film->poster)
                <img
                    src="{{ asset('storage/' . $film->poster) }}"
                    alt="{{ $film->title }}"
                    class="w-full object-cover"
                >
            @else
                <div class="p-5 text-sm text-gray-600">Poster belum ada</div>
            @endif
        </div>

        {{-- Info --}}
        <div class="md:col-span-2 bg-white rounded-lg shadow p-5">
            <div class="space-y-1.5 text-sm">
                <p><span class="font-semibold">Title:</span> {{ $film->title }}</p>
                <p><span class="font-semibold">Director:</span> {{ $film->director }}</p>
                <p><span class="font-semibold">Release Year:</span> {{ $film->release_year }}</p>
                <p><span class="font-semibold">Duration:</span> {{ $film->duration }} menit</p>
            </div>

            <div class="mt-4">
                <h2 class="font-bold text-base mb-1.5">Deskripsi</h2>
                <p class="text-sm text-gray-700 leading-relaxed">
                    {{ $film->description }}
                </p>
            </div>

            <div class="mt-5">
                <h2 class="font-bold text-base mb-2">Main Characters</h2>

                @if($film->actors && $film->actors->count())
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($film->actors as $actor)
                            <a href="{{ route('public.actors.show', $actor->id) }}"
                               class="px-2.5 py-1 bg-gray-100 rounded-full text-xs
                                      hover:bg-blue-100 hover:text-blue-700 transition">
                                {{ $actor->name_actor }}
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-600">Belum ada actor untuk film ini.</p>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection
