@extends('user.layout.app')

@section('content')
<div style="max-width: 1000px; margin: 30px auto; padding: 0 16px;">

    <div style="margin-bottom:20px;">
        <h1 style="font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">
            ❤️ Film Favorite
        </h1>
        <p style="color:#64748b; font-size:14px;">
            Berdasarkan rating pengguna
        </p>
    </div>

    @if($favoriteFilms->isEmpty())
        <div style="
            background:#f8fafc;
            border-radius:12px;
            border:1px dashed #cbd5e1;
            padding:20px;
            text-align:center;
            color:#64748b;
            font-size:14px;
        ">
            Belum ada film dengan rating 😶
        </div>
    @else
        <div style="display:flex; flex-direction:column; gap:12px;">
            @foreach($favoriteFilms as $film)
                @php
                    $avgRating = round($film->ratings_avg_rating ?? 0);
                    $ratingValue = $film->ratings_avg_rating ?? 0;
                    $ratingCount = $film->ratings_count ?? 0;
                @endphp

                <div style="
                    display:flex;
                    justify-content:space-between;
                    align-items:center;
                    background:#ffffff;
                    border-radius:12px;
                    padding:14px 18px;
                    box-shadow:0 6px 18px rgba(15,23,42,0.06);
                    border:1px solid #e2e8f0;
                ">
                    <div style="display:flex; flex-direction:column; gap:8px;">
                        {{-- Poster --}}
                        @if($film->poster)
                            <img src="{{ asset('storage/' . $film->poster) }}" alt="{{ $film->title }}" style="width:100px; height:150px; object-fit:cover; border-radius:8px;">
                        @else
                            <div style="width:100px; height:150px; background:#f8fafc; border-radius:8px; display:flex; align-items:center; justify-content:center; color:#64748b; font-size:12px;">Poster belum ada</div>
                        @endif

                        {{-- ⭐ Average Rating --}}
                        <div style="font-size:14px;">
                            @for($i = 1; $i <= 5; $i++)
                                <span style="color: {{ $i <= $avgRating ? '#facc15' : '#e5e7eb' }}">
                                    ★
                                </span>
                            @endfor

                            <span style="color:#64748b; font-size:12px; margin-left:4px;">
                                ({{ number_format($ratingValue, 1) }})
                            </span>
                        </div>

                        {{-- 🎬 Judul Film --}}
                        <div style="font-size:16px; font-weight:700; color:#0f172a;">
                            {{ $film->title }}
                        </div>

                        <div style="font-size:13px; color:#64748b;">
                            Tahun: {{ $film->release_year ?? '-' }} • 
                            {{ $ratingCount }} rating
                        </div>
                    </div>

                    <a href="{{ route('public.films.show', $film->id) }}"
                       style="
                            padding:8px 14px;
                            border-radius:999px;
                            background:#2F6FB2;
                            color:#ffffff;
                            text-decoration:none;
                            font-size:13px;
                            font-weight:600;
                       ">
                        Lihat Detail
                    </a>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
