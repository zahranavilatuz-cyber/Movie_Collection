<div class="header-container"
     style="
        height:70px;
        background:#fff;
        box-shadow:0 4px 12px rgba(0,0,0,0.05);
        display:flex;
        align-items:center;
        justify-content:space-between;
        padding:0 30px;
        border-radius:12px;
        margin-bottom:30px;
     ">

    {{-- Judul Halaman --}}
    <div style="font-size:22px; font-weight:600; color:#333;">
        @yield('page-title')
    </div>

    {{-- Bagian Kanan --}}
    <div style="display:flex; align-items:center; gap:22px;">

        {{-- Search --}}
        <div style="position:relative;">
            <i class="fas fa-search"
               style="
                    position:absolute;
                    top:50%;
                    left:12px;
                    transform:translateY(-50%);
                    color:#999;
                    font-size:14px;
               "></i>

            <input type="text" placeholder="Search..."
                   style="
                        height:38px;
                        padding:0 12px 0 36px;
                        border:1px solid #ddd;
                        border-radius:8px;
                        width:200px;
                        font-size:14px;
                   ">
        </div>

        {{-- Profile --}}
        <div style="display:flex; align-items:center; gap:8px;">
            <i class="fas fa-user-circle" style="font-size:28px; color:#666;"></i>
            <span style="font-size:15px; font-weight:500;">{{ Auth::user()->name_users }}</span>
        </div>

        {{-- Logout --}}
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button style="
                height:38px;
                background:#dc3545;
                color:white;
                border:none;
                padding:0 18px;
                border-radius:8px;
                font-size:14px;
                cursor:pointer;
            ">
                Logout
            </button>
        </form>

    </div>
</div>
