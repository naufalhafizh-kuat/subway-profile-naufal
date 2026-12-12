<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subway Indonesia - Eat Fresh</title>

    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --subway-green: #008c15;
            --subway-yellow: #ffc20e;
        }
        .bg-subway-green { background-color: var(--subway-green) !important; }
        .bg-subway-yellow { background-color: var(--subway-yellow) !important; }
        .text-subway-green { color: var(--subway-green) !important; }
        .text-subway-yellow { color: var(--subway-yellow) !important; }
        .btn-subway {
            background-color: var(--subway-yellow);
            color: #000;
            font-weight: bold;
            border-radius: 25px;
            padding: 8px 20px;
            border: none;
        }
        .btn-subway:hover {
            background-color: #e5ac00;
            color: #000;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

    <!-- Navbar Subway -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-subway-green sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3" href="{{ route('home') }}">
                SUBWAY<span class="text-subway-yellow">.</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto fw-semibold">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active text-subway-yellow' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active text-subway-yellow' : '' }}" href="{{ route('about') }}">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('menu') ? 'active text-subway-yellow' : '' }}" href="{{ route('menu') }}">Menu Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('articles*') ? 'active text-subway-yellow' : '' }}" href="{{ route('articles') }}">Berita</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('gallery') ? 'active text-subway-yellow' : '' }}" href="{{ route('gallery') }}">Galeri</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active text-subway-yellow' : '' }}" href="{{ route('contact') }}">Contact</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        @if(session()->has('admin_id'))
                            <a class="btn btn-subway btn-sm" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                        @else
                            <a class="btn btn-subway btn-sm" href="{{ route('login') }}">Login Admin</a>
                        @endif
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Content Utama -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} Subway Indonesia. All Rights Reserved. | Eat Fresh.</p>
        </div>
    </footer>

    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>