@extends('layouts.app')

@section('page-title', 'Tambah Aktor Baru')
@section('page-title-icon', 'fas fa-user-plus')

@section('content')
<div style="background:white; border-radius:12px; padding:30px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

    {{-- Header --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
        <div>
            <h1 style="font-size:24px; font-weight:700; color:#333; margin:0;">Tambah Aktor Baru</h1>
            <p style="color:#666; margin-top:5px; font-size:14px;">Tambah data aktor/aktris baru</p>
        </div>
        <a href="{{ route('admin.actors.index') }}"
           style="background:#f0f0f0; color:#333; padding:10px 20px; border-radius:8px;
                  text-decoration:none; font-weight:600; font-size:14px;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- Form --}}
    <form action="{{ route('admin.actors.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div style="margin-bottom:25px;">

            {{-- Nama Aktor --}}
            <div style="margin-bottom:20px;">
                <label style="display:block; font-weight:600; color:#444; margin-bottom:8px;">
                    Nama Aktor/Aktris *
                </label>
                <input type="text" name="name_actor" required
                       style="width:100%; max-width:500px; padding:12px 15px; border:1px solid #ddd; border-radius:8px;"
                       placeholder="Masukkan nama lengkap"
                       value="{{ old('name_actor') }}">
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
                       value="{{ old('birthdate') }}">
                <div style="color:#888; font-size:12px; margin-top:5px;">
                    Pilih tanggal lahir aktor/aktris
                </div>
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
                               {{ old('gender') == 'L' ? 'checked' : '' }}>
                        <div style="display:flex; align-items:center; gap:8px; padding:10px 20px;
                                    border:1px solid #ddd; border-radius:8px; transition:border 0.3s;"
                             onmouseover="this.style.borderColor='#2196F3'"
                             onmouseout="this.style.borderColor='#ddd'">
                            <i class="fas fa-male" style="color:#2196F3; font-size:18px;"></i>
                            <span>Laki-laki</span>
                        </div>
                    </label>

                    <label style="display:flex; align-items:center; gap:10px; cursor:pointer;">
                        <input type="radio" name="gender" value="P"
                               style="width:18px; height:18px;"
                               {{ old('gender') == 'P' ? 'checked' : '' }}>
                        <div style="display:flex; align-items:center; gap:8px; padding:10px 20px;
                                    border:1px solid #ddd; border-radius:8px; transition:border 0.3s;"
                             onmouseover="this.style.borderColor='#E91E63'"
                             onmouseout="this.style.borderColor='#ddd'">
                            <i class="fas fa-female" style="color:#E91E63; font-size:18px;"></i>
                            <span>Perempuan</span>
                        </div>
                    </label>
                </div>
                @error('gender')
                    <div style="color:#f44336; font-size:13px; margin-top:5px;">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- Profile --}}
            <div style="margin-bottom:20px;">
                <label style="display:block; font-weight:600; color:#444; margin-bottom:8px;">
                    Profile (Foto)
                </label>

                <div style="display:flex; align-items:center; gap:12px;">
                    <div id="photoPreview"
                         style="width:40px; height:40px; border-radius:50%; background:#f0f0f0;
                                display:flex; align-items:center; justify-content:center;
                                overflow:hidden; border:1px solid #ddd;">
                        <i class="fas fa-user" style="color:#999;"></i>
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

        </div>

        {{-- Tombol --}}
        <div style="display:flex; gap:15px; border-top:1px solid #eee; padding-top:20px;">
            <a href="{{ route('admin.actors.index') }}"
               style="background:#f0f0f0; color:#333; padding:12px 25px; border-radius:8px;
                      text-decoration:none; font-weight:600; font-size:14px;">
                <i class="fas fa-times"></i> Batal
            </a>

            <button type="submit"
                    style="background:#5d61f1; color:white; padding:12px 30px; border-radius:8px;
                           border:none; font-weight:600; font-size:14px; cursor:pointer;">
                <i class="fas fa-save"></i> Simpan Aktor
            </button>
        </div>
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
