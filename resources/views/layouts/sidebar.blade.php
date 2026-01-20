<div class="sidebar">
    <div class="sidebar-header">
        <span class="logo-icon"><i class="fas fa-clapperboard"></i></span>
        <span class="logo-text">MyCinéMate</span>
    </div>

    {{-- untuk admin --}}
    @if (Auth::user()->role =='admin')
        <div class="menu-section">
            <p class="section-title">HOME</p>

            {{-- Logika Blade untuk menentukan kelas 'active' berdasarkan route saat ini --}}
            <a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
        </div>

        <div class="menu-section">
            <p class="section-title">DATAMASTER</p>

            <a href="{{ route('admin.films.index') }}" class="menu-item {{ request()->routeIs('admin.films.*') ? 'active' : '' }}">
                <i class="fas fa-film"></i> Film
            </a>

            <a href="{{ route('admin.actors.index') }}" class="menu-item {{ request()->routeIs('admin.actors.*') ? 'active' : '' }}">
                <i class="fas fa-user-tie"></i> Actor
            </a>
        </div>
    @endif {{-- penutup if admin --}}
</div>
