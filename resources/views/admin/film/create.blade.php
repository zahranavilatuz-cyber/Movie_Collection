@extends('layouts.app')

@section('page-title', 'Tambah Film Baru')
@section('page-title-icon', 'fas fa-plus-circle')

@section('content')
<div style="background:white; border-radius:12px; padding:30px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

    {{-- Header --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
        <div>
            <h1 style="font-size:24px; font-weight:700; color:#333; margin:0;">Tambah Film Baru</h1>
            <p style="color:#666; margin-top:5px; font-size:14px;">Tambah data film baru ke dalam sistem</p>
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

    {{-- Form --}}
    <form action="{{ route('admin.films.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:25px; margin-bottom:25px;">

            {{-- Kolom Kiri --}}
            <div>
                {{-- Judul Film --}}
                <div style="margin-bottom:20px;">
                    <label style="display:block; font-weight:600; color:#444; margin-bottom:8px; font-size:14px;">
                        Judul Film <span style="color:#f44336;">*</span>
                    </label>
                    <input type="text" name="title" required
                           style="width:100%; padding:12px 15px; border:1px solid #ddd; border-radius:8px;"
                           placeholder="Masukkan judul film"
                           value="{{ old('title') }}">
                    @error('title')
                        <div style="color:#f44336; font-size:13px;">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Sutradara --}}
                <div style="margin-bottom:20px;">
                    <label style="font-weight:600; margin-bottom:8px; display:block;">Sutradara *</label>
                    <input type="text" name="director" required
                           style="width:100%; padding:12px 15px; border:1px solid #ddd; border-radius:8px;"
                           placeholder="Masukkan nama sutradara"
                           value="{{ old('director') }}">
                    @error('director')
                        <div style="color:#f44336; font-size:13px;">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tahun --}}
                <div style="margin-bottom:20px;">
                    <label style="font-weight:600; display:block; margin-bottom:8px;">Tahun Rilis *</label>
                    <input type="number" name="release_year" required
                           min="1900" max="{{ date('Y') + 5 }}"
                           style="width:100%; padding:12px 15px; border:1px solid #ddd; border-radius:8px;"
                           placeholder="Contoh: 2024"
                           value="{{ old('release_year', date('Y')) }}">
                </div>

                {{-- Durasi --}}
                <div style="margin-bottom:20px;">
                    <label style="font-weight:600; display:block; margin-bottom:8px;">Durasi (menit) *</label>
                    <input type="number" name="duration" required min="1" max="500"
                           style="width:100%; padding:12px 15px; border:1px solid #ddd; border-radius:8px;"
                           placeholder="Contoh: 120"
                           value="{{ old('duration') }}">
                    @error('duration')
                        <div style="color:#f44336;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Kolom Kanan --}}
            <div>
                {{-- Genre --}}
                <div style="margin-bottom:20px;">
                    <label style="display:block; font-weight:600; color:#444; margin-bottom:8px; font-size:14px;">
                        Genre <span style="color:#f44336;">*</span>
                    </label>

                    @if($genres && $genres->count() > 0)
                        <select name="genre_id" required
                                style="width:100%; padding:12px 15px; border:1px solid #ddd; border-radius:8px;
                                       font-size:14px; color:#333; outline:none; transition:border 0.3s; background:white;"
                                onfocus="this.style.borderColor='#5d61f1'"
                                onblur="this.style.borderColor='#ddd'">
                            <option value="">Pilih Genre</option>
                            @foreach($genres as $genre)
                                <option value="{{ $genre->id }}" {{ old('genre_id') == $genre->id ? 'selected' : '' }}>
                                    {{ $genre->name_genre }}
                                </option>
                            @endforeach
                        </select>
                    @else
                        <div style="padding:12px 15px; background:#fff3cd; border:1px solid #ffeaa7; border-radius:8px; color:#856404;">
                            <i class="fas fa-exclamation-triangle"></i> Tidak ada data genre.
                            <a href="{{ route('public.genre.index') }}" style="color:#856404; text-decoration:underline;">
                                Tambah genre terlebih dahulu
                            </a>
                        </div>
                        <input type="hidden" name="genre_id" value="">
                    @endif

                    @error('genre_id')
                        <div style="color:#f44336; font-size:13px; margin-top:5px;">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Country --}}
                <div style="margin-bottom:20px;">
                    <label style="font-weight:600; display:block; margin-bottom:8px;">Negara *</label>

                    @if($countries && $countries->count() > 0)
                        <select name="country_id" required
                                style="width:100%; padding:12px 15px; border:1px solid #ddd; border-radius:8px;">
                            <option value="">Pilih Negara</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}"
                                        {{ old('country_id') == $country->id ? 'selected' : '' }}>
                                    {{ $country->name_country }}
                                </option>
                            @endforeach
                        </select>
                    @else
                        <div style="padding:12px; background:#fff3cd; border-radius:8px;">
                            <i class="fas fa-exclamation-triangle"></i> Tidak ada data negara.
                        </div>
                    @endif
                </div>

                {{-- Poster --}}
                <div style="margin-bottom:20px;">
                    <label style="font-weight:600; display:block; margin-bottom:8px;">Poster Film</label>
                    <input type="file" name="poster" accept="image/*"
                           style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
                </div>

                {{-- Trailer --}}
                <div style="margin-bottom:20px;">
                    <label style="font-weight:600; display:block; margin-bottom:8px;">Video Trailer</label>
                    <input type="file" name="trailer" accept="video/*"
                           style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
                </div>
            </div>
        </div>

        {{-- Deskripsi --}}
        <div style="margin-bottom:25px;">
            <label style="font-weight:600; display:block; margin-bottom:8px;">Deskripsi / Sinopsis</label>
            <textarea name="description" rows="6"
                      style="width:100%; padding:12px; border:1px solid #ddd; border-radius:8px;">{{ old('description') }}</textarea>
        </div>

        {{-- Actors (Tanpa JS & tanpa Checkbox: pilih banyak pakai koma) --}}
<div style="margin-bottom:25px;">
    <label style="font-weight:600; display:block; margin-bottom:8px;">Actors</label>

    @if(isset($actors) && $actors->count() > 0)
        <input
            type="text"
            name="actor_names"
            list="actors-list"
            placeholder="Ketik lalu pilih aktor. Untuk lebih dari 1, pisahkan dengan koma. Contoh: Tom Holland, Zendaya"
            style="width:100%; padding:12px 15px; border:1px solid #ddd; border-radius:8px;"
            value="{{ old('actor_names') }}"
        >

        <datalist id="actors-list">
            @foreach($actors as $actor)
                <option value="{{ $actor->name_actor }}"></option>
            @endforeach
        </datalist>

        <small style="color:#666; display:block; margin-top:8px;">
            Pilih dari saran (klik/enter). Untuk banyak aktor, ketik nama berikutnya setelah tanda koma.
        </small>
    @else
        <div style="padding:12px; background:#fff3cd; border-radius:8px; color:#856404;">
            <i class="fas fa-exclamation-triangle"></i> Tidak ada data aktor.
        </div>
    @endif

    @error('actor_names')
        <div style="color:#f44336; font-size:13px; margin-top:5px;">{{ $message }}</div>
    @enderror
</div>


        {{-- Tombol --}}
        <div style="display:flex; justify-content:flex-end; gap:15px; border-top:1px solid #eee; padding-top:20px;">
            <a href="{{ route('admin.films.index') }}"
               style="background:#f0f0f0; padding:12px 25px; border-radius:8px; text-decoration:none;">
                <i class="fas fa-times"></i> Batal
            </a>

            <button type="submit"
                    style="background:#5d61f1; color:white; padding:12px 30px; border-radius:8px; border:none;">
                <i class="fas fa-save"></i> Simpan Film
            </button>
        </div>

        {{-- Debug (Opsional) --}}
        <div style="display:none;">
            <h4>Genres:</h4>
            @foreach($genres as $genre)
                <div>{{ $genre->id }} - {{ $genre->nama_genre }}</div>
            @endforeach

            <h4>Countries:</h4>
            @foreach($countries as $country)
                <div>{{ $country->id }} - {{ $country->name_country }}</div>
            @endforeach
        </div>

    </form>

</div>
@endsection
