@extends('user.layout.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4">

    {{-- Header --}}
    <div class="flex items-end justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold">Film</h1>
           
        </div>

        {{-- Reset --}}
        <a href="{{ route('public.genre.index') }}"
           class="text-sm text-blue-600 hover:underline">
            Lihat Semua
        </a>
    </div>

    {{-- Grid Film --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-x-6 gap-y-8">
        @forelse($films as $film)
            <div>
                <a href="{{ route('public.films.show', $film->id) }}">
                    <div class="bg-gray-100 rounded-sm overflow-hidden">
                        <img
                            src="{{ asset('storage/' . $film->poster) }}"
                            alt="{{ $film->title }}"
                            class="w-full aspect-[2/3] object-cover hover:opacity-95 transition"
                        >
                    </div>
                </a>

                <a href="{{ route('public.films.show', $film->id) }}"
                   class="block mt-2 text-blue-600 hover:underline font-semibold text-base leading-snug">
                    {{ $film->title }}
                </a>

                <div class="text-xs text-gray-600 mt-0.5">
                    <div class="truncate">Director: {{ $film->director }}</div>
                    <div class="text-gray-500">
                        {{ $film->release_year }} • {{ $film->country->name_country ?? '-' }}
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full">
                <div class="bg-white border rounded-lg p-6 text-gray-600">
                    @if($selected)
                        Tidak ada film untuk genre
                        <span class="font-semibold">{{ $selected }}</span>.
                    @else
                        Belum ada film tersedia.
                    @endif
                </div>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if(method_exists($films, 'links'))
        <div class="mt-8">
            {{ $films->appends(request()->query())->links() }}
        </div>
    @endif

</div>
@endsection
