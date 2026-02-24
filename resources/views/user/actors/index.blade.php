@extends('user.layout.app')

@section('content')
<div style="max-width: 1200px; margin: 30px auto; padding: 0 16px;">

    <div style="margin-bottom:20px;">
        <h1 style="font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">
            🎭 Actors
        </h1>
        <p style="color:#64748b; font-size:14px;">
            Cari dan jelajahi aktor favorit kamu
        </p>
    </div>

    {{-- Filter Tabs --}}
    <div style="display:flex; gap:8px; margin-bottom:24px;">
        <a href="{{ route('public.actors.index') }}"
           style="padding:8px 16px; border-radius:8px; text-decoration:none; font-weight:600; font-size:14px; background:{{ !$gender ? '#2F6FB2' : '#f1f5f9' }}; color:{{ !$gender ? '#fff' : '#64748b' }};">
            All
        </a>
        <a href="{{ route('public.actors.index', ['gender' => 'L']) }}"
           style="padding:8px 16px; border-radius:8px; text-decoration:none; font-weight:600; font-size:14px; background:{{ $gender == 'L' ? '#2F6FB2' : '#f1f5f9' }}; color:{{ $gender == 'L' ? '#fff' : '#64748b' }};">
            Male
        </a>
        <a href="{{ route('public.actors.index', ['gender' => 'P']) }}"
           style="padding:8px 16px; border-radius:8px; text-decoration:none; font-weight:600; font-size:14px; background:{{ $gender == 'P' ? '#2F6FB2' : '#f1f5f9' }}; color:{{ $gender == 'P' ? '#fff' : '#64748b' }};">
            Female
        </a>
    </div>

    @if($actors->isEmpty())
        <div style="
            background:#f8fafc;
            border-radius:12px;
            border:1px dashed #cbd5e1;
            padding:40px;
            text-align:center;
            color:#64748b;
            font-size:16px;
        ">
            No actors found for this filter 😶
        </div>
    @else
        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:20px;">
            @foreach($actors as $actor)
                <div style="
                    background:#ffffff;
                    border-radius:12px;
                    padding:20px;
                    box-shadow:0 4px 12px rgba(0,0,0,0.08);
                    border:1px solid #e2e8f0;
                    text-align:center;
                    transition:transform 0.2s, box-shadow 0.2s;
                "
                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.12)';"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.08)';">

                    {{-- FOTO ACTOR --}}
                    @if($actor->photo)
                        <img src="{{ asset('storage/' . $actor->photo) }}"
                             alt="{{ $actor->name_actor }}"
                             style="
                                width:80px;
                                height:80px;
                                border-radius:50%;
                                object-fit:cover;
                                margin:0 auto 16px;
                                display:block;
                                box-shadow:0 4px 12px rgba(0,0,0,0.15);
                             ">
                    @else
                        <div style="
                            width:80px;
                            height:80px;
                            border-radius:50%;
                            background:#2F6FB2;
                            color:#fff;
                            font-size:32px;
                            font-weight:700;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            margin:0 auto 16px;
                            box-shadow:0 4px 12px rgba(47,111,178,0.3);
                        ">
                            {{ strtoupper(substr($actor->name_actor, 0, 1)) }}
                        </div>
                    @endif

                    {{-- Name --}}
                    <div style="font-size:18px; font-weight:700; color:#0f172a; margin-bottom:8px;">
                        {{ $actor->name_actor }}
                    </div>

                    {{-- Gender --}}
                    <div style="font-size:14px; color:#64748b; margin-bottom:12px;">
                        {{ $actor->gender == 'L' ? 'Male' : 'Female' }}
                    </div>

                    {{-- Birthdate --}}
                    <div style="font-size:13px; color:#64748b; margin-bottom:16px;">
                        Born: {{ \Carbon\Carbon::parse($actor->birthdate)->format('M d, Y') }}
                    </div>

                    {{-- Link --}}
                    <a href="{{ route('public.actors.show', $actor) }}"
                       style="
                            display:inline-block;
                            padding:8px 16px;
                            border-radius:8px;
                            background:#2F6FB2;
                            color:#ffffff;
                            text-decoration:none;
                            font-size:14px;
                            font-weight:600;
                            transition:background 0.2s;
                       "
                       onmouseover="this.style.background='#2563eb';"
                       onmouseout="this.style.background='#2F6FB2';">
                        View Details
                    </a>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div style="margin-top:40px; text-align:center;">
            {{ $actors->links() }}
        </div>
    @endif

</div>
@endsection
