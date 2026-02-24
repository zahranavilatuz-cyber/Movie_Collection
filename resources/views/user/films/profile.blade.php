@extends('user.layout.app')

@section('content')

<style>
    *{
        font-family:'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, sans-serif;
    }

    body{
        background-color:#f8fafc;
    }

    .profile-wrapper{
        max-width:900px;
        margin:80px auto;
        padding:20px;
    }

    .profile-card{
        background:white;
        border-radius:12px;
        padding:40px;
        box-shadow:0 4px 20px rgba(0,0,0,0.08);
        border:1px solid #e2e8f0;
        animation:fadeIn 0.3s ease-out;
    }

    .profile-header{
        text-align:center;
        margin-bottom:30px;
    }

    .profile-avatar{
        width:100px;
        height:100px;
        border-radius:50%;
        background:#2563eb;
        color:white;
        font-size:40px;
        font-weight:700;
        display:flex;
        align-items:center;
        justify-content:center;
        margin:0 auto 20px;
        box-shadow:0 6px 15px rgba(37,99,235,0.3);
    }

    .profile-title{
        font-size:22px;
        font-weight:700;
        color:#1e293b;
        margin-bottom:4px;
    }

    .profile-sub{
        color:#64748b;
        font-size:14px;
    }

    .profile-info{
        margin-top:30px;
        display:flex;
        flex-direction:column;
        gap:16px;
    }

    .info-box{
        background:#f8fafc;
        padding:16px;
        border-radius:8px;
        border:1px solid #e2e8f0;
        display:flex;
        justify-content:space-between;
        align-items:center;
        transition:0.2s;
    }

    .info-box:hover{
        border-color:#2563eb;
    }

    .info-label{
        font-size:12px;
        text-transform:uppercase;
        font-weight:600;
        color:#2563eb;
        letter-spacing:0.5px;
    }

    .info-value{
        font-size:15px;
        font-weight:600;
        color:#1e293b;
        margin-top:4px;
    }

    .back-link{
        display:block;
        margin-top:30px;
        text-align:center;
        text-decoration:none;
        font-weight:500;
        color:#2563eb;
        transition:0.2s;
    }

    .back-link:hover{
        text-decoration:underline;
        color:#1d4ed8;
    }

    @keyframes fadeIn{
        from{ opacity:0; transform:translateY(10px);}
        to{ opacity:1; transform:translateY(0);}
    }
</style>

<div class="profile-wrapper">
    <div class="profile-card">

        <div class="profile-header">
            <div class="profile-avatar">
                {{ strtoupper(substr($user->name_users ?? 'U', 0, 1)) }}
            </div>

            <div class="profile-title">
                {{ $user->name_users ?? 'User' }}
            </div>

            <div class="profile-sub">
                Welcome back to MyCinéMate 🎬
            </div>
        </div>

        <div class="profile-info">

            <div class="info-box">
                <div>
                    <div class="info-label">Nama</div>
                    <div class="info-value">
                        {{ $user->name_users ?? '-' }}
                    </div>
                </div>
                <i class="fa-solid fa-user" style="color:#2563eb;"></i>
            </div>

            <div class="info-box">
                <div>
                    <div class="info-label">Email Address</div>
                    <div class="info-value">
                        {{ $user->email ?? '-' }}
                    </div>
                </div>
                <i class="fa-solid fa-envelope" style="color:#2563eb;"></i>
            </div>

        </div>

        <a href="{{ route('user.home') }}" class="back-link">
            ← Back to MyCinéMate
        </a>

    </div>
</div>

@endsection
