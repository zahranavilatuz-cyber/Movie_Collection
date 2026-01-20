<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyCinéMate - Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        *{ margin:0; padding:0; box-sizing:border-box; font-family:'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, sans-serif; }
        body{
            background-color:#f8fafc;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
        }
        .login-container{
            background:white;
            border-radius:12px;
            width:100%;
            max-width:420px;
            padding:40px;
            box-shadow:0 4px 20px rgba(0,0,0,0.08);
            border:1px solid #e2e8f0;
            animation:fadeIn 0.3s ease-out;
        }
        .brand-header{ text-align:center; margin-bottom:32px; }
        .brand-logo{ font-size:2.8rem; color:#2563eb; margin-bottom:12px; }
        .brand-name{ font-size:1.8rem; font-weight:700; color:#1e293b; margin-bottom:4px; letter-spacing:-0.5px; }
        .brand-tagline{ color:#64748b; font-size:0.9rem; font-weight:400; }

        .form-group{ margin-bottom:20px; opacity:0; animation:slideIn 0.4s ease-out forwards; }
        .form-group:nth-child(1){ animation-delay:0.1s; }
        .form-group:nth-child(2){ animation-delay:0.2s; }

        .form-label{ display:block; color:#475569; font-weight:500; margin-bottom:6px; font-size:0.9rem; }
        .form-input{
            width:100%;
            padding:12px 14px;
            background:white;
            border:1px solid #cbd5e1;
            border-radius:8px;
            color:#1e293b;
            font-size:0.95rem;
            transition:all 0.2s ease;
        }
        .form-input:focus{ outline:none; border-color:#2563eb; box-shadow:0 0 0 3px rgba(37,99,235,0.1); }
        .form-input::placeholder{ color:#94a3b8; }
        .input-wrapper{ position:relative; }
        .input-icon{ position:absolute; right:14px; top:50%; transform:translateY(-50%); color:#94a3b8; font-size:0.9rem; }

        .error-message{
            color:#dc2626;
            font-size:0.85rem;
            margin-top:6px;
            display:flex;
            align-items:flex-start;
            gap:6px;
            line-height:1.3;
        }

        .remember-forgot-container{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:24px;
            opacity:0;
            animation:slideIn 0.4s ease-out forwards;
            animation-delay:0.3s;
        }
        .remember-me{ display:flex; align-items:center; gap:8px; }
        .remember-checkbox{ width:16px; height:16px; accent-color:#2563eb; cursor:pointer; }
        .remember-label{ color:#475569; font-size:0.9rem; cursor:pointer; }
        .forgot-password{ color:#2563eb; font-size:0.9rem; text-decoration:none; font-weight:500; transition:color 0.2s; }
        .forgot-password:hover{ color:#1d4ed8; text-decoration:underline; }

        .submit-btn{
            width:100%;
            padding:14px;
            background-color:#2563eb;
            color:white;
            border:none;
            border-radius:8px;
            font-size:1rem;
            font-weight:600;
            cursor:pointer;
            transition:background-color 0.2s;
            opacity:0;
            animation:slideIn 0.4s ease-out forwards;
            animation-delay:0.4s;
        }
        .submit-btn:hover{ background-color:#1d4ed8; }
        .submit-btn:active{ transform:translateY(1px); }

        .session-status{
            background-color:#dbeafe;
            border:1px solid #bfdbfe;
            color:#1e40af;
            padding:12px 16px;
            border-radius:8px;
            margin-bottom:24px;
            font-size:0.9rem;
            line-height:1.4;
        }

        .login-footer{
            text-align:center;
            margin-top:32px;
            color:#64748b;
            font-size:0.85rem;
            padding-top:24px;
            border-top:1px solid #f1f5f9;
        }
        .footer-link{ color:#2563eb; text-decoration:none; font-weight:500; }
        .footer-link:hover{ text-decoration:underline; }

        @media (max-width:480px){
            .login-container{ padding:32px 24px; max-width:100%; }
            .brand-logo{ font-size:2.5rem; }
            .brand-name{ font-size:1.6rem; }
            .remember-forgot-container{ flex-direction:column; align-items:flex-start; gap:12px; }
        }

        @keyframes fadeIn{ from{ opacity:0; transform:translateY(10px);} to{ opacity:1; transform:translateY(0);} }
        @keyframes slideIn{ from{ opacity:0; transform:translateX(-10px);} to{ opacity:1; transform:translateX(0);} }
    </style>
</head>

<body>
    <div class="login-container">

        <div class="brand-header">
            <div class="brand-logo"><i class="fas fa-clapperboard"></i></div>
            <div class="brand-name">MyCinéMate</div>
            <div class="brand-tagline">Your Personal Movie Collection</div>
        </div>

        {{-- Session Status (misal: "Password reset link sent") --}}
        @if (session('status'))
            <div class="session-status">
                {{ session('status') }}
            </div>
        @else
            <div class="session-status">
                Please enter your credentials to access your movie collection.
            </div>
        @endif

        {{-- Error umum (credentials salah) --}}
        @if ($errors->any())
            <div class="session-status" style="background:#fee2e2; border-color:#fecaca; color:#991b1b;">
                <strong>Login gagal.</strong>
                <div style="margin-top:6px;">
                    {{ $errors->first() }}
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <div class="input-wrapper">
                    <input id="email"
                           class="form-input"
                           type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           autocomplete="username"
                           placeholder="Enter your email address">
                    <div class="input-icon"><i class="fas fa-envelope"></i></div>
                </div>

                @error('email')
                    <div class="error-message">
                        <i class="fas fa-circle-exclamation" style="margin-top:2px;"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div class="input-wrapper">
                    <input id="password"
                           class="form-input"
                           type="password"
                           name="password"
                           required
                           autocomplete="current-password"
                           placeholder="Enter your password">
                    <div class="input-icon"><i class="fas fa-lock"></i></div>
                </div>

                @error('password')
                    <div class="error-message">
                        <i class="fas fa-circle-exclamation" style="margin-top:2px;"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <div class="remember-forgot-container">
                <div class="remember-me">
                    <input id="remember_me" type="checkbox" class="remember-checkbox" name="remember">
                    <label for="remember_me" class="remember-label">Remember me</label>
                </div>

                @if (Route::has('password.request'))
                    <a class="forgot-password" href="{{ route('password.request') }}">Forgot password?</a>
                @endif
            </div>

            <button type="submit" class="submit-btn">Log in</button>
        </form>

        <div class="login-footer">
            Don't have an account?
            <a class="footer-link" href="{{ route('register') }}">Sign up</a>
            to start your collection.
        </div>
    </div>
</body>
</html>
