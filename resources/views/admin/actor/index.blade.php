@extends('layouts.app')

@section('page-title', 'Data Aktor')
@section('page-title-icon', 'fas fa-users')

@section('content')
<div style="background:white; border-radius:12px; padding:25px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

    {{-- Header --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
        <div>
            <h1 style="font-size:24px; font-weight:700; color:#333; margin:0;">Data Aktor</h1>
            <p style="color:#666; margin-top:5px; font-size:14px;">Manajemen data aktor/aktris</p>
        </div>
        <a href="{{ route('admin.actors.create') }}" 
           style="background:#5d61f1; color:white; padding:10px 20px; border-radius:8px; 
                  text-decoration:none; font-weight:600; font-size:14px;">
            <i class="fas fa-plus"></i> Tambah Aktor
        </a>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
    <div style="background:#e8f5e9; color:#2e7d32; padding:12px 15px; border-radius:6px; 
                margin-bottom:20px; border-left:4px solid #4caf50;">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    {{-- Table --}}
    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#f8f9fa; border-bottom:2px solid #eaeaea;">
                    <th style="padding:12px 15px; text-align:left; font-weight:600; color:#444; width:50px;">No</th>
                    <th style="padding:12px 15px; text-align:left; font-weight:600; color:#444; width:80px;">Profile</th>
                    <th style="padding:12px 15px; text-align:left; font-weight:600; color:#444;">Nama</th>
                    <th style="padding:12px 15px; text-align:left; font-weight:600; color:#444;">Tanggal Lahir</th>
                    <th style="padding:12px 15px; text-align:left; font-weight:600; color:#444;">Usia</th>
                    <th style="padding:12px 15px; text-align:left; font-weight:600; color:#444;">Gender</th>
                    <th style="padding:12px 15px; text-align:left; font-weight:600; color:#444; width:150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($actors as $actor)
                <tr style="border-bottom:1px solid #f0f0f0;">
                    <td style="padding:15px; color:#666;">
                        {{ $loop->iteration + ($actors->currentPage()-1)*$actors->perPage() }}
                    </td>
                    <td style="padding:15px;">
    @if(!empty($actor->photo))
        <img src="{{ asset('storage/' . $actor->photo) }}"
             alt="Foto {{ $actor->name_actor }}"
             style="width:48px; height:48px; object-fit:cover; border-radius:50%; border:2px solid #eee;">
    @else
        <div style="width:48px; height:48px; border-radius:50%; background:#f0f0f0; display:flex;
                    align-items:center; justify-content:center; color:#999; border:2px solid #eee;">
            <i class="fas fa-user"></i>
        </div>
    @endif
</td>

                    <td style="padding:15px; color:#333; font-weight:500;">
                        <div style="display:flex; align-items:center; gap:10px;">
                            <div style="width:40px; height:40px; background:{{ $actor->gender_color }}20; 
                                        border-radius:50%; display:flex; align-items:center; justify-content:center;">
                                <i class="{{ $actor->gender_icon }}" style="color:{{ $actor->gender_color }};"></i>
                            </div>
                            {{ $actor->name_actor }}
                        </div>
                    </td>
                    <td style="padding:15px; color:#666;">{{ $actor->formatted_birthdate }}</td>
                    <td style="padding:15px; color:#666;">
                        <span style="background:#f0f0f0; padding:4px 12px; border-radius:20px; font-size:13px;">
                            {{ $actor->age }} tahun
                        </span>
                    </td>
                    <td style="padding:15px;">
                        <span style="background:{{ $actor->gender_color }}20; color:{{ $actor->gender_color }};
                                    padding:6px 12px; border-radius:20px; font-size:13px;">
                            <i class="{{ $actor->gender_icon }}"></i> {{ $actor->gender_label }}
                        </span>
                    </td>
                    <td style="padding:15px;">
                        <div style="display:flex; gap:8px;">
                            <a href="{{ route('admin.actors.edit', $actor) }}" 
                               style="background:#2196F3; color:white; padding:6px 12px; border-radius:4px; 
                                      text-decoration:none; font-size:13px;">
                                <i class="fas fa-edit"></i> Ubah
                            </a>
                            
                            <form action="{{ route('admin.actors.destroy', $actor) }}" method="POST" 
                                  onsubmit="return confirm('Hapus aktor ini?')" style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        style="background:#f44336; color:white; padding:6px 12px; border-radius:4px; 
                                               border:none; font-size:13px; cursor:pointer;">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Empty State --}}
    @if($actors->isEmpty())
    <div style="padding:40px; text-align:center; color:#999;">
        <i class="fas fa-users" style="font-size:48px; margin-bottom:15px;"></i>
        <div style="font-size:16px; margin-bottom:5px;">Tidak ada data aktor</div>
        <div style="font-size:14px;">Silakan tambah data aktor terlebih dahulu</div>
    </div>
    @endif

    {{-- Pagination --}}
    @if($actors->hasPages())
    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:25px; 
                padding-top:20px; border-top:1px solid #eee;">
        <div style="color:#666; font-size:14px;">
            Menampilkan {{ $actors->firstItem() }} sampai {{ $actors->lastItem() }} dari {{ $actors->total() }} data
        </div>
        
        <div style="display:flex; gap:5px;">
            {{-- Previous --}}
            @if($actors->onFirstPage())
                <span style="padding:6px 12px; border:1px solid #ddd; border-radius:4px; color:#999; 
                            background:#f5f5f5;">
                    Previous
                </span>
            @else
                <a href="{{ $actors->previousPageUrl() }}" 
                   style="padding:6px 12px; border:1px solid #ddd; border-radius:4px; text-decoration:none; 
                          color:#5d61f1;">
                    Previous
                </a>
            @endif
            
            {{-- Next --}}
            @if($actors->hasMorePages())
                <a href="{{ $actors->nextPageUrl() }}" 
                   style="padding:6px 12px; border:1px solid #ddd; border-radius:4px; text-decoration:none; 
                          color:#5d61f1;">
                    Next
                </a>
            @else
                <span style="padding:6px 12px; border:1px solid #ddd; border-radius:4px; color:#999; 
                            background:#f5f5f5;">
                    Next
                </span>
            @endif
        </div>
    </div>
    @endif

</div>
@endsection