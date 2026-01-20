@extends('layouts.app')

@section('page-title', 'Data Film')
@section('page-title-icon', 'fas fa-film')

@section('content')
<div style="background:white; border-radius:12px; padding:25px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

    {{-- Header dengan judul dan tombol tambah --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
        <div>
            <h1 style="font-size:24px; font-weight:700; color:#333; margin:0;">Data Film</h1>
            <p style="color:#666; margin-top:5px; font-size:14px;">Manajemen data film yang tersedia</p>
        </div>
        <a href="{{ route('admin.films.create') }}" 
           style="background:#5d61f1; color:white; padding:10px 20px; border-radius:8px; 
                  text-decoration:none; font-weight:600; font-size:14px; display:flex; 
                  align-items:center; gap:8px; transition:background 0.3s;"
           onmouseover="this.style.background='#4a4ee8'" 
           onmouseout="this.style.background='#5d61f1'">
            <i class="fas fa-plus"></i> Tambah Data Film
        </a>
    </div>

    {{-- Controls: Entries per page dan Search --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <div style="display:flex; align-items:center; gap:10px;">
            <span style="color:#666; font-size:14px;">Show</span>
            <select id="entries-per-page" style="padding:6px 12px; border:1px solid #ddd; border-radius:6px; font-size:14px;">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
            <span style="color:#666; font-size:14px;">entries</span>
        </div>

        <div style="display:flex; align-items:center; gap:10px;">
            <span style="color:#666; font-size:14px;">Search:</span>
            <div style="position:relative;">
                <i class="fas fa-search" 
                   style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#999;"></i>
                <input type="text" id="search-input" placeholder="Cari film, sutradara..." 
                       style="padding:8px 10px 8px 35px; border:1px solid #ddd; border-radius:6px; 
                              width:250px; font-size:14px; outline:none; transition:border 0.3s;"
                       onfocus="this.style.borderColor='#5d61f1'"
                       onblur="this.style.borderColor='#ddd'">
            </div>
        </div>
    </div>

    {{-- Tabel Data Film --}}
    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; border-spacing:0;">
            <thead>
                <tr style="background:#f8f9fa; border-bottom:2px solid #eaeaea;">
                    <th style="padding:12px 15px; text-align:left; font-weight:600; color:#444; font-size:14px; width:50px;">No</th>
                    <th style="padding:12px 15px; text-align:left; font-weight:600; color:#444; font-size:14px;">Judul Film</th>
                    <th style="padding:12px 15px; text-align:left; font-weight:600; color:#444; font-size:14px;">Poster</th>
                    <th style="padding:12px 15px; text-align:left; font-weight:600; color:#444; font-size:14px;">Trailer</th>
                    <th style="padding:12px 15px; text-align:left; font-weight:600; color:#444; font-size:14px;">Sutradara</th>
                    <th style="padding:12px 15px; text-align:left; font-weight:600; color:#444; font-size:14px;">Actors</th>
                    <th style="padding:12px 15px; text-align:left; font-weight:600; color:#444; font-size:14px;">Deskripsi</th>
                    <th style="padding:12px 15px; text-align:left; font-weight:600; color:#444; font-size:14px;">Tahun</th>
                    <th style="padding:12px 15px; text-align:left; font-weight:600; color:#444; font-size:14px;">Durasi</th>
                    <th style="padding:12px 15px; text-align:left; font-weight:600; color:#444; font-size:14px;">Genre</th>
                    <th style="padding:12px 15px; text-align:left; font-weight:600; color:#444; font-size:14px;">Negara</th>
                    <th style="padding:12px 15px; text-align:left; font-weight:600; color:#444; font-size:14px; width:120px;">Aksi</th>
                </tr>
            </thead>
            <tbody id="film-table-body">
                @forelse($films as $film)
                <tr style="border-bottom:1px solid #f0f0f0; transition:background 0.2s;" 
                    onmouseover="this.style.backgroundColor='#f9f9f9'"
                    onmouseout="this.style.backgroundColor='transparent'">
                    <td style="padding:15px; color:#666; font-size:14px;">{{ $loop->iteration + (($films->currentPage() - 1) * $films->perPage()) }}</td>
                    
                   {{-- Kolom Judul Film --}}
<td style="padding:15px; color:#333; font-weight:600; font-size:14px;">
    {{ $film->title }}
</td>

{{-- Kolom Poster --}}
<td style="padding:15px;">
    @if($film->poster)
        <img src="{{ asset('storage/' . $film->poster) }}" 
             alt="{{ $film->title }}"
             style="width:40px; height:60px; object-fit:cover; border-radius:4px;">
    @else
        <div style="width:40px; height:60px; background:#f0f0f0; border-radius:4px;
                    display:flex; align-items:center; justify-content:center;">
            <i class="fas fa-film" style="color:#999;"></i>
        </div>
    @endif
</td>

                  {{-- Kolom Trailer --}}
<td style="padding:15px; font-size:14px;">
    @if($film->trailer)
    <a href="{{ asset('storage/' . $film->trailer) }}" target="_blank">
        Play
    </a>
@endif
        <span style="color:#999;">-</span>
</td>


                    {{-- Kolom Sutradara --}}
<td style="padding:15px; color:#666; font-size:14px;">
    {{ $film->director }}
</td>
                    {{-- Kolom Actors --}}
<td style="padding:15px; color:#666; font-size:13px; max-width:220px;">
    @if($film->actors && $film->actors->count() > 0)
        <div style="display:flex; flex-wrap:wrap; gap:6px;">
            @foreach($film->actors->take(3) as $actor)
                <span style="background:#fff3e0; color:#ef6c00; padding:3px 10px; border-radius:20px; font-size:12px;">
                    {{ $actor->name_actor }}
                </span>
            @endforeach

            @if($film->actors->count() > 3)
                <span style="background:#f0f0f0; color:#666; padding:3px 10px; border-radius:20px; font-size:12px;">
                    +{{ $film->actors->count() - 3 }} lagi
                </span>
            @endif
        </div>
    @else
        <span style="color:#999;">-</span>
    @endif
</td>
                
                   {{-- Kolom Deskripsi --}}
<td style="padding:15px; color:#666; font-size:13px; max-width:300px;">
    {{ Str::limit($film->description, 50) }}
</td>

                  {{-- Kolom Tahun --}}
<td style="padding:15px; color:#666; font-size:14px;">
    <span style="background:#e8f4fd; color:#2196F3; padding:4px 10px;
                 border-radius:4px; font-size:13px; font-weight:500;">
        {{ $film->release_year }}
    </span>
                            </td>
                    
                    {{-- Kolom Durasi --}}
                    <td style="padding:15px; color:#666; font-size:14px;">
                        <span style="background:#f0f0f0; padding:4px 10px; border-radius:4px; font-size:13px;">
                            {{ $film->duration }} min
                        </span>
                    </td>
                    
                    {{-- Kolom Genre --}}
                    <td style="padding:15px; color:#666; font-size:14px;">
                        <span style="background:#e8eaf6; color:#3F51B5; padding:4px 12px; 
                                     border-radius:20px; font-size:13px;">
                            {{ $film->genre->name_genre ?? 'N/A' }}
                        </span>
                    </td>
                    
                    {{-- Kolom Negara --}}
                    <td style="padding:15px; color:#666; font-size:14px;">
                        <span style="background:#f1f8e9; color:#4CAF50; padding:4px 12px; 
                                     border-radius:20px; font-size:13px;">
                            {{ $film->country->name_country ?? 'N/A' }}
                        </span>
                    </td>
                    
                    {{-- Kolom Aksi --}}
                    <td style="padding:15px;">
                        <div style="display:flex; gap:8px;">
                            {{-- Tombol Detail --}}
                            <a href="{{ route('admin.films.show', $film->id) }}" 
                               style="background:#4CAF50; color:white; padding:6px 10px; border-radius:4px; 
                                      text-decoration:none; font-size:13px; font-weight:500; display:flex; 
                                      align-items:center; gap:5px; transition:background 0.3s;"
                               onmouseover="this.style.background='#388e3c'"
                               onmouseout="this.style.background='#4CAF50'"
                               title="Detail Film">
                                <i class="fas fa-eye" style="font-size:12px;"></i>
                            </a>
                            
                            {{-- Tombol Edit --}}
                            <a href="{{ route('admin.films.edit', $film->id) }}" 
                               style="background:#2196F3; color:white; padding:6px 10px; border-radius:4px; 
                                      text-decoration:none; font-size:13px; font-weight:500; display:flex; 
                                      align-items:center; gap:5px; transition:background 0.3s;"
                               onmouseover="this.style.background='#0b7dda'"
                               onmouseout="this.style.background='#2196F3'"
                               title="Ubah Film">
                                <i class="fas fa-edit" style="font-size:12px;"></i>
                            </a>
                            
                            {{-- Tombol Delete --}}
                            <form action="{{ route('admin.films.destroy', $film->id) }}" method="POST" style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus film ini?')"
                                        style="background:#f44336; color:white; padding:6px 10px; border-radius:4px; 
                                               border:none; font-size:13px; font-weight:500; cursor:pointer; 
                                               display:flex; align-items:center; gap:5px; transition:background 0.3s;"
                                        onmouseover="this.style.background='#d32f2f'"
                                        onmouseout="this.style.background='#f44336'"
                                        title="Hapus Film">
                                    <i class="fas fa-trash" style="font-size:12px;"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="padding:40px; text-align:center; color:#999;">
                        <i class="fas fa-film" style="font-size:48px; margin-bottom:15px; display:block;"></i>
                        <div style="font-size:16px; margin-bottom:5px;">Tidak ada data film</div>
                        <div style="font-size:14px;">Silakan tambah data film terlebih dahulu</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination dan Info --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:25px; padding-top:20px; border-top:1px solid #eee;">
        <div style="color:#666; font-size:14px;">
            Showing {{ $films->firstItem() ?? 0 }} to {{ $films->lastItem() ?? 0 }} of {{ $films->total() }} entries
        </div>
        
        <div style="display:flex; gap:5px;">
            {{-- Previous Button --}}
            <a href="{{ $films->previousPageUrl() }}" 
               style="padding:6px 12px; border:1px solid #ddd; border-radius:4px; 
                      text-decoration:none; color:#5d61f1; font-size:14px; 
                      {{ $films->onFirstPage() ? 'opacity:0.5; cursor:not-allowed;' : '' }}"
               {{ $films->onFirstPage() ? 'onclick="return false;"' : '' }}>
                Previous
            </a>
            
            {{-- Page Numbers --}}
            @for($i = 1; $i <= $films->lastPage(); $i++)
                @if($i == $films->currentPage())
                    <span style="padding:6px 12px; background:#5d61f1; color:white; border-radius:4px; font-size:14px;">
                        {{ $i }}
                    </span>
                @else
                    <a href="{{ $films->url($i) }}" 
                       style="padding:6px 12px; border:1px solid #ddd; border-radius:4px; 
                              text-decoration:none; color:#5d61f1; font-size:14px;">
                        {{ $i }}
                    </a>
                @endif
            @endfor
            
            {{-- Next Button --}}
            <a href="{{ $films->nextPageUrl() }}" 
               style="padding:6px 12px; border:1px solid #ddd; border-radius:4px; 
                      text-decoration:none; color:#5d61f1; font-size:14px;
                      {{ !$films->hasMorePages() ? 'opacity:0.5; cursor:not-allowed;' : '' }}"
               {{ !$films->hasMorePages() ? 'onclick="return false;"' : '' }}>
                Next
            </a>
        </div>
    </div>

</div>

{{-- Tambahkan Font Awesome untuk YouTube icon --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

{{-- Script untuk search dan pagination --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Search functionality
        const searchInput = document.getElementById('search-input');
        const rows = document.querySelectorAll('#film-table-body tr');
        
        searchInput.addEventListener('keyup', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
        
        // Entries per page functionality
        const entriesSelect = document.getElementById('entries-per-page');
        entriesSelect.value = '{{ request("per_page", 10) }}';
        
        entriesSelect.addEventListener('change', function() {
            const perPage = this.value;
            const url = new URL(window.location.href);
            url.searchParams.set('per_page', perPage);
            window.location.href = url.toString();
        });
    });
</script>
@endsection