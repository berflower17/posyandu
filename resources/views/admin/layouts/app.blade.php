<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Posyandu')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #198754;
            color: white;
            padding: 20px;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px;
            border-radius: 8px;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.2);
        }

        .main-content {
            margin-left: 260px;
            padding: 20px;
        }

        .topbar {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
    </style>

</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">

        <h4 class="mb-4">CMS Posyandu</h4>

        <a href="/admin/dashboard">Dashboard</a>
        <a href="/admin/jadwal">Jadwal Posyandu</a>
        <a href="/admin/balita">Data Balita</a>
        <a href="/admin/ibu-hamil">Ibu Hamil</a>
        <a href="/admin/lansia">Lansia</a>
        <a href="/admin/slider">Slider Landing</a>
        <form method="POST" action="{{ route('logout') }}" class="mt-2">
            @csrf
            <button type="submit" class="btn btn-link text-white text-decoration-none p-2 w-100 text-start">
                Logout
            </button>
        </form>

    </div>

    <!-- MAIN -->
    <div class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">

            <h5 class="mb-0">
                @yield('page-title', 'Dashboard')
            </h5>

        </div>

        <!-- CONTENT -->
        @yield('content')

    </div>

</body>

</html>
