@extends('user.layout.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4">

    {{-- ========================= --}}
    {{-- FILM FAVORITE SECTION --}}
    {{-- ========================= --}}
    @if(isset($favoriteFilms) && $favoriteFilms->count() > 0)
        <div class="mb-10">
            <div class="flex items-baseline justify-between gap-3 mb-4">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-slate-900">
                        Film Favorite
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Pilihan film terbaik semua orang!
                    </p>
                </div>

                <span class="hidden sm:inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold tracking-wide uppercase bg-amber-100 text-amber-700 border border-amber-200">
                    Top Picks
                </span>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white/60 shadow-sm backdrop-blur-sm p-4 sm:p-5">
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-x-6 gap-y-8">
                    @foreach($favoriteFilms as $film)
                        <div class="w-full group">

                            {{-- Poster --}}
                            <a href="{{ route('public.films.show', $film->id) }}" class="block">
                                <div class="bg-slate-100 overflow-hidden rounded-xl shadow-sm group-hover:shadow-md transition-shadow duration-200">
                                    <img
                                        src="{{ asset('storage/' . $film->poster) }}"
                                        alt="{{ $film->title }}"
                                        class="w-full aspect-[2/3] object-cover group-hover:scale-[1.02] transition-transform duration-200"
                                    >
                                </div>
                            </a>

                            {{-- Rating --}}
                            <div class="mt-2 text-amber-600 text-sm">
                                @php
                                    $rating = $film->averageRating();
                                @endphp
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $rating)
                                        ★
                                    @else
                                        ☆
                                    @endif
                                @endfor
                                <span class="ml-1">({{ $rating }})</span>
                            </div>

                            {{-- Judul --}}
                            <a href="{{ route('public.films.show', $film->id) }}"
                               class="mt-2 block text-amber-600 hover:text-amber-700 hover:underline text-base font-semibold leading-snug line-clamp-2">
                                 {{ $film->title }}
                            </a>

                            {{-- Info --}}
                            <div class="mt-0.5 text-[11px] text-slate-600 space-y-0.5">
                                <div class="truncate">
                                    <span class="font-medium text-slate-700">Director:</span>
                                    <span>{{ $film->director }}</span>
                                </div>
                                <div class="text-slate-500">
                                    <span class="font-medium">Release:</span>
                                    <span>{{ $film->release_year }}</span>
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif


    {{-- ========================= --}}
    {{-- FILM LIST UTAMA --}}
    {{-- ========================= --}}
    <div class="flex items-baseline justify-between gap-3 mb-6">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">
                Film
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Jelajahi koleksi film yang tersedia di MyCinéMate.
            </p>
        </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-x-6 gap-y-8">
        @forelse($films as $film)
            <div class="w-full group">

                {{-- Poster --}}
                <a href="{{ route('public.films.show', $film->id) }}" class="block">
                    <div class="bg-slate-100 overflow-hidden rounded-xl shadow-sm group-hover:shadow-md transition-shadow duration-200">
                        <img
                            src="{{ asset('storage/' . $film->poster) }}"
                            alt="{{ $film->title }}"
                            class="w-full aspect-[2/3] object-cover group-hover:scale-[1.02] transition-transform duration-200"
                        >
                    </div>
                </a>

                {{-- Judul --}}
                <a href="{{ route('public.films.show', $film->id) }}"
                   class="mt-2 block text-blue-600 hover:text-blue-700 hover:underline text-base font-semibold leading-snug line-clamp-2">
                    {{ $film->title }}
                </a>

                {{-- Info --}}
                <div class="mt-0.5 text-[11px] text-slate-600 space-y-0.5">
                    <div class="truncate">
                        <span class="font-medium text-slate-700">Director:</span>
                        <span>{{ $film->director }}</span>
                    </div>
                    <div class="text-slate-500">
                        <span class="font-medium">Release:</span>
                        <span>{{ $film->release_year }}</span>
                    </div>
                </div>

            </div>
        @empty
            <div class="col-span-full">
                <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 py-8 text-center">
                    <p class="text-sm text-slate-500">
                        Belum ada film tersedia untuk saat ini.
                    </p>
                </div>
            </div>
        @endforelse
    </div>

</div>
@endsection
