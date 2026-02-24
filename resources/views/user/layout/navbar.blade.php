<nav class="topnav">
  <div class="topnav-container">
    <div class="topnav-content">

      {{-- Logo --}}
      <a href="{{ auth()->check() ? route('user.home') : route('public.home') }}" class="brand">
        <i class="fas fa-clapperboard"></i>
        <span>MyCinéMate</span>
      </a>

      {{-- Navigation Links --}}
      <div class="links">

        {{-- Home --}}
        <a href="{{ auth()->check() ? route('user.home') : route('public.home') }}"
           class="navlink {{ (request()->routeIs('public.home') || request()->routeIs('user.home')) ? 'is-active' : '' }}">
          <i class="fas fa-home"></i>
          <span>Home</span>
        </a>

        {{-- Country Dropdown (public) --}}
        <div class="nav-dd">
          <a href="{{ route('public.country.index') }}"
             class="navlink nav-dd-btn {{ request()->routeIs('public.country.*') ? 'is-active' : '' }}">
            <i class="fas fa-globe-asia"></i>
            <span>Country</span>
            <i class="fas fa-chevron-down chevron"></i>
          </a>

          <div class="nav-dd-menu">
            <a href="{{ route('public.country.index', ['country' => 'Indonesia']) }}" class="nav-dd-item">Indonesia</a>
            <a href="{{ route('public.country.index', ['country' => 'United States']) }}" class="nav-dd-item">United States</a>
            <a href="{{ route('public.country.index', ['country' => 'Japan']) }}" class="nav-dd-item">Japan</a>
            <a href="{{ route('public.country.index', ['country' => 'South Korea']) }}" class="nav-dd-item">South Korea</a>
            <a href="{{ route('public.country.index', ['country' => 'China']) }}" class="nav-dd-item">China</a>
          </div>
        </div>

        {{-- Genre Dropdown (public) --}}
        <div class="nav-dd">
          <a href="{{ route('public.genre.index') }}"
             class="navlink nav-dd-btn {{ request()->routeIs('public.genre.*') ? 'is-active' : '' }}">
            <i class="fas fa-film"></i>
            <span>Genre</span>
            <i class="fas fa-chevron-down chevron"></i>
          </a>

          <div class="nav-dd-menu">
            <a href="{{ route('public.genre.index', ['genre' => 'Action']) }}" class="nav-dd-item">Action</a>
            <a href="{{ route('public.genre.index', ['genre' => 'Horror']) }}" class="nav-dd-item">Horror</a>
            <a href="{{ route('public.genre.index', ['genre' => 'Romance']) }}" class="nav-dd-item">Romance</a>
            <a href="{{ route('public.genre.index', ['genre' => 'Thriller']) }}" class="nav-dd-item">Thriller</a>
          </div>
        </div>

        {{-- Recent Discussions: guest -> login, auth -> discussions --}}
        <a href="{{ auth()->check() ? route('user.discussions.recent') : route('login') }}"
           title="{{ auth()->check() ? 'Recent Discussions' : 'Login untuk membuka discussions' }}"
           class="navlink {{ request()->routeIs('user.discussions.recent') ? 'is-active' : '' }}">
          <i class="fas fa-comments"></i>
          <span>Recent Discussions</span>
        </a>

        {{-- Chat with Admin --}}
        @auth
        <a href="{{ route('user.chat') }}"
           class="navlink {{ request()->routeIs('user.chat') ? 'is-active' : '' }}">
          <i class="fas fa-headset"></i>
          <span>Chat Admin</span>
        </a>
        @endauth

      </div>

      <div class="spacer"></div>

      {{-- Search: guest ke public.home, auth ke user.home --}}
      <form action="{{ auth()->check() ? route('user.home') : route('public.home') }}"
            method="GET"
            class="search">
        <i class="fas fa-search"></i>
        <input type="text"
               name="q"
               value="{{ request('q') }}"
               placeholder="Find Asian Dramas, Movie">
      </form>

      {{-- Auth Section --}}
<div class="auth">
    @guest
        <a href="{{ route('login') }}" class="auth-link">
            Login
        </a>

        <a href="{{ route('register') }}" class="auth-link auth-strong">
            Sign Up
        </a>
    @endguest

      @auth
@php
    $initial = strtoupper(substr(auth()->user()->name_users ?? 'U', 0, 1));
@endphp

<div class="profile-dd">
    <a href="javascript:void(0)" class="profile-btn">
        <div class="profile-circle">
            {{ $initial }}
        </div>
    </a>

    <div class="profile-menu">

        <a href="{{ route('user.profile') }}" class="profile-item">
            <i class="fa-solid fa-user"></i> Profile
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="profile-logout">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </button>
        </form>

    </div>
</div>
@endauth

      </div>

    </div>
  </div>
</nav>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

<style>

  .topnav{
    background:#2F6FB2;
    color:#fff;
    box-shadow:0 2px 12px rgba(0,0,0,.12);
    position:relative;
    z-index:50;
  }

  /* subtle shine */
  .topnav::before{
    content:"";
    position:absolute;
    inset:0;
    pointer-events:none;
    background:linear-gradient(to bottom, rgba(255,255,255,.12), rgba(255,255,255,0));
    opacity:.55;
  }

  .topnav-container{
    max-width:1200px;
    margin:0 auto;
    padding:0 20px;
  }

  .topnav-content{
    display:flex;
    align-items:center;
    gap:16px;
    position:relative;
    z-index:2;
    min-height:64px; /* biar background always full */
  }

  /* Brand */
  .brand{
    flex-shrink:0;
    display:flex;
    align-items:center;
    gap:10px;
    text-decoration:none;
    color:#fff;
    padding:10px 12px;
    border-radius:10px;
    transition:background .2s, transform .2s;
    font-weight:800;
    letter-spacing:.2px;
  }
  .brand i{ font-size:19px; opacity:.95; }
  .brand span{ font-size:19px; }
  .brand:hover{ background:rgba(255,255,255,.12); transform:translateY(-1px); }

  /* Links group */
  .links{
    display:flex;
    align-items:center;
    gap:6px;
    margin-left:4px;
  }

  .navlink{
    display:inline-flex;
    align-items:center;
    gap:8px;
    text-decoration:none;
    color:rgba(255,255,255,.92);
    padding:10px 12px;
    border-radius:10px;
    font-family:'Open Sans', Arial, sans-serif;
    font-weight:700;
    font-size:12px;
    text-transform:uppercase;
    letter-spacing:.3px;
    transition:background .18s, color .18s, transform .18s;
    white-space:nowrap;
    position:relative;
  }

  .navlink i{ font-size:14px; opacity:.95; }

  .navlink:hover{
    background:rgba(255,255,255,.12);
    color:#fff;
    transform:translateY(-1px);
  }

  /* Active underline/glow */
  .navlink.is-active{
    color:#fff;
    background:rgba(255,255,255,.10);
  }
  .navlink.is-active::after{
    content:"";
    position:absolute;
    left:12px;
    right:12px;
    bottom:6px;
    height:2px;
    background:rgba(255,255,255,.95);
    border-radius:999px;
    box-shadow:0 0 0 3px rgba(255,255,255,.12);
  }

  .spacer{ flex:1; }

  /* Search */
  .search{
    position:relative;
    display:flex;
    align-items:center;
    flex-shrink:0;
  }

  .search i{
    position:absolute;
    left:12px;
    top:50%;
    transform:translateY(-50%);
    color:rgba(31,41,55,.55);
    font-size:14px;
    pointer-events:none;
  }

  .search input{
    width:260px;
    border:none;
    border-radius:12px;
    padding:10px 12px 10px 34px;
    font-size:14px;
    font-family:'Open Sans', Arial, sans-serif;
    color:#111827;
    background:rgba(255,255,255,.95);
    transition:box-shadow .2s, transform .2s;
  }

  .search input:focus{
    outline:none;
    box-shadow:0 0 0 3px rgba(255,255,255,.28);
    transform:translateY(-1px);
  }

  /* Auth: LOGIN & SIGN UP tanpa background */
  .auth{
    display:flex;
    align-items:center;
    gap:12px;
    margin-left:6px;
    flex-shrink:0;
  }

  .auth-link{
    background:transparent;   /* <- sesuai request */
    border:none;
    color:rgba(255,255,255,.95);
    text-decoration:none;
    font-family:'Open Sans', Arial, sans-serif;
    font-weight:800;
    font-size:13px;
    text-transform:uppercase;
    letter-spacing:.35px;
    padding:8px 6px;
    border-radius:8px;
    cursor:pointer;
    position:relative;
    transition:opacity .18s, transform .18s;
    line-height:1;
  }

  /* underline hover */
  .auth-link::after{
    content:"";
    position:absolute;
    left:0;
    right:0;
    bottom:-4px;
    height:2px;
    background:rgba(255,255,255,.85);
    border-radius:999px;
    transform:scaleX(0);
    transform-origin:left;
    transition:transform .18s;
  }

  .auth-link:hover{
    opacity:1;
    transform:translateY(-1px);
  }
  .auth-link:hover::after{ transform:scaleX(1); }

  /* Sign Up lebih tegas tanpa background (pakai border) */
  .auth-strong{
    padding:8px 10px;
    border:1px solid rgba(255,255,255,.75);
    border-radius:999px;
  }
  .auth-strong::after{ display:none; } /* biar gak dobel underline */
  .auth-strong:hover{
    border-color:#fff;
  }

  /* Logout juga tanpa background, tapi warna beda */
  .auth-danger{
    color:#fff;
    opacity:.95;
  }
  .logout-form{ margin:0; }

  /* =========================
     DROPDOWN
     ========================= */
  .nav-dd{ position:relative; }
  /* "hover bridge" supaya menu tidak hilang saat mouse turun */
  .nav-dd::after{
    content:"";
    position:absolute;
    left:0;
    top:100%;
    width:100%;
    height:10px;
  }

  .chevron{
    font-size:10px;
    opacity:.9;
    margin-left:2px;
  }

  .nav-dd-menu{
    position:absolute;
    top:calc(100% + 10px);
    left:0;
    min-width:220px;
    background:#fff;
    color:#111827;
    border-radius:14px;
    box-shadow:0 12px 28px rgba(0,0,0,.18);
    padding:8px;
    display:none;
    z-index:999;
    border:1px solid rgba(17,24,39,.08);
  }

  .nav-dd-menu::before{
    content:"";
    position:absolute;
    top:-6px;
    left:18px;
    width:12px;
    height:12px;
    background:#fff;
    transform:rotate(45deg);
    border-left:1px solid rgba(17,24,39,.08);
    border-top:1px solid rgba(17,24,39,.08);
  }

  /* hover + focus-within (tanpa JS, tetap bisa dibuka dengan tab) */
  .nav-dd:hover .nav-dd-menu,
  .nav-dd:focus-within .nav-dd-menu{
    display:block;
  }

  .nav-dd-item{
    display:block;
    padding:10px 12px;
    border-radius:10px;
    text-decoration:none;
    color:#111827;
    font-family:'Open Sans', Arial, sans-serif;
    font-weight:600;
    font-size:14px;
    transition:background .16s, transform .16s, color .16s;
  }

  .nav-dd-item:hover{
    background:#f3f4f6;
    transform:translateX(2px);
    color:#2F6FB2;
  }

  /* =========================
     RESPONSIVE (no JS)
     ========================= */
  @media (max-width:1024px){
    .search input{ width:220px; }
    .navlink span{ display:none; } /* hemat ruang */
    .navlink{ padding:10px; }
  }

  @media (max-width:768px){
    .topnav-content{
      flex-wrap:wrap;
      padding:10px 0;
      gap:10px;
    }

    .links{
      width:100%;
      justify-content:center;
      flex-wrap:wrap;
      order:3;
    }

    .search{
      width:100%;
      order:2;
    }

    .search input{
      width:100%;
    }

    .auth{
      order:4;
      margin-left:auto;
    }
  }

  /* ===== PROFILE LOGOUT (TAMBAHAN) ===== */

.profile-dd{
  position:relative;
   z-index:3;
}

.profile-btn{
  display:flex;
  align-items:center;
  justify-content:center;
  cursor:pointer;
}

.profile-circle{
  width:36px;
  height:36px;
  border-radius:50%;
  background:#ffffff;
  color:#2F6FB2;
  font-weight:800;
  font-size:16px;
  display:flex;
  align-items:center;
  justify-content:center;
}

.profile-menu{
  position:absolute;
  right:0;
  top:calc(100% + 10px);
  background:#fff;
  border-radius:12px;
  padding:8px;
  min-width:140px;
  box-shadow:0 10px 25px rgba(0,0,0,.18);
  display:none;
  z-index:999;
}

.profile-item{
  display:block;
  padding:10px;
  text-decoration:none;
  font-weight:700;
  color:#111827;
  border-radius:8px;
}

.profile-item:hover{
  background:#f3f4f6;
}


.profile-dd:hover .profile-menu{
  display:block;
}

.profile-logout{
  width:100%;
  border:none;
  background:none;
  padding:10px;
  font-weight:700;
  color:#dc2626;
  cursor:pointer;
  border-radius:8px;
}

.profile-logout:hover{
  background:#fef2f2;
}

.profile-dd::after{
  content:"";
  position:absolute;
  top:100%;
  left:0;
  width:100%;
  height:12px;
}


</style>