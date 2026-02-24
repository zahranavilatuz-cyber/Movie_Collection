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

    {{-- Average Rating --}}
    <div class="flex items-center gap-2 mb-4 text-sm">
        <span class="text-yellow-500 text-lg">★</span>
        <span class="font-semibold text-gray-800">
            {{ number_format($film->ratings->avg('rating') ?? 0, 1) }} / 5
        </span>
        <span class="text-xs text-gray-500">
            ({{ $film->ratings->count() }} votes)
        </span>
    </div>

    {{-- Info Film --}}
    <div class="space-y-1.5 text-sm text-gray-700">
        <p><span class="font-semibold">Title:</span> {{ $film->title }}</p>
        <p><span class="font-semibold">Director:</span> {{ $film->director }}</p>
        <p><span class="font-semibold">Release Year:</span> {{ $film->release_year }}</p>
        <p><span class="font-semibold">Duration:</span> {{ $film->duration }} menit</p>
    </div>

    {{-- Deskripsi --}}
    <div class="mt-4">
        <h2 class="font-bold text-base mb-1.5">Deskripsi</h2>
        <p class="text-sm text-gray-700 leading-relaxed">
            {{ $film->description }}
        </p>
    </div>

    {{-- Actors --}}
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

    {{-- RATING FILM --}}
    <div class="mt-5 border-t pt-4">
        <h2 class="font-bold text-base mb-2">Rating</h2>

        @auth
            <form action="{{ route('films.rate', $film->id) }}" method="POST">
                @csrf
                <div class="flex gap-1">
                    @for($i = 1; $i <= 5; $i++)
                        <button
                            type="submit"
                            name="rating"
                            value="{{ $i }}"
                            class="text-2xl transition
                            {{
                              optional(
                                $film->ratings->where('user_id', auth()->id())->first()
                              )->rating >= $i
                              ? 'text-yellow-400'
                              : 'text-gray-300 hover:text-yellow-400'
                            }}">
                            ★
                        </button>
                    @endfor
                </div>
            </form>
        @else
            <p class="text-sm text-gray-500">
                Login untuk memberikan rating.
            </p>
        @endauth
    </div>
    {{-- KOMENTAR USER --}}
<div class="mt-6 border-t pt-4">
    <h2 class="font-bold text-base mb-3">Komentar</h2>

    {{-- Form komentar --}}
    @auth
        <form action="{{ route('films.comment', $film->id) }}" method="POST" class="mb-4">
            @csrf
            <textarea
                name="comment"
                rows="3"
                required
                class="w-full border rounded-md p-2 text-sm focus:ring focus:ring-blue-200"
                placeholder="Tulis komentar kamu tentang film ini..."
            ></textarea>

            <button
                type="submit"
                class="mt-2 px-4 py-1.5 bg-blue-600 text-white rounded-md text-sm hover:bg-blue-700">
                Kirim
            </button>
        </form>
    @else
        <p class="text-sm text-gray-500 mb-4">
            Login untuk menulis komentar.
        </p>
    @endauth

    {{-- Daftar komentar --}}
    @forelse($film->comments as $comment)
        <div class="mb-3 pb-3 border-b">

            <div class="flex justify-between items-start">
                <div>
                    {{-- Nama user --}}
                    <div class="text-sm font-semibold text-gray-800">
                        {{ $comment->user->name_users ?? 'User' }}
                    </div>

                    {{-- Waktu --}}
                    <div class="text-xs text-gray-500 mb-1">
                        {{ $comment->created_at->diffForHumans() }}
                    </div>
                </div>

                {{-- Tombol Hapus --}}
                @auth
    @if(auth()->id() === $comment->user_id || auth()->user()->role === 'admin')
        <form action="{{ route('films.comment.delete', $comment->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button 
                type="submit"
                class="text-xs text-red-500 hover:text-red-700">
                Hapus
            </button>
        </form>
    @endif
@endauth
            </div>

            <p class="text-sm text-gray-700 mt-1">
                {{ $comment->comment }}
            </p>

            {{-- Like Button --}}
            @auth
                <div class="mt-2 flex items-center gap-2">
                    <form action="{{ route('comments.like', $comment->id) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="flex items-center gap-1 text-xs {{ $comment->isLikedByUser() ? 'text-red-500' : 'text-gray-500' }} hover:text-red-500 transition">
                            <i class="fa-solid fa-heart"></i>
                            <span>{{ $comment->likes->count() }}</span>
                        </button>
                    </form>
                </div>
            @endauth

        </div>
    @empty
        <p class="text-sm text-gray-500">
            Belum ada komentar.
        </p>
    @endforelse
</div>


</div>
</div>
@endsection
