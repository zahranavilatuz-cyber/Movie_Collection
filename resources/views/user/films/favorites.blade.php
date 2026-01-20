@extends('user.layout.app')

@section('content')
<div style="max-width: 1000px; margin: 30px auto; padding: 0 16px;">

    <div style="margin-bottom:20px;">
        <h1 style="font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">
            ❤️ Film Favorite
        </h1>
        <p style="color:#64748b; font-size:14px;">
            Berdasarkan film yang paling sering dibuka oleh pengguna
        </p>
    </div>

    @if($films->isEmpty())
        <div style="
            background:#f8fafc;
            border-radius:12px;
            border:1px dashed #cbd5e1;
            padding:20px;
            text-align:center;
            color:#64748b;
            font-size:14px;
        ">
            Belum ada data favorit. Coba buka beberapa film dulu 🙂
        </div>
    @else
        <div style="display:flex; flex-direction:column; gap:12px;">
            @foreach($films as $film)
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
                    <div>
                        <div style="font-size:16px; font-weight:700; color:#0f172a;">
                            {{ $film->title }}
                        </div>
                        <div style="margin-top:4px; font-size:13px; color:#64748b;">
                            Tahun: {{ $film->release_year ?? '-' }} • 
                            Dibuka <strong>{{ $film->view_count }}</strong> kali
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
