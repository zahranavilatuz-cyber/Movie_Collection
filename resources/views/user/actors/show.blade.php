@extends('user.layout.app')

@section('content')
<div class="max-w-5xl mx-auto py-10 px-4">

    {{-- Back --}}
    <a href="javascript:history.back()"
       class="inline-flex items-center text-xs sm:text-sm text-blue-600 hover:text-blue-700 hover:underline mb-3">
        <span class="mr-1">&larr;</span> Kembali
    </a>

    <div class="mt-1 bg-white rounded-2xl shadow-md overflow-hidden border border-slate-100">
        <div class="grid grid-cols-1 md:grid-cols-3">

            {{-- LEFT: Avatar / foto aktor --}}
            <div class="bg-gradient-to-b from-slate-50 to-slate-100 md:border-r border-slate-100 p-6 flex flex-col items-center justify-center">

                @if(!empty($actor->photo))
                    {{-- Foto aktor dari CRUD --}}
                    <div class="w-36 h-36 sm:w-40 sm:h-40 rounded-full overflow-hidden shadow-md border border-slate-200 mb-4">
                        <img src="{{ asset('storage/' . $actor->photo) }}"
                             alt="{{ $actor->name_actor }}"
                             class="w-full h-full object-cover">
                    </div>
                @else
                    {{-- Avatar huruf awal nama --}}
                    <div class="w-28 h-28 sm:w-32 sm:h-32 rounded-full bg-blue-600 text-white flex items-center justify-center text-3xl sm:text-4xl font-bold shadow mb-4">
                        {{ strtoupper(mb_substr($actor->name_actor, 0, 1)) }}
                    </div>
                @endif

                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 text-center">
                    {{ $actor->name_actor }}
                </h1>

                {{-- Info singkat dari field yang ada di tabel actor --}}
                @if(!empty($actor->country) || !empty($actor->birth_place) || !empty($actor->birth_date))
                    <div class="mt-3 text-[11px] sm:text-xs text-slate-600 text-center space-y-1">
                        @if(!empty($actor->country))
                            <div class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-white/70 border border-slate-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                <span class="font-semibold">Country:</span>
                                <span>{{ $actor->country }}</span>
                            </div>
                        @endif

                        @if(!empty($actor->birth_place))
                            <div>
                                <span class="font-semibold">Birth Place:</span>
                                <span>{{ $actor->birth_place }}</span>
                            </div>
                        @endif

                        @if(!empty($actor->birth_date))
                            <div>
                                <span class="font-semibold">Birth Date:</span>
                                <span>{{ $actor->birth_date }}</span>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            {{-- RIGHT: Detail + filmografi --}}
            <div class="md:col-span-2 p-6 md:p-7 bg-white">

                {{-- Tentang aktor (tanggal lahir) --}}
                <div class="mb-6 pb-5 border-b border-slate-100">
                    <h2 class="text-base sm:text-lg font-semibold text-slate-900 mb-2 flex items-center gap-2">
                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-blue-50 text-blue-600 text-sm">
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <span>Tentang Aktor</span>
                    </h2>

                    <div class="text-sm text-slate-700 space-y-2 ml-0.5">
                        @if(!empty($actor->birthdate))
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="font-semibold">Tanggal Lahir:</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-50 border border-slate-200 text-xs sm:text-[13px]">
                                    {{ \Carbon\Carbon::parse($actor->birthdate)->translatedFormat('d F Y') }}
                                </span>
                            </div>
                        @else
                            <div class="text-slate-500 text-sm">
                                Tanggal lahir belum tersedia.
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Film yang dibintangi --}}
                <div>
                    <h2 class="text-base sm:text-lg font-semibold text-slate-900 mb-3 flex items-center gap-2">
                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-amber-50 text-amber-600 text-sm">
                            <i class="fa-solid fa-film"></i>
                        </span>
                        <span>Film yang Dibintangi</span>
                    </h2>

                    @if($actor->films->count())
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4">
                            @foreach($actor->films as $film)
                                <a href="{{ route('public.films.show', $film->id) }}"
                                   class="group block bg-slate-50 hover:bg-blue-50 border border-slate-200 hover:border-blue-200 rounded-lg px-3 py-3 text-xs sm:text-sm transition shadow-sm hover:shadow-md">
                                    <div class="font-semibold text-slate-800 group-hover:text-blue-700 line-clamp-2">
                                        {{ $film->title }}
                                    </div>
                                    <div class="mt-1 text-[11px] text-slate-500 flex items-center gap-1">
                                        <i class="fa-regular fa-calendar text-[10px]"></i>
                                        <span>{{ $film->release_year ?? '-' }}</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-slate-500">
                            Belum ada film tercatat untuk aktor ini.
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
