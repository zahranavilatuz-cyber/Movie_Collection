@extends('layouts.app')

@section('page-title', 'Edit Film')
@section('page-title-icon', 'fas fa-edit')

@section('content')
<div style="background:white; border-radius:12px; padding:30px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
        <div>
            <h1 style="font-size:24px; font-weight:700; color:#333; margin:0;">Edit Film</h1>
            <p style="color:#666; margin-top:5px; font-size:14px;">Edit data film: {{ $film->title }}</p>
        </div>
        <a href="{{ route('admin.films.index') }}"
           style="background:#f0f0f0; color:#333; padding:10px 20px; border-radius:8px;
                  text-decoration:none; font-weight:600; font-size:14px; display:flex;
                  align-items:center; gap:8px;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- FORM UPDATE --}}
    <form action="{{ route('admin.films.update', $film->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:25px; margin-bottom:25px;">
            <div>
                <div style="margin-bottom:20px;">
                    <label style="font-weight:600;">Judul Film *</label>
                    <input type="text" name="title" value="{{ old('title', $film->title) }}" required
                           style="width:100%; padding:12px; border:1px solid #ddd; border-radius:8px;">
                    @error('title')
                        <div style="color:#f44336; font-size:13px;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="margin-bottom:20px;">
                    <label style="font-weight:600;">Sutradara *</label>
                    <input type="text" name="director" value="{{ old('director', $film->director) }}" required
                           style="width:100%; padding:12px; border:1px solid #ddd; border-radius:8px;">
                    @error('director')
                        <div style="color:#f44336; font-size:13px;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="margin-bottom:20px;">
                    <label style="font-weight:600;">Tahun Rilis *</label>
                    <input type="number" name="release_year" value="{{ old('release_year', $film->release_year) }}" required
                           style="width:100%; padding:12px; border:1px solid #ddd; border-radius:8px;">
                    @error('release_year')
                        <div style="color:#f44336; font-size:13px;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="margin-bottom:20px;">
                    <label style="font-weight:600;">Durasi *</label>
                    <input type="number" name="duration" value="{{ old('duration', $film->duration) }}" required
                           style="width:100%; padding:12px; border:1px solid #ddd; border-radius:8px;">
                    @error('duration')
                        <div style="color:#f44336; font-size:13px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div>
                <div style="margin-bottom:20px;">
                    <label style="font-weight:600;">Genre *</label>
                    <select name="genre_id" required style="width:100%; padding:12px; border:1px solid #ddd; border-radius:8px;">
                        @foreach($genres as $genre)
                            <option value="{{ $genre->id }}" {{ (int)old('genre_id', $film->genre_id) === (int)$genre->id ? 'selected' : '' }}>
                                {{ $genre->name_genre }}
                            </option>
                        @endforeach
                    </select>
                    @error('genre_id')
                        <div style="color:#f44336; font-size:13px;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="margin-bottom:20px;">
                    <label style="font-weight:600;">Negara *</label>
                    <select name="country_id" required style="width:100%; padding:12px; border:1px solid #ddd; border-radius:8px;">
                        @foreach($countries as $country)
                            <option value="{{ $country->id }}" {{ (int)old('country_id', $film->country_id) === (int)$country->id ? 'selected' : '' }}>
                                {{ $country->name_country }}
                            </option>
                        @endforeach
                    </select>
                    @error('country_id')
                        <div style="color:#f44336; font-size:13px;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="margin-bottom:20px;">
                    <label style="font-weight:600;">Poster</label>
                    <input type="file" name="poster" style="width:100%;">
                    @error('poster')
                        <div style="color:#f44336; font-size:13px;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="margin-bottom:20px;">
                    <label style="font-weight:600;">Trailer</label>
                    <input type="file" name="trailer" style="width:100%;">
                    @error('trailer')
                        <div style="color:#f44336; font-size:13px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div style="margin-bottom:25px;">
            <label style="font-weight:600;">Deskripsi</label>
            <textarea name="description" rows="5"
                      style="width:100%; padding:12px; border:1px solid #ddd; border-radius:8px;">{{ old('description', $film->description) }}</textarea>
            @error('description')
                <div style="color:#f44336; font-size:13px;">{{ $message }}</div>
            @enderror
        </div>

        {{-- ACTORS (Tanpa JS, tanpa checkbox: datalist + input koma) --}}
        <div style="margin-bottom:25px;">
            <label style="font-weight:600; display:block; margin-bottom:8px;">Actors</label>

            @if(isset($actors) && $actors->count() > 0)
                @php
                    // Ambil aktor yang sudah terkait dengan film, jadi default value terisi.
                    // Pastikan relasi $film->actors sudah ada (many-to-many).
                    $defaultActorNames = $film->actors
                        ? $film->actors->pluck('name_actor')->implode(', ')
                        : '';
                @endphp

                <input
                    type="text"
                    name="actor_names"
                    list="actors-list"
                    placeholder="Ketik lalu pilih aktor. Untuk lebih dari 1, pisahkan dengan koma."
                    style="width:100%; padding:12px 15px; border:1px solid #ddd; border-radius:8px;"
                    value="{{ old('actor_names', $defaultActorNames) }}"
                >

                <datalist id="actors-list">
                    @foreach($actors as $actor)
                        <option value="{{ $actor->name_actor }}"></option>
                    @endforeach
                </datalist>

                <small style="color:#666; display:block; margin-top:8px;">
                    Pilih dari saran (klik/enter). Untuk banyak aktor, pisahkan dengan koma.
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

        <div style="display:flex; justify-content:space-between; border-top:1px solid #eee; padding-top:20px;">
            <div>
                <a href="{{ route('admin.films.show', $film->id) }}"
                   style="background:#4CAF50; color:white; padding:10px 20px; border-radius:8px; text-decoration:none;">
                    <i class="fas fa-eye"></i> Lihat Detail
                </a>

                <button type="button"
                        onclick="if(confirm('Hapus film ini?')) document.getElementById('delete-film-form').submit();"
                        style="background:#f44336; color:white; padding:10px 20px; border-radius:8px; border:none;">
                    <i class="fas fa-trash"></i> Hapus Film
                </button>
            </div>

            <button type="submit"
                    style="background:#5d61f1; color:white; padding:12px 30px; border-radius:8px; border:none;">
                <i class="fas fa-save"></i> Update Film
            </button>
        </div>
    </form>

    {{-- FORM DELETE (DI LUAR FORM UPDATE) --}}
    <form id="delete-film-form" action="{{ route('admin.films.destroy', $film->id) }}" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>

</div>
@endsection
