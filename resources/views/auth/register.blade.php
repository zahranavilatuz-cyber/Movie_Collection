<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyCinéMate - Register</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, sans-serif;
        }

        body {
            background-color: #f8fafc;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .register-container {
            background: white;
            border-radius: 12px;
            width: 100%;
            max-width: 480px;
            padding: 40px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
        }

        /* Brand Header */
        .brand-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .brand-logo {
            font-size: 2.8rem;
            color: #2563eb;
            margin-bottom: 12px;
        }

        .brand-name {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 4px;
            letter-spacing: -0.5px;
        }

        .brand-tagline {
            color: #64748b;
            font-size: 0.9rem;
            font-weight: 400;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            color: #475569;
            font-weight: 500;
            margin-bottom: 6px;
            font-size: 0.9rem;
        }

        .form-input {
            width: 100%;
            padding: 12px 14px;
            background: white;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            color: #1e293b;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .form-input::placeholder {
            color: #94a3b8;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.9rem;
        }

        .error-message {
            color: #dc2626;
            font-size: 0.85rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .error-message::before {
            content: "⚠";
            font-size: 0.8rem;
        }

        /* Password Requirements */
        .password-requirements {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 16px;
            margin-top: 8px;
            font-size: 0.85rem;
            color: #64748b;
        }

        .password-requirements ul {
            list-style: none;
            padding-left: 0;
            margin-top: 6px;
        }

        .password-requirements li {
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .password-requirements li::before {
            content: "•";
            color: #94a3b8;
        }

        /* Button Container */
        .button-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid #f1f5f9;
        }

        .login-link {
            color: #2563eb;
            font-size: 0.9rem;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        .login-link:hover {
            color: #1d4ed8;
            text-decoration: underline;
        }

        /* Submit Button */
        .submit-btn {
            padding: 12px 28px;
            background-color: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .submit-btn:hover {
            background-color: #1d4ed8;
        }

        .submit-btn:active {
            transform: translateY(1px);
        }

        /* Responsive */
        @media (max-width: 480px) {
            .register-container {
                padding: 32px 24px;
                max-width: 100%;
            }
            
            .brand-logo {
                font-size: 2.5rem;
            }
            
            .brand-name {
                font-size: 1.6rem;
            }
            
            .button-container {
                flex-direction: column;
                align-items: stretch;
                gap: 16px;
            }
            
            .submit-btn {
                width: 100%;
            }
        }

        /* Simple animations */
        .register-container {
            animation: fadeIn 0.3s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-group, .button-container {
            opacity: 0;
            animation: slideIn 0.4s ease-out forwards;
        }

        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.15s; }
        .form-group:nth-child(3) { animation-delay: 0.2s; }
        .form-group:nth-child(4) { animation-delay: 0.25s; }
        .button-container { animation-delay: 0.3s; }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
    </style>
</head>
<body>
    <!-- Register Container -->
    <div class="register-container">
        <!-- Brand Header -->
        <div class="brand-header">
            <div class="brand-logo">
                <i class="fas fa-clapperboard"></i>
            </div>
            <div class="brand-name">MyCinéMate</div>
            <div class="brand-tagline">Create Your Movie Collection Account</div>
        </div>

        <!-- Register Form -->
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="form-group">
                <label class="form-label" for="name">Name</label>
                <div class="input-wrapper">
                    <input id="name" class="form-input" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Enter your full name">
                    <div class="input-icon">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
                <div class="error-message">
                    <!-- In a real app, errors would be displayed here -->
                    <!-- Example: {{ $errors->first('name') }} -->
                </div>
            </div>

            <!-- Email Address -->
            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <div class="input-wrapper">
                    <input id="email" class="form-input" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="Enter your email address">
                    <div class="input-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                </div>
                <div class="error-message">
                    <!-- In a real app, errors would be displayed here -->
                    <!-- Example: {{ $errors->first('email') }} -->
                </div>
            </div>

            <!-- Password -->
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div class="input-wrapper">
                    <input id="password" class="form-input" type="password" name="password" required autocomplete="new-password" placeholder="Create a secure password">
                    <div class="input-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                </div>
                <div class="error-message">
                    <!-- In a real app, errors would be displayed here -->
                    <!-- Example: {{ $errors->first('password') }} -->
                </div>
                
                <!-- Password Requirements (Optional) -->
                <div class="password-requirements">
                    <strong>Password should:</strong>
                    <ul>
                        <li>Be at least 8 characters long</li>
                        <li>Include uppercase and lowercase letters</li>
                        <li>Contain at least one number</li>
                    </ul>
                </div>
            </div>

            <!-- Confirm Password -->
            <div class="form-group">
                <label class="form-label" for="password_confirmation">Confirm Password</label>
                <div class="input-wrapper">
                    <input id="password_confirmation" class="form-input" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm your password">
                    <div class="input-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                </div>
                <div class="error-message">
                    <!-- In a real app, errors would be displayed here -->
                    <!-- Example: {{ $errors->first('password_confirmation') }} -->
                </div>
            </div>

            <!-- Button Container -->
            <div class="button-container">
                <a class="login-link" href="{{ route('login') }}">
                    Already registered?
                </a>
                
                <button type="submit" class="submit-btn">
                    Create Account
                </button>
            </div>
        </form>
    </div>
</body>
</html>