@extends('layouts.app')

@section('page-title', 'Dashboard')

@section('content')
    
    <div style="display:flex; gap:20px;">

        {{-- Total Film --}}
        <div style="
            width:280px; 
            background:white; 
            padding:25px; 
            border-radius:15px; 
            box-shadow:0 4px 10px rgba(0,0,0,0.05);
            position:relative;
            border:1px solid #f0f0f0;
        ">
            <div style="font-size:18px; font-weight:600; color:#444;">Total Film</div>
            <div style="font-size:32px; font-weight:700; margin-top:5px;">
                {{ $totalFilm }}
            </div>

            <div style="
                width:45px; 
                height:45px; 
                border-radius:50%; 
                background:#2196F3;
                display:flex; 
                align-items:center; 
                justify-content:center;
                position:absolute;
                top:15px; 
                right:15px;
            ">
                <i class="fas fa-chart-bar" style="color:white; font-size:22px;"></i>
            </div>
        </div>

        {{-- Total Genre --}}
        <div style="
            width:280px; 
            background:white; 
            padding:25px; 
            border-radius:15px; 
            box-shadow:0 4px 10px rgba(0,0,0,0.05);
            position:relative;
            border:1px solid #f0f0f0;
        ">
            <div style="font-size:18px; font-weight:600; color:#444;">Total Genre</div>
            <div style="font-size:32px; font-weight:700; margin-top:5px;">
                {{ $totalGenre }}
            </div>

            <div style="
                width:45px; 
                height:45px; 
                border-radius:50%; 
                background:#3F51B5;
                display:flex; 
                align-items:center; 
                justify-content:center;
                position:absolute;
                top:15px; 
                right:15px;
            ">
                <i class="fas fa-tags" style="color:white; font-size:22px;"></i>
            </div>
        </div>

        {{-- Total Actor --}}
        <div style="
            width:280px; 
            background:white; 
            padding:25px; 
            border-radius:15px; 
            box-shadow:0 4px 10px rgba(0,0,0,0.05);
            position:relative;
            border:1px solid #f0f0f0;
        ">
            <div style="font-size:18px; font-weight:600; color:#444;">Total Actor</div>
            <div style="font-size:32px; font-weight:700; margin-top:5px;">
                {{ $totalActor }}
            </div>

            <div style="
                width:45px; 
                height:45px; 
                border-radius:50%; 
                background:#FF9800;
                display:flex; 
                align-items:center; 
                justify-content:center;
                position:absolute;
                top:15px; 
                right:15px;
            ">
                <i class="fas fa-user" style="color:white; font-size:22px;"></i>
            </div>
        </div>

    </div>

@endsection
