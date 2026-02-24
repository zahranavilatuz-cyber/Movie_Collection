<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('page-title', 'Admin')</title>

    {{-- FontAwesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- CSS ADMIN (SATU FILE) --}}
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f5f6fa;
        }

        .app {
            display: flex;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 240px;
            background: #ffffff;
            padding: 20px;
            border-right: 1px solid #eee;
        }

        .sidebar-header {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .menu-section {
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 12px;
            color: #999;
            margin-bottom: 10px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            color: #333;
            text-decoration: none;
        }

        .menu-item:hover,
        .menu-item.active {
            background: #eef3ff;
            color: #3f51b5;
        }

        /* ===== CONTENT ===== */
        .content {
            flex: 1;
            padding: 25px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 15px 25px;
            border-radius: 12px;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>

<div class="app">
    @include('layouts.sidebar')

    <div class="content">
        @include('layouts.header')
        @yield('content')
    </div>
</div>

</body>
</html>
