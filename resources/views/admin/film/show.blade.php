@extends('layouts.app')

@section('page-title', 'Detail Film')
@section('page-title-icon', 'fas fa-info-circle')

@section('content')
<div style="background:white; border-radius:12px; padding:30px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">
    
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
        <div>
            <h1 style="font-size:24px; font-weight:700; color:#333; margin:0;">Detail Film</h1>
            <p style="color:#666; margin-top:5px; font-size:14px;">Informasi lengkap film</p>
        </div>
        <a href="{{ route('admin.films.index') }}" 
           style="background:#f0f0f0; color:#333; padding:10px 20px; border-radius:8px; 
                  text-decoration:none; font-weight:600; font-size:14px; display:flex; 
                  align-items:center; gap:8px; transition:background 0.3s;"
           onmouseover="this.style.background='#e0e0e0'"
           onmouseout="this.style.background='#f0f0f0'">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    
    <div style="display:grid; grid-template-columns:300px 1fr; gap:30px;">
        
        {{-- Kolom Poster --}}
        <div>
            @if($film->poster)
                <img src="{{ asset('storage/' . $film->poster) }}" 
                     alt="{{ $film->title }}"
                     style="width:100%; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
            @else
                <div style="width:100%; height:400px; background:#f0f0f0; border-radius:8px;
                            display:flex; align-items:center; justify-content:center;">
                    <i class="fas fa-film" style="font-size:60px; color:#999;"></i>
                </div>
            @endif
        </div>
        
        {{-- Kolom Informasi --}}
        <div>
            <h2 style="font-size:28px; font-weight:700; color:#333; margin-bottom:10px;">
                {{ $film->title }}
            </h2>
            
            <div style="display:flex; gap:15px; margin-bottom:20px;">
                <span style="background:#e8f4fd; color:#2196F3; padding:6px 12px; 
                            border-radius:20px; font-size:14px; font-weight:500;">
                    {{ $film->release_year }}
                </span>
                <span style="background:#e8eaf6; color:#3F51B5; padding:6px 12px; 
                            border-radius:20px; font-size:14px; font-weight:500;">
                    {{ $film->duration }} menit
                </span>
                <span style="background:#f1f8e9; color:#4CAF50; padding:6px 12px; 
                            border-radius:20px; font-size:14px; font-weight:500;">
                     {{ $film->genre->name_genre ?? 'N/A' }}
                </span>
            </div>
            
            <div style="margin-bottom:25px;">
                <h3 style="font-size:16px; font-weight:600; color:#444; margin-bottom:5px;">Sutradara</h3>
                <p style="font-size:16px; color:#333;">{{ $film->director }}</p>
            </div>
            
            <div style="margin-bottom:25px;">
                <h3 style="font-size:16px; font-weight:600; color:#444; margin-bottom:5px;">Negara</h3>
                <p style="font-size:16px; color:#333;">{{ $film->country->name_country ?? 'N/A' }}</p>
            </div>
            
            <div style="margin-bottom:25px;">
                <h3 style="font-size:16px; font-weight:600; color:#444; margin-bottom:5px;">Deskripsi</h3>
                <p style="font-size:15px; color:#333; line-height:1.6;">
                    {{ $film->description ?? 'Tidak ada deskripsi' }}
                </p>
            </div>
            
            <div style="display:flex; gap:15px; margin-top:30px;">
                <a href="{{ route('admin.films.edit', $film) }}" 
                   style="background:#2196F3; color:white; padding:10px 20px; border-radius:6px; 
                          text-decoration:none; font-weight:600; font-size:14px; display:flex; 
                          align-items:center; gap:8px; transition:background 0.3s;"
                   onmouseover="this.style.background='#0b7dda'"
                   onmouseout="this.style.background='#2196F3'">
                    <i class="fas fa-edit"></i> Edit Film
                </a>
                
                <form action="{{ route('admin.films.destroy', $film) }}" method="POST" style="margin:0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            onclick="return confirm('Apakah Anda yakin ingin menghapus film ini?')"
                            style="background:#f44336; color:white; padding:10px 20px; border-radius:6px; 
                                   border:none; font-weight:600; font-size:14px; cursor:pointer; 
                                   display:flex; align-items:center; gap:8px; transition:background 0.3s;"
                            onmouseover="this.style.background='#d32f2f'"
                            onmouseout="this.style.background='#f44336'">
                        <i class="fas fa-trash"></i> Hapus Film
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection