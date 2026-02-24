<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MyCinéMaw</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen text-slate-900 bg-slate-50">
    {{-- Background subtle (tanpa JS) --}}
    <div class="fixed inset-0 -z-10">
        <div class="absolute inset-0 bg-gradient-to-b from-slate-50 via-slate-50 to-slate-100"></div>
        <div class="absolute -top-24 -left-24 h-80 w-80 rounded-full bg-blue-200/35 blur-3xl"></div>
        <div class="absolute -bottom-24 -right-24 h-80 w-80 rounded-full bg-indigo-200/30 blur-3xl"></div>
    </div>

    {{-- Navbar --}}
    <header class="sticky top-0 z-50">
        @include('user.layout.navbar')
    </header>

    {{-- Konten halaman --}}
    <main class="w-full">
        {{-- container biar konten gak nempel ke sisi --}}
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-6">
            {{-- card wrapper halus, tapi tidak memaksa (konten tetap @yield) --}}
            <div class="rounded-2xl bg-white/70 backdrop-blur border border-slate-200 shadow-sm">
                <div class="p-4 sm:p-6">
                    @yield('content')
                </div>
            </div>
        </div>
    </main>

    {{-- Footer --}}
    <footer class="mt-10">
        @include('user.layout.footer')
    </footer>
</body>
</html>
