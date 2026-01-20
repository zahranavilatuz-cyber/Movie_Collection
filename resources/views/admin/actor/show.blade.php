@extends('layouts.app')

@section('page-title', 'Detail Aktor')
@section('page-title-icon', 'fas fa-user')

@section('content')
<div style="background:white; border-radius:12px; padding:30px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

    {{-- Header --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
        <div>
            <h1 style="font-size:24px; font-weight:700; color:#333; margin:0;">Detail Aktor</h1>
            <p style="color:#666; margin-top:5px; font-size:14px;">Informasi lengkap aktor</p>
        </div>
        <a href="{{ route('actors.index') }}" 
           style="background:#f0f0f0; color:#333; padding:10px 20px; border-radius:8px; 
                  text-decoration:none; font-weight:600; font-size:14px;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- Detail --}}
    <div style="display:grid; grid-template-columns:200px 1fr; gap:30px;">

        {{-- Foto/Icon --}}
        <div style="text-align:center;">
            <div style="width:150px; height:150px; background:{{ $actor->gender_color }}20; 
                        border-radius:50%; display:flex; align-items:center; justify-content:center; 
                        margin:0 auto 20px; border:3px solid {{ $actor->gender_color }};">
                <i class="{{ $actor->gender_icon }}" style="font-size:60px; color:{{ $actor->gender_color }};"></i>
            </div>
            
            <div style="display:flex; flex-direction:column; gap:10px;">
                <a href="{{ route('actors.edit', $actor) }}" 
                   style="background:#2196F3; color:white; padding:10px; border-radius:6px; 
                          text-decoration:none; font-weight:600; text-align:center;">
                    <i class="fas fa-edit"></i> Edit
                </a>
                
                <form action="{{ route('actors.destroy', $actor) }}" method="POST"
                      onsubmit="return confirm('Hapus aktor ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            style="width:100%; background:#f44336; color:white; padding:10px; 
                                   border-radius:6px; border:none; font-weight:600; cursor:pointer;">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>

        {{-- Informasi --}}
        <div>
            <h2 style="font-size:28px; font-weight:700; color:#333; margin-bottom:15px;">
                {{ $actor->name_actor }}
            </h2>
            
            {{-- Badge Gender --}}
            <div style="margin-bottom:25px;">
                <span style="background:{{ $actor->gender_color }}20; color:{{ $actor->gender_color }};
                            padding:8px 16px; border-radius:20px; font-size:14px; font-weight:600;">
                    <i class="{{ $actor->gender_icon }}"></i> {{ $actor->gender_label }}
                </span>
            </div>

            {{-- Grid Informasi --}}
            <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:20px; margin-bottom:30px;">
                <div>
                    <div style="font-size:14px; color:#666; margin-bottom:5px;">Tanggal Lahir</div>
                    <div style="font-size:18px; font-weight:500; color:#333;">
                        {{ $actor->formatted_birthdate }}
                    </div>
                </div>
                
                <div>
                    <div style="font-size:14px; color:#666; margin-bottom:5px;">Usia</div>
                    <div style="font-size:18px; font-weight:500; color:#333;">
                        {{ $actor->age }} tahun
                    </div>
                </div>
                
                <div>
                    <div style="font-size:14px; color:#666; margin-bottom:5px;">Dibuat</div>
                    <div style="font-size:15px; color:#333;">
                        {{ $actor->created_at->format('d F Y H:i') }}
                    </div>
                </div>
                
                <div>
                    <div style="font-size:14px; color:#666; margin-bottom:5px;">Diupdate</div>
                    <div style="font-size:15px; color:#333;">
                        {{ $actor->updated_at->format('d F Y H:i') }}
                    </div>
                </div>
            </div>

            {{-- Informasi Sistem --}}
            <div style="background:#f9f9f9; padding:20px; border-radius:8px;">
                <div style="display:flex; align-items:center; gap:10px; margin-bottom:15px;">
                    <i class="fas fa-database" style="color:#5d61f1;"></i>
                    <h3 style="font-size:16px; font-weight:600; color:#333; margin:0;">Informasi Sistem</h3>
                </div>
                <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:15px; font-size:14px;">
                    <div>
                        <div style="color:#666;">ID Aktor</div>
                        <div style="color:#333; font-weight:500;">{{ $actor->id }}</div>
                    </div>
                    <div>
                        <div style="color:#666;">Format Database</div>
                        <div style="color:#333; font-weight:500;">{{ $actor->birthdate->format('Y-m-d') }}</div>
                    </div>
                    <div>
                        <div style="color:#666;">Data Model</div>
                        <div style="color:#333; font-weight:500;">Actor</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection