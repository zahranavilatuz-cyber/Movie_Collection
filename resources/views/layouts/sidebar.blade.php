<div class="sidebar">
    <div class="sidebar-header">
        <span class="logo-icon"><i class="fas fa-clapperboard"></i></span>
        <span class="logo-text">MyCinéMate</span>
    </div>

    {{-- untuk admin --}}
    @if (Auth::user()->role == 'admin')

        <div class="menu-section">
            <p class="section-title">HOME</p>

            <a href="{{ route('admin.dashboard') }}"
               class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
        </div>

        <div class="menu-section">
            <p class="section-title">DATAMASTER</p>

            <a href="{{ route('admin.films.index') }}"
               class="menu-item {{ request()->routeIs('admin.films.*') ? 'active' : '' }}">
                <i class="fas fa-film"></i> Film
            </a>

            <a href="{{ route('admin.actors.index') }}"
               class="menu-item {{ request()->routeIs('admin.actors.*') ? 'active' : '' }}">
                <i class="fas fa-user-tie"></i> Actor
            </a>
        </div>

        {{-- TAMBAHAN PUSAT BANTUAN --}}
        <div class="menu-section">
            <p class="section-title">SUPPORT</p>

            <a href="{{ route('admin.chat.index') }}"
               class="menu-item {{ request()->routeIs('admin.chat.*') ? 'active' : '' }}">
                <i class="fas fa-comments"></i> Pusat Bantuan
            </a>
            </a>
        </div>

    @endif
</div>
