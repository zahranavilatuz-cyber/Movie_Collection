@extends('layouts.app')

@section('page-title', 'Edit Aktor')
@section('page-title-icon', 'fas fa-edit')

@section('content')
<div style="background:white; border-radius:12px; padding:30px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

    {{-- Header --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
        <div>
            <h1 style="font-size:24px; font-weight:700; color:#333; margin:0;">Edit Aktor</h1>
            <p style="color:#666; margin-top:5px; font-size:14px;">
                Edit data aktor: {{ $actor->name_actor }}
            </p>
        </div>
        <a href="{{ route('admin.actors.index') }}"
           style="background:#f0f0f0; color:#333; padding:10px 20px; border-radius:8px;
                  text-decoration:none; font-weight:600; font-size:14px;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- FORM UPDATE --}}
    <form action="{{ route('admin.actors.update', $actor) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div style="margin-bottom:25px;">

            {{-- Nama Aktor --}}
            <div style="margin-bottom:20px;">
                <label style="display:block; font-weight:600; color:#444; margin-bottom:8px;">
                    Nama Aktor/Aktris *
                </label>
                <input type="text" name="name_actor" required
                       style="width:100%; max-width:500px; padding:12px 15px; border:1px solid #ddd; border-radius:8px;"
                       value="{{ old('name_actor', $actor->name_actor) }}">
                @error('name_actor')
                    <div style="color:#f44336; font-size:13px; margin-top:5px;">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- Tanggal Lahir --}}
            <div style="margin-bottom:20px;">
                <label style="display:block; font-weight:600; color:#444; margin-bottom:8px;">
                    Tanggal Lahir *
                </label>
                <input type="date" name="birthdate" required
                       style="width:100%; max-width:300px; padding:12px 15px; border:1px solid #ddd; border-radius:8px;"
                       value="{{ old('birthdate', $actor->birthdate->format('Y-m-d')) }}">
                @error('birthdate')
                    <div style="color:#f44336; font-size:13px; margin-top:5px;">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- Gender --}}
            <div style="margin-bottom:20px;">
                <label style="display:block; font-weight:600; color:#444; margin-bottom:8px;">
                    Jenis Kelamin *
                </label>
                <div style="display:flex; gap:20px;">
                    <label style="display:flex; align-items:center; gap:10px; cursor:pointer;">
                        <input type="radio" name="gender" value="L" required
                               style="width:18px; height:18px;"
                               {{ old('gender', $actor->gender) == 'L' ? 'checked' : '' }}>
                        <div style="display:flex; align-items:center; gap:8px; padding:10px 20px; 
                                    border:1px solid #ddd; border-radius:8px;
                                    {{ old('gender', $actor->gender) == 'L' ? 'border-color:#2196F3; background:#e3f2fd;' : '' }}">
                            <i class="fas fa-male" style="color:#2196F3; font-size:18px;"></i>
                            <span>Laki-laki</span>
                        </div>
                    </label>

                    <label style="display:flex; align-items:center; gap:10px; cursor:pointer;">
                        <input type="radio" name="gender" value="P"
                               style="width:18px; height:18px;"
                               {{ old('gender', $actor->gender) == 'P' ? 'checked' : '' }}>
                        <div style="display:flex; align-items:center; gap:8px; padding:10px 20px; 
                                    border:1px solid #ddd; border-radius:8px;
                                    {{ old('gender', $actor->gender) == 'P' ? 'border-color:#E91E63; background:#fce4ec;' : '' }}">
                            <i class="fas fa-female" style="color:#E91E63; font-size:18px;"></i>
                            <span>Perempuan</span>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Profile (Foto) --}}
            <div style="margin-bottom:20px;">
                <label style="display:block; font-weight:600; color:#444; margin-bottom:8px;">
                    Profile (Foto)
                </label>

                <div style="display:flex; align-items:center; gap:12px;">
                    <div id="photoPreview"
                         style="width:40px; height:40px; border-radius:50%; background:#f0f0f0;
                                display:flex; align-items:center; justify-content:center;
                                overflow:hidden; border:1px solid #ddd;">
                        @if(!empty($actor->photo))
                            <img src="{{ asset('storage/' . $actor->photo) }}"
                                 alt="Foto {{ $actor->name_actor }}"
                                 style="width:100%; height:100%; object-fit:cover;">
                        @else
                            <i class="fas fa-user" style="color:#999;"></i>
                        @endif
                    </div>

                    <input type="file" name="photo" accept="image/*" onchange="previewPhoto(this)"
                           style="width:100%; max-width:500px; padding:12px 15px; border:1px solid #ddd; border-radius:8px;">
                </div>

                @error('photo')
                    <div style="color:#f44336; font-size:13px; margin-top:5px;">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- Info --}}
            <div style="background:#f9f9f9; padding:15px; border-radius:8px; margin-top:20px;
                        border-left:4px solid #5d61f1;">
                <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
                    <i class="fas fa-info-circle" style="color:#5d61f1;"></i>
                    <div style="font-weight:600; color:#333;">Informasi Aktor</div>
                </div>
                <div style="display:grid; grid-template-columns:repeat(2,1fr); gap:15px; font-size:14px;">
                    <div>
                        <div style="color:#666;">Usia saat ini:</div>
                        <div style="font-weight:500;">{{ $actor->age }} tahun</div>
                    </div>
                    <div>
                        <div style="color:#666;">Dibuat:</div>
                        <div>{{ $actor->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tombol --}}
        <div style="display:flex; justify-content:space-between; align-items:center;
                    border-top:1px solid #eee; padding-top:20px;">

            {{-- Tombol kiri: DELETE (di luar form update) --}}
            <div>
                <button type="submit" form="delete-form"
                        style="background:#f44336; color:white; padding:10px 20px; border-radius:8px;
                               border:none; font-weight:600; font-size:14px; cursor:pointer;"
                        onclick="return confirm('Hapus aktor ini?')">
                    <i class="fas fa-trash"></i> Hapus Aktor
                </button>
            </div>

            <div style="display:flex; gap:15px;">
                <a href="{{ route('admin.actors.index') }}"
                   style="background:#f0f0f0; color:#333; padding:12px 25px; border-radius:8px;
                          text-decoration:none; font-weight:600; font-size:14px;">
                    <i class="fas fa-times"></i> Batal
                </a>

                <button type="submit"
                        style="background:#5d61f1; color:white; padding:12px 30px; border-radius:8px;
                               border:none; font-weight:600; font-size:14px; cursor:pointer;">
                    <i class="fas fa-save"></i> Update Aktor
                </button>
            </div>
        </div>
    </form>

    {{-- FORM DELETE (TERPISAH, TANPA UBAH TAMPILAN) --}}
    <form id="delete-form" action="{{ route('admin.actors.destroy', $actor) }}" method="POST">
        @csrf
        @method('DELETE')
    </form>

</div>

<script>
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            const preview = document.getElementById('photoPreview');
            preview.innerHTML = `<img src="${e.target.result}" style="width:100%; height:100%; object-fit:cover;">`;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
