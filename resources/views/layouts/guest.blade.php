<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- FontAwesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
            }
            .login-card {
                box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                border-radius: 16px;
            }
            .brand-header {
                text-align: center;
                margin-bottom: 30px;
            }
            .brand-logo {
                font-size: 48px;
                color: #667eea;
                margin-bottom: 12px;
            }
            .brand-name {
                font-size: 28px;
                font-weight: 700;
                color: #1f2937;
                letter-spacing: -0.5px;
            }
            .brand-tagline {
                font-size: 14px;
                color: #6b7280;
                margin-top: 8px;
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white shadow-md overflow-hidden sm:rounded-lg login-card">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
