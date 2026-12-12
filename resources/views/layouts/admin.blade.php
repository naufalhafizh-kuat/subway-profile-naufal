<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Subway Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --subway-green:#008c15; --subway-yellow:#ffc20e; }
        .bg-subway-green{background-color:var(--subway-green)!important}
        .text-subway-green{color:var(--subway-green)!important}
        .text-subway-yellow{color:var(--subway-yellow)!important}
        .btn-subway{background:var(--subway-yellow);color:#000;font-weight:bold;border:none}
        .btn-subway:hover{background:#e5ac00;color:#000}
        .sidebar{min-height:100vh;background:#00610f}
        .sidebar .nav-link{color:#fff;border-radius:6px;margin-bottom:4px}
        .sidebar .nav-link:hover{background:rgba(255,255,255,.12)}
        .sidebar .nav-link.active{background:var(--subway-yellow);color:#000;font-weight:600}
        .thumb{width:70px;height:50px;object-fit:cover;border-radius:6px}
    </style>
</head>
<body class="bg-light">
<div class="container-fluid">
    <div class="row">
        <aside class="col-md-3 col-lg-2 sidebar p-3">
            <h4 class="text-white fw-bold mb-1">SUBWAY<span class="text-subway-yellow">.</span> Admin</h4>
            <small class="text-white-50 d-block mb-4">Halo, {{ session('admin_name') }}</small>
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}" href="{{ route('admin.profile.edit') }}">Profil Perusahaan</a>
                <a class="nav-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}" href="{{ route('admin.menus.index') }}">Menu / Produk</a>
                <a class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}" href="{{ route('admin.articles.index') }}">Berita / Artikel</a>
                <a class="nav-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}" href="{{ route('admin.galleries.index') }}">Galeri</a>
                <hr class="border-light">
                <a class="nav-link" href="{{ route('home') }}" target="_blank">Lihat Website</a>
            </nav>
            <form action="{{ route('logout') }}" method="POST" class="mt-3">
                @csrf
                <button type="submit" class="btn btn-danger w-100">Logout</button>
            </form>
        </aside>

        <main class="col-md-9 col-lg-10 p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
