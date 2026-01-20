@extends('user.layout.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4">

    {{-- Header --}}
    <div class="flex items-end justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold">Film</h1>
        </div>

        {{-- Shortcut "All" --}}
        <a href="{{ route('public.country.index') }}"
           class="text-sm text-blue-600 hover:underline">
            Lihat Semua
        </a>
    </div>

    {{-- Grid Film --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-x-6 gap-y-8">
        @forelse($films as $film)
            <div class="w-full">
                {{-- Poster --}}
                <a href="{{ route('public.films.show', $film->id) }}" class="block">
                    <div class="bg-gray-100 overflow-hidden rounded-sm">
                        <img
                            src="{{ asset('storage/' . $film->poster) }}"
                            alt="{{ $film->title }}"
                            class="w-full aspect-[2/3] object-cover hover:opacity-95 transition"
                        >
                    </div>
                </a>

                {{-- Judul --}}
                <a href="{{ route('public.films.show', $film->id) }}"
                   class="mt-2 block text-blue-600 hover:underline text-base font-semibold leading-snug">
                    {{ $film->title }}
                </a>

                {{-- Info --}}
                <div class="mt-0.5 text-xs text-gray-600">
                    <div class="truncate">Director: {{ $film->director }}</div>
                    <div class="text-gray-500">Release: {{ $film->release_year }}</div>
                </div>
            </div>
        @empty
            <div class="col-span-full">
                <div class="bg-white border border-gray-100 rounded-xl p-6 text-gray-600 shadow-sm">
                    @if($selected)
                        Belum ada film untuk negara <span class="font-semibold">{{ $selected }}</span>.
                    @else
                        Belum ada film tersedia.
                    @endif
                </div>
            </div>
        @endforelse
    </div>


</div>
@endsection
