<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Web Profile</title>

    <!-- Panggil CSS & JS via Vite (NPM) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background-color: #f8f9fa;
            margin: 0;
            padding-top: 65px; /* Menyesuaikan tinggi navbar */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Navbar Atas */
        .navbar {
            height: 65px;
        }

        /* Ukuran Logo Dikecilkan & Proporsional */
        .navbar-brand img {
            max-height: 40px; /* Atur ukuran tinggi logo di sini (bisa diubah jadi 35px atau 30px) */
            width: auto;
        }

        /* Styling Sidebar Kiri */
        .sidebar {
            width: 200px;
            min-height: calc(100vh - 65px);
            background-color: #343a40;
            position: fixed;
            left: 0;
            top: 65px;
            padding-top: 20px;
            z-index: 100;
        }

        .sidebar a {
            display: block;
            color: #fff;
            padding: 10px 15px;
            text-decoration: none;
        }

        .sidebar a:hover, .sidebar a.active {
            background-color: #495057;
        }

        /* Area Konten Utama di sebelah kanan sidebar */
        .content {
            margin-left: 200px; /* Lebar sesuai sidebar */
            padding: 25px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* Footer agar menempel rapi di bawah konten */
        footer {
            margin-top: auto;
            background-color: #ffffff;
            border-top: 1px solid #dee2e6;
            text-align: center;
            padding: 15px 0;
        }

        .card {
            border: 0;
            border-radius: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <!-- Navbar Atas -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-warning fixed-top shadow-sm px-3">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('admin_dashboard') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Logo">
                <span class="fw-bold text-dark fs-5">MyProfile</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarText">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-bold" href="{{ url('/') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-bold" href="#">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sidebar Kiri -->
    <div class="sidebar shadow-sm">
        <h5 class="text-center text-white py-2 fs-6">Admin Menu</h5>
        <a href="{{ route('admin_dashboard') }}" class="{{ request()->routeIs('admin_dashboard') ? 'active fw-bold' : '' }}">Dashboard</a>
        <a href="{{ route('projects.index') }}" class="{{ request()->routeIs('projects.*') ? 'active fw-bold' : '' }}">Data Project</a>
    </div>

    <!-- Konten & Footer Wrapper -->
    <div class="content">
        <!-- Bagian Konten Dinamis -->
        <div class="flex-grow-1">
            @yield('content')
        </div>

        <!-- Footer -->
        <footer>
            <div class="container">
                <p class="mb-0 text-muted small">&copy; 2026 MyProfile. All rights reserved.</p>
            </div>
        </footer>
    </div>

    @yield('script')
</body>
</html>